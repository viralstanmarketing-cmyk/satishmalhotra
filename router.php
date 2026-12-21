<?php // Local dev router:  php -S localhost:8000 router.php   (mimics .htaccess)
$u = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (is_file(__DIR__.'/maintenance.on') && !preg_match('#^/(maintenance\.php|admin|assets/|favicon\.ico)#', $u)) { require __DIR__.'/maintenance.php'; return; }
if ($u !== '/' && is_file(__DIR__ . $u)) return false;
$map = ['/robots.txt'=>'robots.php','/sitemap.xml'=>'sitemap.php','/llms.txt'=>'llms.php','/llms-full.txt'=>'llms-full.php'];
if (isset($map[$u])) { require __DIR__.'/'.$map[$u]; return; }
if (preg_match('#^/blog/([a-z0-9-]+)/?$#', $u, $m)) { $_GET['slug']=$m[1]; require __DIR__.'/post.php'; return; }
if ($u === '/') { require __DIR__.'/index.php'; return; }
$f = __DIR__ . rtrim($u,'/') . '.php';
if (is_file($f)) { require $f; return; }
http_response_code(404); require __DIR__.'/404.php';
