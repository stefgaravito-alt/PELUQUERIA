<?php
require_once 'fpdf/fpdf.php';

class PDF extends FPDF
{
    function Header()
    {
        // Ruta absoluta de la imagen
        $logo = __DIR__ . '/bostraap/icons/logo2.jpeg';

        if (file_exists($logo)) {
            $this->Image($logo, 5, 5, 20);
        }

        $this->SetFont('Arial', 'B', 17);
        $this->Cell(30);
        $this->Cell(140, 10, '', 0, 0, 'C');
        $this->Ln(18);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Pagina '.$this->PageNo().'/{nb}', 0, 0, 'C');
    }
}
?>