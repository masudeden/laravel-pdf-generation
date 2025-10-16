<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class ExcelExport implements ShouldAutoSize, FromView, WithEvents
{
    private $viewFile;
    private $data;
    private $ma;

    // Constructor to initialize parameters
    public function __construct($viewFile, $data, $ma = 0)
    {
        $this->viewFile = $viewFile;
        $this->data = $data;
        $this->ma = $ma;
    }

    /**
     * Register events for customizing the Excel sheet.
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Customize font, alignment, or column width here
                $event->sheet->getDelegate()->getStyle('A1:Z500')->getFont()
                    ->setName('Arial')
                    ->setSize(10);

                $event->sheet->getDelegate()->getStyle('A1:Z500')->getAlignment()
                    ->setVertical('center')
                    ->setHorizontal('center');

                // Additional logic for specific `ma` cases
                if ($this->ma === 1) {
                    $event->sheet->getDelegate()->getColumnDimension('E')->setWidth(15);
                }
            },
        ];
    }

    /**
     * Generate the view for the Excel file.
     */
    public function view(): View
    {
        return view($this->viewFile, $this->data);
    }
}