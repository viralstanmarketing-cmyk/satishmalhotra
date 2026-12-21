<?php
require __DIR__.'/inc/layout.php'; require __DIR__.'/inc/data.php';
$crumbs=[['Editorial Policy','/editorial-policy']];
page_start(['title'=>'Editorial Policy – How This Website Sources and Verifies Information','desc'=>'How satishmalhotraofficial.in sources, verifies, dates and corrects information about Satish Malhotra.','path'=>'/editorial-policy','crumbs'=>$crumbs]);
page_hero('Trust','Editorial <em>policy.</em>','How the information on this website is sourced, checked and corrected.',$crumbs);
?>
<section class="section"><div class="wrap legal">
<h2>Ownership &amp; authorship</h2><p>This is the official website of Satish Malhotra. Content is prepared from his own documents, résumés, service records and press clippings, and is reviewed by him before publication.</p>
<h2>Sources</h2><ul><li>Personal and service documents supplied by Satish Malhotra</li><li>Newspaper reports and photographs from his press archive (see <a href="/media">Media</a>)</li><li>Awards, offices and dates are stated as recorded in those documents</li></ul>
<h2>Accuracy &amp; corrections</h2><p>We aim to state only facts that can be traced to a document or press report. Where a figure is approximate (for example, community-size estimates), it is labelled. To report an error, email <a href="mailto:<?= e($PROFILE['email']) ?>"><?= e($PROFILE['email']) ?></a>; verified corrections are made promptly and the “last updated” date is revised.</p>
<h2>Dates</h2><p>Blog posts and pages show publication and update dates. The site was last updated on <?= date('j F Y', strtotime(SITE_UPDATED)) ?>.</p>
<h2>Opinions &amp; guidance</h2><p>Blog posts are personal reflections and general information. They are not legal advice. See the <a href="/terms">terms &amp; disclaimer</a>.</p>
<h2>Independence</h2><p>This website is a personal site. It is not an official publication of Punjab Police, the Government of Punjab or any political party.</p>
</div></section>
<?php page_end();
