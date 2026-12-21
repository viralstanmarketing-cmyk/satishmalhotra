<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/schema.php';

/**
 * $p keys: title, desc, path, type(website|article|profile), crumbs[[name,path]], schema[], image, preload,
 *          published, modified, noindex, bodyClass
 */
function page_start(array $p){
  global $NAV;
  $path = $p['path'] ?? '/';
  $canon = url($path);
  $title = $p['title'];
  $desc  = $p['desc'];
  $img   = url($p['image'] ?? '/assets/img/og-image.jpg');
  $type  = $p['type'] ?? 'website';
  $crumbs = array_merge([['Home','/']], $p['crumbs'] ?? []);
  $nodes = [schema_person(), schema_website(), schema_org()];
  $wpType = $p['wpType'] ?? ($path==='/about' ? 'ProfilePage' : ($path==='/contact' ? 'ContactPage' : ($type==='article' ? 'WebPage' : 'WebPage')));
  $nodes[] = ['@type'=>$wpType,'@id'=>$canon.'#webpage','url'=>$canon,'name'=>$title,'description'=>$desc,'inLanguage'=>'en-IN',
    'isPartOf'=>['@id'=>url('/#website')],'about'=>['@id'=>url('/#person')],'primaryImageOfPage'=>['@type'=>'ImageObject','url'=>$img],
    'datePublished'=>$p['published'] ?? '2026-12-21','dateModified'=>$p['modified'] ?? SITE_UPDATED,
    'breadcrumb'=>['@id'=>$canon.'#breadcrumb']]
    + ($wpType==='ProfilePage' ? ['mainEntity'=>['@id'=>url('/#person')]] : []);
  if ($path !== '/') { $b = schema_breadcrumb($crumbs); $b['@id']=$canon.'#breadcrumb'; $nodes[] = $b; }
  foreach (($p['schema'] ?? []) as $n) $nodes[] = $n;
  ?>
<!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="author" content="Satish Malhotra">
<meta name="robots" content="<?= !empty($p['noindex']) ? 'noindex,follow' : 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1' ?>">
<meta name="theme-color" content="#0f5a3a">
<meta name="geo.region" content="IN-PB"><meta name="geo.placename" content="Ludhiana">
<link rel="canonical" href="<?= e($canon) ?>">
<link rel="alternate" hreflang="en-IN" href="<?= e($canon) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e($canon) ?>">
<link rel="sitemap" type="application/xml" href="/sitemap.xml">
<link rel="icon" href="/favicon.ico" sizes="48x48"><link rel="icon" type="image/svg+xml" href="/assets/logo-mark.svg"><link rel="icon" type="image/png" href="/assets/icon-512.png" sizes="512x512">
<link rel="apple-touch-icon" href="/assets/apple-touch-icon.png">
<link rel="manifest" href="/manifest.webmanifest">
<?php if (GSC_VERIFY): ?><meta name="google-site-verification" content="<?= e(GSC_VERIFY) ?>"><?php endif; ?>
<?php if (BING_VERIFY): ?><meta name="msvalidate.01" content="<?= e(BING_VERIFY) ?>"><?php endif; ?>
<meta property="og:site_name" content="Satish Malhotra">
<meta property="og:locale" content="en_IN">
<meta property="og:type" content="<?= $type==='article' ? 'article' : ($type==='profile' ? 'profile' : 'website') ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($canon) ?>">
<meta property="og:image" content="<?= e($img) ?>">
<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Satish Malhotra – Ex-ADCP Punjab Police, Ludhiana">
<?php if ($type==='article'): ?><meta property="article:published_time" content="<?= e($p['published']) ?>"><meta property="article:modified_time" content="<?= e($p['modified'] ?? $p['published']) ?>"><meta property="article:author" content="<?= e(url('/about')) ?>"><?php endif; ?>
<?php if ($type==='profile'): ?><meta property="profile:first_name" content="Satish"><meta property="profile:last_name" content="Malhotra"><?php endif; ?>
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($title) ?>">
<meta name="twitter:description" content="<?= e($desc) ?>">
<meta name="twitter:image" content="<?= e($img) ?>">
<meta name="twitter:image:alt" content="Satish Malhotra – Ex-ADCP Punjab Police, Ludhiana">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" onload="this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"></noscript>
<?php if (!empty($p['preload'])): ?><link rel="preload" as="image" href="<?= e($p['preload']) ?>" fetchpriority="high"><?php endif; ?>
<link rel="stylesheet" href="/assets/css/site.css?v=<?= filemtime(__DIR__."/../assets/css/site.css") ?>">
<?= jsonld($nodes) . "\n" ?>
<?php if (GA_ID): ?><script async src="https://www.googletagmanager.com/gtag/js?id=<?= e(GA_ID) ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','<?= e(GA_ID) ?>');</script><?php endif; ?>
</head>
<body class="<?= e($p['bodyClass'] ?? '') ?>">
<a class="skip" href="#main">Skip to content</a>
<div class="progress" aria-hidden="true"><i></i></div>
<div class="tricolour" aria-hidden="true"><i></i><i></i><i></i></div>
<header class="site-header" id="top">
  <div class="header-inner">
    <a class="brand" href="/" aria-label="Satish Malhotra – Home"><img class="emblem" src="/assets/logo-mark.svg" width="50" height="50" alt=""><em>Satish Malhotra<small>Ex-ADCP · Punjab Police</small></em></a>
    <nav id="nav" aria-label="Primary">
      <?php foreach ($NAV as $n): $on = ($path === $n[1] || ($n[1]==='/blogs' && strpos($path,'/blog')===0)); ?>
        <a href="<?= $n[1] ?>"<?= $on ? ' aria-current="page" class="on"' : '' ?>><?= e($n[0]) ?></a>
      <?php endforeach; ?>
      <a class="m-only" href="/consultation">Book consultation</a>
    </nav>
    <a class="nav-cta" href="/consultation">Book consultation <span aria-hidden="true">↗</span></a>
    <button class="menu-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="nav"><span></span><span></span><span></span></button>
  </div>
</header>
<main id="main">
<?php }
function breadcrumbs(array $crumbs){
  echo '<nav class="crumbs" aria-label="Breadcrumb"><ol><li><a href="/">Home</a></li>';
  $last = count($crumbs)-1;
  foreach ($crumbs as $i=>$c) echo $i===$last ? '<li aria-current="page">'.e($c[0]).'</li>' : '<li><a href="'.e($c[1]).'">'.e($c[0]).'</a></li>';
  echo '</ol></nav>';
}
function page_hero($eyebrow, $h1, $lead, $crumbs){
  echo '<section class="page-hero"><div class="wrap">'; breadcrumbs($crumbs);
  echo '<p class="eyebrow"><i></i>'.$eyebrow.'</p><h1>'.$h1.'</h1><p class="lead">'.e($lead).'</p></div></section>';
}
function page_end(){
  global $PROFILE; ?>
</main>
<footer class="site-footer"><div class="tri-bar" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="wrap footer-main">
    <div class="footer-brand">
      <a class="brand" href="/" aria-label="Satish Malhotra – Home"><img class="emblem" src="/assets/logo-mark.svg" width="50" height="50" alt=""><em>Satish Malhotra<small>Ex-ADCP · Punjab Police</small></em></a>
      <p>Ex-ADCP, Punjab Police<br>Ex-Spokesperson, BJP Punjab · Ex-Karyakarni, Punjab BJP<br>Public service, community welfare and free basic guidance from Ludhiana, Punjab.</p>
      <address><a href="tel:<?= e($PROFILE['tel']) ?>"><?= e($PROFILE['phone']) ?></a><br><a href="mailto:<?= e($PROFILE['email']) ?>"><?= e($PROFILE['email']) ?></a><br><?= e($PROFILE['location']) ?></address>
      <p class="social"><a href="<?= e(YT_URL) ?>" target="_blank" rel="noopener me">YouTube</a><a href="<?= e(FB_URL) ?>" target="_blank" rel="noopener me">Facebook</a></p>
    </div>
    <div class="footer-links">
      <div><b>Explore</b><a href="/about">About</a><a href="/career">Police career</a><a href="/community">Community work</a><a href="/journey">My journey</a></div>
      <div><b>Resources</b><a href="/media">Press &amp; media</a><a href="/blogs">Blog</a><a href="/faq">FAQ</a><a href="/documents/Mr_Satish_Malhotra_Resume_1.pdf" download>Resume (PDF)</a></div>
      <div><b>Trust</b><a href="/consultation">Book consultation</a><a href="/reviews">Reviews &amp; write a review</a><a href="/contact">Contact</a><a href="/editorial-policy">Editorial policy</a><a href="/privacy-policy">Privacy policy</a><a href="/terms">Terms &amp; disclaimer</a></div>
    </div>
  </div>
  <div class="wrap footer-bottom"><span>© <?= date('Y') ?> Satish Malhotra. All rights reserved.</span><span>Website last updated <time datetime="<?= SITE_UPDATED ?>"><?= date('j F Y', strtotime(SITE_UPDATED)) ?></time> · <a href="/sitemap.xml">Sitemap</a> · <a href="/llms.txt">llms.txt</a></span></div>
</footer>
<a class="wa-float" href="https://wa.me/<?= e($PROFILE['wa']) ?>?text=Namaste%20Satish%20Malhotra%20ji%2C" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><path fill="#fff" d="M20 4H4a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h3v3.5L11.5 19H20a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Z"/></svg></a>
<script src="/assets/js/site.js?v=<?= filemtime(__DIR__."/../assets/js/site.js") ?>" defer></script>
</body>
</html>
<?php }
