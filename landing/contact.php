<?php
declare(strict_types=1);

function clean(string $value): string {
    return trim(str_replace(["\r", "\n"], ' ', $value));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$nombre = clean($_POST['nombre'] ?? '');
$empresa = clean($_POST['empresa'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$telefono = clean($_POST['telefono'] ?? '');
$interes = clean($_POST['interes'] ?? '');
$unidades = clean($_POST['unidades'] ?? '');
$ubicacion = clean($_POST['ubicacion'] ?? '');
$mensaje = trim($_POST['mensaje'] ?? '');
$privacidad = $_POST['privacidad'] ?? '';
$intereses_validos = [
    'compra-particular' => 'Compra particular - Pack de 3',
    'compra-profesional' => 'Compra profesional',
    'alquiler-campana' => 'Alquiler para campañas'
];

if ($nombre === '' || $email === false || $mensaje === '' || $privacidad !== 'si' || !isset($intereses_validos[$interes])) {
    header('Location: index.html?envio=error#contacto');
    exit;
}

$to = 'info@diverluz.com';
$subject = 'Solicitud web - ' . $intereses_validos[$interes];
$body = "Modalidad: {$intereses_validos[$interes]}\nNombre: {$nombre}\nEmpresa: {$empresa}\nEmail: {$email}\nTeléfono: {$telefono}\nUnidades aproximadas: {$unidades}\nUbicación: {$ubicacion}\n\nMensaje:\n{$mensaje}";
$headers = [
    'From: Web DiverLuz <info@diverluz.com>',
    'Reply-To: ' . $email,
    'Content-Type: text/plain; charset=UTF-8'
];

$sent = mail($to, $subject, $body, implode("\r\n", $headers));
header('Location: index.html?envio=' . ($sent ? 'ok' : 'error') . '#contacto');
exit;
