<?php
require('../Assets/fpdf/fpdf.php');
require('../Config/db.php');

class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial','B',15);
        $this->Cell(0,10,'Reporte de Proyectos - TecnoSoluciones',0,1,'C');
        $this->Ln(5);
        
        $this->SetFillColor(230,230,230);
        $this->SetFont('Arial','B',10);
        $this->Cell(10,10,'ID',1,0,'C',true);
        $this->Cell(50,10,'Cliente',1,0,'C',true);
        $this->Cell(60,10,'Proyecto',1,0,'C',true);
        $this->Cell(30,10,'Fecha',1,0,'C',true);
        $this->Cell(40,10,'Estado',1,1,'C',true);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,utf8_decode('Página ').$this->PageNo(),0,0,'C');
    }
}

$database = new Database();
$conn = $database->getConnection();

$query = "SELECT p.*, c.razon_social FROM proyectos p JOIN clientes c ON p.cliente_id = c.id";
$stmt = $conn->prepare($query);
$stmt->execute();

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial','',9);

while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $pdf->Cell(10,10,$row['id'],1);
    $pdf->Cell(50,10,utf8_decode(substr($row['razon_social'],0,25)),1);
    $pdf->Cell(60,10,utf8_decode(substr($row['nombre_proyecto'],0,35)),1);
    $pdf->Cell(30,10,$row['fecha_inicio'],1);
    $pdf->Cell(40,10,utf8_decode($row['estado']),1);
    $pdf->Ln();
}

$pdf->Output();
?>