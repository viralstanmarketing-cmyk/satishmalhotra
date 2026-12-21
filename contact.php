<?php
require __DIR__.'/inc/layout.php'; require __DIR__.'/inc/data.php';
$crumbs=[['Contact','/contact']];
$howto=['@type'=>'HowTo','name'=>'How to request guidance from Satish Malhotra','description'=>'Steps to request free basic police or legal guidance.','step'=>[
 ['@type'=>'HowToStep','position'=>1,'name'=>'Summarise your matter','text'=>'Write a short summary with key dates, places and people involved.'],
 ['@type'=>'HowToStep','position'=>2,'name'=>'Keep documents ready','text'=>'Keep copies of FIRs, complaints, notices and proofs ready to share.'],
 ['@type'=>'HowToStep','position'=>3,'name'=>'Call, WhatsApp or email','text'=>'Contact +91 97796 91011 or malhotra0771@gmail.com. NRIs should share their time zone.'],
 ['@type'=>'HowToStep','position'=>4,'name'=>'Receive basic guidance','text'=>'Get free basic direction on procedure and whom to approach.']]];
page_start(['title'=>'Contact Satish Malhotra – Free Guidance, Ludhiana','desc'=>'Contact Satish Malhotra, Ex-ADCP Punjab Police, in Ludhiana: call or WhatsApp +91 97796 91011 for free basic police and legal guidance, including for NRIs.','path'=>'/contact','crumbs'=>$crumbs,'schema'=>[schema_service(),$howto]]);
page_hero('Contact me','Let’s connect <em>with purpose.</em>','For guidance, community initiatives or public-service conversations, reach out directly.',$crumbs);
?>
<section class="section"><div class="wrap">
  <div class="contact-grid">
    <div class="contact-card rv"><h2>Reach out directly</h2>
      <a class="clink" href="tel:<?= e($PROFILE['tel']) ?>"><span class="icon" aria-hidden="true">☎</span><span><b>Phone</b><span class="v"><?= e($PROFILE['phone']) ?></span></span></a>
      <a class="clink" href="https://wa.me/<?= e($PROFILE['wa']) ?>" target="_blank" rel="noopener"><span class="icon" aria-hidden="true">✆</span><span><b>WhatsApp</b><span class="v">Chat now</span></span></a>
      <a class="clink" href="mailto:<?= e($PROFILE['email']) ?>"><span class="icon" aria-hidden="true">✉</span><span><b>Email</b><span class="v"><?= e($PROFILE['email']) ?></span></span></a>
      <div class="clink"><span class="icon" aria-hidden="true">⌖</span><span><b>Location</b><span class="v"><?= e($PROFILE['location']) ?></span></span></div>
    </div>
    <div class="contact-card rv"><h2>Send an enquiry</h2><p style="margin:-6px 0 18px;color:var(--muted)">Need legal guidance? <a href="/consultation"><b>Book a consultation →</b></a></p>
      <form id="enquiry" data-to="<?= e($PROFILE['email']) ?>">
        <label for="name">Your name</label><input id="name" name="name" required autocomplete="name">
        <label for="phone">Phone / WhatsApp</label><input id="phone" name="phone" type="tel" autocomplete="tel">
        <label for="place">City / Country</label><input id="place" name="place" autocomplete="address-level2">
        <label for="topic">Topic</label><select id="topic" name="topic"><option>Police / legal guidance</option><option>NRI / family abroad</option><option>Community or event invitation</option><option>Media / other</option></select>
        <label for="msg">Message</label><textarea id="msg" name="msg" rows="4" required></textarea>
        <button class="btn btn-primary" type="submit">Send by email →</button>
      </form><p style="font-size:13px;color:var(--muted);margin:14px 0 0">This opens your email app with the message ready to send. No data is stored on this website.</p>
    </div>
  </div>
</div></section>
<section class="section cream"><div class="wrap split top">
  <div class="rv"><p class="eyebrow"><i></i>Public guidance &amp; support</p><h2>How to get <em>free guidance.</em></h2><p class="lead" style="margin-top:18px">Satish Malhotra offers free basic legal advice and guidance to the poor and needy, and personalised direction to NRIs and families abroad on police, legal, personal-grievance and public-related matters.</p></div>
  <ol class="steps rv">
    <li><b>Summarise your matter</b>Write a short summary — key dates, places and people involved.</li>
    <li><b>Keep documents ready</b>FIRs, complaints, notices, orders and proofs. <a href="/blog/how-to-prepare-for-police-and-legal-guidance">See the preparation checklist.</a></li>
    <li><b>Call, WhatsApp or email</b>NRIs: please mention your time zone and best time to call.</li>
    <li><b>Receive basic guidance</b>Get direction on procedure and whom to approach.</li>
  </ol>
</div></section>
<section class="section"><div class="wrap">
  <div class="head rv"><p class="eyebrow"><i></i>Find me</p><h2>Based in <em>Ludhiana, Punjab.</em></h2></div>
  <iframe class="map rv" title="Map of Ludhiana, Punjab" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=Ludhiana,+Punjab,+India&output=embed"></iframe>
  <p class="disclaimer rv" style="margin-top:24px">Guidance offered is general and informational; it does not create a lawyer–client relationship. Read the <a href="/terms">terms &amp; disclaimer</a>.</p>
</div></section>
<?php page_end();
