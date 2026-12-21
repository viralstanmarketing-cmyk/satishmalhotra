<?php
require __DIR__.'/inc/layout.php'; require __DIR__.'/inc/data.php';
$crumbs=[['Consultation','/consultation']];
$howto=['@type'=>'HowTo','name'=>'How to book a consultation with Satish Malhotra','description'=>'Book a free legal guidance or NRI consultation in four steps.','step'=>[
 ['@type'=>'HowToStep','position'=>1,'name'=>'Choose the type of help','text'=>'Select free legal guidance, NRI consultation, police-procedure help or grievance support.'],
 ['@type'=>'HowToStep','position'=>2,'name'=>'Fill the short form','text'=>'Share your name, contact, preferred mode (phone, WhatsApp, video or in person) and a brief summary.'],
 ['@type'=>'HowToStep','position'=>3,'name'=>'Send by WhatsApp or email','text'=>'The form prepares your request; send it on WhatsApp or by email.'],
 ['@type'=>'HowToStep','position'=>4,'name'=>'Get a call-back','text'=>'You receive a confirmation and the consultation is held at the agreed time.']]];
$cfaq=[
 ['Is legal guidance really free for poor and needy people?','Yes. Satish Malhotra provides free basic legal advice and guidance to the poor and needy on police, legal and public-grievance matters. It is general guidance, not court representation.'],
 ['Can NRIs and families abroad book a consultation?','Yes. NRIs can book a phone, WhatsApp or video consultation. Mention your country and time zone so a suitable slot can be fixed.'],
 ['Does Satish Malhotra represent people in court?','No. He offers guidance and direction based on his police experience and legal education (LLB). For court representation you should engage a practising advocate.'],
 ['What should I keep ready before the consultation?','A short timeline of events, copies of any FIR, complaint, notice or order, and identity proof. See the preparation checklist in the blog.'],
];
page_start(['title'=>'Book a Free Legal Consultation – Satish Malhotra, Ludhiana','desc'=>'Book a free legal guidance or NRI consultation with Satish Malhotra, Ex-ADCP Punjab Police, Ludhiana. Phone, WhatsApp, video or in-person. Help for the poor and needy.','path'=>'/consultation','crumbs'=>$crumbs,'schema'=>[schema_service(),$howto,schema_faq($cfaq)]]);
page_hero('Consultation &amp; guidance','Legal guidance, <em>when you need it most.</em>','Free basic legal and police-procedure guidance for the poor and needy, and personal consultations for NRIs and families abroad — from a retired ADCP with a law degree.',$crumbs);
?>
<section class="section"><div class="wrap">
  <div class="head center rv"><p class="eyebrow"><i></i>How can I help?</p><h2>Choose the <em>kind of help.</em></h2></div>
  <div class="cards c4">
    <article class="card rv"><div class="icon" aria-hidden="true">⚖</div><span class="n">FREE</span><h3>Legal guidance for the poor &amp; needy</h3><p>Free basic legal advice — understand your rights, the procedure and whom to approach.</p><p style="margin-top:14px"><a class="btn btn-ghost" href="#book" data-pick="Free legal guidance (poor & needy)">Book this →</a></p></article>
    <article class="card rv"><div class="icon" aria-hidden="true">🌍</div><span class="n">NRI</span><h3>NRIs &amp; families abroad</h3><p>Personalised consultation for matters in Punjab — property, family or police issues — handled with time and care.</p><p style="margin-top:14px"><a class="btn btn-ghost" href="#book" data-pick="NRI / family abroad consultation">Book this →</a></p></article>
    <article class="card rv"><div class="icon" aria-hidden="true">🛡</div><span class="n">POLICE</span><h3>Police-procedure help</h3><p>FIR, complaints, harassment or delays — get clear direction from an officer who has worked the system for 40 years.</p><p style="margin-top:14px"><a class="btn btn-ghost" href="#book" data-pick="Police procedure / harassment">Book this →</a></p></article>
    <article class="card rv"><div class="icon" aria-hidden="true">🤝</div><span class="n">PUBLIC</span><h3>Grievance &amp; community</h3><p>Public grievances, community issues or event invitations — a patient hearing and practical next steps.</p><p style="margin-top:14px"><a class="btn btn-ghost" href="#book" data-pick="Public grievance / community">Book this →</a></p></article>
  </div>
</div></section>

<section class="section green"><div class="wrap split top">
  <div class="rv l"><p class="eyebrow"><i></i>Standing with the poor</p><h2>No one should be <em>turned away.</em></h2><p class="lead" style="margin-top:18px">Satish Malhotra has stood beside the underprivileged for years — Kusht Ashram, COVID-19 relief and free legal advice. If you cannot afford a lawyer, start here.</p></div>
  <ul class="checks rv r">
    <li>Free basic legal advice for the poor and needy</li>
    <li>Guidance on police procedure, injustice and harassment</li>
    <li>Help understanding notices, complaints and next steps</li>
    <li>Direction on which office, authority or advocate to approach</li>
    <li>Respectful, confidential and without discrimination</li>
  </ul>
</div></section>

<section class="section cream" id="book"><div class="wrap split top">
  <div class="rv l">
    <p class="eyebrow"><i></i>Book your slot</p><h2>Request a <em>consultation.</em></h2>
    <p class="lead" style="margin:18px 0 28px">Fill the short form. It prepares your request — send it by WhatsApp or email and you will get a call-back.</p>
    <ol class="steps">
      <li><b>Choose the type of help</b>Free legal guidance, NRI, police-procedure or grievance.</li>
      <li><b>Pick mode &amp; time</b>Phone, WhatsApp, video call or in person in Ludhiana.</li>
      <li><b>Send the request</b>On WhatsApp or by email — one tap.</li>
      <li><b>Get a call-back</b>Confirmation of the agreed slot.</li>
    </ol>
  </div>
  <div class="contact-card rv r">
    <form id="consult" data-wa="<?= e($PROFILE['wa']) ?>" data-to="<?= e($PROFILE['email']) ?>" novalidate>
      <label for="c-type">Type of help</label>
      <select id="c-type" name="type"><option>Free legal guidance (poor &amp; needy)</option><option>NRI / family abroad consultation</option><option>Police procedure / harassment</option><option>Public grievance / community</option><option>Other</option></select>
      <label for="c-name">Your name *</label><input id="c-name" name="name" required autocomplete="name">
      <label for="c-phone">Phone / WhatsApp *</label><input id="c-phone" name="phone" type="tel" required autocomplete="tel">
      <label for="c-place">City / Country</label><input id="c-place" name="place" autocomplete="address-level2" placeholder="e.g. Ludhiana, or Toronto, Canada">
      <div class="two"><div><label for="c-mode">Preferred mode</label><select id="c-mode" name="mode"><option>Phone call</option><option>WhatsApp call / chat</option><option>Video call</option><option>In person (Ludhiana)</option></select></div>
      <div><label for="c-date">Preferred date</label><input id="c-date" name="date" type="date"></div></div>
      <label for="c-time">Preferred time</label><select id="c-time" name="time"><option>Morning</option><option>Afternoon</option><option>Evening</option><option>Any time</option></select>
      <label for="c-msg">Brief summary of your matter *</label><textarea id="c-msg" name="msg" rows="4" required placeholder="What happened, when, and what help you need…"></textarea>
      <label class="chk"><input type="checkbox" name="needy" value="yes"> I belong to a poor / needy family and need free guidance</label>
      <div class="actions"><button class="btn btn-primary" type="button" data-via="wa">Send on WhatsApp</button><button class="btn btn-ghost" type="button" data-via="mail">Send by email</button></div>
      <p class="fnote" id="c-err" role="alert" hidden>Please fill your name, phone and a brief summary.</p>
      <p style="font-size:13px;color:var(--muted);margin:14px 0 0">Nothing is stored on this website — your request goes straight to WhatsApp or your email app.</p>
    </form>
  </div>
</div></section>

<section class="section"><div class="wrap split top">
  <div class="rv l"><p class="eyebrow"><i></i>Good to know</p><h2>What this is — <em>and isn’t.</em></h2></div>
  <div class="rv r">
    <p>Guidance is based on Satish Malhotra’s 40 years in Punjab Police and his LLB. Basic guidance is free for the poor and needy. For matters that need extended remote handling (for example some NRI cases), time and terms are discussed on the first call.</p>
    <p class="disclaimer">This is informational guidance, not court representation, and does not create a lawyer–client relationship. Read the <a href="/terms">terms &amp; disclaimer</a>. Never pay anyone to “fix” a case.</p>
    <p><a class="btn btn-ghost" href="/blog/how-to-prepare-for-police-and-legal-guidance">Preparation checklist →</a></p>
  </div>
</div></section>

<section class="section cream"><div class="wrap" style="max-width:860px"><div class="head center rv"><p class="eyebrow"><i></i>Consultation FAQ</p><h2>Common <em>questions.</em></h2></div>
<div class="faq"><?php foreach($cfaq as $i=>$f): ?><details<?= $i===0?' open':'' ?>><summary><?= e($f[0]) ?></summary><div class="ans"><p><?= e($f[1]) ?></p></div></details><?php endforeach; ?></div></div></section>
<?php page_end();
