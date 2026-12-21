<?php
require __DIR__.'/inc/layout.php'; require __DIR__.'/inc/data.php';
$crumbs=[['Privacy Policy','/privacy-policy']];
page_start(['title'=>'Privacy Policy | Satish Malhotra','desc'=>'How satishmalhotraofficial.in handles personal data, analytics, cookies and enquiries.','path'=>'/privacy-policy','crumbs'=>$crumbs]);
page_hero('Legal','Privacy <em>policy.</em>','Last updated '.date('j F Y', strtotime(SITE_UPDATED)).'.',$crumbs);
?>
<section class="section"><div class="wrap legal">
<h2>What we collect</h2><p>This website has no accounts and stores no form data. The enquiry form on the Contact page opens your own email app; the details you type are sent only if you send that email.</p>
<h2>Analytics &amp; cookies</h2><p>We may use privacy-conscious analytics (such as Google Analytics 4 or Bing/Google Search tools) to understand aggregate traffic — pages viewed, device type and approximate region. These tools may set cookies. You can block cookies in your browser settings.</p>
<h2>Third-party services</h2><p>Fonts are loaded from Google Fonts, the Contact page embeds Google Maps, and the WhatsApp button links to WhatsApp. These providers have their own privacy policies.</p>
<h2>Your enquiries</h2><p>If you email or call Satish Malhotra, your details are used only to respond to you and are not sold or shared.</p>
<h2>Contact</h2><p>For privacy questions write to <a href="mailto:<?= e($PROFILE['email']) ?>"><?= e($PROFILE['email']) ?></a>.</p>
</div></section>
<?php page_end();
