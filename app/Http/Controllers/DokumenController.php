<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use setasign\Fpdi\Fpdi;

class DokumenController extends Controller
{
    public function index()
    {
        $dokumens = Dokumen::latest()->get();
        $pegawais = Pegawai::latest()->get();

        return view('dokumen.index', compact('dokumens', 'pegawais'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file_pdf' => 'required|file|mimes:pdf|mimetypes:application/pdf|max:2048',
        ], [
            'file_pdf.required' => 'Pilih file PDF terlebih dahulu.',
            'file_pdf.mimes' => 'File harus berformat PDF.',
            'file_pdf.mimetypes' => 'Tipe file harus PDF.',
            'file_pdf.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        $file = $request->file('file_pdf');
        $namaAsli = $file->getClientOriginalName();
        $path = $file->store('dokumen', 'public');

        Dokumen::create([
            'nama_asli' => $namaAsli,
            'nama_file' => basename($path),
            'path_file' => $path,
            'ukuran' => $file->getSize(),
        ]);

        return redirect()->route('dokumen.index')
            ->with('success', 'File PDF berhasil diunggah.');
    }

    public function show(Dokumen $dokumen)
    {
        abort_unless(
            Storage::disk('public')->exists($dokumen->path_file),
            404
        );

        return response()->file(
            Storage::disk('public')->path($dokumen->path_file),
            ['Content-Type' => 'application/pdf']
        );
    }

    public function download(Dokumen $dokumen)
    {
        abort_unless(
            Storage::disk('public')->exists($dokumen->path_file),
            404
        );

        return Storage::disk('public')->download(
            $dokumen->path_file,
            $dokumen->nama_asli
        );
    }

    public function merge(Request $request)
    {
        $request->validate([
            'files' => 'required|array|min:2',
            'files.*' => 'required|file|mimes:pdf|max:2048',
        ], [
            'files.required' => 'Pilih minimal 2 file PDF untuk digabungkan.',
            'files.min' => 'Pilih minimal 2 file PDF untuk digabungkan.',
            'files.*.mimes' => 'Semua file harus berformat PDF.',
            'files.*.max' => 'Ukuran masing-masing file maksimal 2 MB.',
        ]);

        $pdf = new Fpdi();

        foreach ($request->file('files') as $file) {
            $pageCount = $pdf->setSourceFile($file->getPathname());
            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                $templateId = $pdf->importPage($pageNo);
                $size = $pdf->getTemplateSize($templateId);
                $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $pdf->useTemplate($templateId);
            }
        }

        $namaAsli = 'Merged_' . time() . '.pdf';
        $namaFile = uniqid() . '.pdf';
        $path = 'dokumen/' . $namaFile;

        $outputContent = $pdf->Output('S');
        Storage::disk('public')->put($path, $outputContent);

        Dokumen::create([
            'nama_asli' => $namaAsli,
            'nama_file' => $namaFile,
            'path_file' => $path,
            'ukuran' => strlen($outputContent),
        ]);

        return redirect()->route('dokumen.index')
            ->with('success', 'File PDF berhasil digabungkan menjadi ' . $namaAsli);
    }

    public function split(Request $request)
    {
        $request->validate([
            'file_split' => 'required|file|mimes:pdf|max:2048',
            'start_page' => 'required|integer|min:1',
            'end_page' => 'required|integer|gte:start_page',
        ], [
            'file_split.required' => 'Pilih file PDF yang ingin dipisah.',
            'file_split.mimes' => 'File harus berformat PDF.',
            'file_split.max' => 'Ukuran file maksimal 2 MB.',
            'start_page.min' => 'Halaman awal minimal 1.',
            'end_page.gte' => 'Halaman akhir harus lebih besar atau sama dengan halaman awal.',
        ]);

        $file = $request->file('file_split');
        $tempPdf = new Fpdi();
        $totalPages = $tempPdf->setSourceFile($file->getPathname());

        $start = $request->start_page;
        $end = min($request->end_page, $totalPages);

        if ($start > $totalPages) {
            return back()->withErrors(['start_page' => "Halaman awal melebihi total halaman PDF ($totalPages halaman)."]);
        }

        $splitCount = 0;

        for ($pageNo = $start; $pageNo <= $end; $pageNo++) {
            $singlePdf = new Fpdi();
            $singlePdf->setSourceFile($file->getPathname());
            $templateId = $singlePdf->importPage($pageNo);
            $size = $singlePdf->getTemplateSize($templateId);
            $singlePdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
            $singlePdf->useTemplate($templateId);

            $namaAsli = 'Split_Hal_' . $pageNo . '_' . $file->getClientOriginalName();
            $namaFile = uniqid() . '_page_' . $pageNo . '.pdf';
            $path = 'dokumen/' . $namaFile;

            $outputContent = $singlePdf->Output('S');
            Storage::disk('public')->put($path, $outputContent);

            Dokumen::create([
                'nama_asli' => $namaAsli,
                'nama_file' => $namaFile,
                'path_file' => $path,
                'ukuran' => strlen($outputContent),
            ]);

            $splitCount++;
        }

        return redirect()->route('dokumen.index')
            ->with('success', "File PDF berhasil dipisah menjadi $splitCount file PDF terpisah (Halaman $start sampai $end).");
    }
}
