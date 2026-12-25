// Parcourt tous les liens internes, contrôle les JSON-LD et les images.
const {chromium}=require('playwright');const B=process.env.SITE_URL||'http://localhost:8080';
(async()=>{const seen=new Map([[B+'/','']]),q=[B+'/'];let bad=0,ext=new Set(),titles=new Map(),types={};
const work=async()=>{while(q.length){const u=q.shift();const r=await fetch(u);const t=(r.headers.get('content-type')||'').includes('html')?await r.text():'';if(r.redirected&&!/[?]/.test(u)){bad++;console.log('lien redirigé',u,'vers',r.url,'depuis',seen.get(u))}
if(r.status>=400){bad++;console.log(r.status,u,'depuis',seen.get(u))}
const ti=(t.match(/<title>(.*?)<\/title>/)||[])[1];if(ti&&r.url===u&&!/[?]/.test(u)){if(titles.has(ti)){bad++;console.log('titre en double',ti,u,titles.get(ti))}titles.set(ti,u)}
if(/<!-- \/?wp:/.test(t)){bad++;console.log('bloc non affiché',u)}
for(const m of t.matchAll(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/g)){try{const j=JSON.parse(m[1]);for(const n of j['@graph']||[j]){types[[].concat(n['@type']).join('+')]=(types[[].concat(n['@type']).join('+')]||0)+1}}catch(e){bad++;console.log('JSON-LD invalide',u)}}
for(const m of t.matchAll(/<a[^>]+href="([^"]+)"/g)){let h;try{h=new URL(m[1].replace(/&amp;|&#038;/g,'&'),u)}catch(e){bad++;console.log('lien invalide',m[1]);continue}h.hash='';if(h.origin!==B){if(/^http/.test(h.protocol))ext.add(h.href);continue}if(!seen.has(h.href)){seen.set(h.href,u);q.push(h.href)}}}};
while(q.length)await Promise.all([1,2,3,4].map(work));
console.log('liens internes',seen.size,'problèmes',bad,'externes',[...ext].slice(0,8),JSON.stringify(types));
const b=await chromium.launch();for(const u of ['/','/prestations/spa-sauna-jacuzzi/']){const p=await b.newPage({viewport:{width:390,height:844}});await p.goto(B+u);await p.evaluate(async()=>{for(let y=0;y<document.body.scrollHeight;y+=400){scrollTo(0,y);await new Promise(r=>setTimeout(r,120))}});await p.waitForLoadState('networkidle');console.log(u,'images',await p.evaluate(()=>[...document.images].map(i=>i.naturalWidth>0).reduce((a,x)=>(a[x?0:1]++,a),[0,0])))}await b.close()})();
