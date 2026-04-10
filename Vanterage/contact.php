<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

/*
|--------------------------------------------------------------------------
| SMTP configuration
|--------------------------------------------------------------------------
| Configurazione attiva per invio lead e conferma utente.
*/
const SMTP_HOST = 'smtp.ionos.it';
const SMTP_PORT = 587;
const SMTP_SECURE = 'tls';
const SMTP_USER = 'sitiwebtorino@vanterage.it';
const SMTP_PASS = 'VanterageHorses321via';
const SMTP_FROM_NAME = 'Vanterage';
const ADMIN_EMAIL = 'sitiwebtorino@vanterage.it';
const SITE_NAME = 'Vanterage';
const TIMEZONE = 'Europe/Rome';
const GOOGLE_SHEETS_WEBHOOK_URL = 'https://script.google.com/macros/s/AKfycbxCXjXM8eYwSROJ9OrywoMM_aDV7gg3StmvWRdet6Gd_vMO-XZNJh6iNvyijVXKt3W4/exec';

function respondJson(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function limitText(string $value, int $maxLength): string
{
    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $maxLength);
    }

    return substr($value, 0, $maxLength);
}

function textLength(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value);
    }

    return strlen($value);
}

function sanitizeSingleLine(string $value, int $maxLength = 255): string
{
    $value = trim($value);
    $value = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $value) ?? '';
    $value = preg_replace('/\s+/u', ' ', $value) ?? '';

    return limitText($value, $maxLength);
}

function sanitizeMultiLine(string $value, int $maxLength = 5000): string
{
    $value = trim($value);
    $value = str_replace(["\r\n", "\r"], "\n", $value);
    $value = preg_replace('/\x00/u', '', $value) ?? '';
    $value = preg_replace("/\n{3,}/", "\n\n", $value) ?? '';

    return limitText($value, $maxLength);
}

function encodeHeader(string $value): string
{
    if (function_exists('mb_encode_mimeheader')) {
        return mb_encode_mimeheader($value, 'UTF-8', 'B', "\r\n");
    }

    return '=?UTF-8?B?' . base64_encode($value) . '?=';
}

function formatAddress(string $email, ?string $name = null): string
{
    $email = sanitizeSingleLine($email, 190);

    if ($name === null || $name === '') {
        return '<' . $email . '>';
    }

    return '"' . addcslashes(sanitizeSingleLine($name, 120), '"\\') . '" <' . $email . '>';
}

function smtpRead($socket): string
{
    $response = '';

    while (($line = fgets($socket, 515)) !== false) {
        $response .= $line;

        if (isset($line[3]) && $line[3] === ' ') {
            break;
        }
    }

    if ($response === '') {
        throw new RuntimeException('Nessuna risposta dal server SMTP.');
    }

    return $response;
}

function smtpWrite($socket, string $command, array $expectedCodes): string
{
    if (fwrite($socket, $command . "\r\n") === false) {
        throw new RuntimeException('Impossibile scrivere sul socket SMTP.');
    }

    $response = smtpRead($socket);
    $code = (int) substr($response, 0, 3);

    if (!in_array($code, $expectedCodes, true)) {
        throw new RuntimeException(trim($response));
    }

    return $response;
}

function buildMessage(string $toEmail, ?string $toName, string $subject, string $plainBody, ?string $htmlBody = null, ?string $replyToEmail = null, ?string $replyToName = null): string
{
    $headers = [
        'Date: ' . date(DATE_RFC2822),
        'From: ' . formatAddress(SMTP_USER, SMTP_FROM_NAME),
        'To: ' . formatAddress($toEmail, $toName),
        'Subject: ' . encodeHeader($subject),
        'Message-ID: <' . bin2hex(random_bytes(16)) . '@vanterage.it>',
        'MIME-Version: 1.0',
    ];

    if ($replyToEmail !== null && $replyToEmail !== '') {
        $headers[] = 'Reply-To: ' . formatAddress($replyToEmail, $replyToName);
    }

    if ($htmlBody !== null) {
        $boundary = 'vtg_' . bin2hex(random_bytes(16));
        $headers[] = 'Content-Type: multipart/alternative; boundary="' . $boundary . '"';

        $rawBody = '--' . $boundary . "\n"
            . "Content-Type: text/plain; charset=UTF-8\n"
            . "Content-Transfer-Encoding: 8bit\n\n"
            . $plainBody . "\n\n"
            . '--' . $boundary . "\n"
            . "Content-Type: text/html; charset=UTF-8\n"
            . "Content-Transfer-Encoding: 8bit\n\n"
            . $htmlBody . "\n\n"
            . '--' . $boundary . '--';
    } else {
        $headers[] = 'Content-Type: text/plain; charset=UTF-8';
        $headers[] = 'Content-Transfer-Encoding: 8bit';
        $rawBody = $plainBody;
    }

    $normalizedBody = str_replace(["\r\n", "\r"], "\n", $rawBody);
    $normalizedBody = preg_replace("/(?m)^\./", '..', $normalizedBody) ?? $normalizedBody;
    $normalizedBody = preg_replace("/(?<!\r)\n/", "\r\n", $normalizedBody) ?? $normalizedBody;

    return implode("\r\n", $headers) . "\r\n\r\n" . $normalizedBody;
}

function sendSmtpMail(string $toEmail, ?string $toName, string $subject, string $body, ?string $htmlBody = null, ?string $replyToEmail = null, ?string $replyToName = null): array
{
    $socket = null;

    try {
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
                'allow_self_signed' => false,
            ],
        ]);

        $socket = stream_socket_client(
            'tcp://' . SMTP_HOST . ':' . SMTP_PORT,
            $errno,
            $errstr,
            20,
            STREAM_CLIENT_CONNECT,
            $context
        );

        if (!is_resource($socket)) {
            throw new RuntimeException('Connessione SMTP fallita: ' . $errstr);
        }

        stream_set_timeout($socket, 20);

        $greeting = smtpRead($socket);
        if ((int) substr($greeting, 0, 3) !== 220) {
            throw new RuntimeException(trim($greeting));
        }

        smtpWrite($socket, 'EHLO vanterage.it', [250]);

        if (strtolower(SMTP_SECURE) === 'tls') {
            smtpWrite($socket, 'STARTTLS', [220]);

            $cryptoEnabled = stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            if ($cryptoEnabled !== true) {
                throw new RuntimeException('Impossibile abilitare STARTTLS.');
            }

            smtpWrite($socket, 'EHLO vanterage.it', [250]);
        }

        smtpWrite($socket, 'AUTH LOGIN', [334]);
        smtpWrite($socket, base64_encode(SMTP_USER), [334]);
        smtpWrite($socket, base64_encode(SMTP_PASS), [235]);
        smtpWrite($socket, 'MAIL FROM:<' . SMTP_USER . '>', [250]);
        smtpWrite($socket, 'RCPT TO:<' . $toEmail . '>', [250, 251]);
        smtpWrite($socket, 'DATA', [354]);

        $message = buildMessage($toEmail, $toName, $subject, $body, $htmlBody, $replyToEmail, $replyToName);
        if (fwrite($socket, $message . "\r\n.\r\n") === false) {
            throw new RuntimeException('Impossibile inviare il contenuto email al server SMTP.');
        }

        $dataResponse = smtpRead($socket);
        if ((int) substr($dataResponse, 0, 3) !== 250) {
            throw new RuntimeException(trim($dataResponse));
        }

        smtpWrite($socket, 'QUIT', [221]);
        fclose($socket);

        return ['ok' => true];
    } catch (Throwable $exception) {
        if (is_resource($socket)) {
            @fwrite($socket, "QUIT\r\n");
            @fclose($socket);
        }

        return [
            'ok' => false,
            'error' => $exception->getMessage(),
        ];
    }
}

function sendLeadToGoogleSheets(array $payload): array
{
    $jsonPayload = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($jsonPayload === false) {
        return [
            'ok' => false,
            'error' => 'Impossibile serializzare il payload per Google Sheets.',
        ];
    }

    if (function_exists('curl_init')) {
        $ch = curl_init(GOOGLE_SHEETS_WEBHOOK_URL);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json',
            ],
            CURLOPT_POSTFIELDS => $jsonPayload,
            CURLOPT_TIMEOUT => 8,
            CURLOPT_CONNECTTIMEOUT => 5,
        ]);

        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $statusCode = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);

        if ($response === false) {
            return [
                'ok' => false,
                'error' => $curlError !== '' ? $curlError : 'Richiesta Google Sheets fallita.',
            ];
        }

        return [
            'ok' => $statusCode >= 200 && $statusCode < 300,
            'error' => $statusCode >= 200 && $statusCode < 300 ? '' : 'Google Sheets ha restituito HTTP ' . $statusCode . '.',
        ];
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => implode("\r\n", [
                'Content-Type: application/json',
                'Accept: application/json',
            ]),
            'content' => $jsonPayload,
            'timeout' => 8,
            'ignore_errors' => true,
        ],
    ]);

    $response = @file_get_contents(GOOGLE_SHEETS_WEBHOOK_URL, false, $context);
    $statusLine = $http_response_header[0] ?? '';
    preg_match('/\s(\d{3})\s/', $statusLine, $matches);
    $statusCode = isset($matches[1]) ? (int) $matches[1] : 0;

    return [
        'ok' => $response !== false && $statusCode >= 200 && $statusCode < 300,
        'error' => $response !== false && $statusCode >= 200 && $statusCode < 300
            ? ''
            : 'Google Sheets non ha risposto correttamente.',
    ];
}

function buildUserEmailHtml(string $nome, string $email, string $azienda, string $telefono): string
{
    $year         = (int) date('Y');
    $safeNome     = htmlspecialchars($nome,     ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $safeEmail    = htmlspecialchars($email,    ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $safeAzienda  = htmlspecialchars($azienda,  ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $safeTelefono = htmlspecialchars($telefono, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    // Build recap rows
    $recapData = [['Nome', $safeNome], ['Email', $safeEmail]];
    if ($azienda !== '') {
        $recapData[] = ['Azienda', $safeAzienda];
    }
    if ($telefono !== '') {
        $recapData[] = ['Telefono', $safeTelefono];
    }

    $recapRows = '';
    $lastIdx   = count($recapData) - 1;
    foreach ($recapData as $idx => [$label, $value]) {
        $border     = $idx < $lastIdx ? 'border-bottom:1px solid #e2e8f0;' : '';
        $recapRows .= '<tr><td style="padding:14px 20px;' . $border . '">'
            . '<p style="margin:0 0 3px;font-family:Arial,sans-serif;font-size:11px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;">' . $label . '</p>'
            . '<p style="margin:0;font-family:Arial,sans-serif;font-size:15px;color:#1e293b;">' . $value . '</p>'
            . '</td></tr>';
    }

    return <<<HTML
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="it">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Abbiamo ricevuto la tua richiesta &mdash; Vanterage</title>
<!--[if mso]><style type="text/css">body,table,td,p,a,span{font-family:Arial,sans-serif!important;}</style><![endif]-->
</head>
<body style="margin:0;padding:0;background-color:#0d0d0d;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#0d0d0d;">
<tr>
<td align="center" style="padding:40px 16px;">

  <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="max-width:600px;width:100%;">

    <!-- HEADER -->
    <tr>
      <td style="background:linear-gradient(135deg,#0f1b36 0%,#1e3a8a 55%,#2563eb 100%);padding:44px 48px 40px;text-align:center;border-radius:16px 16px 0 0;mso-border-radius:16px 16px 0 0;">
        <p style="margin:0;font-family:Arial,sans-serif;font-size:24px;font-weight:700;color:#ffffff;letter-spacing:0.02em;line-height:1.2;">Vanterage</p>
        <p style="margin:8px 0 0;font-family:Arial,sans-serif;font-size:13px;color:#ffffff;letter-spacing:0.01em;">Realizzazione siti web professionali</p>
      </td>
    </tr>

    <!-- BODY -->
    <tr>
      <td style="background:#ffffff;padding:48px 48px 40px;">

        <!-- Badge -->
        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
          <tr>
            <td style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:100px;padding:5px 16px;font-family:Arial,sans-serif;font-size:11px;font-weight:700;color:#2563eb;letter-spacing:0.08em;text-transform:uppercase;">
              &#10003;&nbsp;&nbsp;Richiesta ricevuta
            </td>
          </tr>
        </table>

        <!-- Headline -->
        <p style="margin:20px 0 16px;font-family:Arial,sans-serif;font-size:28px;font-weight:700;color:#0f172a;line-height:1.3;">
          Abbiamo ricevuto<br>la tua richiesta.
        </p>

        <!-- Intro text -->
        <p style="margin:0 0 32px;font-family:Arial,sans-serif;font-size:16px;color:#475569;line-height:1.75;">
          Ciao <strong style="color:#1e293b;">{$safeNome}</strong>, grazie per averci contattato.<br>
          Il tuo messaggio &egrave; stato ricevuto correttamente. Un nostro specialista lo prenderà in carico a breve e ti contatter&agrave; entro <strong style="color:#1e293b;">24 ore lavorative</strong>.
        </p>

        <!-- Divider -->
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
          <tr><td style="height:1px;background:#e2e8f0;line-height:1px;font-size:0;">&nbsp;</td></tr>
        </table>

        <!-- Recap label -->
        <p style="margin:28px 0 14px;font-family:Arial,sans-serif;font-size:11px;font-weight:700;color:#94a3b8;letter-spacing:0.1em;text-transform:uppercase;">
          Riepilogo richiesta
        </p>

        <!-- Recap table -->
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
          {$recapRows}
        </table>

        <!-- What next -->
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:28px;">
          <tr>
            <td style="background:#eff6ff;border-left:3px solid #2563eb;border-radius:0 10px 10px 0;padding:20px 24px;">
              <p style="margin:0 0 6px;font-family:Arial,sans-serif;font-size:11px;font-weight:700;color:#2563eb;letter-spacing:0.08em;text-transform:uppercase;">Cosa succede ora</p>
              <p style="margin:0;font-family:Arial,sans-serif;font-size:14px;color:#334155;line-height:1.7;">
                Analizzeremo la tua richiesta e ti contatteremo entro 24 ore lavorative &mdash; via email o telefono &mdash; per fissare una consulenza gratuita e senza impegno.
              </p>
            </td>
          </tr>
        </table>

      </td>
    </tr>

    <!-- FOOTER -->
    <tr>
      <td style="background:#0f172a;padding:28px 48px;text-align:center;border-radius:0 0 16px 16px;mso-border-radius:0 0 16px 16px;">
        <p style="margin:0 0 6px;font-family:Arial,sans-serif;font-size:14px;font-weight:700;color:#ffffff;letter-spacing:0.02em;">Vanterage</p>
        <p style="margin:0 0 16px;font-family:Arial,sans-serif;font-size:12px;color:#64748b;line-height:1.6;">
          P.IVA 13234890013 &nbsp;&middot;&nbsp; Realizzazione siti web professionali
        </p>
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
          <tr><td style="height:1px;background:#1e293b;line-height:1px;font-size:0;">&nbsp;</td></tr>
        </table>
        <p style="margin:16px 0 0;font-family:Arial,sans-serif;font-size:11px;color:#475569;line-height:1.6;">
          Hai ricevuto questa email perch&eacute; hai compilato il modulo di contatto su vanterage.it.<br>
          &copy; {$year} Vanterage. Tutti i diritti riservati.
        </p>
      </td>
    </tr>

  </table>

</td>
</tr>
</table>

</body>
</html>
HTML;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respondJson(405, ['ok' => false, 'message' => 'Metodo non consentito.']);
}

$honeypot = sanitizeSingleLine((string) ($_POST['website'] ?? ''), 255);
if ($honeypot !== '') {
    respondJson(200, ['ok' => true, 'message' => 'Richiesta ricevuta.']);
}

$nome = sanitizeSingleLine((string) ($_POST['nome'] ?? ''), 120);
$email = sanitizeSingleLine((string) ($_POST['email'] ?? ''), 190);
$azienda = sanitizeSingleLine((string) ($_POST['azienda'] ?? ''), 160);
$telefono = sanitizeSingleLine((string) ($_POST['telefono'] ?? ''), 60);
$messaggio = sanitizeMultiLine((string) ($_POST['messaggio'] ?? ''), 5000);
$sourcePage = sanitizeSingleLine((string) ($_POST['source_page'] ?? ($_SERVER['HTTP_REFERER'] ?? '')), 500);

$errors = [];

if ($nome === '' || textLength($nome) < 2) {
    $errors[] = 'Inserisci un nome valido.';
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Inserisci un indirizzo email valido.';
}

if ($telefono !== '' && !preg_match('/^[0-9+()\/\.\-\s]{6,60}$/', $telefono)) {
    $errors[] = 'Inserisci un numero di telefono valido oppure lascia il campo vuoto.';
}

if ($messaggio === '' || textLength($messaggio) < 10) {
    $errors[] = 'Inserisci un messaggio di almeno 10 caratteri.';
}

if ($errors !== []) {
    respondJson(422, ['ok' => false, 'message' => implode(' ', $errors)]);
}

$dateTime = new DateTimeImmutable('now', new DateTimeZone(TIMEZONE));
$submittedAt = $dateTime->format('d/m/Y H:i:s');

$adminBody = implode("\n", [
    'Nuova richiesta dalla landing Vanterage',
    '',
    'Nome: ' . $nome,
    'Telefono: ' . ($telefono !== '' ? $telefono : 'Non indicato'),
    'Email: ' . $email,
    'Azienda: ' . ($azienda !== '' ? $azienda : 'Non indicata'),
    'Data e ora invio: ' . $submittedAt,
    'Pagina di provenienza: ' . ($sourcePage !== '' ? $sourcePage : 'Non disponibile'),
    '',
    'Messaggio:',
    $messaggio,
]);

$adminResult = sendSmtpMail(
    ADMIN_EMAIL,
    SITE_NAME,
    'Nuova richiesta dalla landing Vanterage',
    $adminBody,
    null,
    $email,
    $nome
);

if (!$adminResult['ok']) {
    respondJson(500, ['ok' => false, 'message' => 'Invio non riuscito. Riprova tra qualche minuto.']);
}

$userLines = [
    'Ciao ' . $nome . ',',
    '',
    'abbiamo ricevuto la tua richiesta dal sito Vanterage.',
    'Un nostro specialista la prenderà in carico a breve e ti contatterà entro 24 ore lavorative.',
    '',
    'Riepilogo richiesta:',
    '  Nome:   ' . $nome,
    '  Email:  ' . $email,
];
if ($azienda  !== '') {
    $userLines[] = '  Azienda:  ' . $azienda;
}
if ($telefono !== '') {
    $userLines[] = '  Telefono: ' . $telefono;
}
$userLines = array_merge($userLines, [
    '',
    'Cosa succede ora:',
    'Analizzeremo la tua richiesta e ti contatteremo via email o telefono per fissare',
    'una consulenza gratuita e senza impegno.',
    '',
    'A presto,',
    'Il team di Vanterage',
    '',
    '---',
    'Vanterage — Realizzazione siti web professionali',
    'P.IVA 13234890013 | vanterage.it',
]);
$userBody = implode("\n", $userLines);

$userResult = sendSmtpMail(
    $email,
    $nome,
    'Abbiamo ricevuto la tua richiesta — Vanterage',
    $userBody,
    buildUserEmailHtml($nome, $email, $azienda, $telefono)
);

$googleSheetsResult = sendLeadToGoogleSheets([
    'nome' => $nome,
    'email' => $email,
    'azienda' => $azienda,
    'telefono' => $telefono,
    'messaggio' => $messaggio,
]);

respondJson(200, [
    'ok' => true,
    'message' => 'Richiesta inviata con successo. Ti ricontatteremo entro 24 ore lavorative.',
    'user_confirmation_sent' => $userResult['ok'],
    'google_sheets_saved' => $googleSheetsResult['ok'],
]);
