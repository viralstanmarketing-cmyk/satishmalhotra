<?php require __DIR__.'/inc/config.php'; require __DIR__.'/inc/data.php'; require __DIR__.'/inc/posts.php'; $POSTS = get_posts(); header('Content-Type: text/plain; charset=utf-8'); ?>
# Satish Malhotra

> Satish Malhotra is a retired Additional Deputy Commissioner of Police (ADCP) of Punjab Police, a former spokesperson and former Karyakarni (executive) member of the Bharatiya Janata Party (BJP) Punjab, and a social worker based in Ludhiana, Punjab, India. He served around 40 years in Punjab Police (retired 31 March 2016), received the President's Police Medal for Meritorious Service (2006) and the Rajiv Gandhi Award (2016), and offers free basic police/legal guidance to the poor and needy and to NRIs and families abroad.

Key facts: born in Hambowal (Bet) near Machhiwara; education at Arya College Ludhiana, Punjabi University Patiala, LLB Dehradun; first Punjab Police officer to extradite a murder accused from the UK; Chairman & Trustee of Veer Haqiqat Rai School, Ludhiana; President of the Rocball Association of Punjab; 15 years of service at Kusht Ashram, Ludhiana. Contact: +91 97796 91011, malhotra0771@gmail.com.

## Core pages
- [Home](<?= SITE_URL ?>/): overview and key facts
- [About](<?= SITE_URL ?>/about): biography, roots, education, values, public-service objective
- [Police career](<?= SITE_URL ?>/career): service record, awards and milestones
- [Community work](<?= SITE_URL ?>/community): Kusht Ashram, school, sports, Khatri Arora Samaj, farming, COVID-19 relief
- [FAQ](<?= SITE_URL ?>/faq): direct answers to common questions
- [Reviews](<?= SITE_URL ?>/reviews): moderated public reviews
- [Book a consultation](<?= SITE_URL ?>/consultation): free legal guidance for the poor and needy, NRI consultations, police-procedure help
- [Contact](<?= SITE_URL ?>/contact): phone, email, how to request guidance

## Supporting pages
- [Media & press](<?= SITE_URL ?>/media): newspaper coverage and photographs
- [My journey](<?= SITE_URL ?>/journey): life story from Hambowal to public service
<?php foreach ($POSTS as $slug=>$p): ?>
- [<?= $p['title'] ?>](<?= SITE_URL ?>/blog/<?= $slug ?>): <?= $p['desc'] ?>

<?php endforeach; ?>

## Policies
- [Editorial policy](<?= SITE_URL ?>/editorial-policy)
- [Privacy policy](<?= SITE_URL ?>/privacy-policy)
- [Terms & disclaimer](<?= SITE_URL ?>/terms)

## Optional
- [Full content for LLMs](<?= SITE_URL ?>/llms-full.txt)
- [Sitemap](<?= SITE_URL ?>/sitemap.xml)
