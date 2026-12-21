<?php
require __DIR__.'/inc/layout.php'; require __DIR__.'/inc/data.php'; require __DIR__.'/inc/db.php';
$crumbs=[['Reviews','/reviews']];
$flash=''; $err=''; $old=['name'=>'','city'=>'','rating'=>'5','title'=>'','body'=>''];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  foreach ($old as $k=>$_) $old[$k] = clean($_POST[$k] ?? $old[$k], $k==='body'?1000:120);
  $age = time() - (int)($_POST['ts'] ?? 0);
  if (!empty($_POST['website'])) { header('Location: /reviews?thanks=1'); exit; }       // honeypot
  elseif ($age < 4 || $age > 7200) $err = 'Please try again.';
  elseif ($old['name']==='' || mb_strlen($old['body'])<15) $err = 'Please enter your name and a review of at least 15 characters.';
  elseif ((int)$old['rating']<1 || (int)$old['rating']>5) $err = 'Please choose a star rating.';
  elseif (!db()) $err = 'Reviews are temporarily unavailable. Please try again later.';
  elseif (rate_limited('reviews', 3)) $err = 'Too many reviews from your network. Please try again in an hour.';
  else {
    db()->prepare('INSERT INTO reviews (name,city,rating,title,body,status,ip_hash,created_at) VALUES (?,?,?,?,?,?,?,?)')
        ->execute([$old['name'], $old['city'], (int)$old['rating'], $old['title'], $old['body'], 'pending', ip_hash(), date('Y-m-d H:i:s')]);
    header('Location: /reviews?thanks=1'); exit;
  }
}
$list = approved_reviews(50); $thanks = isset($_GET['thanks']);
page_start(['title'=>'Reviews & Testimonials | Satish Malhotra','desc'=>'Read reviews from people helped by Satish Malhotra, or share your own experience of his guidance and community work in Ludhiana, Punjab.','path'=>'/reviews','crumbs'=>$crumbs]);
page_hero('Reviews &amp; experiences','Words from <em>the people.</em>','Genuine experiences shared by people Satish Malhotra has guided or worked with. Every review is checked before it appears.',$crumbs);
?>
<section class="section"><div class="wrap split top">
  <div class="rv l">
    <p class="eyebrow"><i></i>Community voices</p><h2>What people <em>say.</em></h2>
    <?php if ($list): ?>
      <div class="rlist"><?php foreach ($list as $r): ?>
        <article class="review"><div class="rstars" aria-label="<?= (int)$r['rating'] ?> out of 5 stars"><?= stars($r['rating']) ?></div>
          <?php if ($r['title']): ?><h3><?= e($r['title']) ?></h3><?php endif; ?>
          <p><?= nl2br(e($r['body'])) ?></p>
          <footer><b><?= e($r['name']) ?></b><?= $r['city'] ? ' · '.e($r['city']) : '' ?> · <time datetime="<?= e(substr($r['created_at'],0,10)) ?>"><?= date('j M Y', strtotime($r['created_at'])) ?></time></footer></article>
      <?php endforeach; ?></div>
    <?php else: ?>
      <div class="answer"><p><strong>No reviews yet.</strong> Have you been guided or helped by Satish Malhotra, or worked with him in the community? Be the first to share your experience.</p></div>
    <?php endif; ?>
  </div>
  <div class="contact-card rv r" id="write">
    <h2>Write a review</h2>
    <?php if ($thanks): ?><div class="notice ok" role="status"><b>Thank you!</b> Your review has been received and will appear after a quick check.</div><?php endif; ?>
    <?php if ($err): ?><div class="notice bad" role="alert"><?= e($err) ?></div><?php endif; ?>
    <form method="post" action="/reviews#write" novalidate>
      <input type="hidden" name="ts" value="<?= time() ?>">
      <div class="hp" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
      <fieldset class="rate"><legend>Your rating *</legend>
        <?php for ($i=5;$i>=1;$i--): ?><input type="radio" id="s<?= $i ?>" name="rating" value="<?= $i ?>"<?= (int)$old['rating']===$i?' checked':'' ?>><label for="s<?= $i ?>" title="<?= $i ?> stars">★</label><?php endfor; ?>
      </fieldset>
      <label for="r-name">Your name *</label><input id="r-name" name="name" maxlength="80" required value="<?= e($old['name']) ?>" autocomplete="name">
      <label for="r-city">City / Country</label><input id="r-city" name="city" maxlength="80" value="<?= e($old['city']) ?>" placeholder="e.g. Ludhiana">
      <label for="r-title">Headline (optional)</label><input id="r-title" name="title" maxlength="120" value="<?= e($old['title']) ?>" placeholder="e.g. Clear guidance when I needed it">
      <label for="r-body">Your review *</label><textarea id="r-body" name="body" rows="5" maxlength="1000" required placeholder="Share your honest experience…"><?= e($old['body']) ?></textarea>
      <button class="btn btn-primary" type="submit">Submit review</button>
      <p style="font-size:13px;color:var(--muted);margin:14px 0 0">Only genuine experiences, please. Reviews are checked before publishing; abusive or false reviews are removed. Your phone/email is never asked for.</p>
    </form>
  </div>
</div></section>
<?php page_end();
