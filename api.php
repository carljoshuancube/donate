<?php
// Donor list and total raised for the Yumi meal packs page.
// Anyone can read it. Only someone with the private edit link can save:
// the key in that link must match EDIT_KEY in config.php, which lives on the server only.
// Every save first keeps a dated backup in data/backups/.
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

const DATA_FILE    = __DIR__ . '/data/donors.json';
const SAMPLE_FILE  = __DIR__ . '/data/donors.sample.json';
const BACKUP_DIR   = __DIR__ . '/data/backups';
const KEEP_BACKUPS = 50;
if (is_file(__DIR__ . '/config.php')) require __DIR__ . '/config.php';

function out(array $body, int $code = 200): void { http_response_code($code); echo json_encode($body); exit; }
function load(): array {
  $raw = @file_get_contents(is_file(DATA_FILE) ? DATA_FILE : SAMPLE_FILE);
  $d = $raw ? json_decode($raw, true) : null;
  if (!is_array($d)) $d = ['raised' => 0, 'donors' => []];
  return ['raised' => (float)($d['raised'] ?? 0), 'donors' => array_values(array_filter($d['donors'] ?? [], 'is_string'))];
}

$action = $_GET['action'] ?? 'get';

if ($action === 'get') out(load());

if ($action === 'save') {
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(['error' => 'Use POST'], 405);
  $key = (string)($_SERVER['HTTP_X_EDIT_KEY'] ?? '');
  if (!defined('EDIT_KEY') || strlen(EDIT_KEY) < 16 || EDIT_KEY === 'change-me') out(['error' => 'Saving is switched off: add your edit key to config.php on the server.'], 403);
  if (!hash_equals(EDIT_KEY, $key)) { sleep(2); out(['error' => 'This edit link is not valid. Open the full private link again.'], 403); }

  $in = json_decode(file_get_contents('php://input') ?: '{}', true) ?: [];
  $raised = $in['raised'] ?? null;
  if (!is_numeric($raised) || $raised < 0 || $raised > 10000000) out(['error' => 'Total raised must be a number'], 400);
  $donors = [];
  foreach ((array)($in['donors'] ?? []) as $n) {
    if (!is_string($n)) continue;
    $n = trim(preg_replace('/\s+/u', ' ', strip_tags($n)));
    if ($n !== '') $donors[] = mb_substr($n, 0, 60);
  }
  if (count($donors) > 1000) out(['error' => 'Too many donors'], 400);

  if (is_file(DATA_FILE)) {
    @mkdir(BACKUP_DIR, 0755, true);
    @copy(DATA_FILE, BACKUP_DIR . '/donors-' . date('Ymd-His') . '.json');
    $old = glob(BACKUP_DIR . '/donors-*.json') ?: [];
    sort($old);
    foreach (array_slice($old, 0, max(0, count($old) - KEEP_BACKUPS)) as $f) @unlink($f);
  }
  $data = ['raised' => round((float)$raised, 2), 'donors' => $donors];
  if (@file_put_contents(DATA_FILE, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX) === false)
    out(['error' => 'Could not save. Check that the data folder is writable.'], 500);
  out(['ok' => true] + $data);
}

out(['error' => 'Unknown action'], 400);
