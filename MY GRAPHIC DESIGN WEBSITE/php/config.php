<?php
// MR. EMMIE database configuration
// Change the initial admin credentials here before public deployment.
session_start();
date_default_timezone_set('Africa/Douala');

define('DB_FILE', __DIR__.'/mremmie.sqlite');
define('UPLOAD_DIR', dirname(__DIR__).'/uploads');
define('INITIAL_ADMIN_USER', 'admin');
define('INITIAL_ADMIN_PASSWORD', 'mremmie2026');

try {$db = new PDO('sqlite:' . DB_FILE); $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) { http_response_code(500); exit('Database unavailable. Ensure PHP SQLite is enabled.'); }

$db->exec("CREATE TABLE IF NOT EXISTS users(id INTEGER PRIMARY KEY AUTOINCREMENT,username TEXT UNIQUE,password TEXT)");
$db->exec("CREATE TABLE IF NOT EXISTS services(id INTEGER PRIMARY KEY AUTOINCREMENT,category TEXT,name TEXT,description TEXT,price INTEGER DEFAULT 0,icon TEXT)");
$db->exec("CREATE TABLE IF NOT EXISTS portfolio(id INTEGER PRIMARY KEY AUTOINCREMENT,title TEXT,category TEXT,image TEXT)");
$db->exec("CREATE TABLE IF NOT EXISTS testimonials(id INTEGER PRIMARY KEY AUTOINCREMENT,customer_name TEXT NOT NULL,service TEXT NOT NULL,quote TEXT NOT NULL,rating INTEGER NOT NULL DEFAULT 5,created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP)");
$db->exec("CREATE TABLE IF NOT EXISTS orders(id INTEGER PRIMARY KEY AUTOINCREMENT,order_ref TEXT NOT NULL UNIQUE,customer_name TEXT NOT NULL,customer_phone TEXT NOT NULL,service TEXT NOT NULL,status TEXT NOT NULL DEFAULT 'Received',note TEXT NOT NULL DEFAULT '',updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP)");

$stmt=$db->prepare("SELECT id FROM users WHERE username=?");$stmt->execute([INITIAL_ADMIN_USER]);
if(!$stmt->fetch()){$stmt=$db->prepare("INSERT INTO users(username,password) VALUES(?,?)");$stmt->execute([INITIAL_ADMIN_USER,password_hash(INITIAL_ADMIN_PASSWORD,PASSWORD_DEFAULT)]);}

if(!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR,0775,true);

function isLoggedIn(){return !empty($_SESSION['admin_id']);}
function requireLogin(){if(!isLoggedIn()){header('Location: login.php');exit;}}
function csrfToken(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(16));return $_SESSION['csrf'];}
function verifyCsrf(){if(empty($_POST['csrf'])||!hash_equals($_SESSION['csrf']??'',$_POST['csrf'])){http_response_code(403);exit('Invalid request token');}}
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
