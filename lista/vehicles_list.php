<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.html');  // ← Volta para pasta principal
    exit;
}
require_once __DIR__ . '/../db.php';  // ← Volta para pasta principal

// Buscar da nossa tabela VEHICULOS
$q = $mysqli->query('SELECT id, marca, modelo, ano_fabricacao, cor, proprietario, placa, data_cadastro FROM veiculos ORDER BY data_cadastro DESC');
$vehicles = $q->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Veículos cadastrados</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/styles.css" />  <!-- ← Ajuste o CSS -->
</head>
<body>
    <div class="wrap">
        <div class="header">
            <h1>Veículos Cadastrados</h1>
            <div class="nav">
                <a class="link" href="../cadastro/vehicle_form.php">Novo cadastro</a>  <!-- ← Ajustado -->
                <a class="link" href="../logout.php">Sair (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>  <!-- ← Ajustado -->
            </div>
        </div>

        <?php if (isset($_GET['ok'])): ?>
            <p style="color:#0a0; margin-bottom:12px;">Veículo salvo com sucesso.</p>
        <?php endif; ?>

        <section class="card">
            <div style="overflow-x:auto;">
                <table class="table">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Ano</th>
                        <th>Cor</th>
                        <th>Proprietário</th>  <!-- ← Campo correto -->
                        <th>Placa</th>
                        <th>Cadastrado em</th>  <!-- ← Campo correto -->
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($vehicles as $v): ?>
                        <tr>
                            <td><?php echo (int)$v['id']; ?></td>
                            <td><?php echo htmlspecialchars($v['marca']); ?></td>
                            <td><?php echo htmlspecialchars($v['modelo']); ?></td>
                            <td><?php echo (int)$v['ano_fabricacao']; ?></td>
                            <td><?php echo htmlspecialchars($v['cor']); ?></td>
                            <td><?php echo htmlspecialchars($v['proprietario']); ?></td>  <!-- ← Campo correto -->
                            <td><?php echo htmlspecialchars($v['placa']); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($v['data_cadastro'])); ?></td>  <!-- ← Campo correto -->
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($vehicles)): ?>
                        <tr><td colspan="8">Nenhum veículo cadastrado.</td></tr>  <!-- ← Colspan ajustado -->
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</body>
</html>

