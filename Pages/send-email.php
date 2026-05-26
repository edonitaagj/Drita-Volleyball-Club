<?php
/**
 * send-email.php
 * Trajton dërgimin e emailit nga forma e kontaktit në Fan Dashboard.
 *
 * Kërkon: composer require phpmailer/phpmailer
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

session_start();
require_once '../includes/config.php';

// Ngarko PHPMailer - Composer
$autoload_path    = __DIR__ . '/../vendor/autoload.php';
$phpmailer_manual = __DIR__ . '/../includes/PHPMailer/PHPMailer.php';

if (file_exists($autoload_path)) {
    require_once $autoload_path;
} elseif (file_exists($phpmailer_manual)) {
    require_once $phpmailer_manual;
    require_once __DIR__ . '/../includes/PHPMailer/SMTP.php';
    require_once __DIR__ . '/../includes/PHPMailer/Exception.php';
}

// ── Ngarko konfigurimet nga DB ──────────────────────────────────────────────
$settings = [];
$gs = mysqli_query($conn, "SELECT setting_key, setting_value FROM settings");
if ($gs) {
    while ($g = mysqli_fetch_assoc($gs)) {
        $settings[$g['setting_key']] = $g['setting_value'];
    }
}

// ── Konstante SMTP ──────────────────────────────────────────────────────────
define('SMTP_HOST',     $settings['smtp_host']     ?? 'smtp.gmail.com');
define('SMTP_USER',     $settings['smtp_user']     ?? 'edonitagjyrevci29@gmail.com');   // <-- ndrysho
define('SMTP_PASS',     $settings['smtp_pass']     ?? 'euldeiwjvenrhqdv');     // <-- ndrysho
define('SMTP_PORT',     (int)($settings['smtp_port'] ?? 587));
define('CONTACT_EMAIL', $settings['contact_email'] ?? 'erezaajdinaj3@gmail.com');   // <-- emaili marrës
define('SITE_NAME',     $settings['site_name']     ?? 'KV Drita Fan Zone');

// ── Header JSON ─────────────────────────────────────────────────────────────
header('Content-Type: application/json; charset=UTF-8');

// ── Vetëm POST ──────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'msg' => 'Kërkesë e pavlefshme.']);
    exit;
}

// ── Merr dhe pastro inputin ─────────────────────────────────────────────────
$emri    = htmlspecialchars(strip_tags(trim($_POST['emri']    ?? '')));
$email   = filter_var(trim($_POST['email']   ?? ''), FILTER_VALIDATE_EMAIL);
$tema    = htmlspecialchars(strip_tags(trim($_POST['tema']    ?? '')));
$mesazhi = htmlspecialchars(strip_tags(trim($_POST['mesazhi'] ?? '')));

// ── Validim server-side ─────────────────────────────────────────────────────
$errors = [];
if (empty($emri))           $errors[] = 'Emri është i detyrueshëm.';
if (!$email)                $errors[] = 'Adresa e emailit nuk është e vlefshme.';
if (empty($tema))           $errors[] = 'Tema është e detyrueshme.';
if (strlen($mesazhi) < 10) $errors[] = 'Mesazhi duhet të ketë të paktën 10 karaktere.';
if (strlen($mesazhi) > 1000) $errors[] = 'Mesazhi nuk mund të kalojë 1000 karaktere.';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'msg' => implode(' ', $errors)]);
    exit;
}

// ── Rate limiting: 1 email çdo 60 sekonda ──────────────────────────────────
$now = time();
if (isset($_SESSION['last_email_sent']) && ($now - $_SESSION['last_email_sent']) < 60) {
    $wait = 60 - ($now - $_SESSION['last_email_sent']);
    echo json_encode(['success' => false, 'msg' => "Prisni {$wait} sekonda para se të dërgoni sërish."]);
    exit;
}

// ── Fallback nëse PHPMailer nuk u ngarkua ───────────────────────────────────
if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    $subject  = "[Fan Zone] " . $tema . " - nga " . $emri;
    $headers  = "From: " . SMTP_USER . "\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $body     = "Emri: $emri\nEmail: $email\nTema: $tema\n\nMesazhi:\n$mesazhi";

    if (mail(CONTACT_EMAIL, $subject, $body, $headers)) {
        $_SESSION['last_email_sent'] = $now;
        echo json_encode(['success' => true, 'msg' => 'Mesazhi u dërgua me sukses!']);
    } else {
        echo json_encode(['success' => false, 'msg' => 'Dërgimi dështoi. Kontaktoni administratorin.']);
    }
    exit;
}

// ── Dërgo me PHPMailer ──────────────────────────────────────────────────────
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;
    $mail->CharSet    = 'UTF-8';
    $mail->Encoding   = 'base64';

    $mail->setFrom(SMTP_USER, SITE_NAME);
    $mail->addAddress(CONTACT_EMAIL, 'KV Drita Ekipi');
    $mail->addReplyTo($email, $emri);
    $mail->addBCC($email, $emri); // kopje konfirmimi te dërguesi

    $mail->isHTML(true);
    $mail->Subject = "[Fan Zone] " . $tema . " – nga " . $emri;
    $mail->Body    = buildEmailHtml($emri, $email, $tema, $mesazhi);
    $mail->AltBody = buildEmailText($emri, $email, $tema, $mesazhi);

    $mail->send();

    $_SESSION['last_email_sent'] = $now;
    logMessageToDB($conn, $emri, $email, $tema, $mesazhi);

    echo json_encode(['success' => true, 'msg' => 'Mesazhi u dërgua me sukses! Keni marrë kopje konfirmimi.']);

} catch (Exception $e) {
    error_log('[KV Drita] PHPMailer Error: ' . $mail->ErrorInfo);
    echo json_encode(['success' => false, 'msg' => 'Dërgimi dështoi: ' . htmlspecialchars($mail->ErrorInfo)]);
}

// ══════════════════════════════════════════════════════════════════════════════
// FUNKSIONE NDIHMËSE
// ══════════════════════════════════════════════════════════════════════════════

function buildEmailHtml(string $emri, string $email, string $tema, string $mesazhi): string
{
    $date = date('d.m.Y H:i');
    return "
<!DOCTYPE html>
<html lang='sq'>
<head><meta charset='UTF-8'></head>
<body style='margin:0;padding:0;background:#0d1420;font-family:Arial,sans-serif;'>
  <table width='100%' cellpadding='0' cellspacing='0' style='background:#0d1420;padding:40px 20px;'>
    <tr><td align='center'>
      <table width='600' cellpadding='0' cellspacing='0' style='background:#1a2538;border-radius:16px;overflow:hidden;'>
        <tr>
          <td style='background:#1a2538;padding:30px 40px;text-align:center;border-bottom:2px solid #FFD700;'>
            <h1 style='margin:0;color:#FFD700;font-size:28px;letter-spacing:2px;'>⚡ KV DRITA</h1>
            <p style='margin:6px 0 0;color:#7a8fa8;font-size:13px;letter-spacing:1px;'>FAN ZONE · MESAZH I RI</p>
          </td>
        </tr>
        <tr>
          <td style='padding:35px 40px;'>
            <h2 style='color:#e0e6f0;margin:0 0 25px;font-size:18px;'>Mesazh i ri nga forma e kontaktit</h2>
            <table width='100%' cellpadding='0' cellspacing='0'>
              <tr><td style='padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.06);'>
                <span style='color:#7a8fa8;font-size:13px;display:inline-block;width:90px;'>👤 Emri</span>
                <span style='color:#e0e6f0;font-size:14px;font-weight:600;'>{$emri}</span>
              </td></tr>
              <tr><td style='padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.06);'>
                <span style='color:#7a8fa8;font-size:13px;display:inline-block;width:90px;'>📧 Email</span>
                <a href='mailto:{$email}' style='color:#85b7eb;font-size:14px;'>{$email}</a>
              </td></tr>
              <tr><td style='padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.06);'>
                <span style='color:#7a8fa8;font-size:13px;display:inline-block;width:90px;'>🏷️ Tema</span>
                <span style='color:#FFD700;font-size:14px;font-weight:600;'>{$tema}</span>
              </td></tr>
              <tr><td style='padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.06);'>
                <span style='color:#7a8fa8;font-size:13px;display:inline-block;width:90px;'>🕐 Data</span>
                <span style='color:#e0e6f0;font-size:14px;'>{$date}</span>
              </td></tr>
            </table>
            <div style='margin-top:25px;background:rgba(255,255,255,0.04);border-left:3px solid #FFD700;border-radius:0 8px 8px 0;padding:20px;'>
              <p style='margin:0 0 10px;color:#7a8fa8;font-size:12px;text-transform:uppercase;letter-spacing:1px;'>Mesazhi</p>
              <p style='margin:0;color:#e0e6f0;font-size:15px;line-height:1.8;'>" . nl2br($mesazhi) . "</p>
            </div>
            <div style='margin-top:30px;padding:15px;background:rgba(38,198,118,0.08);border:1px solid rgba(38,198,118,0.2);border-radius:10px;text-align:center;'>
              <p style='margin:0;color:#26c676;font-size:13px;'>
                ✅ Email automatik nga KV Drita Fan Zone.<br>
                <span style='color:#7a8fa8;'>Përgjigju te <a href='mailto:{$email}' style='color:#85b7eb;'>{$email}</a></span>
              </p>
            </div>
          </td>
        </tr>
        <tr>
          <td style='background:#111c2d;padding:20px 40px;text-align:center;border-top:1px solid rgba(255,255,255,0.05);'>
            <p style='margin:0;color:#7a8fa8;font-size:12px;'>© " . date('Y') . " KV Drita · Fan Zone Platform</p>
          </td>
        </tr>
      </table>
    </td></tr>
  </table>
</body>
</html>";
}

function buildEmailText(string $emri, string $email, string $tema, string $mesazhi): string
{
    $date = date('d.m.Y H:i');
    return "MESAZH I RI - KV DRITA FAN ZONE\n"
         . "================================\n\n"
         . "Emri   : {$emri}\n"
         . "Email  : {$email}\n"
         . "Tema   : {$tema}\n"
         . "Data   : {$date}\n\n"
         . "Mesazhi:\n--------\n{$mesazhi}\n\n"
         . "________________________________\n"
         . "KV Drita Fan Zone © " . date('Y');
}

/**
 * Ruan mesazhin në DB (opsionale).
 * Krijo tabelën nëse dëshiron:
 *
 * CREATE TABLE IF NOT EXISTS contact_messages (
 *   id         INT AUTO_INCREMENT PRIMARY KEY,
 *   emri       VARCHAR(100) NOT NULL,
 *   email      VARCHAR(150) NOT NULL,
 *   tema       VARCHAR(200) NOT NULL,
 *   mesazhi    TEXT NOT NULL,
 *   created_at DATETIME DEFAULT CURRENT_TIMESTAMP
 * ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
 */
function logMessageToDB($conn, string $emri, string $email, string $tema, string $mesazhi): void
{
    $check = mysqli_query($conn, "SHOW TABLES LIKE 'contact_messages'");
    if (!$check || mysqli_num_rows($check) === 0) return;

    $stmt = mysqli_prepare($conn, "INSERT INTO contact_messages (emri, email, tema, mesazhi) VALUES (?, ?, ?, ?)");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'ssss', $emri, $email, $tema, $mesazhi);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}