<?php
require __DIR__.'/inc/layout.php'; require __DIR__.'/inc/data.php'; require __DIR__.'/inc/posts.php'; $POSTS = get_posts();
$crumbs=[['Blog','/blogs']];
$list=['@type'=>'ItemList','itemListElement'=>[]]; $i=1; foreach($POSTS as $s=>$p){ $list['itemListElement'][]=['@type'=>'ListItem','position'=>$i++,'url'=>url('/blog/'.$s),'name'=>$p['title']]; }
page_start(['title'=>'Blog – Reflections from a Life of Service | Satish Malhotra','desc'=>'Stories, values and practical guidance from Satish Malhotra on public trust, compassion, rural roots and preparing for police or legal guidance.','path'=>'/blogs','crumbs'=>$crumbs,'wpType'=>'CollectionPage','schema'=>[$list]]);
page_hero('Blog &amp; thoughts','Reflections from <em>a life of service.</em>','Stories, values and lessons from public service, community welfare and Punjab’s people.',$crumbs);
?>
<section class="section"><div class="wrap"><div class="cards c3">
<?php foreach($POSTS as $s=>$p): ?>
  <a class="post-card rv" href="/blog/<?= $s ?>"><?php if (!empty($p['img'])): ?><?= img($p['img'],$p['imgalt'] ?: $p['title']) ?><?php endif; ?><div class="pc"><small><?= e($p['cat']) ?> · <?= e($p['read']) ?></small><h2><?= e($p['title']) ?></h2><p><?= e($p['desc']) ?></p><span class="more">Read article →</span></div></a>
<?php endforeach; ?>
</div></div></section>
<?php page_end();
