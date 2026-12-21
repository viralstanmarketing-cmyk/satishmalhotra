<?php
// JSON endpoint: stores consultation / contact enquiries in the database.
require __DIR__.'/inc/db.php';
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
function out($ok, $msg='', $code=200){ http_response_code($code); echo json_encode(['ok'=>$ok,'msg'=>$msg]); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(false, 'POST only', 405);
$host = $_SERVER['HTTP_HOST'] ?? ''; $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin && parse_url($origin, PHP_URL_HOST) !== preg_replace('/:\d+$/', '', $host)) out(false, 'Bad origin', 403);
if (!empty($_POST['website'])) out(true, 'ok');                       // honeypot
$p = db(); if (!$p) out(false, 'Storage unavailable', 503);
if (rate_limited('enquiries', 6)) out(false, 'Too many requests, please try later', 429);
$kind = in_array($_POST['kind'] ?? '', ['consultation','contact'], true) ? $_POST['kind'] : 'contact';
$name = clean($_POST['name'] ?? '', 100); $msg = clean($_POST['msg'] ?? '', 3000);
if ($name === '' || $msg === '') out(false, 'Name and message required', 422);
$st = $p->prepare('INSERT INTO enquiries (kind,name,phone,email,place,topic,mode,pref_date,pref_time,needy,message,ip_hash,created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
$st->execute([$kind, $name, clean($_POST['phone'] ?? '', 40), clean($_POST['email'] ?? '', 120), clean($_POST['place'] ?? '', 120), clean($_POST['topic'] ?? ($_POST['type'] ?? ''), 120),
  clean($_POST['mode'] ?? '', 40), clean($_POST['date'] ?? '', 20), clean($_POST['time'] ?? '', 20), empty($_POST['needy']) ? 0 : 1, $msg, ip_hash(), date('Y-m-d H:i:s')]);
out(true, 'saved');
