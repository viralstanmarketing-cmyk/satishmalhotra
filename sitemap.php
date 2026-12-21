<?php
require __DIR__.'/inc/config.php'; require __DIR__.'/inc/data.php'; require __DIR__.'/inc/posts.php'; $POSTS = get_posts();
header('Content-Type: application/xml; charset=utf-8');
$pages = [['/',1.0,'weekly'],['/about',.9,'monthly'],['/career',.9,'monthly'],['/community',.8,'monthly'],['/media',.7,'monthly'],['/journey',.7,'monthly'],['/blogs',.8,'weekly'],['/faq',.8,'monthly'],['/consultation',.9,'monthly'],['/reviews',.6,'weekly'],['/contact',.8,'yearly'],['/editorial-policy',.3,'yearly'],['/privacy-policy',.3,'yearly'],['/terms',.3,'yearly']];
foreach ($POSTS as $slug=>$p) $pages[] = ['/blog/'.$slug,.7,'monthly',$p['date']];
echo '<?xml version="1.0" encoding="UTF-8"?>'."\n";
?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1" xmlns:xhtml="http://www.w3.org/1999/xhtml">
<?php foreach ($pages as $p): ?>
  <url><loc><?= SITE_URL.($p[0]==='/'?'/':$p[0]) ?></loc><lastmod><?= $p[3] ?? SITE_UPDATED ?></lastmod><changefreq><?= $p[2] ?></changefreq><priority><?= number_format($p[1],1) ?></priority>
    <xhtml:link rel="alternate" hreflang="en-IN" href="<?= SITE_URL.($p[0]==='/'?'/':$p[0]) ?>"/>
<?php if ($p[0]==='/'): ?>    <image:image><image:loc><?= SITE_URL ?>/assets/img/og-image.jpg</image:loc><image:title>Satish Malhotra – Ex-ADCP Punjab Police</image:title></image:image>
<?php endif; if ($p[0]==='/community') foreach ($PHOTOS['kusht'] as $ph): ?>    <image:image><image:loc><?= SITE_URL ?>/assets/img/<?= $ph[0] ?></image:loc><image:caption><?= e($ph[2]) ?></image:caption></image:image>
<?php endforeach; if ($p[0]==='/media') foreach ($PHOTOS['press'] as $ph): ?>    <image:image><image:loc><?= SITE_URL ?>/assets/img/<?= $ph[0] ?></image:loc><image:caption><?= e($ph[2]) ?></image:caption></image:image>
<?php endforeach; ?>  </url>
<?php endforeach; ?>
</urlset>
