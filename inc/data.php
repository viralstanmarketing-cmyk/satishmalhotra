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
];

$POSTS = [
 'why-public-trust-matters' => [
   'title'=>'Why public trust matters in public service',
   'desc'=>'Four decades in Punjab Police taught Satish Malhotra that public trust is earned through listening, consistency and taking responsibility.',
   'cat'=>'Public service','date'=>'2026-12-21','read'=>'4 min read','img'=>'police-address.webp',
   'imgalt'=>'Satish Malhotra addressing a Punjab Police gathering',
   'body'=>'
<p><strong>Public trust is the quiet foundation of every office, uniform and institution.</strong> In around 40 years with Punjab Police, from field postings to special units and CIA units, the lesson that returned again and again was simple: people forgive a delay far more easily than they forgive indifference.</p>
<h2>Trust begins with listening</h2>
<p>A person who walks into a police station, an office or a public meeting is usually carrying a problem that has already cost them sleep. The first duty is to listen carefully, without hurry and without prejudice. Real concerns are often different from the first thing that is said; they surface only when someone is patient enough to hear them out.</p>
<h2>Consistency over gestures</h2>
<p>Trust is not built by one dramatic act. It is built when the same fairness is shown to a poor farmer and a powerful businessman, on a quiet day and on a difficult one. In turbulent years, when Punjab faced terrorism, consistent and accountable conduct by officers is what kept ordinary people confident in the system.</p>
<h2>Responsibility is part of the job</h2>
<p>Taking responsibility means owning both the result and the process. It also means saying plainly what is possible and what is not, and guiding the person to the right door when a matter lies outside your own.</p>
<h2>Carrying the lesson forward</h2>
<p>After retiring on 31 March 2016, the same principles shaped my work for Kusht Ashram, COVID-19 relief, free basic guidance for the poor and needy, and support for NRIs and families abroad. The uniform has changed; the responsibility to be a balanced voice of reason has not.</p>',
 ],
 'dignity-is-everyones-right' => [
   'title'=>'Dignity is everyone’s right: 15 years at Kusht Ashram',
   'desc'=>'Fifteen years of association with Kusht Ashram, Ludhiana, have shown Satish Malhotra that compassion begins with respect, presence and equal treatment.',
   'cat'=>'Humanity','date'=>'2026-12-21','read'=>'4 min read','img'=>'kusht-ashram-seva-3.webp',
   'imgalt'=>'Satish Malhotra with children and elderly residents at Kusht Ashram, Ludhiana',
   'body'=>'
<p><strong>For the past 15 years I have remained closely associated with Kusht Ashram in Ludhiana, a home for people affected by leprosy and their families.</strong> What began as visits became a personal, continuous relationship with the residents.</p>
<h2>More than occasional visits</h2>
<p>Charity that arrives once a year, for a photograph, does not change a life. What matters is returning: staying present, asking after people’s wellbeing and understanding what each family actually needs. Financial assistance and essentials are important, but encouragement and emotional care often matter just as much.</p>
<h2>Respect comes before help</h2>
<p>Every person deserves respect, dignity and equal treatment. People living with the stigma of leprosy have often been neglected for generations. Sitting with them, sharing a meal and speaking as equals says what no donation can: <em>you belong.</em></p>
<h2>Without discrimination</h2>
<p>Welfare work should never ask about religion, caste or background. The Ashram’s residents come from many communities, and the support offered to them is without discrimination.</p>
<h2>What it has taught me</h2>
<p>These fifteen years remain an important part of my social journey. They continue to inspire my mission of public service and community welfare: to stand beside neglected and underprivileged sections of society with compassion and responsibility.</p>',
 ],
 'staying-connected-to-the-soil' => [
   'title'=>'Staying connected to the soil: returning to farming after retirement',
   'desc'=>'After retiring from Punjab Police, Satish Malhotra returned to his ancestral profession of agriculture and works on the family farm with his own hands.',
   'cat'=>'Roots','date'=>'2026-12-21','read'=>'3 min read','img'=>'farm-2.webp',
   'imgalt'=>'Satish Malhotra tending fruit trees on his family farm in Punjab',
   'body'=>'
<p><strong>After retiring from Punjab Police, I reconnected with my ancestral profession: agriculture.</strong> I now work on the family farm with my own hands, and it has kept me grounded.</p>
<h2>A family of the Bet</h2>
<p>I was born in Hambowal (Bet), near Machhiwara, close to the banks of the Sutlej. My father, Shri Hansraj Malhotra Ji, was widely known as Baba Bohar of the Bet area, a respected personality whose word helped resolve village matters with fairness and understanding. My mother, Smt. Shanti Devi Ji, performed Gurbani Path every morning. Their values have stayed with me through every posting.</p>
<h2>What the farm gives back</h2>
<p>Farming is humbling. The weather, the season and the soil do not care for rank or title. Working in the fields reminds me of the daily effort behind every meal and keeps me in touch with the concerns of rural Punjab: water, input costs, fair prices and the future of young people.</p>
<h2>Understanding Punjab’s three regions</h2>
<p>As an administrative officer I came to understand Punjab’s social and regional dynamics across Majha, Malwa and Doaba. Staying close to the land strengthens that understanding and keeps my approach people-centric and culturally sensitive.</p>
<p>To be called <em>“Bet Da Puttar”</em> — a son of the Bet — is an honour I try to deserve by never losing touch with my roots.</p>',
 ],
 'how-to-prepare-for-police-and-legal-guidance' => [
   'title'=>'How to prepare for police or legal guidance: an NRI guide',
   'desc'=>'A practical checklist to organise your facts, documents and questions before seeking basic police or legal guidance in Punjab, especially for NRIs and families abroad.',
   'cat'=>'Guidance','date'=>'2026-12-21','read'=>'5 min read','img'=>'community-meet.webp',
   'imgalt'=>'Community members in discussion at a meeting in Ludhiana',
   'body'=>'
<p><strong>Good preparation saves time and makes any guidance more useful.</strong> Whether you live in Ludhiana or abroad, the steps below help you present your matter clearly. This is general information drawn from long field experience; it is not a substitute for a practising advocate.</p>
<h2>Step 1: Write the facts in order</h2>
<p>Prepare a one-page timeline: what happened, when, where and who was involved. Keep opinions separate from facts and note any dates of FIRs, complaints, hearings or notices.</p>
<h2>Step 2: Gather your documents</h2>
<ul>
<li>Copies of any FIR, complaint, notice, summons or court order</li>
<li>Identity and address proof of those concerned</li>
<li>Property, financial or family documents relevant to the matter</li>
<li>Messages, receipts or photographs that support your account</li>
</ul>
<h2>Step 3: Note what has already been done</h2>
<p>List the offices or police stations already approached, the officer or counter you met, any diary or receipt number, and the outcome so far.</p>
<h2>Step 4: Decide what you need</h2>
<p>Is it an explanation of the procedure, direction on whom to approach, or help being heard? Being clear about the outcome you want makes the conversation short and productive.</p>
<h2>Step 5: Reach out with a short summary</h2>
<p>Call or WhatsApp +91 97796 91011 or email malhotra0771@gmail.com with your summary. NRIs and families abroad should mention their time zone and the best time to call, since cases handled remotely need dedicated time and attention.</p>
<h2>Remember</h2>
<p>Stay calm, never pay anyone to “fix” a case, and keep copies of everything. Basic guidance for the poor and needy is offered free of cost.</p>',
 ],
];
