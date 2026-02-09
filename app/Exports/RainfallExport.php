<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class RainfallExport implements FromArray, WithHeadings, WithTitle, WithStyles, WithColumnWidths, ShouldAutoSize, WithEvents, WithMapping
{
    protected $data;
    protected $userArea;
    protected $userLat;
    protected $userLng;
    
    public function __construct(array $data, string $userArea, float $userLat, float $userLng)
    {
        $this->data = $data;
        $this->userArea = $userArea;
        $this->userLat = $userLat;
        $this->userLng = $userLng;
    }
    
    public function array(): array
    {
        return $this->data;
    }
    
    public function headings(): array
    {
        // Header dengan informasi tambahan
        return [
            ['SKYCAST - LAPORAN CURAH HUJAN BANDAR LAMPUNG'],
            ['Lokasi Pengguna: ' . $this->userArea],
            ['Koordinat: ' . number_format($this->userLat, 6) . ', ' . number_format($this->userLng, 6)],
            ['Dibuat pada: ' . date('d F Y H:i:s')],
            [''], // Baris kosong
            ['Bulan', 'Data Aktual (mm)', 'Prediksi (mm)', 'Perubahan (%)', 'Status', 'Kategori Risiko', 'Hari Hujan']
        ];
    }
    
    public function map($row): array
    {
        // Format setiap row data
        return [
            $row['Bulan'] ?? '',
            $row['Data_Aktual_' . (date('Y')-1) . '_mm'] ?? 0,
            $row['Prediksi_' . date('Y') . '_mm'] ?? 0,
            $row['Perubahan_Persen'] ?? '0%',
            $row['Status'] ?? '',
            $row['Kategori_Risiko'] ?? '',
            $row['Hujan_Hari'] ?? 0
        ];
    }
    
    public function title(): string
    {
        return 'Laporan Curah Hujan ' . $this->userArea;
    }
    
    public function styles(Worksheet $sheet)
    {
        // Style untuk seluruh worksheet
        $sheet->getStyle('A1:G7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1:G1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2:G2')->getFont()->setSize(11);
        $sheet->getStyle('A3:G3')->getFont()->setSize(11);
        $sheet->getStyle('A4:G4')->getFont()->setSize(11);
        $sheet->getStyle('A6:G6')->getFont()->setBold(true)->setSize(12);
        
        // Merge cell untuk judul
        $sheet->mergeCells('A1:G1');
        $sheet->mergeCells('A2:G2');
        $sheet->mergeCells('A3:G3');
        $sheet->mergeCells('A4:G4');
        
        // Background color untuk header
        $sheet->getStyle('A6:G6')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF2C3E50');
        $sheet->getStyle('A6:G6')->getFont()->getColor()->setARGB('FFFFFFFF');
        
        // Border untuk semua cell
        $sheet->getStyle('A6:G' . (count($this->data) + 6))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        
        // Auto size semua kolom
        foreach(range('A','G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        return [];
    }
    
    public function columnWidths(): array
    {
        // Width default untuk kolom
        return [
            'A' => 15, // Bulan
            'B' => 18, // Data Aktual
            'C' => 18, // Prediksi
            'D' => 15, // Perubahan
            'E' => 12, // Status
            'F' => 18, // Kategori Risiko
            'G' => 12, // Hari Hujan
        ];
    }
    
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Tambahkan border untuk seluruh data
                $lastRow = count($this->data) + 6;
                
                // Style untuk total row jika ada
                if (!empty($this->data)) {
                    $totalRow = $lastRow + 1;
                    
                    // Hitung total
                    $actualTotal = array_sum(array_column($this->data, 'Data_Aktual_' . (date('Y')-1) . '_mm'));
                    $predictedTotal = array_sum(array_column($this->data, 'Prediksi_' . date('Y') . '_mm'));
                    
                    // Tambahkan row total
                    $event->sheet->setCellValue('A' . $totalRow, 'TOTAL');
                    $event->sheet->setCellValue('B' . $totalRow, round($actualTotal, 1));
                    $event->sheet->setCellValue('C' . $totalRow, round($predictedTotal, 1));
                    
                    // Hitung persentase perubahan total
                    $changePercent = $actualTotal > 0 ? (($predictedTotal - $actualTotal) / $actualTotal) * 100 : 0;
                    $event->sheet->setCellValue('D' . $totalRow, round($changePercent, 1) . '%');
                    
                    // Style untuk total row
                    $event->sheet->getStyle('A' . $totalRow . ':G' . $totalRow)->getFont()->setBold(true);
                    $event->sheet->getStyle('A' . $totalRow . ':G' . $totalRow)->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('FFF0F0F0');
                    
                    // Tambahkan catatan
                    $noteRow = $totalRow + 2;
                    $event->sheet->setCellValue('A' . $noteRow, 'Catatan:');
                    $event->sheet->mergeCells('A' . $noteRow . ':G' . $noteRow);
                    $event->sheet->getStyle('A' . $noteRow)->getFont()->setItalic(true);
                    
                    $event->sheet->setCellValue('A' . ($noteRow + 1), '1. Data berdasarkan pengamatan stasiun meteorologi BMKG Bandar Lampung');
                    $event->sheet->mergeCells('A' . ($noteRow + 1) . ':G' . ($noteRow + 1));
                    
                    $event->sheet->setCellValue('A' . ($noteRow + 2), '2. Prediksi menggunakan algoritma KNN dengan akurasi 85.5%');
                    $event->sheet->mergeCells('A' . ($noteRow + 2) . ':G' . ($noteRow + 2));
                }
                
                // Set alignment untuk semua cell data
                $event->sheet->getStyle('A6:G' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle('A6:G' . $lastRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                
                // Format angka untuk kolom B dan C (data numerik)
                $event->sheet->getStyle('B7:C' . $lastRow)->getNumberFormat()->setFormatCode('#,##0.0');
                
                // Wrap text untuk header yang panjang
                $event->sheet->getStyle('A6:G6')->getAlignment()->setWrapText(true);
            },
        ];
    }
}