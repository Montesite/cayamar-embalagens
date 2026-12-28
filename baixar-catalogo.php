<?php
// Pré-cadastro para download do catálogo: envia o lead por e-mail
// para o comercial e devolve o link do PDF. Não grava nada em disco.

header('Content-Type: application/json; charset=utf-8');

require __DIR__ . '/phpmailer/Exception.php';
require __DIR__ . '/phpmailer/PHPMailer.php';
require __DIR__ . '/phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

const CATALOGO = 'assets/catalogo/catalogo-cayamar.pdf';

function responder($sucesso, $mensagem, $extra = []) {
    echo json_encode(array_merge(['sucesso' => $sucesso, 'mensagem' => $mensagem], $extra));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    responder(false, 'Método não permitido.');
}

// Honeypot: campo invisível que só bots preenchem.
if (!empty($_POST['website'])) {
    responder(true, 'Cadastro recebido.');
}

$nome     = trim($_POST['nome'] ?? '');
$empresa  = trim($_POST['empresa'] ?? '');
$email    = trim($_POST['email'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');

if ($nome === '' || $empresa === '' || $email === '' || $telefone === '') {
    http_response_code(422);
    responder(false, 'Preencha todos os campos.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    responder(false, 'E-mail inválido.');
}
if (strlen(preg_replace('/\D/', '', $telefone)) < 10) {
    http_response_code(422);
    responder(false, 'Telefone inválido. Informe DDD + número.');
}
foreach ([$nome, $empresa, $telefone] as $campo) {
    if (mb_strlen($campo) > 200) {
        http_response_code(422);
        responder(false, 'Dados muito longos.');
    }
}

if (!is_file(__DIR__ . '/' . CATALOGO)) {
    http_response_code(503);
    responder(false, 'O catálogo está sendo atualizado. Fale com a gente pelo WhatsApp que enviamos para você.');
}

$config = require __DIR__ . '/config.php';
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = $config['smtp_host'];
    $mail->SMTPAuth   = true;
    $mail->Username   = $config['smtp_user'];
    $mail->Password   = $config['smtp_pass'];
    $mail->SMTPSecure = $config['smtp_secure'];
    $mail->Port       = $config['smtp_port'];
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom($config['from_email'], $config['from_name']);
    $mail->addAddress($config['to_email'], $config['to_name']);
    $mail->addReplyTo($email, $nome);

    $mail->Subject = 'Download do catálogo - ' . $empresa;
    $mail->Body =
        "Novo pré-cadastro para download do catálogo:\n\n" .
        "Nome: {$nome}\n" .
        "Empresa: {$empresa}\n" .
        "E-mail: {$email}\n" .
        "Telefone: {$telefone}\n\n" .
        "Data: " . date('d/m/Y H:i') . "\n";

    $mail->send();
} catch (PHPMailerException $e) {
    // Falha no e-mail não impede o visitante de baixar o catálogo.
}

responder(true, 'Cadastro recebido! Seu download vai começar.', ['url' => CATALOGO]);
