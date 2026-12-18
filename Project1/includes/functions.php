<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

/** One shared database connection (PDO, prepared statements everywhere). */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $ex) {
            error_log('Database connection failed: ' . $ex->getMessage());
            http_response_code(500);
            exit('<h1>Database not connected</h1><p>Start MySQL, import <code>database.sql</code> in phpMyAdmin, and check the settings in <code>config.php</code>.</p>');
        }
    }
    return $pdo;
}

/** Escape text before printing it into HTML. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/* ---------- Form protection (CSRF) ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(400);
        exit('Your form expired. Please go back, refresh the page and try again.');
    }
}

/* ---------- One-time messages ---------- */

function flash(string $type, string $message, ?string $ref = null): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
        'ref'     => $ref,
    ];
}

function take_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}


/* ---------- Input helpers ---------- */

function post(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function valid_phone(string $phone): bool
{
    return (bool) preg_match('/^[0-9]{10}$/', $phone);
}

function valid_date(string $date): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

/* ---------- Data ---------- */

function all_sports(): array
{
    return db()->query('SELECT * FROM sports ORDER BY id')->fetchAll();
}

function find_sport(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM sports WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

/**
 * Time slots with the number of seats still free.
 * A seat is taken by every registration that has not been rejected.
 */
function all_slots(?int $sportId = null): array
{
    $sql = "SELECT t.*, s.name AS sport_name, s.slug AS sport_slug,
                   t.capacity - (SELECT COUNT(*) FROM registrations r
                                 WHERE r.time_slot_id = t.id AND r.status <> 'rejected') AS seats_left
            FROM time_slots t
            JOIN sports s ON s.id = t.sport_id";
    $params = [];
    if ($sportId !== null) {
        $sql .= ' WHERE t.sport_id = ?';
        $params[] = $sportId;
    }
    $sql .= ' ORDER BY s.id, t.start_time, t.id';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function slot_time(array $slot): string
{
    return date('g:i A', strtotime($slot['start_time'])) . ' – ' . date('g:i A', strtotime($slot['end_time']));
}

function slot_label(array $slot): string
{
    return $slot['days'] . ', ' . slot_time($slot) . ' (' . $slot['level'] . ')';
}

/* ---------- Admin sign-in ---------- */

function is_admin(): bool
{
    return !empty($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!is_admin()) {
        redirect('login.php');
    }
}

/* ---------- Reference numbers and status ---------- */

function registration_ref(int $id): string
{
    return 'AM-' . sprintf('%04d', $id);
}

function trial_ref(int $id): string
{
    return 'TR-' . sprintf('%04d', $id);
}

/** What the customer reads for each status, on the Check Status page and in emails. */
function status_text(string $kind, string $status): string
{
    $texts = [
        'registration' => [
            'pending' => 'We have received your registration and the academy is reviewing it.',
            'approved' => 'Your registration is approved. Your seat in this batch is confirmed.',
            'rejected' => 'We could not accept this registration. Please call us to talk about other batches.',
        ],
        'trial' => [
            'pending' => 'We have received your trial request and the academy is reviewing it.',
            'confirmed' => 'Your trial session is confirmed. Please come on the date and time shown.',
            'completed' => 'Your trial session is done. You can register whenever you are ready.',
            'cancelled' => 'This trial request was cancelled. Please call us to choose another date.',
        ],
    ];
    return $texts[$kind][$status] ?? '';
}

/** Web address of the site's main folder, e.g. http://localhost/am-sports-academy/ */
function site_url(): string
{
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $host = preg_replace('/[^A-Za-z0-9.:\-\[\]]/', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    if (basename($dir) === 'admin') {
        $dir = dirname($dir);
    }
    return ($https ? 'https' : 'http') . '://' . $host . rtrim($dir, '/') . '/';
}

/**
 * Email the customer about a status change.
 * $kind is 'registration' or 'trial'; $row needs id, full_name, email, sport_name
 * and the slot columns (plus trial_date for trials).
 * Returns a short sentence for the staff member about what happened.
 */
function notify_status_change(string $kind, array $row, string $status): string
{
    $notify = $kind === 'registration' ? ['approved', 'rejected'] : ['confirmed', 'cancelled'];
    if (!in_array($status, $notify, true)) {
        return '';
    }
    if (empty($row['email'])) {
        return ' No email was sent because this person gave no email address. They can see it on the Check Status page.';
    }
    if (SMTP_USER === '') {
        return ' No email was sent because email is not set up yet (see config.php).';
    }
    require_once __DIR__ . '/mailer.php';
    $ref = $kind === 'registration' ? registration_ref((int) $row['id']) : trial_ref((int) $row['id']);
    $what = $kind === 'registration' ? 'registration' : 'trial request';
    $lines = [
        'Hello ' . $row['full_name'] . ',',
        '',
        status_text($kind, $status),
        '',
        'Reference number: ' . $ref,
        'Sport: ' . $row['sport_name'],
        'Batch: ' . slot_label($row),
    ];
    if ($kind === 'trial') {
        $lines[] = 'Trial date: ' . date('j M Y', strtotime($row['trial_date']));
    }
    $lines[] = '';
    $lines[] = 'See the latest status any time: ' . site_url() . 'status.php';
    $lines[] = 'Questions? Call ' . SITE_PHONE . '.';
    $lines[] = '';
    $lines[] = SITE_NAME . ', ' . SITE_ADDRESS;

    $error = smtp_send($row['email'], 'Your ' . $what . ' ' . $ref . ' is ' . $status, implode("\r\n", $lines));
    if ($error !== null) {
        error_log('Status email failed: ' . $error);
        return ' The email to ' . $row['email'] . ' could not be sent. Check the email settings in config.php.';
    }
    return ' An email was sent to ' . $row['email'] . '.';
}
