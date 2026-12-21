<?php
// ---- Site-wide configuration ----------------------------------------------
define('SITE_URL', 'https://satishmalhotraofficial.in');   // canonical origin (no trailing slash)
define('SITE_NAME', 'Satish Malhotra');
define('SITE_TAGLINE', 'Ex-ADCP, Punjab Police · Ex-Spokesperson, BJP Punjab · Ex-Karyakarni, Punjab BJP');
define('GA_ID', '');            // e.g. 'G-XXXXXXXXXX'  -> Google Analytics 4 is injected only when set
define('GSC_VERIFY', '');       // Google Search Console HTML-tag verification token
define('BING_VERIFY', '');      // Bing Webmaster Tools verification token
define('INDEXNOW_KEY', 'b7e2c91d4f6a48e0a35d7c1f92e8b604'); // key file: /b7e2c91d4f6a48e0a35d7c1f92e8b604.txt
define('YT_CHANNEL_ID', 'UCZDUZuEBoWNCPrjJOGoqQ0Q');
define('YT_URL', 'https://www.youtube.com/@satishmalhotraofficial');
define('FB_URL', 'https://www.facebook.com/satishmalhotrapage/');
define('FB_PAGE_ID', '');       // optional: Facebook Page ID + token => exact latest 3 posts as cards (else the Page Plugin feed is shown)
define('FB_TOKEN', '');         // optional: long-lived Page access token (keep private)
define('SITE_UPDATED', '2026-12-21');

$PROFILE = [
  'name'     => 'Satish Malhotra',
  'role'     => 'Ex-ADCP, Punjab Police',
  'phone'    => '+91 97796 91011',
  'tel'      => '+919779691011',
  'wa'       => '919779691011',
  'email'    => 'malhotra0771@gmail.com',
  'city'     => 'Ludhiana',
  'region'   => 'Punjab',
  'country'  => 'IN',
  'location' => 'Ludhiana, Punjab, India',
];

$NAV = [
  ['About','/about'], ['Career','/career'], ['Community','/community'],
  ['Media','/media'], ['Journey','/journey'], ['Blog','/blogs'], ['Contact','/contact'],
];

function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function url($path=''){ return SITE_URL . ($path === '/' ? '/' : $path); }

/** <img> with intrinsic width/height (prevents layout shift). */
function img($file, $alt, $class='', $lazy=true, $sizes='(max-width:700px) 100vw, 600px'){
  static $cache = [];
  $path = __DIR__ . '/../assets/img/' . $file;
  if (!isset($cache[$file])) { $cache[$file] = @getimagesize($path) ?: [1200, 900]; }
  [$w, $h] = $cache[$file];
  return '<img src="/assets/img/'.e($file).'" alt="'.e($alt).'" width="'.$w.'" height="'.$h.'"'
    .($class ? ' class="'.e($class).'"' : '')
    .($lazy ? ' loading="lazy" decoding="async"' : ' fetchpriority="high" decoding="async"').'>';
}
