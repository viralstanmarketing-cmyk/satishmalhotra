<?php
require __DIR__.'/inc/config.php';
http_response_code(503); header('Retry-After: 86400'); header('X-Robots-Tag: noindex, nofollow'); header('Cache-Control: no-store');
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Satish Malhotra – Website Under Maintenance</title><meta name="robots" content="noindex,nofollow"><link rel="icon" href="/favicon.ico">
<style>
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;font:16px/1.6 system-ui,Segoe UI,Roboto,sans-serif;color:#1c2233;background:linear-gradient(180deg,#fff1e0 0%,#fff 48%,#e4f4ea 100%)}
.box{max-width:560px;width:100%;text-align:center;background:#fff;border-radius:22px;padding:40px 28px;box-shadow:0 24px 60px rgba(13,42,138,.12);position:relative;overflow:hidden}
.box:before,.box:after{content:"";position:absolute;left:0;right:0;height:8px}.box:before{top:0;background:linear-gradient(90deg,#ff9933 33%,#fff 33% 66%,#138808 66%)}
.box:after{bottom:0;background:linear-gradient(90deg,#ff9933 33%,#e8eaf2 33% 66%,#138808 66%)}
img{width:84px;height:84px;animation:spin 18s linear infinite}@keyframes spin{to{transform:rotate(360deg)}}
h1{margin:14px 0 4px;font-size:28px;color:#0d2a8a}.sub{color:#6b7385;margin:0 0 18px}
.pill{display:inline-block;background:#fdebd3;color:#a35a00;padding:4px 14px;border-radius:99px;font-weight:600;font-size:13px;margin-bottom:14px}
.help{margin-top:22px;padding:16px;border-radius:14px;background:#e8f5ee;color:#0f5a3a;font-weight:600}
.help a{color:#0d2a8a}.btn{display:inline-block;margin-top:10px;background:#138808;color:#fff;text-decoration:none;padding:10px 20px;border-radius:10px}
</style></head><body><main class="box">
<img src="/assets/logo-mark.svg" alt="Satish Malhotra emblem" width="84" height="84">
<h1>Satish Malhotra</h1><p class="sub">Ex-ADCP, Punjab Police · Ludhiana</p>
<span class="pill">Website under maintenance</span>
<p>Our website is being updated and will be back very soon. Thank you for your patience.</p>
<div class="help">⚖ Need justice? Contact Satish Malhotra — advice is free.<br>
Call / WhatsApp <a href="tel:<?= e($PROFILE['tel'] ?? '+919779691011') ?>">+91 97796 91011</a><br>
<a class="btn" href="https://wa.me/919779691011">WhatsApp now</a></div>
</main></body></html>
