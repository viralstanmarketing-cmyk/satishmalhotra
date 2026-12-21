<?php
require __DIR__.'/inc/layout.php'; require __DIR__.'/inc/data.php';
$crumbs=[['Terms & Disclaimer','/terms']];
page_start(['title'=>'Terms & Disclaimer | Satish Malhotra','desc'=>'Terms of use and disclaimer for satishmalhotraofficial.in, including the nature of the free guidance offered.','path'=>'/terms','crumbs'=>$crumbs]);
page_hero('Legal','Terms &amp; <em>disclaimer.</em>','Last updated '.date('j F Y', strtotime(SITE_UPDATED)).'.',$crumbs);
?>
<section class="section"><div class="wrap legal">
<h2>Use of this website</h2><p>The content is provided for general information about Satish Malhotra and his public work. Text, photographs and press clippings may not be reproduced commercially without permission.</p>
<h2>Guidance is not legal representation</h2><p>Satish Malhotra offers free basic guidance on police, legal and grievance matters based on his experience and legal education. This guidance is informational only. It is not legal advice, does not create a lawyer–client relationship and is not a substitute for a practising advocate or the decision of a court or authority.</p>
<h2>No official capacity</h2><p>This is a personal website. Satish Malhotra writes in his private capacity as a retired officer and public figure; the site is not an official page of Punjab Police, the Government of Punjab or any political party.</p>
<h2>Third-party content</h2><p>Newspaper clippings belong to their respective publishers and are shown for reference. We are not responsible for external sites we link to.</p>
<h2>Changes</h2><p>These terms may be updated; the date above shows the latest revision.</p>
</div></section>
<?php page_end();
