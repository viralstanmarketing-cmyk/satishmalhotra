<?php
require_once __DIR__.'/inc/layout.php'; require_once __DIR__.'/inc/data.php';
http_response_code(404);
page_start(['title'=>'Page not found | Satish Malhotra','desc'=>'The page you are looking for could not be found.','path'=>'/404','noindex'=>true,'crumbs'=>[['Not found','/404']]]);
?>
<section class="section" style="min-height:60vh"><div class="wrap" style="text-align:center;max-width:680px">
<p class="eyebrow" style="justify-content:center"><i></i>Error 404</p><h1>This page <em>wandered off.</em></h1>
<p class="lead" style="margin:20px auto 30px">The page may have moved. Try one of these instead.</p>
<div class="actions" style="justify-content:center"><a class="btn btn-primary" href="/">Home</a><a class="btn btn-ghost" href="/about">About</a><a class="btn btn-ghost" href="/contact">Contact</a></div>
</div></section>
<?php page_end();
