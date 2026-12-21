<?php
/**
 * Database layer (PDO). Production = MySQL via inc/db-config.php.
 * Local development (localhost only) falls back to a SQLite file in inc/data/.
 * Tables are created automatically on first use.
 */
@include_once __DIR__.'/db-config.php';

function db(){
  static $pdo = false;
  if ($pdo !== false) return $pdo;
  $pdo = null;
  try {
    if (defined('DB_NAME') && extension_loaded('pdo_mysql')) {
      $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
      db_migrate($pdo, 'mysql'); db_migrate_more($pdo, 'mysql');
    } elseif (db_is_local() && extension_loaded('pdo_sqlite')) {
      $pdo = new PDO('sqlite:'.__DIR__.'/data/site.sqlite', null, null, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
      db_migrate($pdo, 'sqlite'); db_migrate_more($pdo, 'sqlite');
    }
  } catch (Throwable $e) { error_log('DB error: '.$e->getMessage()); $pdo = null; }
  return $pdo;
}
function db_is_local(){ $h = $_SERVER['HTTP_HOST'] ?? 'localhost'; return PHP_SAPI === 'cli' || preg_match('/^(localhost|127\.0\.0\.1)(:\d+)?$/', $h); }
function db_migrate(PDO $p, $drv){
  $id = $drv === 'mysql' ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
  $opt = $drv === 'mysql' ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4' : '';
  $p->exec("CREATE TABLE IF NOT EXISTS reviews (
    id $id, name VARCHAR(80) NOT NULL, city VARCHAR(80) NULL, rating TINYINT NOT NULL,
    title VARCHAR(120) NULL, body TEXT NOT NULL, status VARCHAR(12) NOT NULL DEFAULT 'pending',
    ip_hash CHAR(64) NULL, created_at DATETIME NOT NULL)$opt");
  $p->exec("CREATE TABLE IF NOT EXISTS enquiries (
    id $id, kind VARCHAR(20) NOT NULL, name VARCHAR(100) NOT NULL, phone VARCHAR(40) NULL, email VARCHAR(120) NULL,
    place VARCHAR(120) NULL, topic VARCHAR(120) NULL, mode VARCHAR(40) NULL, pref_date VARCHAR(20) NULL, pref_time VARCHAR(20) NULL,
    needy TINYINT NOT NULL DEFAULT 0, message TEXT NOT NULL, status VARCHAR(12) NOT NULL DEFAULT 'new',
    ip_hash CHAR(64) NULL, created_at DATETIME NOT NULL)$opt");
}
function db_migrate_more(PDO $p, $drv){
  $id = $drv === 'mysql' ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
  $opt = $drv === 'mysql' ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4' : '';
  $long = $drv === 'mysql' ? 'MEDIUMTEXT' : 'TEXT';
  $p->exec("CREATE TABLE IF NOT EXISTS posts (
    id $id, slug VARCHAR(100) NOT NULL UNIQUE, title VARCHAR(200) NOT NULL, description VARCHAR(300) NOT NULL, category VARCHAR(60) NOT NULL DEFAULT 'Public service',
    read_time VARCHAR(30) NOT NULL DEFAULT '3 min read', image VARCHAR(160) NULL, image_alt VARCHAR(200) NULL, body $long NOT NULL,
    status VARCHAR(12) NOT NULL DEFAULT 'draft', published_at DATE NOT NULL, updated_at DATETIME NOT NULL)$opt");
  $p->exec("CREATE TABLE IF NOT EXISTS login_fail (id $id, ip_hash CHAR(64) NOT NULL, created_at DATETIME NOT NULL)$opt");
  require_once __DIR__.'/posts.php'; seed_posts($p);
}
function ip_hash(){ return hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '').'|'.(defined('DB_PASS') ? DB_PASS : 'local-salt')); }
function clean($s, $max){ $s = trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', (string)$s)); return function_exists('mb_substr') ? mb_substr($s, 0, $max) : substr($s, 0, $max); }
/** returns true when this IP already inserted >= $limit rows in $table during the last hour */
function rate_limited($table, $limit){
  $p = db(); if (!$p) return false;
  $since = date('Y-m-d H:i:s', time()-3600);
  $st = $p->prepare("SELECT COUNT(*) c FROM $table WHERE ip_hash=? AND created_at>=?");
  $st->execute([ip_hash(), $since]); return (int)$st->fetch()['c'] >= $limit;
}
function approved_reviews($n=50){
  $p = db(); if (!$p) return [];
  $st = $p->prepare("SELECT name, city, rating, title, body, created_at FROM reviews WHERE status='approved' ORDER BY id DESC LIMIT ".(int)$n);
  $st->execute(); return $st->fetchAll();
}
function stars($n){ return str_repeat('★', (int)$n).str_repeat('☆', 5-(int)$n); }
