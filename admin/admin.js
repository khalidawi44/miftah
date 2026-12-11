'use strict';
// Miftâh : tableau de bord de l'administrateur (statistiques, utilisateurs, classements, messages, réglages)
// ---------- Avatars : uniquement des formes de l'art islamique (géométrie, architecture, objets), aucun être vivant
const AVC=['#1d2a5c','#0f6b4f','#1f4fb8','#8a1c2b','#0f7a80','#9a6a12','#26262e','#5a1840'],AVN=['Nuit','Émeraude','Lapis','Rubis','Turquoise','Ocre','Charbon','Grenat'];
const AVS={
khatam:['Khatam (étoile à 8 branches)','<g fill="none" stroke="currentColor" stroke-width="3.2"><rect x="-15" y="-15" width="30" height="30"/><rect x="-15" y="-15" width="30" height="30" transform="rotate(45)"/><circle r="7"/></g>'],
hilal:['Croissant','<path fill="currentColor" d="M17.5,9.7A20,20 0 1,1 1.0,-20.0A17,17 0 1,0 17.5,9.7Z"/>'],
miftah:['Croissant et serrure','<path fill="currentColor" d="M12.6,8.9A18,18 0 1,1 -0.7,-17.9A15,15 0 1,0 12.6,8.9Z"/><circle cx="9" cy="-4" r="3.6" fill="currentColor"/><path d="M7.2,-2.5h3.6l1.6,8.5h-6.8z" fill="currentColor"/>'],
fanous:['Lanterne','<g fill="none" stroke="currentColor" stroke-width="2.6" stroke-linejoin="round"><circle cy="-23" r="3"/><path d="M-6,-20h12l4,7h-20z"/><path d="M-10,-13h20l-3,25h-14z"/><path d="M-3,-13v25M3,-13v25M-9,-1h18"/><path d="M-8,12h16l-3,6h-10z"/></g>'],
qubba:['Coupole','<g fill="currentColor"><path d="M-17,8C-17,-6 -9,-14 0,-17C9,-14 17,-6 17,8z"/><rect x="-20" y="9" width="40" height="11" rx="1.5"/><rect x="-1.2" y="-25" width="2.4" height="9"/><circle cy="-26" r="2.6"/></g>'],
minar:['Minaret','<g fill="currentColor"><path d="M-6,22v-30h12v30z"/><rect x="-10" y="-10" width="20" height="4" rx="1"/><path d="M-5,-10v-8h10v8z"/><path d="M-6,-18L0,-28L6,-18z"/></g><g fill="none" stroke="currentColor" stroke-width="2"><rect x="-17" y="20" width="34" height="3"/></g>'],
mihrab:['Arc (mihrab)','<g fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"><path d="M-17,22V-2C-17,-14 -6,-20 0,-25C6,-20 17,-14 17,-2V22z"/><path d="M-9,22V2C-9,-6 -3,-10 0,-13C3,-10 9,-6 9,2V22"/></g>'],
rosace:['Rosace à 12 branches','<g fill="none" stroke="currentColor" stroke-width="2.6"><path d="'+[...Array(24)].map((_,i)=>{const a=i*Math.PI/12-Math.PI/2,r=i%2?12:22;return (i?'L':'M')+(r*Math.cos(a)).toFixed(1)+','+(r*Math.sin(a)).toFixed(1)}).join('')+'Z"/><circle r="6"/></g>'],
mashr:['Moucharabieh','<g fill="none" stroke="currentColor" stroke-width="2.4"><rect x="-19" y="-19" width="38" height="38" rx="4"/>'+[-10,0,10].map(x=>`<path d="M${x},-19V19M-19,${x}H19"/>`).join('')+[-10,0,10].map(x=>[-10,0,10].map(y=>`<circle cx="${x}" cy="${y}" r="2.6" fill="currentColor"/>`).join('')).join('')+'</g>'],
rahle:['Pupitre du Coran','<g fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round" stroke-linecap="round"><path d="M-18,-4L0,6L18,-4"/><path d="M-18,-4L-16,-14L0,-6L16,-14L18,-4"/><path d="M-12,20L12,4M12,20L-12,4"/></g>'],
sibha:['Chapelet','<g fill="currentColor">'+[...Array(15)].map((_,i)=>{const a=i*2*Math.PI/16-Math.PI/2+Math.PI/16;return `<circle cx="${(16*Math.cos(a)).toFixed(1)}" cy="${(16*Math.sin(a)-3).toFixed(1)}" r="3.2"/>`}).join('')+'<path d="M-2,13h4l2,12h-8z"/></g>'],
kaaba:['Kaaba','<path fill="currentColor" d="M0,-18L20,-8V12L0,22L-20,12V-8z" opacity=".95"/><path fill="none" stroke="#000" stroke-opacity=".35" stroke-width="1.6" d="M-20,-8L0,2L20,-8M0,2V22"/><path fill="none" stroke="currentColor" stroke-width="0" d=""/><path d="M-20,-3L0,7L20,-3" fill="none" stroke="#000" stroke-opacity=".5" stroke-width="3.5"/>'],
noeud:['Entrelacs','<g fill="none" stroke="currentColor" stroke-width="3"><circle cx="0" cy="-8" r="11"/><circle cx="-8" cy="6" r="11"/><circle cx="8" cy="6" r="11"/></g>'],
zellij:['Zellige','<g fill="none" stroke="currentColor" stroke-width="2.6" stroke-linejoin="round"><path d="'+[...Array(6)].map((_,i)=>{const a=i*Math.PI/3;return (i?'L':'M')+(21*Math.cos(a)).toFixed(1)+','+(21*Math.sin(a)).toFixed(1)}).join('')+'Z"/><path d="'+[...Array(6)].map((_,i)=>{const a=i*Math.PI/3+Math.PI/6;return (i?'L':'M')+(11*Math.cos(a)).toFixed(1)+','+(11*Math.sin(a)).toFixed(1)}).join('')+'Z"/>'+[...Array(6)].map((_,i)=>{const a=i*Math.PI/3;return `<path d="M${(11*Math.cos(a+Math.PI/6)).toFixed(1)},${(11*Math.sin(a+Math.PI/6)).toFixed(1)}L${(21*Math.cos(a)).toFixed(1)},${(21*Math.sin(a)).toFixed(1)}"/>`}).join('')+'</g>'],
qibla:['Boussole de la qibla','<g fill="none" stroke="currentColor" stroke-width="2.6"><circle r="21"/><circle r="2"/></g><path fill="currentColor" d="M0,-18L5,0L0,4L-5,0z"/><path fill="currentColor" opacity=".45" d="M0,18L5,0L0,-4L-5,0z"/><rect x="-3" y="-27" width="6" height="6" fill="currentColor"/>'],
mim:['Lettre mîm','<text y="12" text-anchor="middle" font-family="Amiri,serif" font-weight="700" font-size="44" fill="currentColor">م</text>']};
const AVK=Object.keys(AVS);
// ---------- Avatars mérités : ils se débloquent avec les diplômes et les progrès, domaine par domaine
const dipN=()=>ABLV.filter(([n])=>HASDIP(n)).length,rcN=()=>RCS().length,hrN=()=>(st.hread||[]).length,HTOT=59;
const AVD={ar:['L\'arabe du Coran','#1f4fb8','arabe'],qr:['La récitation du Coran','#0f6b4f','reciter'],hi:['L\'histoire de l\'islam','#7a4e10','religion'],km:['Le parcours complet','#5a1840','']};
const AVT=(t,sz)=>`<text y="${sz?10:12}" text-anchor="middle" font-family="Amiri,serif" font-weight="700" font-size="${sz||34}" fill="currentColor">${t}</text>`;
const AVM=[
 ['ara','ar',1,'Alif','1 diplôme d\'arabe',()=>dipN()>=1,AVT('ا',44)],
 ['arb','ar',2,'Les lettres','2 diplômes d\'arabe',()=>dipN()>=2,AVT('أ ب',30)],
 ['arc','ar',3,'Lis !','3 diplômes d\'arabe',()=>dipN()>=3,AVT('اقرأ',26)],
 ['ard','ar',4,'Tajwîd','4 diplômes d\'arabe',()=>dipN()>=4,AVT('تجويد',20)],
 ['are','ar',5,'Grammaire','5 diplômes d\'arabe',()=>dipN()>=5,AVT('نحو',28)],
 ['arf','ar',6,'Diplômé','les 6 diplômes d\'arabe',()=>dipN()>=6,AVT('لغة',28)],
 ['arg','ar',7,'Clé du Coran','les 6 diplômes, toutes les règles de lecture et toute la grammaire',()=>dipN()>=6&&nLes('tj')>=13&&nLes('gr')>=15,AVT('مفتاح',20)],
 ['qra','qr',1,'Première lumière','1 sourate récitée par cœur',()=>rcN()>=1,AVS.fanous[1]],
 ['qrb','qr',2,'Lanterne allumée','5 sourates par cœur',()=>rcN()>=5,'<circle r="20" fill="currentColor" opacity=".18"/>'+AVS.fanous[1]],
 ['qrc','qr',3,'Mihrab','10 sourates par cœur',()=>rcN()>=10,AVS.mihrab[1]],
 ['qrd','qr',4,'Coupole','37 sourates par cœur',()=>rcN()>=37,AVS.qubba[1]],
 ['qre','qr',5,'Minaret','57 sourates par cœur (la moitié)',()=>rcN()>=57,AVS.minar[1]],
 ['qrf','qr',6,'Hâfiz du Coran','les 114 sourates par cœur',()=>rcN()>=114,AVS.rahle[1]+AVT('حافظ',13).replace('y="10"','y="-17"')],
 ['hia','hi',1,'Parchemin','1 fiche d\'histoire lue',()=>hrN()>=1,'<g fill="none" stroke="currentColor" stroke-width="2.8" stroke-linejoin="round"><path d="M-14,-18h24a5,5 0 0 1 0,10h-4v26a5,5 0 0 1-5,5h-21a5,5 0 0 1 0-10h4v-26a5,5 0 0 1 5-5z"/><path d="M-6,-6h12M-6,1h12M-6,8h9"/></g>'],
 ['hib','hi',2,'Sablier','10 fiches d\'histoire',()=>hrN()>=10,'<g fill="none" stroke="currentColor" stroke-width="2.8" stroke-linejoin="round"><path d="M-14,-22h28M-14,22h28M-11,-22c0,14 22,14 22,22c0,8 -22,8 -22,22M11,-22c0,14 -22,14 -22,22c0,8 22,8 22,22"/></g><path d="M-6,16h12l-6,-7z" fill="currentColor"/>'],
 ['hic','hi',3,'Astrolabe','25 fiches d\'histoire',()=>hrN()>=25,'<g fill="none" stroke="currentColor" stroke-width="2.6"><circle r="19"/><circle r="12"/><path d="M-19,0h38M0,-19v38M-13,-13l26,26"/><circle cy="-24" r="3.5"/></g>'],
 ['hid','hi',4,'Bibliothèque','40 fiches d\'histoire',()=>hrN()>=40,'<g fill="currentColor"><rect x="-18" y="-16" width="7" height="32" rx="1"/><rect x="-9" y="-12" width="6" height="28" rx="1"/><rect x="-1" y="-18" width="7" height="34" rx="1"/><rect x="8" y="-14" width="6" height="30" rx="1" transform="rotate(10 11 16)"/></g><rect x="-21" y="17" width="42" height="3" fill="currentColor"/>'],
 ['hie','hi',5,'Gardien de la mémoire','toutes les fiches d\'histoire',()=>hrN()>=HTOT,AVS.rosace[1]],
 ['kamil','km',1,'Kâmil : tout accompli','les trois parcours terminés',()=>dipN()>=6&&nLes('tj')>=13&&nLes('gr')>=15&&rcN()>=114&&hrN()>=HTOT,AVS.miftah[1]]];
const AVMK=Object.fromEntries(AVM.map(a=>[a[0],a]));
function avMerit(k,sz){const a=AVMK[k],dom=AVD[a[1]],max=AVM.filter(x=>x[1]===a[1]).length,f=a[2]/max,fin=a[2]===max;
  const ring=f<.34?'#b87333':f<.67?'#c9ced6':'#d4a83a',rays=fin?[...Array(16)].map((_,i)=>{const t=i*Math.PI/8;return `<path d="M${(26*Math.cos(t)).toFixed(1)},${(26*Math.sin(t)).toFixed(1)}L${(31*Math.cos(t+.1)).toFixed(1)},${(31*Math.sin(t+.1)).toFixed(1)}L${(31*Math.cos(t-.1)).toFixed(1)},${(31*Math.sin(t-.1)).toFixed(1)}z" fill="#f6dc8a"/>`}).join(''):'';
  return `<svg class="avt" width="${sz}" height="${sz}" viewBox="-32 -32 64 64" aria-hidden="true">${rays}<circle r="${fin?25.5:31}" fill="${dom[1]}" stroke="${ring}" stroke-width="${fin?2.5:3}"/>${f>=.67?`<circle r="${fin?22.5:27.5}" fill="none" stroke="${ring}" stroke-width="1" opacity=".8"/>`:''}<g style="color:${f<.34?'#f1c9a5':f<.67?'#eef1f6':'#f6dc8a'}" transform="scale(${fin?.68:.78})">${a[6]}</g></svg>`}
function avSvg(av,sz){const m=/^([a-z]{3,6})-([0-7])$/.exec(av||'');if(m&&AVMK[m[1]])return avMerit(m[1],sz||40);const k=m&&AVS[m[1]]?m[1]:'',c=m?+m[2]:0;sz=sz||40;
  if(!k)return `<svg class="avt" width="${sz}" height="${sz}" viewBox="-32 -32 64 64" aria-hidden="true"><circle r="31" fill="#1d2a5c" stroke="#d4a83a" stroke-width="2"/><g style="color:#f6dc8a" transform="scale(.8)">${AVS.miftah[1]}</g></svg>`;
  return `<svg class="avt" width="${sz}" height="${sz}" viewBox="-32 -32 64 64" aria-hidden="true"><circle r="31" fill="${AVC[c]}" stroke="#d4a83a" stroke-width="2"/><g style="color:${c===5?'#fff8e6':'#f6dc8a'}" transform="scale(.82)">${AVS[k][1]}</g></svg>`}
const API='../serveur/api.php';
const $=(s,r=document)=>r.querySelector(s),$$=(s,r=document)=>[...r.querySelectorAll(s)];
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const nf=n=>Number(n||0).toLocaleString('fr-FR');
const dt=s=>s?new Date(String(s).replace(' ','T')).toLocaleDateString('fr-FR',{day:'numeric',month:'short',year:'numeric'}):'jamais';
const dth=s=>s?new Date(String(s).replace(' ','T')).toLocaleString('fr-FR',{day:'numeric',month:'short',hour:'2-digit',minute:'2-digit'}):'';
const ago=s=>{if(!s)return 'jamais';const d=(Date.now()-new Date(String(s).replace(' ','T')))/864e5;return d<1?'aujourd\'hui':d<2?'hier':d<30?'il y a '+Math.floor(d)+' jours':dt(s)};
let TK='';try{TK=sessionStorage.getItem('mfadm')||localStorage.getItem('mfadm')||''}catch(e){}
let SUR=[];fetch('../main.json').then(r=>r.json()).then(d=>{SUR=d.surs||[]}).catch(()=>{});
const sname=n=>SUR[n-1]?n+'. '+SUR[n-1][0]:'Sourate '+n;
const CATS={idee:['Idée','b'],bug:['Problème','r'],question:['Question',''],doua:['Doua','g'],autre:['Autre','x']};
const LVN=['','Niveau 1','Niveau 2','Niveau 3','Niveau 4','Niveau 5','Niveau 6','Niveau 7','Niveau 8','Niveau 9'];
const TILE={ecouter:['🎧','Écouter le Coran'],sourates:['📖','Apprendre en écoutant'],reciter:['🎙️','Réciter pour un diplôme'],diplomes:['🎓','Mes diplômes'],parcours:['🗝️','Le parcours d\'arabe'],histoire:['📜','L\'histoire de l\'islam'],douas:['🤲','Les invocations'],priere:['🕌','La prière'],qibla:['🧭','La qibla'],ramadan:['🌙','Ramadan'],hadiths:['📚','Les hadiths'],espace:['✨','Mon espace']};
const TDEF=['ecouter','sourates','reciter','diplomes'];
const TTL=t=>t?` <span class="tag" style="background:linear-gradient(180deg,#f3d27a,#c99a2e);color:#141a2e">${esc(t)}</span>`:'';
const TITLES=['Fondateur','Professeur','Professeure','Modérateur','Jury','Imam','Bénévole'];
const PREFN={arabe:'L\'arabe du Coran',reciter:'Réciter de mémoire',religion:'Religion et histoire',priere:'Prière et invocations',ecoute:'Écouter le Coran',art:'Art islamique'},GOALN={plaisir:'Pour le plaisir',approfondir:'Pour approfondir',maitrise:'Pour maîtriser parfaitement'};
const PAGES=[['','Aucun lien'],['#reciter','Réciter pour un diplôme'],['#parcours','Le parcours d\'arabe'],['#ecouter','Écouter le Coran'],['#espace','Mon espace'],['#histoire','L\'histoire de l\'islam'],['#douas','Les invocations'],['#ramadan','Ramadan'],['#priere','La prière'],['#diplomes','Mes diplômes'],['#classement','Classement']];
let VIEW='home',NEWMSG=0;
async function api(a,body,q=''){const h={};if(body)h['Content-Type']='application/json';if(TK)h.Authorization='Admin '+TK;
  try{const r=await fetch(API+'?a='+a+q,{method:body?'POST':'GET',headers:h,body:body?JSON.stringify(body):undefined,cache:'no-store'});const j=await r.json().catch(()=>({ok:false,err:'Réponse illisible du serveur'}));
    if(r.status===401&&a!=='adm_login'&&a!=='adm_setup'){logout(true);return j}return j}catch(e){return{ok:false,err:'Pas de connexion au serveur'}}}
function toast(t){const d=document.createElement('div');d.className='toast';d.textContent=t;document.body.appendChild(d);setTimeout(()=>d.remove(),2600)}
function setTk(t,keep){TK=t;try{sessionStorage.setItem('mfadm',t);if(keep)localStorage.setItem('mfadm',t);else localStorage.removeItem('mfadm')}catch(e){}}
function logout(silent){if(!silent)api('adm_logout',{});TK='';try{sessionStorage.removeItem('mfadm');localStorage.removeItem('mfadm')}catch(e){}start()}

// ---------- Connexion et première mise en route
async function start(){const app=$('#app');if(TK){shell();return}
  app.innerHTML='<div class="login"><div class="card"><p class="empty">Chargement…</p></div></div>';
  const s=await api('adm_state');const ready=s.ok&&s.ready;
  app.innerHTML=`<div class="login"><div class="card"><div class="brand"><img src="../logo.svg" alt=""><div>Miftâh<small>Administration</small></div></div>
  ${!s.ok?`<p class="err">${esc(s.err||'Serveur injoignable')}</p>`:ready?`<h2 style="font-size:20px">Connexion</h2><label class="f" for="lp">Mot de passe administrateur</label><input type="password" id="lp" autocomplete="current-password">
   <label class="row" style="margin:10px 0 0;font-size:14px;color:var(--mut);gap:6px"><input type="checkbox" id="lk"> Rester connecté sur cet appareil (30 jours)</label>
   <div style="margin-top:14px"><button class="btn p" id="lgo" style="width:100%;justify-content:center">Entrer</button></div>`
  :`<h2 style="font-size:20px">Première mise en route</h2><p class="mut" style="font-size:14px">Crée ton mot de passe administrateur. Pour prouver que c'est bien toi, tape aussi le mot de passe de la base MySQL (celui donné à la page de mise en route du serveur).</p>
   <label class="f" for="sdb">Mot de passe de la base MySQL</label><input type="password" id="sdb" autocomplete="off">
   <label class="f" for="sp1">Nouveau mot de passe administrateur (10 caractères au moins)</label><input type="password" id="sp1" autocomplete="new-password">
   <label class="f" for="sp2">Le même, encore une fois</label><input type="password" id="sp2" autocomplete="new-password">
   <div style="margin-top:14px"><button class="btn p" id="sgo" style="width:100%;justify-content:center">Créer et entrer</button></div>`}
  <p class="err" id="lerr"></p></div></div>`;
  const e=t=>$('#lerr').textContent=t;
  if($('#lgo')){const go=async()=>{e('');$('#lgo').disabled=true;const j=await api('adm_login',{pass:$('#lp').value});$('#lgo').disabled=false;if(!j.ok)return e(j.err||'Erreur');setTk(j.token,$('#lk').checked);shell()};$('#lgo').onclick=go;$('#lp').onkeydown=k=>{if(k.key==='Enter')go()};$('#lp').focus()}
  if($('#sgo'))$('#sgo').onclick=async()=>{e('');if($('#sp1').value!==$('#sp2').value)return e('Les deux mots de passe ne sont pas identiques.');if($('#sp1').value.length<10)return e('10 caractères au moins.');const j=await api('adm_setup',{dbpass:$('#sdb').value,pass:$('#sp1').value});if(!j.ok)return e(j.err||'Erreur');setTk(j.token,false);toast('Compte administrateur créé');shell()}}

// ---------- Cadre : menu et pages
const NAV=[['home','📊','Vue d\'ensemble'],['users','👥','Utilisateurs'],['board','🏆','Classements'],['msgs','✉️','Messages'],['send','📣','Envoyer'],['cfg','⚙️','Réglages'],['acc','🔑','Compte']];
function shell(){$('#app').innerHTML=`<div class="wrap"><nav class="side" aria-label="Menu"><div class="brand"><img src="../logo.svg" alt=""><div>Miftâh<small>Administration</small></div></div>
  ${NAV.map(([k,i,l])=>`<button data-v="${k}"><span class="ic" aria-hidden="true">${i}</span>${l}${k==='msgs'?'<span class="pill" data-pill hidden></span>':''}</button>`).join('')}
  <div class="sp"></div><div class="foot"><a href="../" target="_blank" rel="noopener">Ouvrir l'appli ↗</a><br><a href="../stats.html" target="_blank" rel="noopener">Visites du site ↗</a></div></nav>
  <main id="main"></main></div>
  <nav class="tabs" aria-label="Menu">${NAV.map(([k,i,l])=>`<button data-v="${k}"><span class="ic" aria-hidden="true">${i}</span>${l.replace('Vue d\'ensemble','Accueil').replace('Utilisateurs','Élèves').replace('Classements','Classement')}${k==='msgs'?'<span class="pill" data-pill hidden></span>':''}</button>`).join('')}</nav>`;
  $$('[data-v]').forEach(b=>b.onclick=()=>go(b.dataset.v));go(location.hash.slice(1)||'home')}
function go(v){$$('.drawer').forEach(d=>d.remove());if(!NAV.some(n=>n[0]===v))v='home';VIEW=v;history.replaceState(null,'','#'+v);$$('[data-v]').forEach(b=>b.classList.toggle('on',b.dataset.v===v));scrollTo(0,0);({home,users,board,msgs,send,cfg,acc})[v]()}
function pill(n){NEWMSG=n;$$('[data-pill]').forEach(p=>{p.hidden=!n;p.textContent=n})}
const head=(t,s,r='')=>`<div class="mobhead"><img src="../logo.svg" alt="">Miftâh · Administration</div><div class="top"><div><h1>${t}</h1>${s?`<p>${s}</p>`:''}</div><div class="row">${r}</div></div>`;

// ---------- Vue d'ensemble
function bars(days){const E=Object.entries(days),W=640,H=180,pad=24,mx=Math.max(4,...E.map(([,v])=>Math.max(v[0],v[1]))),bw=(W-pad)/E.length;
  const y=v=>H-pad-(H-pad*2)*v/mx;let g=`<svg class="chart" viewBox="0 0 ${W} ${H}" role="img" aria-label="Inscriptions et utilisateurs actifs sur 30 jours">`;
  for(let i=0;i<=4;i++){const yy=pad+(H-pad*2)*i/4;g+=`<line x1="${pad}" x2="${W}" y1="${yy}" y2="${yy}" stroke="currentColor" stroke-opacity=".08"/><text x="0" y="${yy+4}" font-size="10" fill="currentColor" fill-opacity=".45">${Math.round(mx*(4-i)/4)}</text>`}
  E.forEach(([d,v],i)=>{const x=pad+i*bw;g+=`<rect x="${x+bw*.18}" y="${y(v[0])}" width="${bw*.64}" height="${H-pad-y(v[0])}" rx="2" fill="#c99a2e"><title>${d} : ${v[0]} inscription(s), ${v[1]} actif(s)</title></rect>`;if(i%5===0||i===E.length-1)g+=`<text x="${x+bw/2}" y="${H-6}" font-size="10" text-anchor="middle" fill="currentColor" fill-opacity=".5">${d.slice(8)}/${d.slice(5,7)}</text>`});
  g+=`<polyline fill="none" stroke="#2f4fd1" stroke-width="2.4" stroke-linejoin="round" points="${E.map(([,v],i)=>`${pad+i*bw+bw/2},${y(v[1])}`).join(' ')}"/>`;
  E.forEach(([,v],i)=>{g+=`<circle cx="${pad+i*bw+bw/2}" cy="${y(v[1])}" r="2.6" fill="#2f4fd1"/>`});return g+'</svg>'}
async function home(){const m=$('#main');m.innerHTML=head('Vue d\'ensemble','Chargement…');const j=await api('adm_stats');if(VIEW!=='home')return;if(!j.ok){m.innerHTML=head('Vue d\'ensemble',esc(j.err));return}
  const k=j.k;pill(k.msgNew);const kp=(n,l,d,c)=>`<div class="card kpi" style="--c:${c}"><div class="n">${n}</div><div class="l">${l}</div>${d?`<div class="d">${d}</div>`:''}</div>`;
  const lv=Object.entries(j.dip.levels),lmx=Math.max(1,...lv.map(x=>x[1])),rt=Object.entries(j.rec.top),rmx=Math.max(1,...rt.map(x=>x[1]));
  m.innerHTML=head('Vue d\'ensemble','Semaine '+esc(j.week.split('-W')[1])+' · données en direct',`<button class="btn" id="rf">↻ Actualiser</button>`)+
  `<div class="grid k4">${kp(nf(k.users),'comptes créés',k.new1?'+'+k.new1+' aujourd\'hui':'','#c99a2e')}${kp(nf(k.new7),'nouveaux sur 7 jours',nf(k.new30)+' sur 30 jours','#1f9d6b')}${kp(nf(k.act1),'actifs aujourd\'hui','','#2f4fd1')}${kp(nf(k.act7),'actifs sur 7 jours',nf(k.act30)+' sur 30 jours','#6b3fb5')}${kp(nf(k.pts),'points gagnés au total','','#d9622b')}${kp(nf(k.msgNew),'messages à lire',k.msgNew?'<a href="#msgs" data-go="msgs">Les lire ›</a>':'','#c2417a')}</div>
  <div class="grid g2" style="margin-top:14px"><div class="card"><h3>30 derniers jours</h3>${bars(j.days)}<div class="legend"><span><i style="background:#c99a2e"></i>Inscriptions</span><span><i style="background:#2f4fd1"></i>Utilisateurs actifs</span></div></div>
   <div class="card"><h3>🏆 Top de la semaine</h3><div class="list">${j.top.length?j.top.map((r,i)=>`<div class="li" data-u="${r.id}"><span class="rk">${i+1}</span>${avSvg(r.av,34)}<div class="main"><b>${esc(r.pseudo)}${TTL(r.title)}</b></div><div class="num">${nf(r.n)}<small>points</small></div></div>`).join(''):'<p class="empty">Personne n\'a encore de points cette semaine.</p>'}</div></div></div>
  <div class="grid g2" style="margin-top:14px"><div class="card"><h3>🎓 Diplômes d'arabe <span class="mut">${nf(j.dip.users)} élève(s) diplômé(s)</span></h3>${lv.length?lv.map(([l,n])=>`<div class="hbar"><span>${esc(LVN[l]||'Niveau '+l)}</span><span class="t"><i style="width:${n/lmx*100}%"></i></span><b>${n}</b></div>`).join(''):'<p class="empty">Aucun diplôme pour l\'instant.</p>'}</div>
   <div class="card"><h3>🎙️ Récitation <span class="mut">${nf(j.rec.users)} élève(s) · ${nf(j.rec.total)} sourates · ${nf(j.rec.hafiz)} hâfiz</span></h3>${rt.length?rt.map(([s,n])=>`<div class="hbar"><span style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${esc(sname(+s))}</span><span class="t"><i style="width:${n/rmx*100}%"></i></span><b>${n}</b></div>`).join(''):'<p class="empty">Aucune sourate récitée pour l\'instant.</p>'}</div></div>`;
  $('#rf').onclick=home;$$('[data-u]',m).forEach(e=>e.onclick=()=>user(+e.dataset.u));$$('[data-go]',m).forEach(a=>a.onclick=e=>{e.preventDefault();go(a.dataset.go)})}

// ---------- Utilisateurs
let UQ={q:'',sort:'recent',page:0};
function urow(r){return `<div class="li" data-u="${r.id}">${avSvg(r.av,38)}<div class="main"><b>${esc(r.pseudo)}${TTL(r.title)} ${+r.hidden?'<span class="tag r">masqué</span>':''}</b><span>${r.email?esc(r.email)+(+r.email_ok?' ✓':' (non confirmée)')+'<br>':''}inscrit ${dt(r.created)} · vu ${ago(r.seen)} · ${r.lv} diplôme(s) · ${r.rc} sourate(s)</span></div><div class="num">${nf(r.total)}<small>${nf(r.wk)} cette sem.</small></div></div>`}
async function users(){const m=$('#main');m.innerHTML=head('Utilisateurs','Recherche, fiche détaillée et modération')+`<div class="card"><div class="row" style="margin-bottom:10px"><input type="search" id="uq" placeholder="Chercher un nom ou une adresse e-mail" value="${esc(UQ.q)}" style="flex:1;min-width:180px"><select id="us" style="width:auto">${[['recent','Plus récents'],['seen','Vus récemment'],['points','Plus de points'],['week','Points de la semaine'],['pseudo','Ordre alphabétique']].map(([k,l])=>`<option value="${k}" ${UQ.sort===k?'selected':''}>${l}</option>`).join('')}</select></div><div id="ul" class="list"><p class="empty">Chargement…</p></div><div class="pager" id="up"></div></div>`;
  let t=0;$('#uq').oninput=()=>{clearTimeout(t);t=setTimeout(()=>{UQ.q=$('#uq').value.trim();UQ.page=0;ulist()},300)};$('#us').onchange=()=>{UQ.sort=$('#us').value;UQ.page=0;ulist()};ulist()}
async function ulist(){const j=await api('adm_users',null,'&q='+encodeURIComponent(UQ.q)+'&sort='+UQ.sort+'&page='+UQ.page);const l=$('#ul');if(!l)return;if(!j.ok){l.innerHTML=`<p class="empty">${esc(j.err)}</p>`;return}
  l.innerHTML=j.rows.length?j.rows.map(urow).join(''):'<p class="empty">Aucun utilisateur.</p>';$$('[data-u]',l).forEach(e=>e.onclick=()=>user(+e.dataset.u));
  const pg=Math.ceil(j.count/50);$('#up').innerHTML=`<span class="mut">${nf(j.count)} utilisateur(s)</span>${pg>1?`<span class="row"><button class="btn s" id="pp" ${UQ.page?'':'disabled'}>‹ Précédent</button><span class="mut">${UQ.page+1} / ${pg}</span><button class="btn s" id="pn" ${UQ.page+1<pg?'':'disabled'}>Suivant ›</button></span>`:''}`;
  if($('#pp'))$('#pp').onclick=()=>{UQ.page--;ulist()};if($('#pn'))$('#pn').onclick=()=>{UQ.page++;ulist()}}
async function user(id){const d=document.createElement('div');d.className='drawer';d.innerHTML='<div class="pn"><p class="empty">Chargement…</p></div>';document.body.appendChild(d);const close=()=>{d.remove();removeEventListener('keydown',esck)};const esck=e=>{if(e.key==='Escape')close()};addEventListener('keydown',esck);d.onclick=e=>{if(e.target===d)close()};
  const j=await api('adm_user',null,'&id='+id);const P=$('.pn',d);if(!j.ok){P.innerHTML=`<button class="x" id="dx">✕</button><p class="empty">${esc(j.err)}</p>`;$('#dx',d).onclick=close;return}
  const u=j.u,s=j.sum,D=new Set(j.days),cells=[];for(let i=89;i>=0;i--){const t=new Date(Date.now()-i*864e5).toISOString().slice(0,10);cells.push(`<i class="${D.has(t)?'on':''}" title="${t}"></i>`)}
  const wmx=Math.max(1,...j.weeks.map(w=>+w.n));
  P.innerHTML=`<div class="row" style="justify-content:space-between"><div class="row">${avSvg(u.av,56)}<div><h2 style="font-size:21px">${esc(u.pseudo)}${TTL(u.title)}</h2><span class="mut" style="font-size:13px">n° ${u.id} · inscrit ${dt(u.created)} · vu ${ago(u.seen)}</span><br>${s.dname?`<span style="font-size:14px">🎓 Nom sur les diplômes : <b>${esc(s.dname)}</b></span><br>`:''}<span style="font-size:14px">${u.email?`✉️ ${esc(u.email)} ${+u.email_ok?'<span class="tag g">confirmée</span>':'<span class="tag r">pas confirmée</span>'}`:'<span class="mut">Pas d\'adresse e-mail</span>'}</span></div></div><button class="x" id="dx" aria-label="Fermer">✕</button></div>
   ${+u.hidden?'<p><span class="tag r">Masqué du classement</span></p>':''}
   <div class="grid k4" style="margin:14px 0;grid-template-columns:repeat(3,1fr)">${[[nf(u.total||0),'points'],[s.lv.length,'diplômes d\'arabe'],[s.rc.length,'sourates par cœur'],[s.bd,'badges'],[s.days,'jours d\'étude'],[j.days.length,'jours actifs (90 j)'],[nf(s.words),'mots acquis'],[s.hr,'fiches d\'histoire'],[s.push?'oui':'non','notifications']].map(([n,l])=>`<div class="card kpi" style="padding:12px"><div class="n" style="font-size:22px">${n}</div><div class="l">${l}</div></div>`).join('')}</div>
   <div class="card" style="margin-bottom:12px"><h3>Son parcours choisi</h3>${s.pref&&s.pref.int?`<p style="margin:0 0 6px">${s.pref.int.map((k,i)=>`<span class="tag b" style="margin:2px">${i+1}. ${esc(PREFN[k]||k)}</span>`).join('')}</p><p class="mut" style="margin:0">${esc(GOALN[s.pref.goal]||'')}${s.pref.min?' · '+s.pref.min+' min par jour':''}</p>`:'<p class="mut" style="margin:0">Pas encore répondu au questionnaire d\'accueil.</p>'}</div>
   <div class="card"><h3>Activité sur 90 jours</h3><div class="heat">${cells.join('')}</div></div>
   ${j.weeks.length?`<div class="card" style="margin-top:12px"><h3>Points par semaine</h3>${j.weeks.map(w=>`<div class="hbar"><span>Semaine ${esc(w.wk.split('-W')[1])}</span><span class="t"><i style="width:${w.n/wmx*100}%"></i></span><b>${nf(w.n)}</b></div>`).join('')}</div>`:''}
   ${s.lv.length||s.rc.length?`<div class="card" style="margin-top:12px"><h3>Diplômes</h3>${s.lv.map(l=>`<span class="tag" style="margin:2px">${esc(LVN[l]||'Niveau '+l)}</span>`).join('')} ${s.rc.sort((a,b)=>a-b).map(n=>`<span class="tag g" style="margin:2px">${esc(sname(n))}</span>`).join('')}</div>`:''}
   ${j.msgs.length?`<div class="card" style="margin-top:12px"><h3>Ses messages</h3>${j.msgs.map(x=>`<div class="msg"><div class="h"><span class="tag ${(CATS[x.cat]||['',''])[1]}">${esc((CATS[x.cat]||['Message'])[0])}</span>${dth(x.created)}</div><div class="b">${esc(x.body)}</div>${x.reply?`<div class="rep">${esc(x.reply)}</div>`:''}</div>`).join('')}</div>`:''}
   <div class="card" style="margin-top:12px"><h3>Actions</h3><div class="row">
    <button class="btn" data-op="${+u.hidden?'show':'hide'}">${+u.hidden?'👁 Réafficher dans le classement':'🙈 Masquer du classement'}</button>
    <button class="btn p" data-op="write">📣 Lui écrire</button><button class="btn" data-op="title">🏷 Titre dans l'équipe</button><button class="btn" data-op="rename">✏️ Renommer</button><button class="btn" data-op="newcode">🔑 Mot de passe provisoire</button><button class="btn d" data-op="delete">🗑 Supprimer le compte</button></div><p id="dres" class="mut" style="margin:10px 0 0"></p></div>`;
  $('#dx',d).onclick=close;
  const P0=P;$$('[data-op]',P).forEach(b=>b.onclick=async()=>{const op=b.dataset.op,body={id,op};
    if(op==='write'){close();SEND={to:id,pseudo:u.pseudo};go('send');return}
    if(op==='title'){const P=$('#dres',P0);P.innerHTML=`<div class="row">${TITLES.map(t=>`<button class="btn s" data-tt="${t}">${t}</button>`).join('')}<button class="btn s" data-tt="">Aucun</button></div><input type="text" id="ttx" maxlength="30" placeholder="Ou un titre libre" value="${esc(u.title||'')}" style="margin-top:8px"><div style="margin-top:8px"><button class="btn s p" id="tts">Enregistrer le titre</button></div>`;
      $$('[data-tt]',P).forEach(x=>x.onclick=()=>{$('#ttx',P).value=x.dataset.tt});$('#tts',P).onclick=async()=>{const r=await api('adm_user',{id,op:'title',title:$('#ttx',P).value});toast(r.ok?'Titre enregistré':(r.err||'Erreur'));if(r.ok){close();user(id)}};return}
    if(op==='rename'){const p=prompt('Nouveau pseudo pour '+u.pseudo,u.pseudo);if(!p||p===u.pseudo)return;body.pseudo=p}
    if(op==='newcode'&&!confirm('Donner un mot de passe provisoire à '+u.pseudo+' ? L\'ancien ne marchera plus et ses appareils seront déconnectés. Il pourra le changer dans Mon espace.'))return;
    if(op==='delete'&&!confirm('Supprimer définitivement le compte '+u.pseudo+' ? Sa progression en ligne et son classement seront effacés.'))return;
    const r=await api('adm_user',body);if(!r.ok){toast(r.err||'Erreur');return}
    if(op==='newcode'){$('#dres',P).innerHTML=`Mot de passe provisoire de <b>${esc(u.pseudo)}</b> : <b style="font-family:ui-monospace,monospace;font-size:20px;letter-spacing:2px">${esc(r.code)}</b><br>Donne-le-lui (en réponse à son message par exemple). Il ne sera plus affiché.`;return}
    toast(op==='delete'?'Compte supprimé':'C\'est fait');if(op==='delete'){close()}else{close();user(id)}if(VIEW==='users')ulist();else if(VIEW==='board')board()})}

// ---------- Classements
let BS='week';
async function board(){const m=$('#main');m.innerHTML=head('Classements','Touchez un élève pour voir sa fiche ou le masquer')+`<div class="card"><div class="seg" style="margin-bottom:12px"><button data-b="week" class="${BS==='week'?'on':''}">Cette semaine</button><button data-b="points" class="${BS==='points'?'on':''}">Général</button></div><div id="bl" class="list"><p class="empty">Chargement…</p></div></div>`;
  $$('[data-b]',m).forEach(b=>b.onclick=()=>{BS=b.dataset.b;board()});
  const j=await api('adm_users',null,'&sort='+BS);const l=$('#bl');if(!l)return;if(!j.ok){l.innerHTML=`<p class="empty">${esc(j.err)}</p>`;return}
  const R=j.rows.filter(r=>+(BS==='week'?r.wk:r.total)>0);const md=['🥇','🥈','🥉'];let rk=0;
  l.innerHTML=R.length?R.map(r=>{if(!+r.hidden)rk++;return `<div class="li" data-u="${r.id}" style="${+r.hidden?'opacity:.55':''}"><span class="rk">${+r.hidden?'-':rk<=3?md[rk-1]:rk}</span>${avSvg(r.av,36)}<div class="main"><b>${esc(r.pseudo)}${TTL(r.title)} ${+r.hidden?'<span class="tag r">masqué</span>':''}</b><span>${r.lv} diplôme(s) · ${r.rc} sourate(s) · vu ${ago(r.seen)}</span></div><div class="num">${nf(BS==='week'?r.wk:r.total)}<small>points</small></div></div>`}).join(''):'<p class="empty">Personne n\'a encore de points.</p>';
  $$('[data-u]',l).forEach(e=>e.onclick=()=>user(+e.dataset.u))}

// ---------- Messages
let MF={f:'open',cat:''};
async function msgs(){const m=$('#main');m.innerHTML=head('Messages','Ce que les gens ont à te dire')+`<div class="card"><div class="row" style="justify-content:space-between;margin-bottom:12px"><div class="seg">${[['open','À traiter'],['new','Nouveaux'],['done','Traités'],['all','Tous']].map(([k,l])=>`<button data-f="${k}" class="${MF.f===k?'on':''}">${l}</button>`).join('')}</div>
   <div class="seg"><button data-c="" class="${MF.cat===''?'on':''}">Tout</button>${Object.entries(CATS).map(([k,v])=>`<button data-c="${k}" class="${MF.cat===k?'on':''}">${v[0]}</button>`).join('')}</div></div><div id="ml"><p class="empty">Chargement…</p></div></div>`;
  $$('[data-f]',m).forEach(b=>b.onclick=()=>{MF.f=b.dataset.f;msgs()});$$('[data-c]',m).forEach(b=>b.onclick=()=>{MF.cat=b.dataset.c;msgs()});
  const j=await api('adm_msgs',null,'&f='+MF.f+'&cat='+MF.cat);const l=$('#ml');if(!l)return;if(!j.ok){l.innerHTML=`<p class="empty">${esc(j.err)}</p>`;return}pill(+(j.counts.new||0));
  l.innerHTML=j.msgs.length?j.msgs.map(x=>{const c=CATS[x.cat]||['Message',''];return `<div class="msg" data-id="${x.id}"><div class="h"><span class="tag ${c[1]}">${esc(c[0])}</span>${x.status==='new'?'<span class="tag">nouveau</span>':x.status==='done'?'<span class="tag g">traité</span>':''}<b style="color:var(--ink)">${x.user_id?`<a href="#" data-u="${x.user_id}">${esc(x.pseudo)}</a>`:'Anonyme'}</b><span>${dth(x.created)}</span></div>
    <div class="b">${esc(x.body)}</div>${x.reply?`<div class="rep"><b>Ta réponse</b> · ${dth(x.replied)}<br>${esc(x.reply)}</div>`:''}
    <div class="row" style="margin-top:8px">${x.user_id&&!x.reply?`<button class="btn s p" data-a="r">Répondre</button>`:''}${x.reply&&x.user_id?`<button class="btn s" data-a="r">Modifier la réponse</button>`:''}${x.status==='new'?'<button class="btn s" data-a="read">Marquer lu</button>':''}${x.status!=='done'?'<button class="btn s" data-a="done">Traité</button>':'<button class="btn s" data-a="read">Rouvrir</button>'}<button class="btn s d" data-a="delete">Supprimer</button></div>
    ${x.user_id?'':'<p class="mut" style="font-size:12px;margin:6px 0 0">Message sans compte : pas de réponse possible dans l\'appli.</p>'}<div class="rbox" hidden><textarea rows="4" maxlength="4000" placeholder="Ta réponse, visible dans « Mon espace » de cette personne">${esc(x.reply||'')}</textarea><div class="row" style="margin-top:6px"><button class="btn s p" data-a="send">Envoyer la réponse</button><button class="btn s" data-a="cancel">Annuler</button></div></div></div>`}).join(''):'<p class="empty">Aucun message ici.</p>';
  $$('[data-u]',l).forEach(a=>a.onclick=e=>{e.preventDefault();user(+a.dataset.u)});
  $$('.msg',l).forEach(el=>{const id=+el.dataset.id;$$('[data-a]',el).forEach(b=>b.onclick=async()=>{const a=b.dataset.a,box=$('.rbox',el);
    if(a==='r'){box.hidden=false;$('textarea',box).focus();return}if(a==='cancel'){box.hidden=true;return}
    if(a==='delete'&&!confirm('Supprimer ce message ?'))return;
    const r=await api('adm_msg',a==='send'?{id,op:'reply',reply:$('textarea',box).value}:{id,op:a});if(!r.ok){toast(r.err||'Erreur');return}toast(a==='send'?'Réponse envoyée':'C\'est fait');msgs()})})}

// ---------- Envoyer : notification push et message dans l'appli, à tous ou à une personne
let SEND={to:'all',pseudo:''};
async function send(){const m=$('#main');m.innerHTML=head('Envoyer un message','Notification sur le téléphone et message sur l\'accueil de l\'appli')+'<p class="empty">Chargement…</p>';const j=await api('adm_notes');if(VIEW!=='send')return;if(!j.ok){m.innerHTML=head('Envoyer',esc(j.err));return}
  m.innerHTML=head('Envoyer un message','Notification sur le téléphone et message sur l\'accueil de l\'appli')+`<div class="grid g2"><div class="card"><h3>📣 Nouveau message</h3>
   <label class="f">Destinataires</label><div class="seg" id="sto"><button data-to="all" class="${SEND.to==='all'?'on':''}">Tout le monde</button><button data-to="one" class="${SEND.to!=='all'?'on':''}">Une personne</button></div>
   <div id="sone" ${SEND.to==='all'?'hidden':''} style="margin-top:8px"><input type="search" id="sq" placeholder="Chercher un nom d'utilisateur" value="${esc(SEND.pseudo)}"><div id="sres" class="list"></div><p class="mut" id="ssel" style="margin:6px 0 0">${SEND.to!=='all'?'Pour : <b>'+esc(SEND.pseudo)+'</b>':''}</p></div>
   <label class="f" for="stt">Titre</label><input type="text" id="stt" maxlength="80" placeholder="Ex. : Nouveau concours de récitation">
   <label class="f" for="sbd">Message</label><textarea id="sbd" rows="4" maxlength="1000" placeholder="Ton message"></textarea>
   <label class="f" for="slk">En touchant la notification, ouvrir</label><select id="slk">${PAGES.map(([v,l])=>`<option value="${v}">${l==='Aucun lien'?'L\'accueil':l}</option>`).join('')}</select>
   <div class="row" style="justify-content:space-between;margin-top:12px"><span>Notification sur le téléphone</span><label class="sw"><input type="checkbox" id="spu" checked><span></span></label></div>
   <div class="row" style="justify-content:space-between;margin-top:8px"><span>Message sur l'accueil de l'appli</span><label class="sw"><input type="checkbox" id="sno" checked><span></span></label></div>
   <div style="margin-top:14px"><button class="btn p" id="sgo2">Envoyer</button></div><p id="sres2" class="mut"></p>
   <p class="mut" style="font-size:13px">${j.subs} appareil(s) ont activé les notifications, dont ${j.subsUsers} avec un compte. Sur iPhone, il faut que Miftâh soit sur l'écran d'accueil. Les autres verront le message sur l'accueil de l'appli.</p></div>
   <div class="card"><h3>Messages envoyés</h3><div class="list">${j.notes.length?j.notes.map(n=>`<div class="msg"><div class="h"><span class="tag ${n.user_id?'b':'g'}">${n.user_id?'pour '+esc(n.pseudo||'?'):'tout le monde'}</span>${dth(n.created)}</div><b>${esc(n.title)}</b><div class="b">${esc(n.body)}</div><button class="btn s d" data-nd="${n.id}">Retirer de l'appli</button></div>`).join(''):'<p class="empty">Aucun message envoyé.</p>'}</div></div></div>`;
  $$('[data-to]',m).forEach(b=>b.onclick=()=>{if(b.dataset.to==='all')SEND={to:'all',pseudo:''};else if(SEND.to==='all')SEND={to:'',pseudo:''};$$('[data-to]',m).forEach(x=>x.classList.toggle('on',x===b));$('#sone').hidden=b.dataset.to==='all'});
  let tq=0;$('#sq').oninput=()=>{clearTimeout(tq);tq=setTimeout(async()=>{const q=$('#sq').value.trim();if(q.length<2){$('#sres').innerHTML='';return}const r=await api('adm_users',null,'&q='+encodeURIComponent(q));$('#sres').innerHTML=(r.rows||[]).slice(0,6).map(u=>`<div class="li" data-pick="${u.id}" data-ps="${esc(u.pseudo)}">${avSvg(u.av,30)}<div class="main"><b>${esc(u.pseudo)}${TTL(u.title)}</b></div></div>`).join('')||'<p class="mut">Personne.</p>';$$('[data-pick]',m).forEach(e=>e.onclick=()=>{SEND={to:+e.dataset.pick,pseudo:e.dataset.ps};$('#ssel').innerHTML='Pour : <b>'+esc(SEND.pseudo)+'</b>';$('#sres').innerHTML=''})},300)};
  $$('[data-nd]',m).forEach(b=>b.onclick=async()=>{if(!confirm('Retirer ce message de l\'appli ? (une notification déjà reçue reste sur les téléphones)'))return;await api('adm_notes',{del:+b.dataset.nd});send()});
  $('#sgo2').onclick=async()=>{if(SEND.to!=='all'&&!SEND.to){toast('Choisis la personne');return}if(!$('#spu').checked&&!$('#sno').checked){toast('Choisis au moins une façon d\'envoyer');return}
    if(!confirm(SEND.to==='all'?'Envoyer à tout le monde ?':'Envoyer à '+SEND.pseudo+' ?'))return;$('#sgo2').disabled=true;$('#sres2').textContent='Envoi…';
    const r=await api('adm_send',{to:SEND.to==='all'?'all':SEND.to,title:$('#stt').value,body:$('#sbd').value,link:$('#slk').value,push:$('#spu').checked,note:$('#sno').checked});$('#sgo2').disabled=false;
    if(!r.ok){$('#sres2').textContent=r.err||'Erreur';return}toast('Message envoyé');$('#sres2').textContent=`Envoyé${r.note?' sur l\'accueil de l\'appli':''}${$('#spu').checked?` · notifications : ${r.sent} reçue(s) sur ${r.subs} appareil(s)${r.removed?', '+r.removed+' appareil(s) désabonné(s) retiré(s)':''}`:''}.`;$('#stt').value='';$('#sbd').value=''}}

// ---------- Réglages (annonce, emplacements de l'accueil)
async function cfg(){const m=$('#main');m.innerHTML=head('Réglages','Ce que voient les utilisateurs sur l\'accueil')+'<p class="empty">Chargement…</p>';const j=await api('adm_cfg');if(VIEW!=='cfg')return;if(!j.ok){m.innerHTML=head('Réglages',esc(j.err));return}
  const p=j.pub||{},a=Object.assign({on:false,txt:'',link:'',lbl:'',tone:'or'},p.ann||{});let T=Array.isArray(p.tiles)&&p.tiles.length?p.tiles.filter(t=>TILE[t.k]):TDEF.map(k=>({k,on:true}));Object.keys(TILE).forEach(k=>{if(!T.some(t=>t.k===k))T.push({k,on:false})});
  m.innerHTML=head('Réglages','Ce que voient les utilisateurs sur l\'accueil',`<button class="btn p" id="csave">Enregistrer</button>`)+`<div class="grid g2">
  <div class="card"><h3>📣 Annonce sur l'accueil</h3><div class="row" style="justify-content:space-between"><span>Afficher l'annonce</span><label class="sw"><input type="checkbox" id="aon" ${a.on?'checked':''}><span></span></label></div>
   <label class="f" for="atx">Texte (300 caractères au plus)</label><textarea id="atx" rows="3" maxlength="300">${esc(a.txt)}</textarea>
   <label class="f" for="alk">Le bouton mène vers</label><select id="alk">${PAGES.map(([v,l])=>`<option value="${v}" ${a.link===v?'selected':''}>${l}</option>`).join('')}<option value="__url" ${a.link&&!PAGES.some(x=>x[0]===a.link)?'selected':''}>Une adresse web…</option></select>
   <input type="text" id="aurl" placeholder="https://…" value="${esc(/^https:/.test(a.link)?a.link:'')}" style="margin-top:6px" ${/^https:/.test(a.link)?'':'hidden'}>
   <label class="f" for="alb">Texte du bouton</label><input type="text" id="alb" maxlength="40" placeholder="Voir" value="${esc(a.lbl)}">
   <label class="f">Couleur du cadre</label><div class="seg" id="atn">${[['or','Or'],['vert','Vert'],['rouge','Rouge']].map(([k,l])=>`<button data-t="${k}" class="${a.tone===k?'on':''}">${l}</button>`).join('')}</div>
   <label class="f">Aperçu</label><div id="aprev"></div><p class="mut" style="font-size:13px">Chaque utilisateur peut fermer l'annonce. Une annonce modifiée réapparaît.</p></div>
  <div class="card"><h3>🧩 Tuiles de l'accueil</h3><p class="mut" style="margin:-6px 0 8px;font-size:14px">Choisis lesquelles s'affichent et dans quel ordre (les flèches changent l'emplacement). Garde le parcours vers les diplômes en premier.</p><div id="tl"></div><div style="margin-top:12px"><button class="btn p" id="csave2">Enregistrer</button></div></div></div>
  <div class="card" style="margin-top:14px"><h3>✉️ E-mails de confirmation</h3><p class="mut" style="margin:-6px 0 8px;font-size:14px">Les codes de confirmation et de mot de passe oublié partent de cette adresse. Crée-la dans Hostinger (E-mails › créer une adresse, par exemple no-reply@miftahcoran.fr), puis mets ici son mot de passe. Sans réglage, l'envoi passe par le serveur, mais arrive plus souvent dans les indésirables.</p><div id="mailc"><p class="empty">Chargement…</p></div></div>`;
  let tone=a.tone;const prev=()=>{const lk=$('#alk').value==='__url'?$('#aurl').value:$('#alk').value,col={or:'#c99a2e',vert:'#1f9d6b',rouge:'#c0392b'}[tone];$('#aprev').innerHTML=$('#aon').checked&&$('#atx').value.trim()?`<div class="prev" style="border-color:${col}"><span style="font-size:20px">📣</span><div><p style="margin:0 0 6px">${esc($('#atx').value)}</p>${lk?`<span class="btn s p">${esc($('#alb').value||'Voir')}</span>`:''}</div></div>`:'<p class="mut" style="margin:0">Annonce masquée.</p>'};
  ['#aon','#atx','#alb','#aurl'].forEach(s=>$(s).oninput=prev);$('#aon').onchange=prev;$('#alk').onchange=()=>{$('#aurl').hidden=$('#alk').value!=='__url';prev()};$$('[data-t]').forEach(b=>b.onclick=()=>{tone=b.dataset.t;$$('[data-t]').forEach(x=>x.classList.toggle('on',x===b));prev()});prev();
  const tl=()=>{$('#tl').innerHTML=T.map((t,i)=>`<div class="tile ${t.on?'':'off'}"><span class="e">${TILE[t.k][0]}</span><span class="n">${esc(TILE[t.k][1])}</span><button class="btn s" data-up="${i}" ${i?'':'disabled'} aria-label="Monter">↑</button><button class="btn s" data-dn="${i}" ${i<T.length-1?'':'disabled'} aria-label="Descendre">↓</button><label class="sw"><input type="checkbox" data-on="${i}" ${t.on?'checked':''}><span></span></label></div>`).join('');
    $$('[data-up]').forEach(b=>b.onclick=()=>{const i=+b.dataset.up;[T[i-1],T[i]]=[T[i],T[i-1]];tl()});$$('[data-dn]').forEach(b=>b.onclick=()=>{const i=+b.dataset.dn;[T[i+1],T[i]]=[T[i],T[i+1]];tl()});$$('[data-on]').forEach(c=>c.onchange=()=>{T[+c.dataset.on].on=c.checked;tl()})};tl();
  mailCfg();$('#csave2').onclick=()=>$('#csave').click();$('#csave').onclick=async()=>{const lk=$('#alk').value==='__url'?$('#aurl').value.trim():$('#alk').value;if(!T.some(t=>t.on)){toast('Garde au moins une tuile affichée');return}
    const r=await api('adm_cfg',{pub:{ann:{on:$('#aon').checked,txt:$('#atx').value,link:lk,lbl:$('#alb').value,tone},tiles:T}});toast(r.ok?'Réglages enregistrés : visibles dans l\'appli d\'ici quelques minutes':(r.err||'Erreur'))}}

async function mailCfg(){const el=$('#mailc');if(!el)return;const j=await api('adm_mail');if(!j.ok){el.innerHTML=`<p class="empty">${esc(j.err)}</p>`;return}const c=j.smtp;
  el.innerHTML=`<div class="grid g2"><div><label class="f" for="mu">Adresse d'envoi</label><input type="text" id="mu" placeholder="no-reply@miftahcoran.fr" value="${esc(c.user)}"><label class="f" for="mp">Mot de passe de cette adresse ${c.hasPass?'(déjà enregistré, laisse vide pour le garder)':''}</label><input type="password" id="mp" autocomplete="new-password"></div>
   <div><label class="f" for="mh">Serveur SMTP</label><input type="text" id="mh" value="${esc(c.host)}"><label class="f" for="mo">Port</label><input type="text" id="mo" value="${esc(c.port)}" inputmode="numeric"></div></div>
   <div class="row" style="margin-top:12px"><button class="btn p" id="msv">Enregistrer</button><input type="text" id="mt" placeholder="Ton adresse pour un test" style="flex:1;min-width:0"><button class="btn" id="mtt">Envoyer un test</button></div><p class="mut" id="mres" style="margin:8px 0 0">${nf(j.verified)} compte(s) avec une adresse confirmée.</p>`;
  $('#msv').onclick=async()=>{const r=await api('adm_mail',{smtp:{user:$('#mu').value,pass:$('#mp').value,host:$('#mh').value,port:$('#mo').value}});toast(r.ok?'Réglages e-mail enregistrés':(r.err||'Erreur'));if(r.ok)mailCfg()};
  $('#mtt').onclick=async()=>{$('#mres').textContent='Envoi…';const r=await api('adm_mail',{test:$('#mt').value});$('#mres').textContent=r.ok?(r.sent?'E-mail de test envoyé : regarde ta boîte (et les indésirables).':'L\'envoi a échoué : vérifie l\'adresse et le mot de passe.'):(r.err||'Erreur')}}

// ---------- Compte administrateur
function acc(){const m=$('#main');m.innerHTML=head('Compte','Sécurité de l\'administration')+`<div class="grid g2"><div class="card"><h3>🔑 Changer le mot de passe</h3><label class="f" for="po">Mot de passe actuel</label><input type="password" id="po" autocomplete="current-password"><label class="f" for="pn1">Nouveau (10 caractères au moins)</label><input type="password" id="pn1" autocomplete="new-password"><label class="f" for="pn2">Le même, encore une fois</label><input type="password" id="pn2" autocomplete="new-password"><div style="margin-top:12px"><button class="btn p" id="pgo">Changer</button></div><p class="err" id="perr"></p><p class="mut" style="font-size:13px">Changer le mot de passe déconnecte tous les autres appareils.</p></div>
  <div class="card"><h3>Liens utiles</h3><div class="list"><a class="li" href="../" target="_blank" rel="noopener" style="text-decoration:none;color:inherit"><span>📱</span><div class="main"><b>Ouvrir l'appli</b><span>miftahcoran.fr</span></div></a><a class="li" href="../stats.html" target="_blank" rel="noopener" style="text-decoration:none;color:inherit"><span>📈</span><div class="main"><b>Visites du site</b><span>Statistiques sans cookie (GoatCounter)</span></div></a></div><div style="margin-top:14px"><button class="btn d" id="lout">Se déconnecter</button></div></div></div>`;
  $('#pgo').onclick=async()=>{const e=t=>$('#perr').textContent=t;e('');if($('#pn1').value!==$('#pn2').value)return e('Les deux mots de passe ne sont pas identiques.');const j=await api('adm_pass',{old:$('#po').value,new:$('#pn1').value});if(!j.ok)return e(j.err||'Erreur');setTk(j.token,!!localStorage.getItem('mfadm'));toast('Mot de passe changé');acc()};
  $('#lout').onclick=()=>logout()}
start();
