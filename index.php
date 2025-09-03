<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plano de Negócio - Messe Hotel da Huíla</title>
    <!-- Link para Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Inserir Dados do Plano de Negócio</h1>
        <form method="POST" action="plano_negocio.php">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="fundo">Fundo de Maneio (Kz):</label>
                        <input type="number" class="form-control" name="fundo" required>
                    </div>
                    <div class="form-group">
                        <label for="recepcion">Recepção (Kz):</label>
                        <input type="number" class="form-control" name="recepcion" required>
                    </div>
                    <div class="form-group">
                        <label for="restaurante">Restaurante (Kz):</label>
                        <input type="number" class="form-control" name="restaurante" required>
                    </div>
                    <div class="form-group">
                        <label for="bar">Bar (Kz):</label>
                        <input type="number" class="form-control" name="bar" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="piscina">Piscina (Kz):</label>
                        <input type="number" class="form-control" name="piscina" required>
                    </div>
                    <div class="form-group">
                        <label for="lavandaria">Lavandaria (Kz):</label>
                        <input type="number" class="form-control" name="lavandaria" required>
                    </div>
                    <div class="form-group">
                        <label for="governanca">Governança (Kz):</label>
                        <input type="number" class="form-control" name="governanca" required>
                    </div>
                    <div class="form-group">
                        <label for="estoque">Estoque (Kz):</label>
                        <input type="number" class="form-control" name="estoque" required>
                    </div>
                    <div class="form-group">
                        <label for="pastelaria">Pastelaria (Kz):</label>
                        <input type="number" class="form-control" name="pastelaria" required>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Gerar PDF</button>
        </form>
    </div>

    <!-- Link para Bootstrap JS e dependências (opcional) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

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
    $pdf->Cell(0, 10, 'Plano de Negocio - Messe Hotel da Huíla', 0, 1, 'C');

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

    $pdf->Output('D', 'plano_negocio.pdf');
    exit;
}
?>