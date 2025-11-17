<?php

namespace App\Exports;

use App\Models\Company;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class PaidCompaniesExport implements 
    FromCollection, 
    WithHeadings, 
    WithMapping, 
    WithStyles, 
    WithColumnWidths,
    WithTitle
{
    protected $year;

    public function __construct($year)
    {
        $this->year = $year;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Company::select([
            'auto_number',
            'name',
            'license_number',
            'registration_number', 
            'email',
            'website',
            'contact_phone',
            'physical_address',
            'category',
            'membership_start_date',
            'tourism_start_date',
            'paid_up_year',
            'created_at'
        ])
        ->where('paid_up_year', $this->year)
        ->orderBy('name')
        ->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Company ID',
            'Company Name', 
            'License Number',
            'Registration Number',
            'Email Address',
            'Website',
            'Contact Phone',
            'Physical Address',
            'Category',
            'Membership Start Date',
            'Tourism Start Date',
            'Paid Up Year',
            'Member Since'
        ];
    }

    /**
     * @param mixed $company
     * @return array
     */
    public function map($company): array
    {
        return [
            $company->auto_number ?? $company->id,
            $company->name,
            $company->license_number,
            $company->registration_number,
            $company->email,
            $company->website,
            $company->contact_phone,
            $company->physical_address,
            $company->category ? $company->category->value : 'N/A',
            $company->membership_start_date ? \Carbon\Carbon::parse($company->membership_start_date)->format('Y-m-d') : '',
            $company->tourism_start_date ? \Carbon\Carbon::parse($company->tourism_start_date)->format('Y-m-d') : '',
            $company->paid_up_year,
            $company->created_at ? \Carbon\Carbon::parse($company->created_at)->format('Y-m-d') : ''
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        // Get the highest row and column
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();

        // Style the header row
        $sheet->getStyle('A1:' . $highestColumn . '1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2E86AB'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Style data rows with alternating colors
        for ($row = 2; $row <= $highestRow; $row++) {
            $fillColor = ($row % 2 == 0) ? 'F8F9FA' : 'FFFFFF';
            
            $sheet->getStyle('A' . $row . ':' . $highestColumn . $row)->applyFromArray([
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $fillColor],
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'E0E0E0'],
                    ],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_TOP,
                    'wrapText' => true,
                ],
            ]);
        }

        // Add a title row above headers
        $sheet->insertNewRowBefore(1);
        $sheet->setCellValue('A1', "Paid Up Companies for {$this->year} - Generated on " . date('Y-m-d H:i:s'));
        $sheet->mergeCells('A1:' . $highestColumn . '1');
        
        $sheet->getStyle('A1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 14,
                'color' => ['rgb' => '2E86AB'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E8F4FD'],
            ],
        ]);

        // Set row height for title
        $sheet->getRowDimension(1)->setRowHeight(25);
        
        // Set row height for headers
        $sheet->getRowDimension(2)->setRowHeight(20);

        // Auto-fit row heights for data
        for ($row = 3; $row <= $highestRow + 1; $row++) {
            $sheet->getRowDimension($row)->setRowHeight(-1);
        }

        return [];
    }

    /**
     * @return array
     */
    public function columnWidths(): array
    {
        return [
            'A' => 12,  // Company ID
            'B' => 30,  // Company Name
            'C' => 18,  // License Number
            'D' => 20,  // Registration Number
            'E' => 25,  // Email
            'F' => 25,  // Website
            'G' => 18,  // Phone
            'H' => 35,  // Address
            'I' => 15,  // Category
            'J' => 18,  // Membership Start
            'K' => 18,  // Tourism Start
            'L' => 12,  // Paid Year
            'M' => 15,  // Member Since
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return "Paid Companies {$this->year}";
    }
}