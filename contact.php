<?php
require __DIR__ . '/config.php';
require __DIR__ . '/csrf.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  exit('Método no permitido');
}

// Honeypot (campo invisible "website")
if (!empty($_POST['website'])) {
  http_response_code(400);
  exit('Solicitud inválida');
}

// CSRF
if (!csrf_check($_POST['csrf'] ?? '')) {
  http_response_code(403);
  exit('Token inválido');
}

// Sanitizar
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$msg = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $msg === '') {
  http_response_code(422);
  exit('Faltan datos obligatorios');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  http_response_code(422);
  exit('Email inválido');
}

// Armar correo
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$ua = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
$body = "Nuevo mensaje desde la web OneExpress\n\n".
        "Nombre: $name\n".
        "Email: $email\n".
        "Teléfono: $phone\n".
        "Mensaje:\n$msg\n\n".
        "IP: $ip\nUA: $ua\nFecha: ".date('c');

$headers = [];
$headers[] = 'MIME-Version: 1.0';
$headers[] = 'Content-type: text/plain; charset=UTF-8';
$headers[] = 'From: OneExpress <'.ONEEXPRESS_FROM.'>';
$headers[] = 'Reply-To: '.$email;

$ok = @mail(ONEEXPRESS_TO, ONEEXPRESS_SUBJECT, $body, implode("\r\n", $headers));

// Log siempre (útil para depurar)
if (ONEEXPRESS_LOG) {
  file_put_contents(ONEEXPRESS_LOG, "[".date('c')."] ".($ok?'OK':'FAIL')." | $email | $name | ".str_replace(["\r","\n"],[' ',' '],$msg).PHP_EOL, FILE_APPEND);
}

// Redirigir a gracias
header('Location: thanks.html?status='.($ok?'ok':'fail'));
exit;
