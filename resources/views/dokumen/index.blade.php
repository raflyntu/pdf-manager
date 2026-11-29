<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengelolaan Dokumen PDF & Excel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Google Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 via-sky-50 to-indigo-100 text-slate-800 antialiased py-10 px-4 sm:px-6 lg:px-8">

<div class="max-w-5xl mx-auto space-y-8">
    <!-- Hero Header -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-sky-900 to-indigo-900 p-8 sm:p-10 text-center text-white shadow-xl">
        <div class="absolute -top-24 -right-24 h-64 w-64 rounded-full bg-sky-500/20 blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-indigo-500/20 blur-3xl"></div>
        <div class="relative z-10">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-sky-200 ring-1 ring-inset ring-white/20 mb-4">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                Document & Spreadsheet Workspace
            </span>
            <h2 class="text-2xl sm:text-4xl font-bold tracking-tight text-white mb-3">
                Aplikasi Pengelolaan Dokumen PDF & Excel
            </h2>
            <p class="max-w-2xl mx-auto text-sm sm:text-base text-sky-100/90">
                Upload, tampilkan, download, merge/split dokumen PDF, serta import & export data Excel/CSV.
            </p>
        </div>
    </div>

    <!-- Flash Alerts -->
    @if (session('success'))
        <div class="flex items-center gap-3 rounded-xl bg-emerald-50 border border-emerald-200 border-l-4 border-l-emerald-500 p-4 text-emerald-800 shadow-sm">
            <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl bg-rose-50 border border-rose-200 border-l-4 border-l-rose-500 p-4 text-rose-800 shadow-sm space-y-1">
            @foreach ($errors->all() as $error)
                <p class="flex items-center gap-2 text-sm font-medium">
                    <svg class="h-4 w-4 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <span>{{ $error }}</span>
                </p>
            @endforeach
        </div>
    @endif

    <!-- Card 1: Upload PDF -->
    <div class="bg-white/95 backdrop-blur rounded-2xl p-6 sm:p-8 shadow-md shadow-slate-200/70 border border-slate-200/80 border-t-4 border-t-indigo-600 transition hover:shadow-lg">
        <div class="flex items-center gap-3 pb-4 mb-6 border-b border-slate-100">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-100 text-indigo-700 font-bold text-sm">
                1
            </span>
            <h3 class="text-lg font-bold text-slate-900">1. Upload Dokumen PDF (Maksimal 2 MB)</h3>
        </div>

        <form action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <div>
                <label for="file_pdf" class="block text-sm font-semibold text-slate-700 mb-2">
                    Pilih file PDF (maksimal 2 MB):
                </label>
                <input type="file" name="file_pdf" id="file_pdf" accept="application/pdf,.pdf" required
                    class="block w-full text-sm text-slate-600 bg-slate-50/80 border-2 border-dashed border-indigo-200 rounded-xl p-3.5 cursor-pointer transition hover:border-indigo-400 hover:bg-indigo-50/30 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700">
            </div>
            <button type="submit"
                class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-slate-900 to-indigo-900 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:from-slate-800 hover:to-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition cursor-pointer">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                </svg>
                Upload PDF
            </button>
        </form>
    </div>

    <!-- Grid 2: Merge & Split PDF -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Card 2A: Merge PDF -->
        <div class="bg-white/95 backdrop-blur rounded-2xl p-6 sm:p-7 shadow-md shadow-slate-200/70 border border-slate-200/80 border-t-4 border-t-sky-600 flex flex-col justify-between transition hover:shadow-lg">
            <div>
                <div class="flex items-center gap-3 pb-4 mb-5 border-b border-slate-100">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-sky-100 text-sky-700 font-bold text-xs">
                        2A
                    </span>
                    <h3 class="text-lg font-bold text-slate-900">2A. Merge PDF (Gabung File)</h3>
                </div>

                <form action="{{ route('dokumen.merge') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <div>
                        <label for="files" class="block text-sm font-semibold text-slate-700 mb-2">
                            Pilih minimal 2 file PDF (maks 2 MB/file):
                        </label>
                        <input type="file" name="files[]" id="files" accept="application/pdf,.pdf" multiple required
                            class="block w-full text-sm text-slate-600 bg-slate-50/80 border-2 border-dashed border-sky-200 rounded-xl p-3.5 cursor-pointer transition hover:border-sky-400 hover:bg-sky-50/30 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-sky-600 file:text-white hover:file:bg-sky-700">
                    </div>
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-sky-600 to-cyan-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:from-sky-700 hover:to-cyan-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 transition cursor-pointer">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 16.875h3.375m0 0h3.375m-3.375 0V13.5m0 3.375v3.375M6 10.5h2.25a2.25 2.25 0 002.25-2.25V6a2.25 2.25 0 00-2.25-2.25H6A2.25 2.25 0 003.75 6v2.25A2.25 2.25 0 006 10.5zm0 9.75h2.25A2.25 2.25 0 0010.5 18v-2.25a2.25 2.25 0 00-2.25-2.25H6a2.25 2.25 0 00-2.25 2.25V18A2.25 2.25 0 006 20.25zm9.75-9.75H18a2.25 2.25 0 002.25-2.25V6A2.25 2.25 0 0018 3.75h-2.25A2.25 2.25 0 0013.5 6v2.25a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                        Gabungkan PDF
                    </button>
                </form>
            </div>
        </div>

        <!-- Card 2B: Split PDF -->
        <div class="bg-white/95 backdrop-blur rounded-2xl p-6 sm:p-7 shadow-md shadow-slate-200/70 border border-slate-200/80 border-t-4 border-t-violet-600 transition hover:shadow-lg">
            <div class="flex items-center gap-3 pb-4 mb-5 border-b border-slate-100">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-violet-100 text-violet-700 font-bold text-xs">
                    2B
                </span>
                <h3 class="text-lg font-bold text-slate-900">2B. Split PDF (Pisah Halaman)</h3>
            </div>

            <form action="{{ route('dokumen.split') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label for="file_split" class="block text-sm font-semibold text-slate-700 mb-2">
                        Pilih 1 file PDF (maks 2 MB):
                    </label>
                    <input type="file" name="file_split" id="file_split" accept="application/pdf,.pdf" required
                        class="block w-full text-sm text-slate-600 bg-slate-50/80 border-2 border-dashed border-violet-200 rounded-xl p-3.5 cursor-pointer transition hover:border-violet-400 hover:bg-violet-50/30 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-violet-600 file:text-white hover:file:bg-violet-700">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="start_page" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Dari Halaman:
                        </label>
                        <input type="number" name="start_page" id="start_page" min="1" value="1" required
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 focus:border-violet-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition">
                    </div>
                    <div>
                        <label for="end_page" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Sampai Halaman:
                        </label>
                        <input type="number" name="end_page" id="end_page" min="1" value="1" required
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 focus:border-violet-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition">
                    </div>
                </div>

                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-purple-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:from-violet-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2 transition cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.848 8.25l1.536.887M7.848 8.25a3 3 0 11-5.196-3 3 3 0 015.196 3zm1.536.887a2.165 2.165 0 011.083 1.839c.005.351.054.695.14 1.024M9.384 9.137l2.077 1.199M7.848 15.75l1.536-.887m-1.536.887a3 3 0 11-5.196 3 3 3 0 015.196-3zm1.536-.887a2.165 2.165 0 001.083-1.838c.005-.352.054-.695.14-1.025m-1.223 2.863l2.077-1.199m0-3.328a4.323 4.323 0 012.068-1.379l5.325-1.628a4.5 4.5 0 012.48-.044l.803.215-7.794 4.5m-2.882-1.664A4.331 4.331 0 0010.607 12m3.736 0l7.794 4.5-.802.215a4.5 4.5 0 01-2.48-.043l-5.326-1.629a4.324 4.324 0 01-2.068-1.379M14.343 12l-2.882 1.664" />
                    </svg>
                    Pisahkan PDF
                </button>
            </form>
        </div>
    </div>

    <!-- Card 3: Daftar Dokumen PDF -->
    <div class="bg-white/95 backdrop-blur rounded-2xl p-6 sm:p-8 shadow-md shadow-slate-200/70 border border-slate-200/80 border-t-4 border-t-amber-500 transition hover:shadow-lg">
        <div class="flex items-center gap-3 pb-4 mb-5 border-b border-slate-100">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-100 text-amber-700 font-bold text-sm">
                3
            </span>
            <h3 class="text-lg font-bold text-slate-900">3. Daftar Dokumen PDF</h3>
        </div>

        <div class="overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-4">No.</th>
                        <th class="py-3.5 px-4">Nama Dokumen</th>
                        <th class="py-3.5 px-4">Ukuran (KB)</th>
                        <th class="py-3.5 px-4">Waktu Upload</th>
                        <th class="py-3.5 px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($dokumens as $dokumen)
                        <tr class="hover:bg-amber-50/40 transition">
                            <td class="py-3.5 px-4 font-medium text-slate-500">{{ $loop->iteration }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-800">{{ $dokumen->nama_asli }}</td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">
                                    {{ number_format($dokumen->ukuran / 1024, 2) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $dokumen->created_at->format('d M Y, H:i') }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap space-x-1.5">
                                <a href="{{ route('dokumen.show', $dokumen) }}" target="_blank"
                                    class="inline-flex items-center gap-1 rounded-lg bg-sky-100 px-3 py-1.5 text-xs font-semibold text-sky-700 hover:bg-sky-200 transition">
                                    Lihat
                                </a>
                                <a href="{{ route('dokumen.download', $dokumen) }}"
                                    class="inline-flex items-center gap-1 rounded-lg bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-200 transition">
                                    Download
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 px-4 text-center text-slate-400 font-medium">
                                Belum ada dokumen PDF.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Card 4: Pengelolaan File Excel -->
    <div class="bg-white/95 backdrop-blur rounded-2xl p-6 sm:p-8 shadow-md shadow-slate-200/70 border border-slate-200/80 border-t-4 border-t-emerald-600 transition hover:shadow-lg">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 mb-6 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 font-bold text-sm">
                    4
                </span>
                <h3 class="text-lg font-bold text-slate-900">4. Pengelolaan File Excel (.xlsx, .xls, .csv)</h3>
            </div>
            <a href="{{ route('excel.export') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:from-emerald-700 hover:to-teal-700 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                Export & Download Excel (.xlsx)
            </a>
        </div>

        <form action="{{ route('excel.import') }}" method="POST" enctype="multipart/form-data" class="mb-8 space-y-5">
            @csrf
            <div>
                <label for="file_excel" class="block text-sm font-semibold text-slate-700 mb-2">
                    Import Data Pegawai (.xlsx, .xls, atau .csv):
                </label>
                <input type="file" name="file_excel" id="file_excel" accept=".xlsx,.xls,.csv" required
                    class="block w-full text-sm text-slate-600 bg-slate-50/80 border-2 border-dashed border-emerald-200 rounded-xl p-3.5 cursor-pointer transition hover:border-emerald-400 hover:bg-emerald-50/30 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-emerald-600 file:text-white hover:file:bg-emerald-700">
            </div>
            <button type="submit"
                class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition cursor-pointer">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                </svg>
                Import ke Database
            </button>
        </form>

        <div class="overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-4">No.</th>
                        <th class="py-3.5 px-4">Nama</th>
                        <th class="py-3.5 px-4">Jabatan</th>
                        <th class="py-3.5 px-4">Departemen</th>
                        <th class="py-3.5 px-4">Gaji</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($pegawais as $pegawai)
                        <tr class="hover:bg-emerald-50/40 transition">
                            <td class="py-3.5 px-4 font-medium text-slate-500">{{ $loop->iteration }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-800">{{ $pegawai->nama }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $pegawai->jabatan }}</td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200">
                                    {{ $pegawai->departemen }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-emerald-700">Rp {{ number_format($pegawai->gaji, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 px-4 text-center text-slate-400 font-medium">
                                Belum ada data pegawai yang diimpor.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>