<?php
require __DIR__.'/inc/layout.php'; require __DIR__.'/inc/data.php'; require __DIR__.'/inc/posts.php'; $POSTS = get_posts();
$slug = preg_replace('/[^a-z0-9-]/','', $_GET['slug'] ?? '');
if (!isset($POSTS[$slug])) { http_response_code(404); require __DIR__.'/404.php'; exit; }
$p = $POSTS[$slug]; $path='/blog/'.$slug;
$crumbs=[['Blog','/blogs'],[$p['title'],$path]];
$art=['@type'=>'BlogPosting','@id'=>url($path).'#article','mainEntityOfPage'=>['@id'=>url($path).'#webpage'],'headline'=>$p['title'],'description'=>$p['desc'],
 'image'=>[url('/assets/img/'.($p['img'] ?: 'og-image.jpg'))],'datePublished'=>$p['date'],'dateModified'=>substr($p['updated'] ?? $p['date'],0,10),'inLanguage'=>'en-IN','articleSection'=>$p['cat'],
 'author'=>['@id'=>url('/#person')],'publisher'=>['@id'=>url('/#person')],'wordCount'=>str_word_count(strip_tags($p['body'])),'about'=>['@id'=>url('/#person')]];
$extra=[$art];
if ($slug==='how-to-prepare-for-police-and-legal-guidance') {
  $extra[]=['@type'=>'HowTo','name'=>'How to prepare before seeking police or legal guidance','description'=>$p['desc'],'step'=>[
    ['@type'=>'HowToStep','position'=>1,'name'=>'Write the facts in order','text'=>'Prepare a one-page timeline of what happened, when, where and who was involved.'],
    ['@type'=>'HowToStep','position'=>2,'name'=>'Gather your documents','text'=>'Collect FIRs, complaints, notices, orders, identity proof and supporting messages or receipts.'],
    ['@type'=>'HowToStep','position'=>3,'name'=>'Note what has already been done','text'=>'List offices approached, officers met, receipt numbers and outcomes so far.'],
    ['@type'=>'HowToStep','position'=>4,'name'=>'Decide what you need','text'=>'Be clear whether you need procedure explained, direction on whom to approach, or help being heard.'],
    ['@type'=>'HowToStep','position'=>5,'name'=>'Reach out with a short summary','text'=>'Call or WhatsApp +91 97796 91011 or email malhotra0771@gmail.com with your summary.']]];
}
page_start(['title'=>(strlen($p['title'])>42 ? $p['title'] : $p['title'].' | Satish Malhotra'),'desc'=>$p['desc'],'path'=>$path,'type'=>'article','crumbs'=>$crumbs,'published'=>$p['date'],'modified'=>substr($p['updated'] ?? $p['date'],0,10),'image'=>'/assets/img/'.($p['img'] ?: 'og-image.jpg'),'schema'=>$extra]);
?>
<section class="page-hero"><div class="wrap"><?php breadcrumbs($crumbs); ?><p class="eyebrow"><i></i><?= e($p['cat']) ?></p><h1 style="font-size:clamp(2rem,4.4vw,3.4rem)"><?= e($p['title']) ?></h1>
<div class="meta"><span>By <a href="/about" style="color:#fff">Satish Malhotra</a></span><span>Published <time datetime="<?= $p['date'] ?>"><?= date('j F Y', strtotime($p['date'])) ?></time></span><span>Updated <time datetime="<?= $p['date'] ?>"><?= date('j F Y', strtotime($p['date'])) ?></time></span><span><?= e($p['read']) ?></span></div></div></section>
<section class="section"><div class="wrap"><article class="article">
  <?php if (!empty($p['img'])): ?><?= img($p['img'],$p['imgalt'] ?: $p['title'],'',false) ?><?php endif; ?>
  <?= $p['body'] ?>
  <aside class="byline"><?= img('portrait.webp','Satish Malhotra') ?><p><strong>Satish Malhotra</strong> — Ex-ADCP, Punjab Police; Ex-Spokesperson, BJP Punjab; Ex-Karyakarni, Punjab BJP. Based in Ludhiana. <a href="/about">About the author →</a></p></aside>
  <p class="disclaimer">General information only; not legal advice or a substitute for a practising advocate. See <a href="/terms">terms &amp; disclaimer</a>.</p>
  <h2>Keep reading</h2>
  <div class="cards"><?php foreach($POSTS as $s=>$o){ if($s===$slug) continue; ?><a class="post-card" href="/blog/<?= $s ?>"><div class="pc"><small><?= e($o['cat']) ?></small><h3><?= e($o['title']) ?></h3><span class="more">Read →</span></div></a><?php } ?></div>
</article></div></section>
<?php page_end();
