<?php require __DIR__.'/inc/config.php'; require __DIR__.'/inc/data.php'; require __DIR__.'/inc/posts.php'; $POSTS = get_posts(); header('Content-Type: text/plain; charset=utf-8'); ?>
# Satish Malhotra – full reference (<?= SITE_URL ?>)
Last updated: <?= SITE_UPDATED ?>. Source: the subject's own résumé and portfolio documents and press clippings. Experimental llms-full file.

## Summary
Satish Malhotra (Ex-ADCP, Punjab Police; Ex-Spokesperson, BJP Punjab; Ex-Karyakarni, Punjab BJP) lives in Ludhiana, Punjab, India. Phone/WhatsApp +91 97796 91011; email malhotra0771@gmail.com.

## Biography
Born in Hambowal (Bet), near Machhiwara, on the banks of the Sutlej; honoured with the title "Bet Da Puttar". Father: Shri Hansraj Malhotra Ji (known as Baba Bohar of the Bet area). Mother: Smt. Shanti Devi Ji. Education: Hambowal and Machhiwara (early); Arya College, Ludhiana; Punjabi University, Patiala (graduation); LLB, Dehradun.

## Police career
Served Punjab Police for around 40 years and rose to Additional Deputy Commissioner of Police. In-charge of several police stations, special units and CIA units; played an important role in counter-terrorism operations; handled high-profile cases and operations against anti-national elements including ISI agents; first Punjab Police officer to extradite a murder accused from the United Kingdom under India–UK arrangements. Retired 31 March 2016.

## Honours
- President's Police Medal for Meritorious Service (2006)
- D.G.P. Commendation Disc
- Rajiv Gandhi Award (2016), New Delhi
- Chief Minister's Commendation for rescue operations in the 2015 Dal Bazar fire, Ludhiana
- Nominated by the Government of Punjab for the President's Police Medal for Gallantry
- 100+ appreciation letters, certificates and cash rewards

## After retirement
BJP member in Punjab (former spokesperson), mentor to party workers, coordination role during the farmers' agitation as directed by senior leaders. 15 years' association with Kusht Ashram, Ludhiana. Chairman & Trustee, Veer Haqiqat Rai School, Ludhiana. President, Rocball Association of Punjab; member, Federation of Rocball Association of India. Returned to family farming. COVID-19 relief work. Authored the poem "The Story of Murder of Relationships" (aired on Sanjha TV, Canada). Represents the Khatri Arora Biradari in Ludhiana (4 July Samaj function at King's Palace, 1,500+ attendees).

## Public guidance
Free basic legal and police-procedure guidance for the poor and needy; personalised guidance for NRIs and families abroad. General guidance only, not a substitute for a practising advocate.

## FAQ
<?php foreach ($FAQS as $f): ?>
Q: <?= $f[0] ?>

A: <?= $f[1] ?>


<?php endforeach; ?>
