<?php
require __DIR__.'/inc/layout.php'; require __DIR__.'/inc/data.php';
$crumbs=[['FAQ','/faq']];
page_start(['title'=>'FAQ – Satish Malhotra, Ex-ADCP Punjab Police','desc'=>'Answers about Satish Malhotra: who he is, his Punjab Police career and awards, community work, free guidance for the poor and NRIs, and how to contact him.','path'=>'/faq','crumbs'=>$crumbs,'schema'=>[schema_faq($FAQS)]]);
page_hero('Frequently asked questions','Direct answers, <em>in plain words.</em>','Everything people most often ask about Satish Malhotra’s career, awards, social work and guidance services.',$crumbs);
?>
<section class="section"><div class="wrap" style="max-width:860px"><div class="faq">
<?php foreach($FAQS as $i=>$f): ?><details<?= $i===0?' open':'' ?>><summary><h2 style="font:inherit;display:inline"><?= e($f[0]) ?></h2></summary><div class="ans"><p><?= e($f[1]) ?></p></div></details><?php endforeach; ?>
</div>
<div class="cta rv" style="margin-top:50px"><div><h2 style="font-size:2rem">Still have a question?</h2><p>Call or write directly — guidance for the poor and needy is free.</p></div><div class="actions"><a class="btn btn-primary" href="/contact">Contact</a></div></div>
</div></section>
<?php page_end();
