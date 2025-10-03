<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login/index.html');
    exit;
}
require_once __DIR__ . '/../login/db.php';

function esc($s){ return htmlspecialchars(trim($s), ENT_QUOTES, 'UTF-8'); }

$required = ['marca','modelo','cor','proprietario','placa','ano'];
foreach($required as $r){
  if(!isset($_POST[$r]) || $_POST[$r]===''){
    http_response_code(400);
    echo 'Campo obrigatório ausente: '.esc($r);
    exit;
  }
}

$allowed_brands = ['Chevrolet','Ford','Fiat','Volkswagen','Toyota'];

$marca = isset($_POST['marca']) ? esc($_POST['marca']) : '';
$modelo = isset($_POST['modelo']) ? esc($_POST['modelo']) : '';
$cor = isset($_POST['cor']) ? esc($_POST['cor']) : ''; 
$corColor = isset($_POST['corColor']) ? esc($_POST['corColor']) : '';
if($cor === '' && $corColor !== '') $cor = $corColor;
$proprietario = isset($_POST['proprietario']) ? esc($_POST['proprietario']) : '';
$placa = isset($_POST['placa']) ? strtoupper(esc($_POST['placa'])) : '';
$ano_fabricacao = isset($_POST['ano']) ? intval($_POST['ano']) : 0;

if(!in_array($marca, $allowed_brands, true)){
  http_response_code(400);
  echo 'Marca inválida.';
  exit;
}
if(mb_strlen($modelo) < 1 || mb_strlen($modelo) > 80){
  http_response_code(400);
  echo 'Modelo inválido.';
  exit;
}
if(!preg_match('/^(#([0-9a-f]{6}|[0-9a-f]{3})|[A-Za-zÀ-ÿ0-9 \-]+)$/u', $cor)){
  http_response_code(400);
  echo 'Cor inválida.';
  exit;
}
if(mb_strlen($proprietario) < 2 || mb_strlen($proprietario) > 100){
  http_response_code(400);
  echo 'Nome do proprietário inválido.';
  exit;
}
if(!preg_match('/^[A-Z]{3}-\d[A-Z]\d{2}$/', $placa)){
  http_response_code(400);
  echo 'Placa inválida. Formato esperado: AAA-0A00';
  exit;
}
if($ano_fabricacao < 1980 || $ano_fabricacao > 2025){
  http_response_code(400);
  echo 'Ano fora do intervalo permitido.';
  exit;
}


$placa_limpa = str_replace('-', '', $placa);


$stmt_check = $mysqli->prepare('SELECT id FROM veiculos WHERE placa = ?');
$stmt_check->bind_param('s', $placa_limpa);
$stmt_check->execute();
$stmt_check->store_result();

if ($stmt_check->num_rows > 0) {
    $stmt_check->close();
    http_response_code(400);
    echo 'Erro: Esta placa já está cadastrada no sistema!';
    exit;
}
$stmt_check->close();

$stmt = $mysqli->prepare('INSERT INTO veiculos (marca, modelo, cor, proprietario, placa, ano_fabricacao) VALUES (?, ?, ?, ?, ?, ?)');
$stmt->bind_param('sssssi', $marca, $modelo, $cor, $proprietario, $placa_limpa, $ano_fabricacao);

if ($stmt->execute()) {
    $stmt->close();
    ?>
    <!doctype html>
    <html lang="pt-BR">
    <head><meta charset="utf-8"><title>Cadastro - OK</title>
    <link rel="stylesheet" href="styles2.css">
    </head>
    <body>
      <main class="container">
        <h1>Veículo cadastrado com sucesso!</h1>
        <ul>
          <li><strong>Marca:</strong> <?php echo $marca ?></li>
          <li><strong>Modelo:</strong> <?php echo $modelo ?></li>
          <li><strong>Cor:</strong> <?php echo $cor ?></li>
          <li><strong>Proprietário:</strong> <?php echo $proprietario ?></li>
          <li><strong>Placa:</strong> <?php echo $placa ?></li>
          <li><strong>Ano:</strong> <?php echo $ano_fabricacao ?></li>
        </ul>
        <div class="actions">
          <a href="index2.html" class="btn">Cadastrar outro veículo</a>
          <a href="../lista/vehicles_list.php" class="btn secondary">Ver todos os veículos</a>
        </div>
      </main>
    </body>
    </html>
    <?php
} else {
    http_response_code(500);
    echo 'Erro ao salvar no banco de dados.';
}
?>