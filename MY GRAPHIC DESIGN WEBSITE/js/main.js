/* ============================================================
   MR. EMMIE - Shared site JavaScript
   Change WHATSAPP_NUMBER and PORTFOLIO_DATA if not using the PHP admin.
   ============================================================ */
const SITE_CONFIG={
  phone:'+237651060000', // CHANGE HERE
  email:'emmiedesign24@gmail.com',
  whatsappNumber:'237651060000',
  social:{instagram:'https://instagram.com/mr.emmie237',tiktok:'https://tiktok.com/@mr.emmie237',facebook:'https://facebook.com/mr.emmie237',youtube:'https://youtube.com/@mr.emmie237'}
};
const WHATSAPP='https://wa.me/'+SITE_CONFIG.whatsappNumber+'?text='+encodeURIComponent('Hello Mr. Emmie, I would like to make an order / get a quote.');

// 12 editable portfolio items (used when the PHP database/API is unavailable)
const PORTFOLIO_DATA=[
 {id:1,title:'Royal Logo Identity',category:'Logos & Branding',image:'images/portfolio/placeholder-1.svg'},
 {id:2,title:'Church Event Flyer',category:'Flyers & Posters',image:'images/portfolio/placeholder-2.svg'},
 {id:3,title:'Business Roll-Up',category:'Banners & Roll-Ups',image:'images/portfolio/placeholder-3.svg'},
 {id:4,title:'Premium Business Cards',category:'Business Cards',image:'images/portfolio/placeholder-4.svg'},
 {id:5,title:'Custom Branded T-Shirt',category:'T-Shirts & Mugs',image:'images/portfolio/placeholder-5.svg'},
 {id:6,title:'Corporate Catalogue',category:'Other Prints',image:'images/portfolio/placeholder-6.svg'},
 {id:7,title:'Brand Identity Collection',category:'Logos & Branding',image:'images/portfolio/placeholder-7.svg'},
 {id:8,title:'Event Poster',category:'Flyers & Posters',image:'images/portfolio/placeholder-8.svg'},
 {id:9,title:'Outdoor Banner',category:'Banners & Roll-Ups',image:'images/portfolio/placeholder-9.svg'},
 {id:10,title:'Double-Sided Business Card',category:'Business Cards',image:'images/portfolio/placeholder-10.svg'},
 {id:11,title:'Printed Mug',category:'T-Shirts & Mugs',image:'images/portfolio/placeholder-11.svg'},
 {id:12,title:'Stickers & Labels',category:'Other Prints',image:'images/portfolio/placeholder-12.svg'}
];

const $=(s,p=document)=>p.querySelector(s);const $$=(s,p=document)=>[...p.querySelectorAll(s)];
const FRENCH_TEXT={
  'Home':'Accueil','Services & Prices':'Services & Tarifs','Portfolio':'Portfolio','About':'À propos','Contact':'Contact','WhatsApp Us':'Nous contacter','WhatsApp':'WhatsApp',
  'Design · Print · Innovate':'Création · Impression · Innovation','Designs That Make Your Brand Stand Out':'Des créations qui font ressortir votre marque',
  'Creative designs. Quality printing. Professional results.':'Créations originales. Impression de qualité. Résultats professionnels.',
  'Order on WhatsApp':'Commander sur WhatsApp','View Our Work':'Voir nos réalisations','View full portfolio':'Voir tout le portfolio',
  'What we do':'Nos services','Our Main Services':'Nos principaux services','Graphic Design':'Design graphique','Printing':'Impression','Brand Identity':'Identité de marque','Office Services':'Services de bureau',
  'Logos, flyers, posters and complete visual identities.':'Logos, flyers, affiches et identités visuelles complètes.',
  'Sharp, durable prints for every size and occasion.':'Des impressions nettes et durables pour toutes les occasions.',
  'Professional brand systems that make you memorable.':'Des identités professionnelles qui rendent votre marque mémorable.',
  'Typing, photocopying, scanning and lamination.':'Saisie, photocopie, numérisation et plastification.',
  'See all services and prices':'Voir tous les services et tarifs','The MR. EMMIE difference':'La différence MR. EMMIE','Why Choose Us':'Pourquoi nous choisir',
  'High Quality Print':'Impression de haute qualité','Fast Delivery':'Livraison rapide','Professional Team':'Équipe professionnelle','Competitive Prices':'Prix compétitifs',
  'Careful finishing and attention to every detail.':'Finitions soignées et attention portée à chaque détail.',
  'Efficient service that respects your timeline.':'Un service efficace qui respecte vos délais.',
  'Friendly creative support from idea to finish.':'Un accompagnement créatif du concept jusqu’au résultat.',
  'Great value tailored to your exact project.':'Une offre adaptée à votre projet avec un excellent rapport qualité-prix.',
  'Selected work':'Travaux sélectionnés','Featured Projects':'Projets en vedette','Simple process':'Processus simple','How to Order':'Comment commander',
  'Send Your Idea':'Envoyez votre idée','Contact us on WhatsApp and tell us what you need.':'Contactez-nous sur WhatsApp et indiquez-nous vos besoins.',
  'Quote & Design Proof':'Devis & aperçu','Receive your quote and review the design proof.':'Recevez votre devis et examinez l’aperçu du design.',
  'Approve & Receive':'Validez & recevez','Approve the design, then get your finished order.':'Validez le design, puis recevez votre commande.',
  'Bring your ideas to life':'Donnez vie à vos idées','Tell us your vision. We will help you create it professionally.':'Présentez-nous votre vision. Nous vous aiderons à la réaliser professionnellement.',
  'Chat on WhatsApp':'Discuter sur WhatsApp','Quick Links':'Liens rapides','Admin Login':'Connexion administrateur','About Us':'À propos de nous','Contact':'Contact','Creative design and quality printing for individuals, businesses and organisations in Yaoundé and beyond.':'Design créatif et impression de qualité pour particuliers, entreprises et organisations à Yaoundé et partout.',
  'Ask for a quote':'Demander un devis','From':'À partir de','FCFA':'FCFA','Contact for a quote':'Contact pour un devis',
  'Our Services':'Nos services','Professional solutions for every visual need.':'Des solutions professionnelles pour tous vos besoins visuels.',
  'Filter work':'Filtrer les travaux','All Work':'Tous les projets','Logos & Branding':'Logos & Identité','Flyers & Posters':'Flyers & Affiches','Banners & Roll-Ups':'Bannières & Roll-ups','Business Cards':'Cartes de visite','T-Shirts & Mugs':'T-shirts & Mugs','Other Prints':'Autres impressions',
  'Your Brand, Our Priority.':'Votre marque, notre priorité.','About MR. EMMIE':'À propos de MR. EMMIE','Our Story':'Notre histoire','Who we are':'Qui sommes-nous',
  'Get in Touch':'Prenez contact','Contact Us':'Contactez-nous','Visit Us':'Nous rendre visite','Opening Hours':'Horaires d’ouverture','Send a Message':'Envoyez-nous un message',
  'Name':'Nom','Phone / WhatsApp':'Téléphone / WhatsApp','Service':'Service','Message':'Message','Send on WhatsApp':'Envoyer sur WhatsApp',
  'Track order':'Suivi de commande','Request a quote':'Demander un devis','How is pricing determined?':'Comment le prix est-il calculé?',
  'Your quote depends on dimensions, quantity, material and design complexity. Share those details to get an accurate price.':'Votre devis dépend du format, de la quantité, du support et de la complexité du design. Envoyez ces détails pour recevoir un prix précis.',
  'Helpful information':'Aide','Frequently asked questions':'Questions fréquentes',
  'How long does an order take?':'Quels sont les délais ?','Turnaround depends on the type of work, quantity and design approval. We confirm an estimated timeline with your quote.':'Le délai dépend du type de travail, de la quantité et de la validation du design. Nous confirmons le délai avec votre devis.',
  'How do I get an accurate quote?':'Comment obtenir un devis précis ?','Include the service, dimensions, quantity, material and your target date in the quote form.':'Indiquez le service, les dimensions, la quantité, le support et votre date souhaitée dans le formulaire de devis.',
  'Which file formats can I send?':'Quels fichiers puis-je envoyer ?','We accept PDF, PNG, JPG, WEBP, SVG, AI and PSD. Attach your reference file in the WhatsApp chat.':'Nous acceptons les formats PDF, PNG, JPG, WEBP, SVG, AI et PSD. Pour WhatsApp, joignez votre fichier dans la conversation.',
  'Can I review the design before printing?':'Puis-je vérifier le design avant impression ?','Yes. Production starts after you approve the final design proof.':'Oui. La production commence après votre validation du visuel final.',
  'Where do I collect my order?':'Où récupérer ma commande ?','Our studio is in Mendong, Yaoundé. Contact us to confirm pickup or delivery options.':'Notre studio se trouve à Mendong, Yaoundé. Contactez-nous pour confirmer les options de retrait ou de livraison.',
  'Get directions':'Obtenir l’itinéraire','Customer feedback':'Avis clients','What clients say':'Ce que disent nos clients',
  'Genuine customer reviews will appear here.':'Les avis authentiques de nos clients apparaîtront ici.',
  'Quantity':'Quantité','Size / dimensions':'Taille / dimensions','Needed by':'Date souhaitée','Reference file (optional)':'Fichier de référence (facultatif)',
  'The file will not attach automatically. Please attach it in WhatsApp after the chat opens.':'Le fichier ne sera pas joint automatiquement. Joignez-le dans WhatsApp après ouverture de la conversation.',
  'Received':'Reçue','Designing':'En cours de conception','Awaiting approval':'En attente de validation','Printing':'Impression','Ready for pickup':'Prête à récupérer','Completed':'Terminée',
  'Your name':'Votre nom','e.g. 100':'Ex. 100','e.g. A5, 90 × 50 cm':'Ex. A5, 90 × 50 cm',
  'Project details:':'Détails du projet :','Choose a service':'Choisissez un service',
  'Open menu':'Ouvrir le menu','Describe your project, quantity, size or deadline...':'Décrivez votre projet, la quantité, le format ou le délai...'
};
function setupLanguageToggle(){
  const nav=$('.nav');
  if(!nav||$('.language-toggle'))return;

  const toggle=document.createElement('button');
  toggle.type='button';
  toggle.className='language-toggle';
  toggle.setAttribute('aria-label','Change language');

  const whatsapp=nav.querySelector('.nav-whatsapp');
  if(whatsapp)nav.insertBefore(toggle,whatsapp);else nav.appendChild(toggle);

  const applyLanguage=language=>{
    const french=language==='fr';
    document.documentElement.lang=french?'fr':'en';
    toggle.innerHTML=french?'FR <span>/ EN</span>':'EN <span>/ FR</span>';
    toggle.setAttribute('aria-pressed',french?'true':'false');
    toggle.dataset.language=french?'fr':'en';

    $$('*').forEach(el=>{
      if(el.closest('script,style')||el.classList.contains('language-toggle')||el.classList.contains('nav-theme-toggle'))return;
      const translate=text=>{
        const key=text.trim();
        const result=french?FRENCH_TEXT[key]:Object.keys(FRENCH_TEXT).find(english=>FRENCH_TEXT[english]===key);
        return result?text.replace(key,result):text;
      };
      if(el.children.length===0&&el.textContent.trim()){
        el.textContent=translate(el.textContent);
      }else{
        Array.from(el.childNodes).filter(node=>node.nodeType===Node.TEXT_NODE&&node.textContent.trim()).forEach(node=>{
          node.textContent=translate(node.textContent);
        });
      }
      ['placeholder','title','aria-label'].forEach(attribute=>{
        if(el.hasAttribute(attribute))el.setAttribute(attribute,translate(el.getAttribute(attribute)));
      });
    });
  };

  const saved=localStorage.getItem('mremmie-language')||(navigator.language.toLowerCase().startsWith('fr')?'fr':'en');
  applyLanguage(saved);
  toggle.addEventListener('click',()=>{
    const next=toggle.dataset.language==='fr'?'en':'fr';
    localStorage.setItem('mremmie-language',next);
    applyLanguage(next);
  });
}
function setupPublicThemeToggle(){
  const nav=$('.nav');
  if(!nav||$('.nav-theme-toggle'))return;

  const button=document.createElement('button');
  button.type='button';
  button.className='nav-theme-toggle';
  button.setAttribute('aria-label','Switch to dark mode');
  button.setAttribute('aria-pressed','false');
  button.innerHTML='<span class="theme-icon">☾</span><span class="theme-label">Dark</span>';

  const whatsapp=nav.querySelector('.nav-whatsapp');
  if(whatsapp)nav.insertBefore(button,whatsapp);else nav.appendChild(button);

  const applyTheme=theme=>{
    const dark=theme==='dark';
    document.body.classList.toggle('public-dark',dark);
    document.body.classList.toggle('public-light',!dark);
    document.documentElement.classList.toggle('public-light',!dark);
    document.documentElement.classList.toggle('public-dark',dark);
    button.setAttribute('aria-pressed',dark?'true':'false');
    button.setAttribute('aria-label',dark?'Switch to light mode':'Switch to dark mode');
    button.querySelector('.theme-icon').textContent=dark?'☀':'☾';
    button.querySelector('.theme-label').textContent=dark?'Light':'Dark';
  };

  const savedTheme=localStorage.getItem('mremmie-public-theme');
  applyTheme(savedTheme==='dark'?'dark':'light');
  button.addEventListener('click',()=>{
    const nextTheme=document.body.classList.contains('public-dark')?'light':'dark';
    localStorage.setItem('mremmie-public-theme',nextTheme);
    applyTheme(nextTheme);
  });
}
document.addEventListener('DOMContentLoaded',()=>{
  setupAdminLoginLink();
  setupLanguageToggle();
  setupPublicThemeToggle();
  setupMobileNavigation();
  $$('[data-wa]').forEach(el=>el.href=WHATSAPP);
  $$('.nav-links a').forEach(a=>{if(location.pathname.split('/').pop()===(a.getAttribute('href')||''))a.classList.add('active')});
  setupQuoteFields();
  setupOrderTracking();
  setupPricingGuidance();
  setupFaq();
  setupDirectionsLink();
  setupTestimonials();
  const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting)e.target.classList.add('visible')}),{threshold:.12});
  $$('.reveal').forEach(el=>io.observe(el));
  setupLightbox();
  setupContactForm();
  loadDynamicContent();
});

function setupAdminLoginLink(){
  const footerLinks=$('.footer-links');
  if(!footerLinks||footerLinks.querySelector('.admin-login-link'))return;
  const link=document.createElement('a');
  link.href='admin/login.php';
  link.className='btn btn-outline admin-login-link';
  link.textContent='Admin Login';
  footerLinks.appendChild(link);
}

function setupMobileNavigation(){
  const menu=$('.menu-toggle');
  const links=$('.nav-links');
  if(!menu||!links)return;

  const backdrop=document.createElement('button');
  backdrop.type='button';
  backdrop.className='nav-drawer-backdrop';
  backdrop.setAttribute('aria-label','Close navigation');
  document.body.appendChild(backdrop);

  let drawerSide='left';
  let touchStart=null;

  const close=()=>{
    links.classList.remove('open','drawer-right');
    backdrop.classList.remove('open');
    document.body.classList.remove('nav-drawer-open');
    menu.setAttribute('aria-expanded','false');
  };
  const open=side=>{
    if(!window.matchMedia('(max-width: 699px)').matches)return;
    drawerSide=side;
    links.classList.toggle('drawer-right',side==='right');
    links.classList.add('open');
    backdrop.classList.add('open');
    document.body.classList.add('nav-drawer-open');
    menu.setAttribute('aria-expanded','true');
  };

  menu.addEventListener('click',()=>{
    if(links.classList.contains('open'))close();
    else open(menu.getBoundingClientRect().left+menu.offsetWidth/2<window.innerWidth/2?'left':'right');
  });
  backdrop.addEventListener('click',close);
  links.addEventListener('click',event=>{
    if(event.target.closest('a'))close();
  });
  document.addEventListener('keydown',event=>{
    if(event.key==='Escape'&&links.classList.contains('open'))close();
  });
  window.addEventListener('resize',()=>{
    if(!window.matchMedia('(max-width: 699px)').matches)close();
  });
  document.addEventListener('touchstart',event=>{
    if(event.touches.length!==1)return;
    touchStart={x:event.touches[0].clientX,y:event.touches[0].clientY};
  },{passive:true});
  document.addEventListener('touchend',event=>{
    if(!touchStart||!event.changedTouches.length)return;
    const deltaX=event.changedTouches[0].clientX-touchStart.x;
    const deltaY=event.changedTouches[0].clientY-touchStart.y;
    const startX=touchStart.x;
    touchStart=null;
    if(Math.abs(deltaX)<55||Math.abs(deltaX)<Math.abs(deltaY))return;

    if(links.classList.contains('open')){
      if((drawerSide==='left'&&deltaX< -65)||(drawerSide==='right'&&deltaX>65))close();
      return;
    }
    if(startX<28&&deltaX>55)open('left');
    else if(startX>window.innerWidth-28&&deltaX< -55)open('right');
  },{passive:true});
}

async function loadDynamicContent(){
  try{const r=await fetch('php/api.php');if(r.ok){const data=await r.json();if(Array.isArray(data.portfolio)&&data.portfolio.length&&$('#portfolio-grid'))renderPortfolio(data.portfolio);if(Array.isArray(data.services)&&$('#dynamic-services'))renderServices(data.services);if(Array.isArray(data.testimonials))renderTestimonials(data.testimonials)}}catch(e){console.info('Using built-in content');}
}

function renderPortfolio(items){
  const grid=$('#portfolio-grid');if(!grid)return;grid.innerHTML='';items.forEach((item,i)=>{const f=document.createElement('figure');f.className='work-card reveal visible';f.dataset.category=item.category;f.dataset.index=i;f.innerHTML=`<img src="${item.image}" alt="${item.title} - ${item.category} by MR. EMMIE" loading="lazy"><figcaption>${item.title}</figcaption>`;grid.appendChild(f)});setupLightbox();
}
function renderServices(items){const host=$('#dynamic-services');const french=document.documentElement.lang==='fr';host.innerHTML='';items.forEach(s=>{const msg='Hello Mr. Emmie, I would like a quote for '+s.name+'.';const price=Number(s.price)>0?(french?'À partir de ':'From ')+Number(s.price).toLocaleString()+' FCFA':(french?'Demander un devis':'Request a quote');const ask=french?'Demander un devis':'Ask for a quote';const card=document.createElement('article');card.className='card price-card reveal visible';card.innerHTML=`<div class="icon">${s.icon||'◆'}</div><h3>${s.name}</h3><p>${s.description||''}</p><div class="price">${price}</div><a class="btn btn-outline" target="_blank" rel="noopener" href="https://wa.me/237651060000?text=${encodeURIComponent(msg)}">${ask}</a>`;host.appendChild(card)})}

function setupQuoteFields(){
  const form=$('#contact-form');
  if(!form||form.dataset.quoteReady)return;
  form.dataset.quoteReady='true';
  const french=document.documentElement.lang==='fr';
  const messageField=form.querySelector('[name="message"]')?.closest('.field');
  if(!messageField)return;
  const fields=document.createElement('div');
  fields.className='quote-details form-grid full';
  fields.innerHTML=`<label class="field">${french?'Quantité':'Quantity'}<input name="quantity" type="number" min="1" placeholder="${french?'Ex. 100':'e.g. 100'}"></label>
    <label class="field">${french?'Taille / dimensions':'Size / dimensions'}<input name="size" maxlength="100" placeholder="${french?'Ex. A5, 90 × 50 cm':'e.g. A5, 90 × 50 cm'}"></label>
    <label class="field full">${french?'Date souhaitée':'Needed by'}<input name="deadline" type="date"></label>
    <label class="field full">${french?'Fichier de référence (facultatif)':'Reference file (optional)'}<input name="reference_file" type="file" accept=".pdf,.png,.jpg,.jpeg,.webp,.svg,.ai,.psd"></label>
    <small class="quote-file-note full">${french?'Le fichier ne sera pas joint automatiquement. Joignez-le dans WhatsApp après ouverture de la conversation.':'The file will not attach automatically. Please attach it in WhatsApp after the chat opens.'}</small>`;
  messageField.before(fields);
}

function setupOrderTracking(){
  const navLinks=$('.nav-links');
  if(navLinks&&!navLinks.querySelector('[data-order-link]')){
    const french=document.documentElement.lang==='fr';
    const link=document.createElement('a');
    link.href=location.pathname.endsWith('contact.html')?'#order-tracking':'contact.html#order-tracking';
    link.dataset.orderLink='true';
    link.textContent=french?'Suivi de commande':'Track order';
    navLinks.appendChild(link);
  }
  const contactForm=$('#contact-form');
  const main=$('main');
  if(!contactForm||!main||$('#order-tracking'))return;
  const french=document.documentElement.lang==='fr';
  const section=document.createElement('section');
  section.className='section';
  section.id='order-tracking';
  section.innerHTML=`<div class="container order-tracking-card">
    <div><span class="section-kicker">${french?'Suivi de commande':'Order updates'}</span><h2>${french?'Suivez votre commande':'Track your order'}</h2><p>${french?'Saisissez la référence reçue et le numéro de téléphone utilisé lors de la commande.':'Enter the reference shared with you and the phone number used for your order.'}</p></div>
    <form class="order-lookup-form" id="order-lookup-form"><label class="field">${french?'Référence de commande':'Order reference'}<input name="reference" required maxlength="32" placeholder="ME-ABCDEF0123456789"></label><label class="field">${french?'Téléphone':'Phone number'}<input name="phone" type="tel" required autocomplete="tel"></label><button class="btn btn-primary" type="submit">${french?'Vérifier le statut':'Check status'}</button></form>
    <div class="order-lookup-result" id="order-lookup-result" role="status" aria-live="polite"></div>
  </div>`;
  const formSection=contactForm.closest('section');
  if(formSection)formSection.insertAdjacentElement('afterend',section);else main.appendChild(section);

  $('#order-lookup-form').addEventListener('submit',async event=>{
    event.preventDefault();
    const form=event.currentTarget;
    const button=form.querySelector('button');
    const result=$('#order-lookup-result');
    button.disabled=true;
    result.textContent=french?'Recherche en cours…':'Looking up your order…';
    try{
      const response=await fetch('php/order-status.php',{method:'POST',body:new FormData(form)});
      const data=await response.json();
      result.replaceChildren();
      if(!response.ok){
        const message=french
          ?(response.status===404?'Aucune commande ne correspond à ces informations. Vérifiez la référence et le numéro de téléphone.':'Vérifiez la référence et le numéro de téléphone, puis réessayez.')
          :(data.error||'Unable to look up this order.');
        throw new Error(message);
      }
      const order=data.order;
      const localizedStatus=french?({'Received':'Reçue','Designing':'En cours de conception','Awaiting approval':'En attente de validation','Printing':'En impression','Ready for pickup':'Prête à récupérer','Completed':'Terminée'}[order.status]||order.status):order.status;
      const title=document.createElement('strong');
      title.textContent=`${order.order_ref} · ${localizedStatus}`;
      const service=document.createElement('p');
      service.textContent=order.service;
      result.append(title,service);
      if(order.note){const note=document.createElement('p');note.textContent=order.note;result.appendChild(note)}
      const updated=document.createElement('small');
      updated.textContent=(french?'Dernière mise à jour : ':'Last updated: ')+order.updated_at;
      result.appendChild(updated);
      result.classList.add('is-success');
    }catch(error){
      result.textContent=error.message;
      result.classList.remove('is-success');
      result.classList.add('is-error');
    }finally{
      button.disabled=false;
    }
  });
}

function setupPricingGuidance(){
  const french=document.documentElement.lang==='fr';
  const quoteLabel=french?'Demander un devis':'Request a quote';
  $$('.price-card .price').forEach(price=>{
    if(/0\s*FCFA/i.test(price.textContent))price.textContent=quoteLabel;
  });
  const note=$('.price-note');
  if(!note||$('#pricing-guidance'))return;
  const guide=document.createElement('article');
  guide.className='pricing-guidance';
  guide.id='pricing-guidance';
  guide.innerHTML=`<strong>${french?'Comment le prix est-il calculé ?':'How is pricing determined?'}</strong><p>${french?'Chaque devis dépend du format, de la quantité, du support et de la complexité du design. Envoyez ces détails pour recevoir un prix précis.':'Your quote depends on dimensions, quantity, material and design complexity. Share those details to get an accurate price.'}</p><a class="btn btn-outline" href="contact.html#contact-form">${french?'Demander un devis':'Request a quote'}</a>`;
  note.insertAdjacentElement('afterend',guide);
}

function setupFaq(){
  if(!location.pathname.endsWith('services.html')||$('#service-faq'))return;
  const french=document.documentElement.lang==='fr';
  const entries=french?[
    ['Quels sont les délais ?', 'Le délai dépend du type de travail, de la quantité et de la validation du design. Nous confirmons le délai avec votre devis.'],
    ['Comment obtenir un devis précis ?', 'Indiquez le service, les dimensions, la quantité, le support et votre date souhaitée dans le formulaire de devis.'],
    ['Quels fichiers puis-je envoyer ?', 'Nous acceptons les formats PDF, PNG, JPG, WEBP, SVG, AI et PSD. Pour WhatsApp, joignez votre fichier dans la conversation.'],
    ['Puis-je vérifier le design avant impression ?', 'Oui. La production commence après votre validation du visuel final.'],
    ['Où récupérer ma commande ?', 'Notre studio se trouve à Mendong, Yaoundé. Contactez-nous pour confirmer les options de retrait ou de livraison.']
  ]:[
    ['How long does an order take?', 'Turnaround depends on the type of work, quantity and design approval. We confirm an estimated timeline with your quote.'],
    ['How do I get an accurate quote?', 'Include the service, dimensions, quantity, material and your target date in the quote form.'],
    ['Which file formats can I send?', 'We accept PDF, PNG, JPG, WEBP, SVG, AI and PSD. Attach your reference file in the WhatsApp chat.'],
    ['Can I review the design before printing?', 'Yes. Production starts after you approve the final design proof.'],
    ['Where do I collect my order?', 'Our studio is in Mendong, Yaoundé. Contact us to confirm pickup or delivery options.']
  ];
  const section=document.createElement('section');
  section.className='section';
  section.id='service-faq';
  section.innerHTML=`<div class="container faq-container"><div class="section-title"><span class="section-kicker">${french?'Aide':'Helpful information'}</span><h2>${french?'Questions fréquentes':'Frequently asked questions'}</h2></div><div class="faq-list">${entries.map(([question,answer])=>`<details class="faq-item"><summary>${question}</summary><p>${answer}</p></details>`).join('')}</div></div>`;
  $('main')?.appendChild(section);
}

function setupDirectionsLink(){
  const locationCard=$$('.contact-card').find(card=>card.querySelector('h3')?.textContent.trim()==='Location');
  if(!locationCard||locationCard.querySelector('.directions-link'))return;
  const link=document.createElement('a');
  link.className='directions-link';
  link.href='https://www.google.com/maps/search/?api=1&query=Mendong%2C+Yaounde%2C+Cameroon';
  link.target='_blank';
  link.rel='noopener';
  link.textContent=document.documentElement.lang==='fr'?'Obtenir l’itinéraire':'Get directions';
  locationCard.appendChild(link);
}

function setupTestimonials(){
  const page=location.pathname.split('/').pop();
  if((page&&page!=='index.html')||$('#customer-reviews'))return;
  const french=document.documentElement.lang==='fr';
  const section=document.createElement('section');
  section.className='section customer-reviews';
  section.id='customer-reviews';
  section.innerHTML=`<div class="container"><div class="section-title"><span class="section-kicker">${french?'Avis clients':'Customer feedback'}</span><h2>${french?'Ce que disent nos clients':'What clients say'}</h2></div><div class="testimonial-list"><p class="empty-reviews">${french?'Les avis authentiques de nos clients apparaîtront ici.':'Genuine customer reviews will appear here.'}</p></div></div>`;
  const cta=$$('.cta-banner').pop()?.closest('section');
  if(cta)cta.before(section);else $('main')?.appendChild(section);
}

function renderTestimonials(items){
  const list=$('.testimonial-list');
  if(!list||!items.length)return;
  list.replaceChildren();
  items.forEach(item=>{
    const card=document.createElement('article');
    card.className='testimonial-card';
    const rating=document.createElement('div');
    rating.className='testimonial-rating';
    rating.textContent='★'.repeat(Math.max(1,Math.min(5,Number(item.rating)||5)));
    const quote=document.createElement('blockquote');
    quote.textContent=`“${item.quote}”`;
    const author=document.createElement('strong');
    author.textContent=item.customer_name;
    const service=document.createElement('small');
    service.textContent=item.service;
    card.append(rating,quote,author,service);
    list.appendChild(card);
  });
}

function setupLightbox(){
  if(!$('#lightbox') || $('#lightbox').dataset.ready)return;const box=$('#lightbox');box.dataset.ready='true';let items=[],index=0;
  const open=()=>box.classList.add('open');const close=()=>box.classList.remove('open');
  const show=i=>{index=(i+items.length)%items.length;const item=items[index];$('#lightbox-image').src=item.image;$('#lightbox-image').alt=item.title;$('#lightbox-caption').textContent=item.title;$('#lightbox-project').href='https://wa.me/237651060000?text='+encodeURIComponent('Hello Mr. Emmie, I want something like this project: '+item.title);};
  document.addEventListener('click',e=>{const card=e.target.closest('.work-card');if(card){items=$$('.work-card').filter(c=>c.offsetParent!==null).map(c=>({title:c.querySelector('figcaption')?.textContent||'MR. EMMIE project',image:c.querySelector('img')?.src||''}));show(items.findIndex(x=>x.image===card.querySelector('img').src));open()}});
  $('#lightbox-close')?.addEventListener('click',close);$('.lightbox-nav.prev')?.addEventListener('click',()=>show(index-1));$('.lightbox-nav.next')?.addEventListener('click',()=>show(index+1));box.addEventListener('click',e=>{if(e.target===box)close()});document.addEventListener('keydown',e=>{if(!box.classList.contains('open'))return;if(e.key==='Escape')close();if(e.key==='ArrowLeft')show(index-1);if(e.key==='ArrowRight')show(index+1)});
  let sx=0;box.addEventListener('touchstart',e=>sx=e.touches[0].clientX,{passive:true});box.addEventListener('touchend',e=>{const dx=e.changedTouches[0].clientX-sx;if(Math.abs(dx)>50)show(index+(dx<0?1:-1))},{passive:true});
}

function setupContactForm(){
  const form=$('#contact-form');
  if(!form)return;
  form.addEventListener('submit',event=>{
    event.preventDefault();
    const data=new FormData(form);
    const french=document.documentElement.lang==='fr';
    const missing=french?'Non précisé':'Not specified';
    const lines=[
      french?'Bonjour MR. EMMIE, je souhaite recevoir un devis.':'Hello MR. EMMIE, I would like a quote.',
      `${french?'Nom':'Name'}: ${data.get('name')}`,
      `${french?'Téléphone/WhatsApp':'Phone/WhatsApp'}: ${data.get('phone')}`,
      `${french?'Service demandé':'Service'}: ${data.get('service')}`,
      `${french?'Quantité':'Quantity'}: ${data.get('quantity')||missing}`,
      `${french?'Taille/dimensions':'Size/dimensions'}: ${data.get('size')||missing}`,
      `${french?'Date souhaitée':'Needed by'}: ${data.get('deadline')||missing}`,
      `${french?'Détails du projet':'Project details'}: ${data.get('message')}`
    ];
    const file=data.get('reference_file');
    if(file&&file.name)lines.push(`${french?'Fichier de référence à joindre dans la conversation':'Reference file to attach in chat'}: ${file.name}`);
    window.open('https://wa.me/'+SITE_CONFIG.whatsappNumber+'?text='+encodeURIComponent(lines.join('\n')),'_blank','noopener');
  });
}
