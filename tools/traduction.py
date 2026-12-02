# Met à jour la traduction française (QuranEnc, Rachid Maach) dans tr/.
# Conditions QuranEnc respectées : texte et notes non modifiés, source et version citées,
# informations du fichier conservées (tr/info.json), mise à jour vers la dernière version.
import csv,io,json,os,sys,urllib.request
KEY='french_rashid'
def get(u):return urllib.request.urlopen(urllib.request.Request(u,headers={'User-Agent':'miftah'}),timeout=120).read()
L=json.loads(get('https://quranenc.com/api/v1/translations/list/fr'))
T=next(t for t in L['translations'] if t['key']==KEY)
os.makedirs('tr',exist_ok=True)
old=json.load(open('tr/info.json',encoding='utf-8')).get('version') if os.path.exists('tr/info.json') else None
if old==T['version'] and '--force' not in sys.argv:print('à jour',old);sys.exit(0)
rows=list(csv.reader(io.StringIO(get(T['csv_url']).decode('utf-8'))))
head=rows[0][0];hdr=rows[1];assert hdr[:5]==['id','sura','aya','translation','footnotes'],hdr
by={}
for r in rows[2:]:
  if len(r)<5 or not r[1].isdigit():continue
  by.setdefault(int(r[1]),{})[int(r[2])]=[r[3],r[4]]
assert sum(len(v) for v in by.values())==6236
for s,ays in by.items():
  json.dump([ays[a] for a in sorted(ays)],open(f'tr/{s:03d}.json','w',encoding='utf-8'),ensure_ascii=False,separators=(',',':'))
json.dump({'key':KEY,'version':T['version'],'title':'Traduction des sens du Noble Coran en français - Rachid Maach','publisher':'Centre national pour la traduction et la diffusion du Coran et de la Sounna (ministère koweïtien des Affaires islamiques)','source':'QuranEnc.com','url':'https://quranenc.com/fr/browse/french_rashid','info':head},open('tr/info.json','w',encoding='utf-8'),ensure_ascii=False,indent=1)
print('mis à jour',old,'->',T['version'])
