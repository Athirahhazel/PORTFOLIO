<?php
require 'config.php';
if (!is_admin() || $_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
check_csrf();
$back = in_array($_POST['back'] ?? '', ['systems.php','videos.php','designs.php','certificates.php','games.php']) ? $_POST['back'] : 'portfolio.php';
$a = $_POST['a'] ?? ''; $id = (int)($_POST['id'] ?? 0); $ok = 1; $title = trim($_POST['title'] ?? '');
function gone($table, $col, $id){ global $pdo; $o = $pdo->prepare("SELECT $col FROM $table WHERE id=?"); $o->execute([$id]); if ($r = $o->fetch()) delfile($r[$col]); $pdo->prepare("DELETE FROM $table WHERE id=?")->execute([$id]); }
if ($a === 'addpro' && $title) {
  $img = upload($_FILES['image'] ?? [], ['jpg','jpeg','png','webp']);
  $n = (int)$pdo->query("SELECT COALESCE(MAX(sort),0)+1 FROM projects")->fetchColumn();
  $pdo->prepare("INSERT INTO projects(title,description,url,private_info,sort,image) VALUES(?,?,?,?,?,?)")->execute([$title, $_POST['description'], $_POST['url'], $_POST['private_info'], $n, $img]);
} elseif ($a === 'addgame' && $title) {
  $img = upload($_FILES['image'] ?? [], ['jpg','jpeg','png','webp']);
  $pdo->prepare("INSERT INTO games(title,description,url,image) VALUES(?,?,?,?)")->execute([$title, $_POST['description'], $_POST['url'], $img]);
} elseif ($a === 'addvid' && $title) {
  $f = upload($_FILES['file'] ?? [], ['mp4','webm','mov'], 200);
  if ($f) $pdo->prepare("INSERT INTO videos(title,description,file) VALUES(?,?,?)")->execute([$title, $_POST['description'], $f]); else $ok = 0;
} elseif ($a === 'adddes') {
  $f = upload($_FILES['file'] ?? [], ['jpg','jpeg','png','webp','gif']);
  if ($f) $pdo->prepare("INSERT INTO designs(title,file) VALUES(?,?)")->execute([$title, $f]); else $ok = 0;
} elseif ($a === 'addcert' && $title) {
  $f = upload($_FILES['file'] ?? []);
  if ($f) $pdo->prepare("INSERT INTO certificates(title,issuer,year,file) VALUES(?,?,?,?)")->execute([$title, $_POST['issuer'], $_POST['year'], $f]); else $ok = 0;
} elseif ($a === 'delpro') gone('projects', 'image', $id);
elseif ($a === 'delgame') gone('games', 'image', $id);
elseif ($a === 'delvid') gone('videos', 'file', $id);
elseif ($a === 'deldes') gone('designs', 'file', $id);
elseif ($a === 'delcert') gone('certificates', 'file', $id);
else $ok = 0;
header("Location: $back?ok=$ok"); exit;
