<?php
// filepath: c:\codes\pro\sendmail.php
session_start();

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    echo 'error';
    exit;
}

// Простая валидация и защита от header-injection
function sanitize($s) {
    return trim(htmlspecialchars($s, ENT_QUOTES, 'UTF-8'));
}
function is_header_safe($s) {
    return (strpos($s, "\r") === false && strpos($s, "\n") === false);
}

// Антиспам: honeypot поле (должно быть пустым)
$honeypot = $_POST['website'] ?? '';
if (!empty($honeypot)) {
    echo 'success'; // делаем вид, что всё ок, чтобы не обучать бота
    exit;
}

// Антиспам: проверка токена и тайминга
$postedToken = $_POST['form_token'] ?? '';
$formStart = intval($_POST['form_start'] ?? 0);
$sessionToken = $_SESSION['form_token'] ?? '';
$issuedAt = intval($_SESSION['form_issued_at'] ?? 0);
if (!$postedToken || !$sessionToken || !hash_equals($sessionToken, $postedToken)) {
    echo 'error';
    exit;
}
// Минимальное время заполнения формы (сек)
$minFillSeconds = 3;
$now = time();
if ($formStart > 0 && ($now - $formStart) < $minFillSeconds) {
    echo 'error';
    exit;
}
// Токен годен ограниченное время (например, 15 минут)
if ($issuedAt > 0 && ($now - $issuedAt) > 900) {
    echo 'error';
    exit;
}
// Опционально: простая связка по user-agent/ip (мягкая проверка)
$uaOk = !isset($_SESSION['form_ua']) || ($_SESSION['form_ua'] === ($_SERVER['HTTP_USER_AGENT'] ?? ''));
$ipOk = !isset($_SESSION['form_ip']) || ($_SESSION['form_ip'] === ($_SERVER['REMOTE_ADDR'] ?? ''));
if (!$uaOk || !$ipOk) {
    echo 'error';
    exit;
}
// Одноразовый токен: инвалидируем, чтобы нельзя было повторно отправлять
unset($_SESSION['form_token'], $_SESSION['form_issued_at']);

$name = sanitize($_POST['name'] ?? '');
$phone = sanitize($_POST['phone'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL) ? sanitize($_POST['email']) : '';
$message = sanitize($_POST['message'] ?? '');
$service = sanitize($_POST['service'] ?? '');

// Кому отправлять
$to = "proeco.kr@yandex.ru";
$subject = "Заявка с сайта ПРОЭКО";
$body = "Имя: $name\nТелефон: $phone\nEmail: $email\n";
if ($service) { $body .= "Услуга: $service\n"; }
$body .= "Сообщение:\n$message\n";
// Формируем корректный ASCII-домен для From, учитывая IDN (проэко.рф)
$serverName = $_SERVER['SERVER_NAME'] ?? 'example.com';
if (function_exists('idn_to_ascii')) {
    $idn = idn_to_ascii($serverName, 0, defined('INTL_IDNA_VARIANT_UTS46') ? INTL_IDNA_VARIANT_UTS46 : 0);
    if ($idn) {
        $serverName = $idn;
    }
}
// Заголовки — только если безопасны
$from = 'no-reply@' . $serverName;
if (!is_header_safe($from) || ($email && !is_header_safe($email))) {
    echo 'error';
    exit;
}
$encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
$headers = "From: " . $from . "\r\n";
if ($email) $headers .= "Reply-To: $email\r\n";

// Отправка письма
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "Content-Transfer-Encoding: 8bit\r\n";
$headers .= "Date: " . date(DATE_RFC2822) . "\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

// Отправка письма (указываем envelope sender для SPF/DMARC)
$additionalParams = '-f ' . $from;
$sent = @mail($to, $encodedSubject, $body, $headers, $additionalParams);
echo $sent ? 'success' : 'error';
?>