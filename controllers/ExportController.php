<?php
// controllers/ExportController.php

require_once 'models/ExportModel.php';
require_once 'libs/tcpdf.php';  // TCPDF könyvtár betöltése

class ExportController
{
    private $model;

    public function __construct()
    {
        $this->model = new ExportModel();
    }
    public function showExportPage()
    {
        // Az export oldal megjelenítése
        $contentPage = 'views/export.php';
        require_once 'views/layout.php';
    }
    public function exportPDF()
    {
        // Felhasználói adatok lekérése
        $users = $this->model->getUserData();

        // TCPDF objektum létrehozása
        $pdf = new TCPDF();
        $pdf->AddPage();

        // Fejléc beállítása
        $pdf->SetFont('helvetica', 'B', 16);
        $pdf->Cell(0, 10, 'Felhasználoi adatok', 0, 1, 'C');

        // Táblázat fejléc
        $pdf->SetFont('helvetica', '', 12);
        $pdf->Ln(10);
        $pdf->Cell(30, 10, 'ID', 1);
        $pdf->Cell(50, 10, 'Username', 1);
        $pdf->Cell(50, 10, 'Email', 1);
        $pdf->Cell(40, 10, 'Created At', 1);
        $pdf->Cell(20, 10, 'Admin', 1);
        $pdf->Ln();

        // Felhasználói adatok kiírása a táblázatba
        foreach ($users as $user) {
            $pdf->Cell(30, 10, $user['id'], 1);
            $pdf->Cell(50, 10, $user['username'], 1);
            $pdf->Cell(50, 10, $user['email'], 1);
            $pdf->Cell(40, 10, $user['created_at'], 1);
            $pdf->Cell(20, 10, $user['isadmin'] ? 'Yes' : 'No', 1);
            $pdf->Ln();
        }

        // PDF exportálása
        $pdf->Output('export_users.pdf', 'D');
    }
}
