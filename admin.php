<?php
/** Admin panel – blogs, reviews, enquiries. Login required (see inc/db-config.php). */
require __DIR__.'/inc/config.php'; require __DIR__.'/inc/db.php'; require __DIR__.'/inc/posts.php';
header('X-Robots-Tag: noindex, nofollow'); header('Cache-Control: no-store'); header('X-Frame-Options: DENY');
ini_set('session.use_strict_mode','1');
session_name('smadmin'); session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>!empty($_SERVER['HTTPS']),'httponly'=>true,'samesite'=>'Lax']); session_start();
$pdo = db();
$authOK = defined('ADMIN_HASH') && ADMIN_HASH !== '';
$loggedIn = !empty($_SESSION['adm']);
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(24));
function csrf_ok(){ return hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? ''); }
function flash($m, $t='ok'){ $_SESSION['flash'] = [$m,$t]; }
function go($to){ header('Location: '.$to); exit; }
function field($k, $max=200){ return clean($_POST[$k] ?? '', $max); }
function csrf_field(){ return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">'; }
function trunc($s,$n){ return strlen($s) > $n ? substr($s,0,$n-1).'…' : $s; }

/* ---- login / logout ---- */
$loginErr = '';
if (isset($_GET['logout'])) { $_SESSION = []; session_destroy(); go('/admin'); }
if (!$loggedIn && $_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['login'])) {
  $blocked = false;
  if ($pdo) { $st = $pdo->prepare('SELECT COUNT(*) c FROM login_fail WHERE ip_hash=? AND created_at>=?'); $st->execute([ip_hash(), date('Y-m-d H:i:s', time()-900)]); $blocked = (int)$st->fetch()['c'] >= 8; }
  if (!$authOK) $loginErr = 'Admin is not configured (set ADMIN_HASH in inc/db-config.php).';
  elseif ($blocked) $loginErr = 'Too many failed attempts. Try again in 15 minutes.';
  elseif (hash_equals(ADMIN_USER, (string)($_POST['u'] ?? '')) && password_verify((string)($_POST['p'] ?? ''), ADMIN_HASH)) {
    session_regenerate_id(true); $_SESSION['adm'] = 1; $_SESSION['csrf'] = bin2hex(random_bytes(24)); go('/admin');
  } else { usleep(600000); $loginErr = 'Wrong username or password.'; if ($pdo) $pdo->prepare('INSERT INTO login_fail (ip_hash,created_at) VALUES (?,?)')->execute([ip_hash(), date('Y-m-d H:i:s')]); }
}
function admin_head($title){ global $loggedIn; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title><?= e($title) ?> · Admin · Satish Malhotra</title><link rel="icon" href="/favicon.ico">
<link rel="stylesheet" href="/assets/css/admin.css?v=<?= filemtime(__DIR__.'/assets/css/admin.css') ?>"></head><body class="<?= $loggedIn ? 'in' : 'out' ?>">
<?php }
if (!$loggedIn) { admin_head('Login'); ?>
<main class="login"><form method="post" class="lbox"><img src="/assets/logo-mark.svg" width="64" height="64" alt="">
<h1>Admin login</h1><p class="muted">Satish Malhotra – website control panel</p>
<?php if ($loginErr): ?><div class="note bad"><?= e($loginErr) ?></div><?php endif; ?>
<label>Username<input name="u" autocomplete="username" required autofocus></label>
<label>Password<input name="p" type="password" autocomplete="current-password" required></label>
<button class="btn" name="login" value="1">Sign in</button><p><a class="muted" href="/">← Back to website</a></p></form></main></body></html>
<?php exit; }

/* ---- logged-in actions (POST + CSRF) ---- */
if ($_SERVER['REQUEST_METHOD']==='POST') {
  if (!csrf_ok()) { flash('Session expired, please try again.', 'bad'); go('/admin'); }
  $do = $_POST['do'] ?? ''; $id = (int)($_POST['id'] ?? 0);
  if (!$pdo) { flash('Database not connected.', 'bad'); go('/admin'); }
  if ($do === 'review_status' && in_array($_POST['status'] ?? '', ['approved','rejected','pending'], true)) { $pdo->prepare('UPDATE reviews SET status=? WHERE id=?')->execute([$_POST['status'], $id]); flash('Review updated.'); go('/admin?p=reviews&s='.urlencode($_POST['back'] ?? 'pending')); }
  if ($do === 'review_delete') { $pdo->prepare('DELETE FROM reviews WHERE id=?')->execute([$id]); flash('Review deleted.'); go('/admin?p=reviews&s='.urlencode($_POST['back'] ?? 'pending')); }
  if ($do === 'enq_status' && in_array($_POST['status'] ?? '', ['new','done'], true)) { $pdo->prepare('UPDATE enquiries SET status=? WHERE id=?')->execute([$_POST['status'], $id]); flash('Enquiry updated.'); go('/admin?p=enquiries&s='.urlencode($_POST['back'] ?? 'new')); }
  if ($do === 'enq_delete') { $pdo->prepare('DELETE FROM enquiries WHERE id=?')->execute([$id]); flash('Enquiry deleted.'); go('/admin?p=enquiries&s='.urlencode($_POST['back'] ?? 'new')); }
  if ($do === 'post_delete') { $pdo->prepare('DELETE FROM posts WHERE id=?')->execute([$id]); flash('Post deleted.'); go('/admin?p=posts'); }
  if ($do === 'post_save') {
    $title = field('title',200); $body = (string)($_POST['body'] ?? ''); $desc = field('description',300);
    $slug = slugify(field('slug',100) ?: $title); $date = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST['published_at'] ?? '') ? $_POST['published_at'] : date('Y-m-d');
    $status = ($_POST['status'] ?? '') === 'published' ? 'published' : 'draft'; $img = field('image_current',160); $alt = field('image_alt',200);
    if (!empty($_FILES['image']['tmp_name']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
      $f = $_FILES['image']; $info = @getimagesize($f['tmp_name']); $ok = $info && in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true) && $f['size'] <= 6*1024*1024;
      if ($ok) {
        $dir = __DIR__.'/assets/img/blog'; if (!is_dir($dir)) @mkdir($dir, 0755, true);
        $name = 'blog-'.date('Ymd').'-'.bin2hex(random_bytes(4)); $ext = [IMAGETYPE_JPEG=>'jpg', IMAGETYPE_PNG=>'png', IMAGETYPE_WEBP=>'webp'][$info[2]]; $saved = false;
        if (function_exists('imagewebp') && function_exists('imagecreatefromstring')) {
          $im = @imagecreatefromstring(file_get_contents($f['tmp_name']));
          if ($im) { if (imagesx($im) > 1400) { $im2 = imagescale($im, 1400); if ($im2) $im = $im2; } imagepalettetotruecolor($im); $saved = @imagewebp($im, "$dir/$name.webp", 80); if ($saved) $ext = 'webp'; }
        }
        if (!$saved) $saved = move_uploaded_file($f['tmp_name'], "$dir/$name.$ext");
        if ($saved) $img = "blog/$name.$ext"; else flash('Image could not be saved (check folder permissions).', 'bad');
      } else flash('Image must be JPG, PNG or WebP under 6 MB.', 'bad');
    }
    if ($title === '' || $desc === '' || trim($body) === '') { flash('Title, description and content are required.', 'bad'); $_SESSION['draft'] = $_POST; go('/admin?p=post&id='.$id); }
    $read = field('read_time',30) ?: max(1, (int)ceil(str_word_count(strip_tags($body))/200)).' min read'; $cat = field('category',60) ?: 'Public service';
    try {
      if ($id) { $pdo->prepare('UPDATE posts SET slug=?,title=?,description=?,category=?,read_time=?,image=?,image_alt=?,body=?,status=?,published_at=?,updated_at=? WHERE id=?')->execute([$slug,$title,$desc,$cat,$read,$img,$alt,$body,$status,$date,date('Y-m-d H:i:s'),$id]); }
      else { $pdo->prepare('INSERT INTO posts (slug,title,description,category,read_time,image,image_alt,body,status,published_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?)')->execute([$slug,$title,$desc,$cat,$read,$img,$alt,$body,$status,$date,date('Y-m-d H:i:s')]); }
      unset($_SESSION['draft']); flash($status === 'published' ? 'Post saved and published.' : 'Draft saved.'); go('/admin?p=posts');
    } catch (Throwable $ex) { flash('Could not save – is the URL slug already used?', 'bad'); $_SESSION['draft'] = $_POST; go('/admin?p=post&id='.$id); }
  }
  go('/admin');
}
/* ---- CSV export ---- */
if (($_GET['p'] ?? '') === 'export' && $pdo) {
  $t = ($_GET['t'] ?? '') === 'reviews' ? 'reviews' : 'enquiries';
  header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="'.$t.'-'.date('Ymd').'.csv"');
  $o = fopen('php://output','w'); fwrite($o, "\xEF\xBB\xBF"); $rows = $pdo->query("SELECT * FROM $t ORDER BY id DESC")->fetchAll();
  if ($rows) { fputcsv($o, array_keys($rows[0])); foreach ($rows as $r) { unset($r['ip_hash']); fputcsv($o, $r); } } exit;
}
/* ---- views ---- */
$p = $_GET['p'] ?? 'home'; $titles = ['home'=>'Dashboard','posts'=>'Blog posts','post'=>'Edit post','reviews'=>'Reviews','enquiries'=>'Enquiries'];
if (!isset($titles[$p])) $p = 'home';
function count_of($t, $w=''){ global $pdo; if (!$pdo) return 0; return (int)$pdo->query("SELECT COUNT(*) c FROM $t".($w ? " WHERE $w" : ''))->fetch()['c']; }
$pendingR = count_of('reviews', "status='pending'"); $newE = count_of('enquiries', "status='new'");
admin_head($titles[$p]); ?>
<div class="shell">
<aside class="side"><a class="logo" href="/admin"><img src="/assets/logo-mark.svg" width="40" height="40" alt=""><span>Satish Malhotra<small>Admin panel</small></span></a>
<nav>
<a href="/admin"<?= $p==='home'?' class="on"':'' ?>>▦ Dashboard</a>
<a href="/admin?p=posts"<?= in_array($p,['posts','post'])?' class="on"':'' ?>>✎ Blog posts</a>
<a href="/admin?p=reviews"<?= $p==='reviews'?' class="on"':'' ?>>★ Reviews<?= $pendingR ? '<b>'.$pendingR.'</b>' : '' ?></a>
<a href="/admin?p=enquiries"<?= $p==='enquiries'?' class="on"':'' ?>>✉ Enquiries<?= $newE ? '<b>'.$newE.'</b>' : '' ?></a>
<a href="/" target="_blank" rel="noopener">↗ View website</a>
<a href="/admin?logout=1">⏻ Sign out</a></nav></aside>
<main class="main"><header class="top"><h1><?= e($titles[$p]) ?></h1><span class="muted"><?= date('j M Y') ?></span></header>
<?php if (!empty($_SESSION['flash'])): [$fm,$ft] = $_SESSION['flash']; unset($_SESSION['flash']); ?><div class="note <?= e($ft) ?>"><?= e($fm) ?></div><?php endif; ?>
<?php if (!$pdo): ?><div class="note bad"><b>Database not connected.</b> Create <code>inc/db-config.php</code> on the server with your MySQL details (see db-config.sample.php).</div><?php endif;

if ($p === 'home' && $pdo): ?>
<div class="stats">
<a class="stat" href="/admin?p=posts"><b><?= count_of('posts') ?></b><span>Blog posts (<?= count_of('posts',"status='published'") ?> live)</span></a>
<a class="stat warn" href="/admin?p=reviews&s=pending"><b><?= $pendingR ?></b><span>Reviews waiting</span></a>
<a class="stat" href="/admin?p=reviews&s=approved"><b><?= count_of('reviews',"status='approved'") ?></b><span>Reviews published</span></a>
<a class="stat warn" href="/admin?p=enquiries&s=new"><b><?= $newE ?></b><span>New enquiries</span></a></div>
<div class="grid2"><section class="card"><h2>Latest enquiries</h2><?php $rows = $pdo->query('SELECT * FROM enquiries ORDER BY id DESC LIMIT 5')->fetchAll(); if (!$rows) echo '<p class="muted">Nothing yet.</p>'; foreach ($rows as $r): ?>
<div class="item"><b><?= e($r['name']) ?></b> <span class="tag"><?= e($r['kind']) ?></span><?= $r['needy'] ? ' <span class="tag g">free help</span>' : '' ?><p><?= e(trunc($r['message'],110)) ?></p><small><?= e($r['phone']) ?> · <?= e($r['created_at']) ?></small></div><?php endforeach; ?><a href="/admin?p=enquiries">All enquiries →</a></section>
<section class="card"><h2>Latest reviews</h2><?php $rows = $pdo->query('SELECT * FROM reviews ORDER BY id DESC LIMIT 5')->fetchAll(); if (!$rows) echo '<p class="muted">Nothing yet.</p>'; foreach ($rows as $r): ?>
<div class="item"><span class="stars"><?= stars($r['rating']) ?></span> <b><?= e($r['name']) ?></b> <span class="tag <?= $r['status']==='approved'?'g':($r['status']==='pending'?'o':'') ?>"><?= e($r['status']) ?></span><p><?= e(trunc($r['body'],110)) ?></p></div><?php endforeach; ?><a href="/admin?p=reviews">All reviews →</a></section></div>
<section class="card"><h2>Quick actions</h2><p><a class="btn" href="/admin?p=post&id=0">+ Write a new blog post</a> <a class="btn alt" href="/admin?p=export&t=enquiries">⬇ Export enquiries (CSV)</a> <a class="btn alt" href="/admin?p=export&t=reviews">⬇ Export reviews (CSV)</a></p></section>
<?php elseif ($p === 'posts' && $pdo): $rows = $pdo->query('SELECT id,slug,title,category,status,published_at FROM posts ORDER BY published_at DESC, id DESC')->fetchAll(); ?>
<p><a class="btn" href="/admin?p=post&id=0">+ New post</a></p>
<div class="card tbl"><table><thead><tr><th>Title</th><th>Category</th><th>Date</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><b><?= e($r['title']) ?></b><br><small class="muted">/blog/<?= e($r['slug']) ?></small></td><td><?= e($r['category']) ?></td><td><?= e($r['published_at']) ?></td>
<td><span class="tag <?= $r['status']==='published'?'g':'o' ?>"><?= e($r['status']) ?></span></td>
<td class="act"><a href="/admin?p=post&id=<?= $r['id'] ?>">Edit</a><?php if ($r['status']==='published'): ?><a href="/blog/<?= e($r['slug']) ?>" target="_blank" rel="noopener">View</a><?php endif; ?>
<form method="post" onsubmit="return confirm('Delete this post permanently?')"><?= csrf_field() ?><input type="hidden" name="do" value="post_delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="link bad">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div>
<?php elseif ($p === 'post' && $pdo): $id = (int)($_GET['id'] ?? 0); $row = [];
  if ($id) { $st = $pdo->prepare('SELECT * FROM posts WHERE id=?'); $st->execute([$id]); $row = $st->fetch() ?: []; }
  $d = $_SESSION['draft'] ?? null; unset($_SESSION['draft']);
  $v = function($k,$alt='') use ($d,$row){ return $d ? ($d[$k] ?? $alt) : ($row[$k] ?? $alt); }; ?>
<form method="post" enctype="multipart/form-data" class="card editor"><?= csrf_field() ?><input type="hidden" name="do" value="post_save"><input type="hidden" name="id" value="<?= $id ?>">
<label>Title *<input name="title" maxlength="200" required value="<?= e($v('title')) ?>"></label>
<div class="row"><label>URL slug <small class="muted">(auto from title if empty)</small><input name="slug" maxlength="100" value="<?= e($v('slug')) ?>" placeholder="why-public-trust-matters"></label>
<label>Category<input name="category" maxlength="60" value="<?= e($v('category','Public service')) ?>"></label></div>
<label>Short description * <small class="muted">(shown on Google &amp; the blog list, ~150 characters)</small><textarea name="description" rows="2" maxlength="300" required><?= e($d ? ($d['description'] ?? '') : ($row['description'] ?? '')) ?></textarea></label>
<div class="row"><label>Date<input type="date" name="published_at" value="<?= e($v('published_at',date('Y-m-d'))) ?>"></label>
<label>Read time <small class="muted">(auto if empty)</small><input name="read_time" maxlength="30" value="<?= e($v('read_time')) ?>" placeholder="4 min read"></label>
<label>Status<select name="status"><option value="published"<?= $v('status','draft')==='published'?' selected':'' ?>>Published (live)</option><option value="draft"<?= $v('status','draft')==='draft'?' selected':'' ?>>Draft (hidden)</option></select></label></div>
<div class="row"><label>Cover image <small class="muted">(JPG/PNG/WebP, max 6 MB)</small><input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
<label>Image description (alt text)<input name="image_alt" maxlength="200" value="<?= e($v('image_alt')) ?>" placeholder="Describe the photo for accessibility"></label></div>
<?php $cur = $d ? ($d['image_current'] ?? '') : ($row['image'] ?? ''); if ($cur): ?><p class="curimg"><img src="/assets/img/<?= e($cur) ?>" alt="" height="70"> Current image: <code><?= e($cur) ?></code></p><?php endif; ?><input type="hidden" name="image_current" value="<?= e($cur) ?>">
<label>Content * <small class="muted">HTML: use &lt;h2&gt; headings, &lt;p&gt; paragraphs, &lt;ul&gt;&lt;li&gt; lists, &lt;strong&gt;</small></label>
<div class="tools"><button type="button" data-ins="&lt;h2&gt;|&lt;/h2&gt;">H2 heading</button><button type="button" data-ins="&lt;p&gt;|&lt;/p&gt;">Paragraph</button><button type="button" data-ins="&lt;strong&gt;|&lt;/strong&gt;">Bold</button><button type="button" data-ins="&lt;em&gt;|&lt;/em&gt;">Italic</button><button type="button" data-ins="&lt;ul&gt;\n&lt;li&gt;|&lt;/li&gt;\n&lt;/ul&gt;">List</button><button type="button" data-ins="&lt;a href=&quot;https://&quot;&gt;|&lt;/a&gt;">Link</button></div>
<textarea id="body" name="body" rows="18" required><?= e($v('body')) ?></textarea>
<p style="margin-top:16px"><button class="btn">Save post</button> <a class="btn alt" href="/admin?p=posts">Cancel</a></p></form>
<script>document.querySelectorAll('[data-ins]').forEach(function(b){b.onclick=function(){var t=document.getElementById('body'),s=t.selectionStart,e=t.selectionEnd,sel=t.value.slice(s,e),tpl=b.dataset.ins.replace(/\\n/g,'\n'),i=tpl.indexOf('|');t.setRangeText(tpl.replace('|',sel),s,e,'end');t.focus();if(!sel)t.selectionStart=t.selectionEnd=s+i}})</script>
<?php elseif ($p === 'reviews' && $pdo): $s = in_array($_GET['s'] ?? '', ['pending','approved','rejected','all'], true) ? $_GET['s'] : 'pending';
  $st = $pdo->prepare('SELECT * FROM reviews'.($s==='all'?'':' WHERE status=?').' ORDER BY id DESC LIMIT 200'); $st->execute($s==='all'?[]:[$s]); $rows = $st->fetchAll(); ?>
<div class="tabs"><?php foreach (['pending'=>'Waiting','approved'=>'Published','rejected'=>'Rejected','all'=>'All'] as $k=>$l): ?><a href="/admin?p=reviews&s=<?= $k ?>"<?= $s===$k?' class="on"':'' ?>><?= $l ?></a><?php endforeach; ?><a class="r" href="/admin?p=export&t=reviews">⬇ CSV</a></div>
<?php if (!$rows) echo '<div class="card"><p class="muted">No reviews here.</p></div>'; foreach ($rows as $r): ?>
<article class="card rev"><div><span class="stars"><?= stars($r['rating']) ?></span> <b><?= e($r['name']) ?></b><?= $r['city'] ? ' · '.e($r['city']) : '' ?> <span class="tag <?= $r['status']==='approved'?'g':($r['status']==='pending'?'o':'') ?>"><?= e($r['status']) ?></span><small class="muted"> · <?= e($r['created_at']) ?></small>
<?php if ($r['title']): ?><h3><?= e($r['title']) ?></h3><?php endif; ?><p><?= nl2br(e($r['body'])) ?></p></div>
<div class="acts"><?php foreach (['approved'=>['Approve','g'],'rejected'=>['Reject','o'],'pending'=>['Set pending','']] as $st2=>$lc): if ($r['status']===$st2) continue; ?>
<form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="review_status"><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="status" value="<?= $st2 ?>"><input type="hidden" name="back" value="<?= e($s) ?>"><button class="btn sm <?= $lc[1] ?>"><?= $lc[0] ?></button></form><?php endforeach; ?>
<form method="post" onsubmit="return confirm('Delete this review?')"><?= csrf_field() ?><input type="hidden" name="do" value="review_delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="back" value="<?= e($s) ?>"><button class="btn sm bad">Delete</button></form></div></article><?php endforeach; ?>
<?php elseif ($p === 'enquiries' && $pdo): $s = in_array($_GET['s'] ?? '', ['new','done','all'], true) ? $_GET['s'] : 'new';
  $st = $pdo->prepare('SELECT * FROM enquiries'.($s==='all'?'':' WHERE status=?').' ORDER BY id DESC LIMIT 300'); $st->execute($s==='all'?[]:[$s]); $rows = $st->fetchAll(); ?>
<div class="tabs"><?php foreach (['new'=>'New','done'=>'Done','all'=>'All'] as $k=>$l): ?><a href="/admin?p=enquiries&s=<?= $k ?>"<?= $s===$k?' class="on"':'' ?>><?= $l ?></a><?php endforeach; ?><a class="r" href="/admin?p=export&t=enquiries">⬇ CSV</a></div>
<?php if (!$rows) echo '<div class="card"><p class="muted">No enquiries here.</p></div>'; foreach ($rows as $r): ?>
<article class="card rev"><div><b><?= e($r['name']) ?></b> <span class="tag"><?= e($r['kind']) ?></span> <?= $r['needy'] ? '<span class="tag g">free help</span> ' : '' ?><span class="tag <?= $r['status']==='new'?'o':'g' ?>"><?= e($r['status']) ?></span>
<p class="meta"><?php if ($r['phone']): ?>📞 <a href="tel:<?= e($r['phone']) ?>"><?= e($r['phone']) ?></a> · <a href="https://wa.me/<?= e(preg_replace('/\D/','',$r['phone'])) ?>" target="_blank" rel="noopener">WhatsApp</a><?php endif; ?><?= $r['email'] ? ' · '.e($r['email']) : '' ?><?= $r['place'] ? ' · '.e($r['place']) : '' ?></p>
<p class="meta"><?= e($r['topic']) ?><?= $r['mode'] ? ' · '.e($r['mode']) : '' ?><?= $r['pref_date'] ? ' · '.e($r['pref_date']).' '.e($r['pref_time']) : '' ?></p>
<p><?= nl2br(e($r['message'])) ?></p><small class="muted"><?= e($r['created_at']) ?></small></div>
<div class="acts"><form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="enq_status"><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="status" value="<?= $r['status']==='new'?'done':'new' ?>"><input type="hidden" name="back" value="<?= e($s) ?>"><button class="btn sm g"><?= $r['status']==='new' ? 'Mark done' : 'Reopen' ?></button></form>
<form method="post" onsubmit="return confirm('Delete this enquiry?')"><?= csrf_field() ?><input type="hidden" name="do" value="enq_delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="back" value="<?= e($s) ?>"><button class="btn sm bad">Delete</button></form></div></article><?php endforeach; ?>
<?php endif; ?></main></div></body></html>
