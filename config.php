<?php
// AJUSTA ESTOS VALORES
define('ONEEXPRESS_TO', 'contacto@oneexpress.co'); // destino
define('ONEEXPRESS_FROM', 'no-reply@oneexpress.co'); // remitente (dominio propio recomendado)
define('ONEEXPRESS_SUBJECT', 'Nuevo mensaje desde la web OneExpress');

// LOG opcional (útil en hosting compartido)
define('ONEEXPRESS_LOG', __DIR__ . '/contact.log');

// Si tienes problemas con mail(), considera SMTP con PHPMailer (no incluido aquí).
