<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        /* RESET MARGIN DAN PADDING */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', 'Helvetica', Arial, sans-serif;
            font-size: 9px; /* UKURAN FONT LEBIH KECIL */
            line-height: 1.1;
            color: #333;
            width: 100%;
            height: 100%;
        }
        
        /* UKURAN KERTAS A4 LANDSCAPE: 297mm x 210mm */
        .page {
            width: 100%;
            max-width: 297mm; /* LEBAR A4 LANDSCAPE */
            min-height: 210mm; /* TINGGI A4 LANDSCAPE */
            margin: 0 auto;
            padding: 5mm; /* MARGIN SANGAT KECIL */
            position: relative;
        }
        
        .header {
            text-align: center;
            margin-bottom: 8px;
            padding-bottom: 5px;
            border-bottom: 1.5px solid #2c3e50;
        }
        
        .header h1 {
            font-size: 14px;
            margin: 0 0 3px 0;
            color: #2c3e50;
            font-weight: bold;
        }
        
        .header p {
            font-size: 8px;
            margin: 2px 0;
            color: #666;
        }
        
        .info-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 6px;
            margin: 8px 0;
            border-radius: 3px;
            font-size: 8px;
        }
        
        /* TABEL - YANG PALING PENTING! */
        .table-container {
            width: 100%;
            margin: 8px 0;
            overflow: hidden;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px; /* FONT SANGAT KECIL */
            table-layout: fixed; /* FIXED LAYOUT */
        }
        
        table th,
        table td {
            padding: 4px 3px; /* PADDING SANGAT KECIL */
            border: 0.5px solid #ccc;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        
        th {
            background-color: #2c3e50;
            color: white;
            font-weight: bold;
            text-align: center;
        }
        
        td {
            text-align: center;
            vertical-align: middle;
        }
        
        /* KOLOM YANG SANGAT SEMPIT */
        col.month { width: 7% !important; }
        col.actual { width: 12% !important; }
        col.predicted { width: 12% !important; }
        col.change { width: 10% !important; }
        col.status { width: 8% !important; }
        col.description { width: 51% !important; }
        
        /* WARNA STATUS */
        .status-tinggi { color: #e74c3c; background-color: #ffeaea; }
        .status-normal { color: #27ae60; background-color: #eaffea; }
        .status-rendah { color: #3498db; background-color: #eaf5ff; }
        .status-stabil { color: #f39c12; background-color: #fff5ea; }
        
        /* STATISTIK SUMMARY */
        .summary {
            margin-top: 10px;
            padding: 6px;
            background: #f1f8ff;
            border: 1px solid #c8e1ff;
            border-radius: 3px;
            font-size: 8px;
        }
        
        .summary h3 {
            font-size: 9px;
            margin-bottom: 4px;
            color: #2c3e50;
        }
        
        .footer {
            position: absolute;
            bottom: 5mm;
            left: 5mm;
            right: 5mm;
            font-size: 7px;
            color: #666;
            text-align: center;
            border-top: 0.5px solid #ddd;
            padding-top: 4px;
        }
        
        /* FORCE PAGE BREAK */
        .page-break {
            page-break-before: always;
        }
        
        /* CHART CONTAINER */
        .chart-container {
            width: 100%;
            height: 120px;
            margin: 10px 0;
            text-align: center;
            border: 1px solid #dee2e6;
            padding: 5px;
        }
        
        .chart-title {
            font-size: 9px;
            font-weight: bold;
            margin-bottom: 3px;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <h1>SKYCAST - LAPORAN CURAH HUJAN BANDAR LAMPUNG</h1>
            <p>Data Aktual {{ $lastYear }} vs Prediksi {{ $nextYear }}</p>
            <p>Dibuat pada: {{ $generatedDate }}</p>
        </div>
        
        <div class="info-box">
            <strong>Catatan:</strong> Data berdasarkan pengamatan stasiun meteorologi BMKG Bandar Lampung.
            Prediksi menggunakan algoritma KNN dengan akurasi 85.5%.
        </div>
        
        <div class="table-container">
            <!-- FIXED COLUMN WIDTHS -->
            <colgroup>
                <col class="month">
                <col class="actual">
                <col class="predicted">
                <col class="change">
                <col class="status">
                <col class="description">
            </colgroup>
            
            <table>
                <thead>
                    <tr>
                        <th>BULAN</th>
                        <th>AKTUAL {{ $lastYear }}<br>(mm)</th>
                        <th>PREDIKSI {{ $nextYear }}<br>(mm)</th>
                        <th>PERUBAHAN</th>
                        <th>STATUS</th>
                        <th>KETERANGAN & REKOMENDASI</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalActual = 0;
                        $totalPredicted = 0;
                    @endphp
                    
                    @foreach($reportData as $row)
                    @php
                        $totalActual += $row['actual'];
                        $totalPredicted += $row['predicted'];
                    @endphp
                    <tr>
                        <td><strong>{{ $row['month'] }}</strong></td>
                        <td>{{ number_format($row['actual'], 1) }}</td>
                        <td>{{ number_format($row['predicted'], 1) }}</td>
                        <td>
                            @if($row['change_percent'] > 0)
                            +{{ $row['change_percent'] }}%
                            @else
                            {{ $row['change_percent'] }}%
                            @endif
                        </td>
                        <td class="status-{{ strtolower($row['status']) }}">
                            {{ $row['status'] }}
                        </td>
                        <td style="text-align: left; padding-left: 5px; font-size: 7.5px;">
                            @if($row['actual'] > 200)
                            ⚠️ <strong>WASPADA BANJIR:</strong> Curah hujan sangat tinggi. 
                            Lakukan monitoring debit air dan siapkan pompa.
                            @elseif($row['actual'] > 100)
                            👁️ <strong>MONITORING:</strong> Curah hujan tinggi. 
                            Periksa saluran drainase dan sistem peringatan dini.
                            @elseif($row['actual'] > 50)
                            ✅ <strong>NORMAL:</strong> Curah hujan dalam batas normal. 
                            Kondisi aman, tetap waspada perubahan cuaca.
                            @else
                            💧 <strong>KEKERINGAN:</strong> Curah hujan rendah. 
                            Pertimbangkan penyimpanan air untuk kebutuhan harian.
                            @endif
                        </td>
                    </tr>
                    @endforeach
                    
                    <!-- TOTAL ROW -->
                    <tr style="background-color: #f0f0f0; font-weight: bold;">
                        <td><strong>TOTAL</strong></td>
                        <td>{{ number_format($totalActual, 1) }}</td>
                        <td>{{ number_format($totalPredicted, 1) }}</td>
                        <td>
                            @php
                                $totalChange = $totalActual > 0 ? (($totalPredicted - $totalActual) / $totalActual) * 100 : 0;
                            @endphp
                            {{ number_format($totalChange, 1) }}%
                        </td>
                        <td>
                            @if($totalChange > 10)
                            TINGGI
                            @elseif($totalChange > 0)
                            NORMAL
                            @else
                            RENDAH
                            @endif
                        </td>
                        <td style="text-align: left; padding-left: 5px;">
                            <strong>Rata-rata bulanan:</strong> 
                            Aktual: {{ number_format($totalActual/12, 1) }}mm, 
                            Prediksi: {{ number_format($totalPredicted/12, 1) }}mm
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="chart-container">
            <div class="chart-title">GRAFIK CURAH HUJAN BULANAN (mm)</div>
            <div style="margin-top: 10px; color: #666; font-size: 8px;">
                📊 Data Visualisasi: <br>
                <span style="color: #3498db;">■ Biru: Aktual {{ $lastYear }}</span> | 
                <span style="color: #2ecc71;">■ Hijau: Prediksi {{ $nextYear }}</span>
            </div>
            <div style="margin-top: 15px; font-style: italic; font-size: 8px;">
                *Grafik ditampilkan dalam aplikasi SkyCast. Export grafik lengkap tersedia dalam format PNG.
            </div>
        </div>
        
        <div class="summary">
            <h3>📈 STATISTIK TAHUNAN:</h3>
            <div style="display: flex; justify-content: space-between; font-size: 8px;">
                <div>
                    <strong>Curah Hujan Tertinggi:</strong><br>
                    {{ $reportData[array_search(max(array_column($reportData, 'actual')), array_column($reportData, 'actual'))]['month'] }}: 
                    {{ max(array_column($reportData, 'actual')) }}mm
                </div>
                <div>
                    <strong>Curah Hujan Terendah:</strong><br>
                    {{ $reportData[array_search(min(array_column($reportData, 'actual')), array_column($reportData, 'actual'))]['month'] }}: 
                    {{ min(array_column($reportData, 'actual')) }}mm
                </div>
                <div>
                    <strong>Rata-rata Tahunan:</strong><br>
                    {{ number_format($totalActual/12, 1) }}mm
                </div>
                <div>
                    <strong>Perkiraan Kenaikan:</strong><br>
                    {{ number_format($totalChange, 1) }}%
                </div>
            </div>
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} Sistem SkyCast - Prediksi Curah Hujan daerah Bandar Lampung</p>
            <p>Dokumen ini digenerate secara otomatis. Untuk informasi lebih lanjut: info@skycast-bdl.bmkg.go.id</p>
            <p>Halaman 1 dari 1</p>
        </div>
    </div>
</body>
</html>