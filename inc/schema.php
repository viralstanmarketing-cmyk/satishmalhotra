<?php
// JSON-LD builders. Everything below is drawn from the client's own documents; no reviews/ratings are fabricated.
function schema_person(){
  return [
    '@type' => 'Person', '@id' => url('/#person'),
    'name' => 'Satish Malhotra',
    'alternateName' => ['Satish Malhotra ADCP', 'Satish Malhotra Ludhiana', 'Satish Malhotra Punjab Police', 'Satish Malhotra Ex ADCP Ludhiana', 'Satish Malhotra BJP Punjab', 'Satish Malhotra Hambowal', 'Bet Da Puttar'],
    'url' => url('/'),
    'image' => ['@type'=>'ImageObject','url'=>url('/assets/img/og-image.jpg'),'width'=>1200,'height'=>630],
    'description' => 'Satish Malhotra is a retired Additional Deputy Commissioner of Police (ADCP) of Punjab Police, former spokesperson and Karyakarni (executive) member of the Bharatiya Janata Party, Punjab, and a social worker from Ludhiana, Punjab, India.',
    'jobTitle' => ['Former Additional Deputy Commissioner of Police (ADCP), Punjab Police','Former Spokesperson, BJP Punjab','Former Karyakarni Member, Punjab BJP'],
    'gender' => 'Male',
    'nationality' => ['@type'=>'Country','name'=>'India'],
    'birthPlace' => ['@type'=>'Place','name'=>'Hambowal (Bet), near Machhiwara, Punjab, India'],
    'homeLocation' => ['@type'=>'Place','name'=>'Ludhiana, Punjab, India'],
    'address' => ['@type'=>'PostalAddress','addressLocality'=>'Ludhiana','addressRegion'=>'Punjab','addressCountry'=>'IN'],
    'telephone' => '+91-97796-91011',
    'email' => 'mailto:malhotra0771@gmail.com',
    'alumniOf' => [
      ['@type'=>'CollegeOrUniversity','name'=>'Arya College, Ludhiana'],
      ['@type'=>'CollegeOrUniversity','name'=>'Punjabi University, Patiala'],
    ],
    'hasCredential' => ['@type'=>'EducationalOccupationalCredential','name'=>'LLB (Bachelor of Laws), Dehradun'],
    'worksFor' => ['@type'=>'Organization','name'=>'Punjab Police','description'=>'Served around 40 years; retired 31 March 2016'],
    'affiliation' => [
      ['@type'=>'Organization','name'=>'Bharatiya Janata Party (BJP), Punjab','description'=>'Former spokesperson and former Karyakarni (executive) member'],
      ['@type'=>'Organization','name'=>'Veer Haqiqat Rai School, Ludhiana','description'=>'Chairman and Trustee'],
      ['@type'=>'Organization','name'=>'Rocball Association of Punjab','description'=>'President'],
      ['@type'=>'Organization','name'=>'Federation of Rocball Association of India','description'=>'Member'],
    ],
    'award' => [
      "President's Police Medal for Meritorious Service (2006)",
      'D.G.P. Commendation Disc',
      'Rajiv Gandhi Award (2016), New Delhi',
      "Chief Minister's Commendation – Dal Bazar fire rescue, Ludhiana (2015)",
      "Nominated by the Government of Punjab for the President's Police Medal for Gallantry",
    ],
    'knowsAbout' => ['Punjab Police','Law and order','Criminal investigation','Public administration','Extradition','Community welfare','Rocball','Punjab (Majha, Malwa, Doaba)','Public grievance redressal','Free legal guidance','Police procedure and FIR guidance','Community outreach','Ludhiana','NRI legal consultation'],
    'knowsLanguage' => ['pa','hi','en'],
    'sameAs' => [YT_URL, FB_URL],
    'mainEntityOfPage' => url('/about'),
  ];
}
function schema_website(){
  return [
    '@type'=>'WebSite','@id'=>url('/#website'),'url'=>url('/'),'name'=>'Satish Malhotra – Official Website',
    'description'=>'Official website of Satish Malhotra, Ex-ADCP Punjab Police, Ex-Spokesperson BJP Punjab and Ex-Karyakarni Punjab BJP, Ludhiana.',
    'inLanguage'=>'en-IN','publisher'=>['@id'=>url('/#person')],'about'=>['@id'=>url('/#person')],
  ];
}
function schema_org(){
  return [
    '@type'=>'Organization','@id'=>url('/#org'),'name'=>'Satish Malhotra – Public Service','url'=>url('/'),
    'logo'=>['@type'=>'ImageObject','url'=>url('/assets/icon-512.png'),'width'=>512,'height'=>512],
    'founder'=>['@id'=>url('/#person')],
    'contactPoint'=>['@type'=>'ContactPoint','telephone'=>'+91-97796-91011','email'=>'malhotra0771@gmail.com','contactType'=>'public guidance','areaServed'=>['IN','GB','CA','US','AU'],'availableLanguage'=>['English','Hindi','Punjabi']],
  ];
}
function schema_service(){
  return [
    '@type'=>['ProfessionalService','Service'],'@id'=>url('/#guidance'),
    'name'=>'Free Public Guidance – Police, Legal & Grievance Support',
    'serviceType'=>'Public guidance on police and legal procedures, grievances, and NRI matters',
    'description'=>'Free basic legal and police-procedure guidance for the poor and needy, and personalised guidance for NRIs and families abroad, offered by Satish Malhotra, Ex-ADCP Punjab Police.',
    'provider'=>['@id'=>url('/#person')],
    'url'=>url('/contact'),'telephone'=>'+91-97796-91011','email'=>'malhotra0771@gmail.com',
    'address'=>['@type'=>'PostalAddress','addressLocality'=>'Ludhiana','addressRegion'=>'Punjab','addressCountry'=>'IN'],
    'areaServed'=>[['@type'=>'City','name'=>'Ludhiana'],['@type'=>'State','name'=>'Punjab'],['@type'=>'Country','name'=>'India']],
    'audience'=>['@type'=>'Audience','audienceType'=>'Poor and needy citizens, NRIs and families abroad'],
    'priceRange'=>'Free',
    'offers'=>['@type'=>'Offer','price'=>'0','priceCurrency'=>'INR','description'=>'Free basic guidance','availability'=>'https://schema.org/InStock'],
    'image'=>url('/assets/img/og-image.jpg'),
    'potentialAction'=>['@type'=>'ReserveAction','name'=>'Book a consultation','target'=>['@type'=>'EntryPoint','urlTemplate'=>url('/consultation'),'actionPlatform'=>['https://schema.org/DesktopWebPlatform','https://schema.org/MobileWebPlatform']],'result'=>['@type'=>'Reservation','name'=>'Consultation request']],
  ];
}
function schema_breadcrumb($crumbs){
  $items=[]; $i=1;
  foreach($crumbs as $c){ $items[]=['@type'=>'ListItem','position'=>$i++,'name'=>$c[0],'item'=>url($c[1])]; }
  return ['@type'=>'BreadcrumbList','itemListElement'=>$items];
}
function schema_faq($faqs){
  $q=[]; foreach($faqs as $f){ $q[]=['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]]; }
  return ['@type'=>'FAQPage','mainEntity'=>$q];
}
function jsonld($nodes){
  return '<script type="application/ld+json">'.json_encode(['@context'=>'https://schema.org','@graph'=>array_values($nodes)], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT).'</script>';
}
