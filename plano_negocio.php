<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validação e captura dos dados do formulário
    $fundo = isset($_POST['fundo']) ? (float)$_POST['fundo'] : 0;
    $recep = isset($_POST['recepcion']) ? (float)$_POST['recepcion'] : 0;
    $rest = isset($_POST['restaurante']) ? (float)$_POST['restaurante'] : 0;
    $bar = isset($_POST['bar']) ? (float)$_POST['bar'] : 0;
    $piscina = isset($_POST['piscina']) ? (float)$_POST['piscina'] : 0;
    $lavandaria = isset($_POST['lavandaria']) ? (float)$_POST['lavandaria'] : 0;
    $governanca = isset($_POST['governanca']) ? (float)$_POST['governanca'] : 0;
    $estoque = isset($_POST['estoque']) ? (float)$_POST['estoque'] : 0;
    $pastelaria = isset($_POST['pastelaria']) ? (float)$_POST['pastelaria'] : 0;

    $receita_total = $recep + $rest + $bar + $piscina + $lavandaria + $governanca + $estoque + $pastelaria;
    $lucro_mensal = $receita_total - 1300000; // Estimativa das despesas

    require('fpdf.php'); // Certifique-se de que o FPDF está na mesma pasta ou ajuste o caminho

    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, 'Plano de Negócio - Messe Hotel da Huíla', 0, 1, 'C');

    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, "Fundo de Maneio: {$fundo} Kz", 0, 1);
    $pdf->Cell(0, 10, "Recepção: {$recep} Kz", 0, 1);
    $pdf->Cell(0, 10, "Restaurante: {$rest} Kz", 0, 1);
    $pdf->Cell(0, 10, "Bar: {$bar} Kz", 0, 1);
    $pdf->Cell(0, 10, "Piscina: {$piscina} Kz", 0, 1);
    $pdf->Cell(0, 10, "Lavandaria: {$lavandaria} Kz", 0, 1);
    $pdf->Cell(0, 10, "Governança: {$governanca} Kz", 0, 1);
    $pdf->Cell(0, 10, "Estoque: {$estoque} Kz", 0, 1);
    $pdf->Cell(0, 10, "Pastelaria: {$pastelaria} Kz", 0, 1);
    $pdf->Cell(0, 10, "Receita Total Mensal: {$receita_total} Kz", 0, 1);
    $pdf->Cell(0, 10, "Lucro Mensal: {$lucro_mensal} Kz", 0, 1);

    $pdf->Output('D', 'plano_negocio.pdf'); // Gera o PDF e inicia o download
    exit;
}
?>