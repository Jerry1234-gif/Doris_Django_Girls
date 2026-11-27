<?php
define('DB_HOST','localhost'); define('DB_NAME','doris_django_girls'); define('DB_USER','root'); define('DB_PASS','');
function db(): PDO { static $p=null; if(!$p){$p=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);} return $p; }
function e($v): string { return htmlspecialchars($v ?? '',ENT_QUOTES,'UTF-8'); }
function csrf_token(): string { if(empty($_SESSION['csrf_token'])) $_SESSION['csrf_token']=bin2hex(random_bytes(32)); return $_SESSION['csrf_token']; }
function verify_csrf(): bool { return isset($_POST['csrf_token'],$_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'],$_POST['csrf_token']); }
function redirect_to(string $p): never { header('Location: '.$p); exit; }
function require_login(): void { if(empty($_SESSION['user_id'])) redirect_to('login.php'); }
