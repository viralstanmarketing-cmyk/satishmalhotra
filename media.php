<?php
require __DIR__.'/inc/layout.php'; require __DIR__.'/inc/data.php';
$crumbs=[['Media & Press','/media']];
$imgs=[]; foreach($PHOTOS['press'] as $p){ $imgs[]=['@type'=>'ImageObject','contentUrl'=>url('/assets/img/'.$p[0]),'name'=>$p[2],'description'=>$p[1],'creditText'=>'Press coverage of Satish Malhotra','author'=>['@id'=>url('/#person')]]; }
page_start(['title'=>'Media & Press Coverage | Satish Malhotra','desc'=>'Newspaper reports on Satish Malhotra: Governor of Assam felicitation, Rocball federation, BJP, Khatri Arora Samaj and public service in Ludhiana.','path'=>'/media','crumbs'=>$crumbs,'wpType'=>'CollectionPage','schema'=>$imgs]);
page_hero('Media &amp; public recognition','Seen, heard and <em>recognised.</em>','Leading newspapers and media organisations have regularly covered Satish Malhotra’s public service, humanitarian initiatives, political activity and community programmes.',$crumbs);
?>
<section class="section"><div class="wrap">
  <div class="head rv"><p class="eyebrow"><i></i>Press highlights</p><h2>Newspaper <em>coverage.</em></h2><p>Click any clipping to enlarge. Reports appear in Punjabi and Hindi dailies from Ludhiana and across Punjab.</p></div>
  <?php gallery($PHOTOS['press'],'gallery press'); ?>
</div></section>
<section class="section cream"><div class="wrap">
  <div class="head rv"><p class="eyebrow"><i></i>Coverage themes</p><h2>What the press <em>has reported.</em></h2></div>
  <div class="cards c3">
    <div class="card rv"><h3>Humanitarian service</h3><p>Coverage of welfare work at Kusht Ashram, Ludhiana, and community relief initiatives.</p></div>
    <div class="card rv"><h3>Police career</h3><p>Reports recognising distinguished service and professional achievements in Punjab Police.</p></div>
    <div class="card rv"><h3>Politics &amp; organisation</h3><p>Coverage of activities with the Bharatiya Janata Party and public statements on issues in Punjab.</p></div>
    <div class="card rv"><h3>Community gatherings</h3><p>Khatri Arora Samaj programmes, including a function attended by more than 1,500 members.</p></div>
    <div class="card rv"><h3>Sports &amp; youth</h3><p>Rocball association activity, national championships and youth engagement.</p></div>
    <div class="card rv"><h3>Felicitations</h3><p>Honours from social, political and community leaders, including the Governor of Assam.</p></div>
  </div>
  <p class="disclaimer rv" style="margin-top:30px">Clippings are reproduced from Satish Malhotra’s personal press archive for reference. Headlines are shown as published; captions summarise the report.</p>
</div></section>
<?php require_once __DIR__.'/inc/social.php'; social_section(); ?>
<?php page_end();
