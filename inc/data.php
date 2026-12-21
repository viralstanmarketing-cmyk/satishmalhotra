<?php
// Photos: file => [alt, caption]
$PHOTOS = [
  'kusht' => [
    ['kusht-ashram-seva-1.webp','Satish Malhotra serving food to residents and families at Kusht Ashram, Ludhiana','Serving residents and families at Kusht Ashram, Ludhiana'],
    ['kusht-ashram-seva-2.webp','Satish Malhotra with residents of Kusht Ashram, Ludhiana, wearing saffron scarves','With residents of Kusht Ashram'],
    ['kusht-ashram-seva-3.webp','Satish Malhotra with children and elderly residents at Kusht Ashram, Ludhiana','Time with children and elders of the Ashram'],
    ['kusht-ashram-seva-4.webp','Satish Malhotra offering care and blessings to a child at Kusht Ashram','Care without discrimination'],
    ['kusht-ashram-seva-5.webp','Satish Malhotra distributing essentials to women and families at Kusht Ashram','Distributing essential support'],
    ['kusht-ashram-seva-6.webp','Residents of Kusht Ashram, Ludhiana gathered during a welfare visit','A welfare visit at the Ashram'],
    ['kusht-ashram-programme.webp','Welfare programme organised at Kusht Ashram, Ludhiana','A programme at Kusht Ashram'],
  ],
  'police' => [
    ['police-group.webp','Group photograph with Punjab Police officers on a lawn','With fellow Punjab Police officers'],
    ['police-parade.webp','Punjab Police personnel at a ceremonial parade ground','A Punjab Police ceremonial occasion'],
    ['police-address.webp','Addressing a gathering of police personnel from a podium bearing the Punjab Police emblem','Addressing a police gathering'],
    ['police-hall.webp','Punjab Police personnel seated in a hall during a programme','A Punjab Police programme'],
  ],
  'community' => [
    ['samaj-gathering.webp','Satish Malhotra with community members at a Khatri Arora Samaj gathering in Ludhiana','Khatri Arora Samaj gathering, Ludhiana'],
    ['samaj-address.webp','Addressing community members at a Samaj function in Ludhiana','Addressing the community'],
    ['community-meet.webp','Community leaders meeting over tea at a garden gathering in Ludhiana','A community meeting'],
    ['office-felicitation.webp','Satish Malhotra being felicitated by supporters in Ludhiana','Felicitation by well-wishers'],
  ],
  'farm' => [
    ['farm-1.webp','Satish Malhotra standing in his family farm fields in Punjab','On the family farm'],
    ['farm-2.webp','Satish Malhotra tending to fruit trees on his family farm','Tending the orchard'],
    ['farm-3.webp','Satish Malhotra on his ancestral farmland in rural Punjab','Back to the soil'],
  ],
  'press' => [
    ['press-assam-governor.webp','Newspaper report: Governor of Assam honours Satish Malhotra, former ADCP of Punjab Police','Press report – Governor of Assam honours Satish Malhotra (7 February)'],
    ['press-rocball.webp','Newspaper report: former police officer Satish Malhotra becomes a member of the Federation of Rocball Association of India','Press report – Rocball Federation membership'],
    ['press-bjp-visit.webp','Newspaper report: Punjab BJP spokesperson visits and honours Satish Malhotra at his residence','Press report – visit by Punjab BJP spokesperson'],
    ['press-rocball-nationals.webp','Newspaper report on the 5th Senior National Rocball Championship','Press report – 5th Senior National Rocball Championship'],
    ['press-guidance.webp','Newspaper report: retired ADCP Satish Malhotra continues social service','Press report – social service after retirement'],
    ['press-khatri-arora.webp','Newspaper report: Khatri Arora community will fight for its rights','Press report – Khatri Arora community'],
    ['press-samaj-meeting.webp','Newspaper report: first grand Khatri Arora gathering organised','Press report – Khatri Arora Samaj meeting'],
    ['press-honour.webp','Newspaper report honouring Satish Malhotra','Press report – public recognition'],
    ['press-seva.webp','Newspaper report on community service by Satish Malhotra','Press report – community service'],
    ['press-bjp-welcome.webp','Newspaper report: retired ADCP Satish Malhotra welcomed back to the BJP','Press report – welcomed to the BJP'],
    ['press-statement.webp','Newspaper report carrying a statement by Satish Malhotra','Press report – public statement'],
  ],
];
function gallery(array $items, $cls='gallery'){
  echo '<div class="'.$cls.'" data-lightbox>';
  foreach ($items as $it) {
    echo '<figure><a href="/assets/img/'.e($it[0]).'" data-caption="'.e($it[2]).'">'.img($it[0], $it[1]).'</a><figcaption>'.e($it[2]).'</figcaption></figure>';
  }
  echo '</div>';
}

$FAQS = [
 ['Who is Satish Malhotra?',
  'Satish Malhotra is a retired Additional Deputy Commissioner of Police (ADCP) of Punjab Police and a former spokesperson and former Karyakarni (executive) member of the Bharatiya Janata Party (BJP) Punjab, based in Ludhiana, Punjab. He served Punjab Police for around 40 years, retiring on 31 March 2016, and now works in community welfare and public guidance.'],
 ['What was Satish Malhotra’s rank in Punjab Police?',
  'He rose to the rank of Additional Deputy Commissioner of Police (ADCP) and served as in-charge of several police stations, special units and CIA units during his career of around four decades.'],
 ['What awards has Satish Malhotra received?',
  'He received the President’s Police Medal for Meritorious Service (2006), the D.G.P. Commendation Disc, the Rajiv Gandhi Award (2016, New Delhi) and a Chief Minister’s Commendation for rescue work in the 2015 Dal Bazar fire in Ludhiana. The Government of Punjab also nominated him for the President’s Police Medal for Gallantry, and he holds 100+ appreciation letters, certificates and cash rewards.'],
 ['Was Satish Malhotra the first Punjab Police officer to extradite an accused from the UK?',
  'According to his service record, he became the first Punjab Police officer to extradite a murder accused from the United Kingdom under the India–UK extradition arrangements, which he counts among the key milestones of his career.'],
 ['When did Satish Malhotra retire from Punjab Police?',
  'He retired on 31 March 2016 as Additional Deputy Commissioner of Police and continued in public service afterwards.'],
 ['What is Satish Malhotra’s educational background?',
  'He studied in Hambowal and Machhiwara, completed higher studies at Arya College, Ludhiana, graduated from Punjabi University, Patiala, and holds an LLB from Dehradun.'],
 ['What social work does Satish Malhotra do?',
  'For the past 15 years he has supported residents and families of Kusht Ashram, Ludhiana. He is also Chairman and Trustee of Veer Haqiqat Rai School, Ludhiana, President of the Rocball Association of Punjab, a member of the Federation of Rocball Association of India, and he helped families during COVID-19.'],
 ['Does Satish Malhotra offer free legal or police guidance?',
  'Yes. He offers free basic legal advice and guidance to the poor and needy on police, legal and public-grievance matters, and personalised guidance to NRIs and families abroad. This is general guidance, not a substitute for a practising advocate.'],
 ['How do I book a consultation with Satish Malhotra?',
  'Use the Book a Consultation page: choose the type of help (free legal guidance, NRI, police procedure or grievance), pick phone, WhatsApp, video or in-person mode, and send the prepared request on WhatsApp or by email. You will receive a call-back to confirm the slot.'],
 ['How can NRIs get guidance from Satish Malhotra?',
  'NRIs and families abroad can call or WhatsApp +91 97796 91011 or email malhotra0771@gmail.com with a short summary of the matter, relevant dates and available documents. See the Contact page for a step-by-step guide.'],
 ['Where is Satish Malhotra based?',
  'He lives and works in Ludhiana, Punjab, India. He was born in Hambowal (Bet), near Machhiwara, and is affectionately called “Bet Da Puttar”.'],
 ['What does “Bet Da Puttar” mean?',
  '“Bet Da Puttar” means “Son of the Bet” in Punjabi. It is an honorary title given to Satish Malhotra for his roots in Hambowal, in the Bet area on the banks of the Sutlej near Machhiwara.'],
 ['What is Rocball and what is Satish Malhotra’s role in it?',
  'Rocball is a team sport played on roller skates with a ball. Satish Malhotra is President of the Rocball Association of Punjab and a member of the Federation of Rocball Association of India, where he promotes training programmes, youth participation and statewide events.'],
 ['Is Satish Malhotra associated with a political party?',
  'Yes. He is a member of the Bharatiya Janata Party (BJP) in Punjab, a former BJP Punjab spokesperson and a former Karyakarni (executive) member of Punjab BJP. He mentors party workers and states that his public-service vision is inclusive of every religion, caste, profession and section of society.'],
 ['How can I contact Satish Malhotra?',
  'Phone or WhatsApp: +91 97796 91011. Email: malhotra0771@gmail.com. Location: Ludhiana, Punjab, India.'],
 ['Who is Satish Malhotra, ex-ADCP of Punjab Police?',
  'Satish Malhotra is a retired Additional Deputy Commissioner of Police (ADCP) from Punjab Police, Ludhiana, with about 40 years of service. He received the President’s Police Medal (2006) and is a former BJP Punjab spokesperson.'],
 ['Which awards did Satish Malhotra receive in Punjab Police?',
  'He received the President’s Police Medal (2006), the Rajiv Gandhi Award and a commendation for the Dal Bazar fire rescue, and carried out the first UK extradition by a Punjab Police officer.'],
 ['Does Satish Malhotra give free legal advice in Ludhiana?',
  'Yes. He offers free guidance to poor and needy families on police procedure, FIRs and legal steps. You can book a consultation at /consultation or call +91 97796 91011.'],
];

$POSTS = require __DIR__.'/posts-static.php';  // fallback copy; live posts come from the database (see inc/posts.php)
