// Miftâh : marche sans connexion.
// - V : la coquille de l'appli (index.html…), renouvelée à chaque version.
// - D : les données (Coran, traduction, images, polices…), gardées d'une version à l'autre.
// - A : l'audio téléchargé pour l'écoute hors ligne.  - U : les dessins envoyés dans « Composer ».
const V='miftah-v162',D='miftah-data',A='miftah-audio',U='miftah-user';
const SHELL=['./','index.html','manifest.webmanifest','icon-192.png','icon-180.png','logo.svg','symbole.svg','main.json','cov.json','lib/jspdf.umd.min.js','offline.json'];
self.addEventListener('install',e=>{e.waitUntil(caches.open(V).then(c=>Promise.all(SHELL.map(u=>c.add(u).catch(()=>{})))).then(()=>self.skipWaiting()))});
self.addEventListener('activate',e=>{e.waitUntil(caches.open(D).then(c=>Promise.all(['icon-192.png','icon-180.png','icon-512.png','icon-maskable-512.png','favicon.ico','og.png','qr.png'].map(u=>c.delete(new URL(u,self.registration.scope).href,{ignoreSearch:true})))).catch(()=>{}).then(()=>caches.keys()).then(k=>Promise.all(k.filter(x=>/^miftah-v\d+$/.test(x)&&x!==V).map(x=>caches.delete(x)))).then(()=>self.clients.claim()))});
const FONT=/^https:\/\/fonts\.(googleapis|gstatic)\.com$/,AUDIO=/^https:\/\/(everyayah\.com|cdn\.mp3quran\.net)$/;
const fresh=new Set();
function timeout(p,ms){return new Promise((res,rej)=>{const t=setTimeout(()=>rej(new Error('lent')),ms);p.then(r=>{clearTimeout(t);res(r)},e=>{clearTimeout(t);rej(e)})})}
async function shell(req){
  try{const r=await timeout(fetch(req),4000);if(r&&r.ok){const c=await caches.open(V);c.put('index.html',r.clone())}return r}
  catch(e){return (await caches.match('index.html'))||(await caches.match('./'))||new Response('<h1>Hors ligne</h1><p>Ouvre Miftâh une fois avec une connexion pour qu\'il marche ensuite sans connexion.</p>',{headers:{'Content-Type':'text/html; charset=utf-8'}})}}
async function data(req){
  const hit=await caches.match(req,{ignoreVary:true});
  const get=async()=>{const r=await fetch(req);if(r&&(r.ok||r.type==='opaque')){const c=await caches.open(D);await c.put(req,r.clone())}return r};
  if(hit){if(/\.json$/.test(new URL(req.url).pathname)&&!fresh.has(req.url)){fresh.add(req.url);get().catch(()=>{})}return hit}
  try{return await get()}catch(e){return new Response('',{status:504,statusText:'Hors ligne'})}}
// Audio rangé : on le sert avec la prise en charge des plages (Safari en a besoin pour lire)
async function audio(req){const c=await caches.open(A);const hit=await c.match(req.url);if(!hit)return fetch(req);
  if(hit.type==='opaque')return req.mode==='cors'?fetch(req).catch(()=>hit):hit;return ranged(hit,req.headers.get('range'))}
// Sert un fichier rangé en respectant la plage demandée (Safari refuse de lire un son sans cela)
async function ranged(hit,rg){const b=await hit.blob(),ty=hit.headers.get('content-type')||'audio/mpeg';
  if(!rg)return new Response(b,{status:200,headers:{'Content-Type':ty,'Content-Length':b.size,'Accept-Ranges':'bytes'}});
  const m=/bytes=(\d*)-(\d*)/.exec(rg);let s=m&&m[1]?+m[1]:0,en=m&&m[2]?+m[2]:b.size-1;if(m&&!m[1]&&m[2]){s=Math.max(0,b.size-+m[2]);en=b.size-1}en=Math.min(en,b.size-1);
  if(s>=b.size)return new Response('',{status:416,headers:{'Content-Range':`bytes */${b.size}`}});
  return new Response(b.slice(s,en+1),{status:206,headers:{'Content-Type':ty,'Content-Length':en-s+1,'Content-Range':`bytes ${s}-${en}/${b.size}`,'Accept-Ranges':'bytes'}})}
// Sons et vidéos du site (adhan…) : jamais une réponse entière à une demande de plage, sinon l'iPhone ne joue rien
async function media(req){const rg=req.headers.get('range');let hit=null;try{hit=await caches.match(req.url,{ignoreVary:true})}catch(e){}
  if(hit&&hit.status===200)return ranged(hit,rg);
  if(!rg){try{const r=await fetch(req);if(r.ok&&r.status===200){const c=await caches.open(D);c.put(req.url,r.clone()).catch(()=>{})}return r}catch(e){return new Response('',{status:504,statusText:'Hors ligne'})}}
  fetch(req.url).then(r=>{if(r.ok&&r.status===200)return caches.open(D).then(c=>c.put(req.url,r))}).catch(()=>{});
  try{return await fetch(req)}catch(e){return new Response('',{status:504,statusText:'Hors ligne'})}}
self.addEventListener('fetch',e=>{const req=e.request;if(req.method!=='GET')return;const u=new URL(req.url);
  if(u.origin===location.origin){
    if(/\.(mp3|m4a|aac|wav|ogg|opus|mp4|webm)$/i.test(u.pathname)){e.respondWith(media(req));return}
    if(/\/u\/[\w-]+\.svg$/.test(u.pathname)){e.respondWith(caches.open(U).then(c=>c.match(req.url)).then(r=>r||new Response('',{status:404})));return}
    // Le serveur des comptes et le tableau de bord ne passent jamais par le cache
    if(/\/(serveur|admin|android)\//.test(u.pathname))return;
    if(/\/(index\.html)?$/.test(u.pathname)){e.respondWith(shell(req));return}
    if(req.mode==='navigate'){e.respondWith(fetch(req).catch(()=>caches.match(req).then(r=>r||caches.match('index.html'))));return}
    if(u.pathname.endsWith('/sw.js'))return;
    e.respondWith(data(req));return}
  if(FONT.test(u.origin)){e.respondWith(data(req));return}
  if(AUDIO.test(u.origin)){e.respondWith(audio(req));return}});
// Notifications envoyées par l'équipe de Miftâh
self.addEventListener('push',e=>{let d={};try{d=e.data?e.data.json():{}}catch(x){d={body:e.data?e.data.text():''}}
  e.waitUntil(self.registration.showNotification(d.title||'Miftâh',{body:d.body||'',icon:'icon-192.png',badge:'icon-192.png',tag:d.tag||'miftah',data:{url:d.url||'./'}}))});
self.addEventListener('notificationclick',e=>{e.notification.close();const u=new URL((e.notification.data&&e.notification.data.url)||'./',self.registration.scope).href;
  e.waitUntil(clients.matchAll({type:'window',includeUncontrolled:true}).then(L=>{for(const c of L){if(c.url.startsWith(self.registration.scope)&&!c.url.includes('/admin/')&&'focus' in c){c.navigate&&c.navigate(u).catch(()=>{});return c.focus()}}return clients.openWindow(u)}))});
