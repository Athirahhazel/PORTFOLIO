<?php
session_set_cookie_params(['lifetime'=>2592000,'httponly'=>true,'samesite'=>'Lax']);
ini_set('session.gc_maxlifetime','2592000');
session_start();
$pdo = new PDO('mysql:host=localhost;dbname=portfolio;charset=utf8mb4', 'root', '', [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function is_admin(){ return !empty($_SESSION['admin']); }
$pdo->exec("CREATE TABLE IF NOT EXISTS games(id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(150), title_en VARCHAR(150), description TEXT, description_en TEXT, url VARCHAR(255), image VARCHAR(100), sort INT DEFAULT 0)");
function csrf(){ return $_SESSION['t'] ?? ($_SESSION['t'] = bin2hex(random_bytes(16))); }
function check_csrf(){
  if (!$_POST && ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) die('Fail terlalu besar. Naikkan upload_max_filesize dan post_max_size dalam php.ini (lihat BACA_DULU.txt).');
  if (($_POST['t'] ?? '') !== csrf()) die('Token tidak sah, sila muat semula halaman.');
}
function upload($f, $allow = ['jpg','jpeg','png','webp','pdf'], $max = 8){
  if (empty($f['name']) || $f['error'] !== 0) return null;
  $x = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
  if (!in_array($x, $allow) || $f['size'] > $max*1048576) return null;
  $n = bin2hex(random_bytes(8)).'.'.$x;
  return move_uploaded_file($f['tmp_name'], __DIR__.'/uploads/'.$n) ? $n : null;
}
function delfile($n){ if ($n && is_file(__DIR__.'/uploads/'.basename($n))) unlink(__DIR__.'/uploads/'.basename($n)); }

// Bahasa / Language
$LANG = (($_GET['lang'] ?? $_COOKIE['lang'] ?? 'ms') === 'en') ? 'en' : 'ms';
if (isset($_GET['lang'])) setcookie('lang', $LANG, time()+31536000, '/');
$T = [
 'ms' => ['hi'=>'Hai, saya','view'=>'Lihat sistem saya','cv'=>'Muat turun CV','n_about'=>'Tentang','n_skills'=>'Kemahiran','n_sys'=>'Sistem','n_vid'=>'Video AI','n_des'=>'Reka bentuk','n_cert'=>'Sijil','n_contact'=>'Hubungi',
   'h_about'=>'Tentang saya','h_skills'=>'Kemahiran','h_sys'=>'Sistem','h_vid'=>'Video','h_des'=>'Poster','h_cert'=>'Sijil','h_contact'=>'Hubungi saya',
   'open'=>'Buka sistem','demo'=>'Login demo','demo_hint'=>'Login demo akan ditunjukkan semasa temuduga.','wa'=>'WhatsApp saya','adminmode'=>'Mod admin','edit'=>'Edit','logout'=>'Log keluar'],
 'en' => ['hi'=>'Hi, I am','view'=>'See my systems','cv'=>'Download CV','n_about'=>'About','n_skills'=>'Skills','n_sys'=>'Systems','n_vid'=>'AI Videos','n_des'=>'Designs','n_cert'=>'Certificates','n_contact'=>'Contact',
   'h_about'=>'About me','h_skills'=>'Skills','h_sys'=>'Systems','h_vid'=>'Videos','h_des'=>'Posters','h_cert'=>'Certificates','h_contact'=>'Get in touch',
   'open'=>'Open system','demo'=>'Demo login','demo_hint'=>'Demo login will be shown during the interview.','wa'=>'WhatsApp me','adminmode'=>'Admin mode','edit'=>'Edit','logout'=>'Log out'],
];
$T['ms'] += ['n_home'=>'Utama','n_port'=>'Portfolio Saya','btn_about'=>'Tentang saya','h_port'=>'Portfolio saya','port_sub'=>'Pilih kategori untuk lihat hasil kerja saya.','items'=>'item','back'=>'Kembali ke portfolio','empty'=>'Belum ada kandungan.'];
$T['en'] += ['n_home'=>'Home','n_port'=>'My Portfolio','btn_about'=>'About me','h_port'=>'My portfolio','port_sub'=>'Choose a category to see my work.','items'=>'items','back'=>'Back to portfolio','empty'=>'Nothing here yet.'];
$T['ms']['h_game'] = 'Game'; $T['en']['h_game'] = 'Games';
function t($k){ global $T, $LANG; return $T[$LANG][$k] ?? $k; }
function L($r, $f){ global $LANG; return ($LANG === 'en' && !empty($r[$f.'_en'])) ? $r[$f.'_en'] : $r[$f]; }
