// Notifications de l'administration (nouveau compte, e-mail confirmé). Pas de cache : l'administration reste toujours à jour.
self.addEventListener('install',()=>self.skipWaiting());
self.addEventListener('activate',e=>e.waitUntil(self.clients.claim()));
self.addEventListener('push',e=>{let d={};try{d=e.data?e.data.json():{}}catch(x){d={body:e.data?e.data.text():''}}
  e.waitUntil(self.registration.showNotification(d.title||'Miftâh · Administration',{body:d.body||'',icon:'icon-192.png',badge:'icon-192.png',tag:d.tag||'adm',data:{url:d.url||'./'}}))});
self.addEventListener('notificationclick',e=>{e.notification.close();const u=new URL((e.notification.data&&e.notification.data.url)||'./',self.registration.scope).href;
  e.waitUntil(self.clients.matchAll({type:'window',includeUncontrolled:true}).then(L=>{for(const c of L){if(c.url.startsWith(self.registration.scope)&&'focus' in c){c.navigate&&c.navigate(u).catch(()=>{});return c.focus()}}return self.clients.openWindow(u)}))});
