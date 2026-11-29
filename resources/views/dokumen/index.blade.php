<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengelolaan Dokumen PDF & Excel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Google Sans', sans-serif;
            background: #eef2f6;
            color: #1e293b;
            margin: 0;
            padding: 40px 20px;
        }
        .container {
            max-width: 1000px;
            margin: auto;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h2 {
            margin: 0 0 8px 0;
            color: #0f172a;
            font-size: 28px;
        }
        .header p {
            margin: 0;
            color: #64748b;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        @media (max-width: 768px) {
            .grid-2 { grid-template-columns: 1fr; }
        }
        .card {
            background: #ffffff;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            margin-bottom: 24px;
        }
        .card h3 {
            margin-top: 0;
            margin-bottom: 16px;
            color: #16587B;
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 10px;
            font-size: 18px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            font-weight: 600;
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-size: 14px;
        }
        input[type="file"], input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #f8fafc;
            font-family: 'Google Sans', sans-serif;
        }
        input[type="file"] {
            border: 2px dashed #cbd5e1;
            cursor: pointer;
        }
        button, .btn-export {
            display: inline-block;
            background: #1C2B48;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-family: 'Google Sans', sans-serif;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.2s;
        }
        button:hover { background: #344b79; }
        .btn-secondary {
            background: #16587B;
        }
        .btn-secondary:hover {
            background: #1f76a3;
        }
        .btn-export {
            background: #15803d;
            padding: 10px 18px;
        }
        .btn-export:hover {
            background: #166534;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            font-size: 14px;
        }
        th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
        }
        tr:hover {
            background-color: #f8fafc;
        }
        .btn-action {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            margin-right: 6px;
        }
        .btn-view {
            background: #e0f2fe;
            color: #0369a1;
        }
        .btn-view:hover {
            background: #bae6fd;
        }
        .btn-download {
            background: #dcfce7;
            color: #15803d;
        }
        .btn-download:hover {
            background: #bbf7d0;
        }
        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #22c55e;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #ef4444;
        }
        .alert-error p { margin: 4px 0; }
        .flex-between {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Aplikasi Pengelolaan Dokumen PDF & Excel</h2>
        <p>Upload, tampilkan, download, merge/split dokumen PDF, serta import & export data Excel/CSV.</p>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="card">
        <h3>1. Upload Dokumen PDF (Maksimal 2 MB)</h3>
        <form action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="file_pdf">Pilih file PDF (maksimal 2 MB):</label>
                <input type="file" name="file_pdf" id="file_pdf" accept="application/pdf,.pdf" required>
            </div>
            <button type="submit">Upload PDF</button>
        </form>
    </div>

    <div class="grid-2">
        <div class="card">
            <h3>2A. Merge PDF (Gabung File)</h3>
            <form action="{{ route('dokumen.merge') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="files">Pilih minimal 2 file PDF (maks 2 MB/file):</label>
                    <input type="file" name="files[]" id="files" accept="application/pdf,.pdf" multiple required>
                </div>
                <button type="submit" class="btn-secondary">Gabungkan PDF</button>
            </form>
        </div>

        <div class="card">
            <h3>2B. Split PDF (Pisah Halaman)</h3>
            <form action="{{ route('dokumen.split') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="file_split">Pilih 1 file PDF (maks 2 MB):</label>
                    <input type="file" name="file_split" id="file_split" accept="application/pdf,.pdf" required>
                </div>
                <div class="grid-2" style="gap: 10px; margin-bottom: 16px;">
                    <div>
                        <label for="start_page">Dari Halaman:</label>
                        <input type="number" name="start_page" id="start_page" min="1" value="1" required>
                    </div>
                    <div>
                        <label for="end_page">Sampai Halaman:</label>
                        <input type="number" name="end_page" id="end_page" min="1" value="1" required>
                    </div>
                </div>
                <button type="submit" class="btn-secondary">Pisahkan PDF</button>
            </form>
        </div>
    </div>

    <div class="card">
        <h3>3. Daftar Dokumen PDF</h3>
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Dokumen</th>
                    <th>Ukuran (KB)</th>
                    <th>Waktu Upload</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dokumens as $dokumen)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $dokumen->nama_asli }}</td>
                        <td>{{ number_format($dokumen->ukuran / 1024, 2) }}</td>
                        <td>{{ $dokumen->created_at->format('d M Y, H:i') }}</td>
                        <td>
                            <a href="{{ route('dokumen.show', $dokumen) }}" target="_blank" class="btn-action btn-view">Lihat</a>
                            <a href="{{ route('dokumen.download', $dokumen) }}" class="btn-action btn-download">Download</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #64748b;">Belum ada dokumen PDF.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="flex-between">
            <h3 style="margin: 0; border: none; padding: 0;">4. Pengelolaan File Excel (.xlsx, .xls, .csv)</h3>
            <a href="{{ route('excel.export') }}" class="btn-export">Export & Download Excel (.xlsx)</a>
        </div>
        <hr style="border: 0; border-top: 2px solid #f1f5f9; margin-bottom: 16px;">

        <form action="{{ route('excel.import') }}" method="POST" enctype="multipart/form-data" style="margin-bottom: 24px;">
            @csrf
            <div class="form-group">
                <label for="file_excel">Import Data Pegawai (.xlsx, .xls, atau .csv):</label>
                <input type="file" name="file_excel" id="file_excel" accept=".xlsx,.xls,.csv" required>
            </div>
            <button type="submit">Import ke Database</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Departemen</th>
                    <th>Gaji</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pegawais as $pegawai)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pegawai->nama }}</td>
                        <td>{{ $pegawai->jabatan }}</td>
                        <td>{{ $pegawai->departemen }}</td>
                        <td>Rp {{ number_format($pegawai->gaji, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #64748b;">Belum ada data pegawai yang diimpor.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>