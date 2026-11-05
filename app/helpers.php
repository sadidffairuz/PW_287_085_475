<?php
/**
 * helpers.php: kumpulan FUNGSI PROSEDURAL (Week 5).
 * Berisi variabel, conditional, loop, dan function yang dipakai di seluruh aplikasi.
 */

// ---------- Konfigurasi & URL ----------

function config(string $key, $default = null)
{
    static $config = null;
    if ($config === null) {
        $config = require APP_PATH . '/config.php';
    }
    $value = $config;
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

/** Folder tempat index.php berada (kosong jika di root domain). */
function base_path(): string
{
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    return ($dir === '/' || $dir === '.') ? '' : rtrim($dir, '/');
}

function url(string $path = '/'): string
{
    return base_path() . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

/** Path request tanpa base folder, contoh: /paket/batu-rafting */
function request_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $base = base_path();
    if ($base !== '' && strpos($path, $base) === 0) {
        $path = substr($path, strlen($base));
    }
    $path = '/' . trim($path, '/');
    return $path === '/index.php' ? '/' : $path;
}

function is_active_nav(string $href): bool
{
    $path = request_path();
    return $href === '/' ? $path === '/' : strpos($path, $href) === 0;
}

// ---------- Output & format ----------

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function rupiah(int $amount): string
{
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function format_tanggal(?string $date): string
{
    $timestamp = $date ? strtotime($date) : false;
    if (!$timestamp) {
        return '-';
    }
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
              'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    return date('j', $timestamp) . ' ' . $bulan[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
}

function truncate(string $text, int $limit = 120): string
{
    $text = trim(preg_replace('/\s+/', ' ', $text));
    if (strlen($text) <= $limit) {
        return $text;
    }
    return rtrim(substr($text, 0, $limit), " ,.;:") . '…';
}

function slugify(string $text): string
{
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($text))), '-');
    return $slug !== '' ? $slug : 'item';
}

// ---------- WhatsApp ----------

/** Ubah 0812xxx menjadi 62812xxx */
function wa_number(string $number): string
{
    $digits = preg_replace('/\D/', '', $number);
    return strpos($digits, '0') === 0 ? '62' . substr($digits, 1) : $digits;
}

function wa_link(string $number, string $text = ''): string
{
    $link = 'https://wa.me/' . wa_number($number);
    return $text !== '' ? $link . '?text=' . rawurlencode($text) : $link;
}

// ---------- Master data ----------

function categories(): array
{
    return ['rafting' => 'Rafting', 'outbound' => 'Outbound', 'paintball' => 'Paintball', 'offroad' => 'Offroad'];
}

function booking_statuses(): array
{
    return ['baru' => 'Baru', 'dikonfirmasi' => 'Dikonfirmasi', 'selesai' => 'Selesai', 'batal' => 'Dibatalkan'];
}

function setting(string $key, string $default = ''): string
{
    return Setting::get($key, $default);
}

// ---------- Session: flash, CSRF, old input ----------

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    $token = $_POST['_token'] ?? '';
    return is_string($token) && hash_equals(csrf_token(), $token);
}

/** Ambil (dan hapus) input lama / error validasi yang disimpan sebelum redirect. */
function take_session(string $key): array
{
    $value = $_SESSION[$key] ?? [];
    unset($_SESSION[$key]);
    return is_array($value) ? $value : [];
}

// ---------- Tampilan ----------

function partial(string $name, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    require APP_PATH . "/views/partials/$name.php";
}

function category_icon(string $category): string
{
    $paths = [
        'rafting'   => '<path d="M3 9c2-3 4-3 6 0s4 3 6 0 4-3 6 0M3 15c2-3 4-3 6 0s4 3 6 0 4-3 6 0"/>',
        'outbound'  => '<path d="M6 21V4m0 0h11l-2.5 4L17 12H6"/>',
        'paintball' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4.5"/><circle cx="12" cy="12" r="1"/>',
        'offroad'   => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2.5"/><path d="M12 3v6.5M12 14.5V21M3 12h6.5M14.5 12H21"/>',
    ];
    $inner = $paths[$category] ?? $paths['rafting'];
    return '<svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.6" '
         . 'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $inner . '</svg>';
}

/** Gambar dengan fallback: jika URL gagal dimuat, yang tampil gradasi + ikon kategori. */
function media(?string $src, string $alt, string $category = 'rafting', string $extraClass = ''): string
{
    $html  = '<div class="media media--' . e($category) . ' ' . e($extraClass) . '">';
    $html .= '<span class="media__icon">' . category_icon($category) . '</span>';
    if ($src) {
        $html .= '<img src="' . e($src) . '" alt="' . e($alt) . '" loading="lazy" referrerpolicy="no-referrer" onerror="this.remove()">';
    }
    return $html . '</div>';
}
