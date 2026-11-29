<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExcelController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|file|mimes:xlsx,xls,csv,txt|max:2048',
        ], [
            'file_excel.required' => 'Pilih file Excel atau CSV terlebih dahulu.',
            'file_excel.mimes' => 'Format file harus .xlsx, .xls, atau .csv.',
            'file_excel.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        $file = $request->file('file_excel');
        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $importedCount = 0;

        foreach ($rows as $index => $row) {
            if ($index === 0) {
                continue;
            }

            if (empty($row[0])) {
                continue;
            }

            Pegawai::create([
                'nama' => $row[0] ?? '-',
                'jabatan' => $row[1] ?? '-',
                'departemen' => $row[2] ?? '-',
                'gaji' => (int) preg_replace('/[^0-9]/', '', $row[3] ?? 0),
            ]);

            $importedCount++;
        }

        return redirect()->route('dokumen.index')
            ->with('success', "Berhasil mengimpor $importedCount data dari file Excel/CSV ke database.");
    }

    public function export()
    {
        $pegawais = Pegawai::all();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Nama');
        $sheet->setCellValue('B1', 'Jabatan');
        $sheet->setCellValue('C1', 'Departemen');
        $sheet->setCellValue('D1', 'Gaji');

        $rowNumber = 2;
        foreach ($pegawais as $pegawai) {
            $sheet->setCellValue('A' . $rowNumber, $pegawai->nama);
            $sheet->setCellValue('B' . $rowNumber, $pegawai->jabatan);
            $sheet->setCellValue('C' . $rowNumber, $pegawai->departemen);
            $sheet->setCellValue('D' . $rowNumber, $pegawai->gaji);
            $rowNumber++;
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'Data_Pegawai_Export_' . date('Ymd_His') . '.xlsx';
        $tempFile = tempnam(sys_get_temp_dir(), $fileName);
        $writer->save($tempFile);

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }
}
