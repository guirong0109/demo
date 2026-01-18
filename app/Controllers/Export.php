<?php

namespace App\Controllers;

use TCPDF;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Export extends BaseController
{
    protected $db, $builder;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        // Link to the 'employees' table as seen in your phpMyAdmin
        $this->builder = $this->db->table('employees'); 
    }

    public function export_pdf()
    {
        $data = [
            'pdf_peoples' => $this->builder->get()->getResultArray()
        ];

        $html = view('export/pdf', $data);

        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_RIGHT);
        $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
        $pdf->AddPage();
        $pdf->writeHTML($html);
        
        $this->response->setContentType('application/pdf');
        $pdf->Output('Employees_Report.pdf', 'I');
    }

    public function export_excel()
    {
        $employees = $this->builder->get()->getResultArray();
        $spreadsheet = new Spreadsheet();
        
        // Updated Column Headers to match your actual database fields
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'No')
            ->setCellValue('B1', 'Name')
            ->setCellValue('C1', 'Department')
            ->setCellValue('D1', 'Position')
            ->setCellValue('E1', 'Age');

        $column = 2;
        $no = 1;
        
        foreach ($employees as $data) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $column, $no++)
                ->setCellValue('B' . $column, $data['name'])
                ->setCellValue('C' . $column, $data['department']) // Field from your screenshot
                ->setCellValue('D' . $column, $data['position'])   // Field from your screenshot
                ->setCellValue('E' . $column, $data['age']);        // Field from your screenshot
            $column++;
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'Employee_Data_Export';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $fileName . '.xlsx');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }
}