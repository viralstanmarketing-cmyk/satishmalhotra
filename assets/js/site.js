(function(){
  var h=document.querySelector('.site-header'),t=document.querySelector('.menu-toggle');
  if(t){t.addEventListener('click',function(){var o=h.classList.toggle('menu-open');t.setAttribute('aria-expanded',o);t.setAttribute('aria-label',o?'Close menu':'Open menu')});
    document.addEventListener('keydown',function(e){if(e.key==='Escape'&&h.classList.contains('menu-open'))t.click()})}
  // reveal
  var rv=[].slice.call(document.querySelectorAll('.rv'));
  if('IntersectionObserver' in window){var io=new IntersectionObserver(function(es){es.forEach(function(x){if(x.isIntersecting){x.target.classList.add('in');io.unobserve(x.target)}})},{threshold:.12});rv.forEach(function(el){io.observe(el)})}else rv.forEach(function(el){el.classList.add('in')});
  // counters
  var cs=document.querySelectorAll('[data-count]');
  if('IntersectionObserver' in window&&!matchMedia('(prefers-reduced-motion:reduce)').matches){var co=new IntersectionObserver(function(es){es.forEach(function(x){if(!x.isIntersecting)return;var el=x.target,end=+el.dataset.count,suf=el.dataset.suffix||'',s=null;co.unobserve(el);
    (function f(ts){if(!s)s=ts;var p=Math.min((ts-s)/1400,1);el.textContent=Math.floor(end*(1-Math.pow(1-p,3)))+suf;if(p<1)requestAnimationFrame(f);else el.textContent=end+suf})(performance.now())})},{threshold:.6});cs.forEach(function(el){co.observe(el)})}
  // lightbox
  var items=[].slice.call(document.querySelectorAll('[data-lightbox] a')),lb,im,cp,i=0;
  if(items.length){
    lb=document.createElement('div');lb.className='lb';lb.setAttribute('role','dialog');lb.setAttribute('aria-modal','true');lb.setAttribute('aria-label','Image viewer');
    lb.innerHTML='<button class="x" aria-label="Close">✕</button><button class="pv" aria-label="Previous">‹</button><img alt=""><p></p><button class="nx" aria-label="Next">›</button>';
    document.body.appendChild(lb);im=lb.querySelector('img');cp=lb.querySelector('p');
    function show(n){i=(n+items.length)%items.length;var a=items[i];im.src=a.href;im.alt=a.querySelector('img').alt;cp.textContent=a.dataset.caption||''}
    function open(n){show(n);lb.classList.add('open');document.body.style.overflow='hidden';lb.querySelector('.x').focus()}
    function close(){lb.classList.remove('open');document.body.style.overflow='';im.removeAttribute('src')}
    items.forEach(function(a,n){a.addEventListener('click',function(e){e.preventDefault();open(n)})});
    lb.querySelector('.x').onclick=close;lb.querySelector('.pv').onclick=function(){show(i-1)};lb.querySelector('.nx').onclick=function(){show(i+1)};
    lb.addEventListener('click',function(e){if(e.target===lb)close()});
    document.addEventListener('keydown',function(e){if(!lb.classList.contains('open'))return;if(e.key==='Escape')close();if(e.key==='ArrowLeft')show(i-1);if(e.key==='ArrowRight')show(i+1)});
  }
  function save(d,k){try{d.append('kind',k);fetch('/enquiry',{method:'POST',body:d,keepalive:true})}catch(x){}}
  // contact form -> mailto
  var f=document.getElementById('enquiry');
  if(f){f.addEventListener('submit',function(e){e.preventDefault();var d=new FormData(f);save(d,'contact');
    var body='Name: '+d.get('name')+'\nPhone/WhatsApp: '+d.get('phone')+'\nLocation: '+d.get('place')+'\nTopic: '+d.get('topic')+'\n\n'+d.get('msg');
    location.href='mailto:'+f.dataset.to+'?subject='+encodeURIComponent('Website enquiry – '+d.get('topic'))+'&body='+encodeURIComponent(body)})}
})();

(function(){
  var bar=document.querySelector('.progress i'),rms=[].slice.call(document.querySelectorAll('.roadmap'));
  function onScroll(){
    var h=document.documentElement,max=h.scrollHeight-innerHeight;if(bar)bar.style.transform='scaleX('+(max>0?Math.min(scrollY/max,1):0)+')';
    rms.forEach(function(r){var b=r.getBoundingClientRect(),mid=innerHeight*.55,p=(mid-b.top)/b.height*100;r.style.setProperty('--p',Math.max(0,Math.min(100,p)));
      [].forEach.call(r.querySelectorAll('.rm'),function(n){n.classList.toggle('on',n.getBoundingClientRect().top<mid)})})}
  addEventListener('scroll',onScroll,{passive:true});addEventListener('resize',onScroll);onScroll();
  // hero tilt (desktop, motion allowed)
  var art=document.querySelector('.hero-art');
  if(art&&matchMedia('(hover:hover) and (min-width:961px)').matches&&!matchMedia('(prefers-reduced-motion:reduce)').matches){
    art.addEventListener('mousemove',function(e){var b=art.getBoundingClientRect(),x=(e.clientX-b.left)/b.width-.5,y=(e.clientY-b.top)/b.height-.5;art.style.transform='perspective(900px) rotateY('+(x*7)+'deg) rotateX('+(-y*5)+'deg)'});
    art.addEventListener('mouseleave',function(){art.style.transform=''})}
  // consultation form
  var cf=document.getElementById('consult');
  if(cf){
    var dt=cf.querySelector('[name=date]');if(dt){dt.min=new Date().toISOString().split('T')[0]}
    document.querySelectorAll('[data-pick]').forEach(function(a){a.addEventListener('click',function(){var s=cf.querySelector('[name=type]');[].forEach.call(s.options,function(o){if(o.text.replace(/&/g,'&')===a.dataset.pick||o.text===a.dataset.pick)s.value=o.value})})});
    cf.querySelectorAll('[data-via]').forEach(function(b){b.addEventListener('click',function(){
      var d=new FormData(cf),err=document.getElementById('c-err');
      if(!d.get('name').trim()||!d.get('phone').trim()||!d.get('msg').trim()){err.hidden=false;return}err.hidden=true;save(d,'consultation');
      var t='Namaste Satish Malhotra ji, I would like to book a consultation.\n\nType: '+d.get('type')+'\nName: '+d.get('name')+'\nPhone: '+d.get('phone')+'\nCity/Country: '+(d.get('place')||'-')+'\nMode: '+d.get('mode')+'\nPreferred date: '+(d.get('date')||'flexible')+' ('+d.get('time')+')'+(d.get('needy')?'\nNeeds FREE guidance (poor/needy family)':'')+'\n\nMatter:\n'+d.get('msg');
      if(b.dataset.via==='wa')window.open('https://wa.me/'+cf.dataset.wa+'?text='+encodeURIComponent(t),'_blank','noopener');
      else location.href='mailto:'+cf.dataset.to+'?subject='+encodeURIComponent('Consultation request – '+d.get('type'))+'&body='+encodeURIComponent(t)})})}
})();
