<?php
require __DIR__.'/inc/layout.php'; require __DIR__.'/inc/data.php';
$faqHome = array_slice($FAQS, 0, 6);
page_start([
  'title'=>'Satish Malhotra Ludhiana | Ex-ADCP Punjab Police, Ex-BJP Spokesperson',
  'desc'=>'Official site of Satish Malhotra, retired ADCP Punjab Police, Ex-Spokesperson BJP Punjab and Ex-Karyakarni, Ludhiana. Career, awards, community work and free public guidance.',
  'path'=>'/','type'=>'profile','preload'=>'/assets/img/portrait.webp',
  'schema'=>[schema_service(), schema_faq($faqHome)],
]);
?>
<section class="hero">
  <div class="wrap hero-grid">
    <div class="hero-copy">
      <p class="eyebrow"><i></i>Ludhiana · Punjab · India</p>
      <div class="role"><span class="chip o">Ex-ADCP, Punjab Police</span><span class="chip">Ex-Spokesperson, BJP Punjab</span><span class="chip">Ex-Karyakarni, Punjab BJP</span><span class="chip">Social Worker</span></div>
      <h1>Satish Malhotra<strong>Experience in service. <em>Commitment to people.</em></strong></h1>
      <p class="lead">Around four decades in Punjab Police, a President’s Police Medal, and today a life given to community welfare, public guidance and grassroots leadership — with humility, justice and selfless service.</p>
      <div class="actions"><a class="btn btn-primary" href="/about">Know my story <span aria-hidden="true">→</span></a><a class="btn btn-ghost" href="/consultation">Free legal consultation</a></div>
      <p class="hero-justice" style="margin-top:16px;font-weight:600;color:#0f5a3a">⚖ Need justice? Contact Satish Malhotra — advice is free. Call / WhatsApp <a href="tel:+919779691011">+91 97796 91011</a></p>
    </div>
    <div class="hero-art">
      <?= img('portrait.webp','Portrait of Satish Malhotra, Ex-ADCP Punjab Police, Ex-Spokesperson BJP Punjab and Ex-Karyakarni Punjab BJP, Ludhiana','',false) ?>
      <div class="badge b1"><b>2006</b>President’s Police Medal<br>for Meritorious Service</div>
      <div class="badge b2"><b>2016</b>Rajiv Gandhi Award<br>New Delhi</div>
    </div>
  </div>
</section>

<div class="marquee" aria-hidden="true"><div class="marquee-track"><?php for($k=0;$k<2;$k++): foreach(['Ex-ADCP · Punjab Police','President’s Police Medal 2006','Rajiv Gandhi Award 2016','First UK extradition by a Punjab Police officer','15 years at Kusht Ashram','Free legal guidance for the poor','Support for NRIs & families abroad','President, Rocball Association of Punjab','Bet Da Puttar'] as $t) echo '<span>'.e($t).'</span>'; endfor; ?></div></div>

<section class="stats" aria-label="Key figures"><div class="wrap stats-grid">
  <div class="stat"><b data-count="40" data-suffix="+">40+</b><span>Years in Punjab Police</span></div>
  <div class="stat"><b data-count="100" data-suffix="+">100+</b><span>Commendations &amp; rewards</span></div>
  <div class="stat"><b data-count="15">15</b><span>Years at Kusht Ashram</span></div>
  <div class="stat"><b>1st</b><span>Punjab Police officer to extradite from the UK</span></div>
  <div class="stat"><b>2016</b><span>Retired as ADCP, 31 March</span></div>
</div></section>

<section class="section" style="padding-bottom:0"><div class="wrap"><div class="band rv z">
  <div><p class="eyebrow" style="color:#fff3e6"><i style="background:#fff3e6"></i>Help for the poor &amp; needy</p><h2>Free legal advice. <em style="color:#fff">No one turned away.</em></h2><p>Satish Malhotra gives free basic legal and police-procedure guidance to the poor and needy, and personal consultations to NRIs and families abroad. Book a slot by phone, WhatsApp, video or in person.</p></div>
  <div class="actions"><a class="btn btn-light" href="/consultation">Book a consultation →</a><a class="btn btn-ghost" style="border-color:#fff;color:#fff" href="tel:<?= e($PROFILE['tel']) ?>">Call now</a></div>
</div></div></section>

<section class="section"><div class="wrap split top">
  <div class="rv">
    <p class="eyebrow"><i></i>Who is Satish Malhotra?</p>
    <h2>A career built on <em>trust and responsibility.</em></h2>
  </div>
  <div class="rv">
    <div class="answer"><p><strong>Satish Malhotra</strong> is a retired Additional Deputy Commissioner of Police (ADCP) of Punjab Police and a former spokesperson and former Karyakarni (executive) member of the Bharatiya Janata Party (BJP) Punjab, based in Ludhiana, Punjab. After around 40 years of service he retired on 31 March 2016 and now works in community welfare and public guidance.</p></div>
    <p>Born in Hambowal (Bet), near Machhiwara, he is affectionately known as <em>“Bet Da Puttar”</em>. His life is guided by humility, justice, selfless service, public trust and national interest.</p>
    <a class="btn btn-ghost" href="/about">Read full biography →</a>
  </div>
</div></section>

<section class="quote"><div class="wrap"><blockquote class="rv"><p>My aim is to be a balanced voice of reason — serving people with humility, fairness and responsibility.</p><cite>— Satish Malhotra</cite></blockquote></div></section>

<section class="section cream"><div class="wrap">
  <div class="head center rv"><p class="eyebrow"><i></i>Areas of service</p><h2>Where experience <em>meets purpose.</em></h2><p>Four decades of administrative and field experience, now directed at the people who need it most.</p></div>
  <div class="cards c4">
    <article class="card rv"><div class="icon" aria-hidden="true">⚖</div><span class="n">01</span><h3>Public guidance</h3><p>Free basic legal and police-procedure guidance for the poor and needy, and personal direction for NRIs and families abroad.</p></article>
    <article class="card rv"><div class="icon" aria-hidden="true">♡</div><span class="n">02</span><h3>Community welfare</h3><p>Fifteen years beside the residents of Kusht Ashram, Ludhiana, plus COVID-19 relief for families left without support.</p></article>
    <article class="card rv"><div class="icon" aria-hidden="true">★</div><span class="n">03</span><h3>Political leadership</h3><p>A BJP member, ex-spokesperson and ex-Karyakarni member of Punjab BJP who mentors party workers and brings administrative discipline to grassroots work.</p></article>
    <article class="card rv"><div class="icon" aria-hidden="true">⚑</div><span class="n">04</span><h3>Youth &amp; sports</h3><p>President of the Rocball Association of Punjab and Chairman &amp; Trustee of Veer Haqiqat Rai School, Ludhiana.</p></article>
  </div>
</div></section>

<section class="section"><div class="wrap">
  <div class="head rv"><p class="eyebrow"><i></i>Milestones</p><h2>Distinction earned <em>through action.</em></h2></div>
  <div class="roadmap">
    <div class="rm"><div class="rm-node"><span>1</span></div><div class="rm-card rv"><time>2006</time><h3>President’s Police Medal for Meritorious Service</h3><p>Conferred for exemplary dedication, integrity and distinguished service. He also holds the D.G.P. Commendation Disc.</p></div></div>
    <div class="rm"><div class="rm-node"><span>2</span></div><div class="rm-card rv"><time>2015</time><h3>Chief Minister’s Commendation – Dal Bazar fire</h3><p>Recognised for courage and effective rescue operations during the Dal Bazar fire in Ludhiana, helping save lives and property.</p></div></div>
    <div class="rm"><div class="rm-node"><span>3</span></div><div class="rm-card rv"><time>2016</time><h3>Rajiv Gandhi Award &amp; retirement</h3><p>Honoured in New Delhi with the Rajiv Gandhi Award. Retired on 31 March 2016 as Additional Deputy Commissioner of Police.</p></div></div>
    <div class="rm"><div class="rm-node"><span>4</span></div><div class="rm-card rv"><time>Career milestone</time><h3>First Punjab Police officer to extradite from the UK</h3><p>Extradited a murder accused from the United Kingdom under the India–UK extradition arrangements.</p></div></div>
  </div>
  <p class="rv" style="text-align:center;margin-top:36px"><a class="btn btn-ghost" href="/career">Explore the full career →</a></p>
</div></section>

<section class="section green"><div class="wrap">
  <div class="head center rv"><p class="eyebrow"><i></i>Seva in pictures</p><h2>Service that stays <em>close to people.</em></h2><p>Photographs from Kusht Ashram, Ludhiana, where Satish Malhotra has stood beside residents and their families for 15 years.</p></div>
  <?php gallery(array_slice($PHOTOS['kusht'],0,6)); ?>
  <p class="rv" style="text-align:center;margin-top:34px"><a class="btn btn-light" href="/community">See all community work →</a></p>
</div></section>

<section class="section"><div class="wrap split top">
  <div class="rv">
    <p class="eyebrow"><i></i>Public work focus</p>
    <h2>A practical vision <em>for Ludhiana.</em></h2>
    <p class="lead" style="margin:20px 0">Accessible, responsible and development-oriented public service for every section of society.</p>
    <div class="tags"><span>Law &amp; order</span><span>Civic infrastructure</span><span>Education</span><span>Healthcare</span><span>Employment</span><span>Social justice</span><span>Women &amp; family welfare</span><span>Support for NRIs</span><span>Grassroots coordination</span></div>
  </div>
  <div class="rv">
    <div class="card"><h3>Free guidance, openly offered</h3><p style="margin:12px 0 18px">With legal knowledge, field experience and moral integrity, Satish Malhotra guides people facing police, legal, grievance and public-related challenges.</p>
    <ul class="checks"><li>Free basic legal advice for the poor and needy</li><li>Personalised guidance for NRIs and families abroad</li><li>Help with police procedure, injustice and harassment</li></ul></div>
  </div>
</div></section>

<section class="section cream"><div class="wrap">
  <div class="head rv"><p class="eyebrow"><i></i>In the press</p><h2>Recognised by <em>the media.</em></h2></div>
  <?php gallery(array_slice($PHOTOS['press'],0,4),'gallery press'); ?>
  <p class="rv" style="margin-top:30px"><a class="btn btn-ghost" href="/media">View all press coverage →</a></p>
</div></section>

<?php require_once __DIR__.'/inc/social.php'; social_section(); ?>

<section class="section"><div class="wrap split top">
  <div class="rv"><p class="eyebrow"><i></i>Quick answers</p><h2>Frequently <em>asked.</em></h2><p class="lead" style="margin-top:18px">Direct answers about Satish Malhotra’s career, awards and public work.</p><p><a class="btn btn-ghost" href="/faq">All questions →</a></p></div>
  <div class="faq rv"><?php foreach ($faqHome as $i=>$f): ?><details<?= $i===0?' open':'' ?>><summary><?= e($f[0]) ?></summary><div class="ans"><p><?= e($f[1]) ?></p></div></details><?php endforeach; ?></div>
</div></section>

<section class="section" style="padding-top:0"><div class="wrap"><div class="cta rv">
  <div><h2>For people, <em style="color:var(--saffron-l)">with purpose.</em></h2><p>For guidance, community initiatives or public-service conversations, reach out directly.</p></div>
  <div class="actions"><a class="btn btn-primary" href="tel:<?= e($PROFILE['tel']) ?>">Call <?= e($PROFILE['phone']) ?></a><a class="btn btn-light" href="/contact">Send an enquiry</a></div>
</div></div></section>
<?php page_end();
