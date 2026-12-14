<?php
// Donor data for the Yumi meal packs page: anyone can read, only the logged-in team can change it.
declare(strict_types=1);
// Your real login lives in config.php on the server (never in the public repo).
// Until you create it, the defaults in config.sample.php are used.
require is_file(__DIR__ . '/config.php') ? __DIR__ . '/config.php' : __DIR__ . '/config.sample.php';

$https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Strict']);
session_start();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

const DATA_FILE = __DIR__ . '/data/donors.json';
const SAMPLE_FILE = __DIR__ . '/data/donors.sample.json';

function out(array $body, int $code = 200): void { http_response_code($code); echo json_encode($body); exit; }
function load(): array {
  $raw = @file_get_contents(is_file(DATA_FILE) ? DATA_FILE : SAMPLE_FILE);
  $d = $raw ? json_decode($raw, true) : null;
  if (!is_array($d)) $d = ['raised' => 0, 'donors' => []];
  return ['raised' => (float)($d['raised'] ?? 0), 'donors' => array_values(array_filter($d['donors'] ?? [], 'is_string'))];
}
function authed(): bool { return !empty($_SESSION['admin']); }
function token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return $_SESSION['csrf']; }

$action = $_GET['action'] ?? 'get';
$method = $_SERVER['REQUEST_METHOD'];

if ($action === 'get') {
  out(load() + ['admin' => authed(), 'csrf' => authed() ? token() : null]);
}

if ($method !== 'POST') out(['error' => 'Use POST'], 405);
$in = json_decode(file_get_contents('php://input') ?: '{}', true) ?: [];

if ($action === 'login') {
  $u = (string)($in['user'] ?? ''); $p = (string)($in['pass'] ?? '');
  if (hash_equals(ADMIN_USER, $u) && hash_equals(ADMIN_PASS, $p)) {
    session_regenerate_id(true);
    $_SESSION['admin'] = true;
    out(['ok' => true, 'csrf' => token()]);
  }
  sleep(2); // slow down password guessing
  out(['error' => 'Wrong username or password'], 401);
}

if ($action === 'logout') { $_SESSION = []; session_destroy(); out(['ok' => true]); }

if ($action === 'save') {
  if (!authed()) out(['error' => 'Please log in again'], 401);
  if (!hash_equals(token(), (string)($_SERVER['HTTP_X_CSRF'] ?? ''))) out(['error' => 'Session expired, please log in again'], 403);
  $raised = $in['raised'] ?? null;
  if (!is_numeric($raised) || $raised < 0 || $raised > 10000000) out(['error' => 'Total raised must be a number'], 400);
  $donors = [];
  foreach ((array)($in['donors'] ?? []) as $n) {
    if (!is_string($n)) continue;
    $n = trim(preg_replace('/\s+/u', ' ', strip_tags($n)));
    if ($n !== '') $donors[] = mb_substr($n, 0, 60);
  }
  if (count($donors) > 1000) out(['error' => 'Too many donors'], 400);
  $data = ['raised' => round((float)$raised, 2), 'donors' => $donors];
  if (@file_put_contents(DATA_FILE, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX) === false)
    out(['error' => 'Could not save. Check that the data folder is writable.'], 500);
  out(['ok' => true] + $data);
}

out(['error' => 'Unknown action'], 400);
