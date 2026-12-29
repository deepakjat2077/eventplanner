<?php
/**
 * Public form handling: enquiry form and newsletter subscribe.
 */

declare(strict_types=1);

// Direct access is not allowed — this file is included by index.php.
if (!defined("APP_DIR")) { http_response_code(404); exit("Not found"); }

function handlePublicPost(string $route): void
{
    csrfCheck();

    switch ($route) {

        case 'enquiry':
            saveEnquiry();
            break;

        case 'subscribe':
            saveSubscriber();
            break;

        default:
            notFound();
    }
}

function saveEnquiry(): void
{
    // Honeypot — bots fill hidden fields, humans never see them.
    if (trim((string) ($_POST['website'] ?? '')) !== '') {
        redirect('thank-you');
    }

    $name    = cleanText($_POST['name']       ?? '', 120);
    $phone   = cleanText($_POST['phone']      ?? '', 40);
    $email   = cleanText($_POST['email']      ?? '', 160);
    $type    = cleanText($_POST['event_type'] ?? '', 90);
    $date    = cleanText($_POST['event_date'] ?? '', 10);
    $city    = cleanText($_POST['city']       ?? '', 120);
    $budget  = cleanText($_POST['budget']     ?? '', 90);
    $message = cleanText($_POST['message']    ?? '', 4000);

    $errors    = [];
    $digits    = preg_replace('/\D+/', '', $phone) ?? '';

    if (mb_strlen($name) < 2) {
        $errors[] = 'Please enter your name.';
    }
    if (strlen($digits) < 10) {
        $errors[] = 'Please enter a valid phone number.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'That email address does not look right.';
    }
    if ($date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        $date = '';
    }

    if ($errors) {
        $_SESSION['_old']        = $_POST;
        $_SESSION['_formerrors'] = $errors;
        redirect(($_POST['back'] ?? 'contact') . '#enquiry');
    }

    Database::insert('enquiries', [
        'name'       => $name,
        'email'      => $email ?: null,
        'phone'      => $phone,
        'event_type' => $type ?: null,
        'event_date' => $date ?: null,
        'city'       => $city ?: null,
        'budget'     => $budget ?: null,
        'message'    => $message ?: null,
        'source'     => cleanText($_POST['source'] ?? 'website', 60),
        'ip'         => cleanText($_SERVER['REMOTE_ADDR'] ?? '', 60),
    ]);

    notifyOwner($name, $phone, $email, $type, $date, $city, $budget, $message);

    unset($_SESSION['_old'], $_SESSION['_formerrors']);
    redirect('thank-you');
}

/**
 * Best-effort email notification. A failure here must never break the
 * visitor's experience — the enquiry is already stored in the database.
 */
function notifyOwner(
    string $name,
    string $phone,
    string $email,
    string $type,
    string $date,
    string $city,
    string $budget,
    string $message
): void {
    $to = setting('email');
    if ($to === '' || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return;
    }

    $body = "New enquiry from the website\n\n"
          . "Name      : $name\n"
          . "Phone     : $phone\n"
          . "Email     : " . ($email ?: '-') . "\n"
          . "Event type: " . ($type ?: '-') . "\n"
          . "Event date: " . ($date ?: '-') . "\n"
          . "City      : " . ($city ?: '-') . "\n"
          . "Budget    : " . ($budget ?: '-') . "\n\n"
          . "Message:\n" . ($message ?: '-') . "\n";

    $headers = [
        'From'         => setting('site_name') . ' <' . $to . '>',
        'Content-Type' => 'text/plain; charset=UTF-8',
    ];
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $headers['Reply-To'] = $email;
    }

    $hdr = '';
    foreach ($headers as $k => $v) {
        $hdr .= $k . ': ' . str_replace(["\r", "\n"], '', $v) . "\r\n";
    }

    @mail($to, 'Website enquiry — ' . $name, $body, $hdr);
}

function saveSubscriber(): void
{
    $email = cleanText($_POST['email'] ?? '', 160);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('Please enter a valid email address.', 'error');
        redirect(($_POST['back'] ?? '') . '#subscribe');
    }

    try {
        Database::insert('subscribers', ['email' => mb_strtolower($email)]);
    } catch (PDOException $e) {
        // Duplicate email — treat as success, nothing to tell the visitor.
    }

    flash('Thank you — you are on the list.');
    redirect(($_POST['back'] ?? '') . '#subscribe');
}
