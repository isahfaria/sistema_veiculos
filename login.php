<?php
session_start();
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    header('Location: index.html');
    exit;
}

// Usando a conexão MySQLi do db.php
$stmt = $mysqli->prepare('SELECT id, username, password, nome FROM usuarios WHERE username = ? LIMIT 1');
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['user_nome'] = $user['nome'];
    $_SESSION['logado'] = true;
    header('Location: vehicle_form.php');
    exit;
}

http_response_code(401);
echo "<!DOCTYPE html><html lang='pt-BR'><meta charset='utf-8'><body style='font-family: system-ui;'>
<p>Usuário ou senha inválidos.</p>
<p><a href='index.html'>Voltar</a></p>
</body></html>";