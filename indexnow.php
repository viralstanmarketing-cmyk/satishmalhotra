<?php
// Run after publishing:  php indexnow.php   -> notifies Bing/Yandex/others (IndexNow) of all URLs in the sitemap.
require __DIR__.'/inc/config.php';
$xml = @file_get_contents(SITE_URL.'/sitemap.xml'); if (!$xml) exit("Could not read sitemap\n");
preg_match_all('#<loc>(.*?)</loc>#', $xml, $m);
$payload = json_encode(['host'=>parse_url(SITE_URL, PHP_URL_HOST),'key'=>INDEXNOW_KEY,'keyLocation'=>SITE_URL.'/'.INDEXNOW_KEY.'.txt','urlList'=>array_values(array_unique($m[1]))]);
$ctx = stream_context_create(['http'=>['method'=>'POST','header'=>"Content-Type: application/json; charset=utf-8\r\n",'content'=>$payload,'ignore_errors'=>true]]);
file_get_contents('https://api.indexnow.org/indexnow', false, $ctx);
echo $http_response_header[0] ?? 'no response', "\n";
