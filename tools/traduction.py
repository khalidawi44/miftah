# Met à jour la traduction française dans tr/ : Muhammad Hamidullah (QuranEnc), choix de Fabrice le 19/12/2026,
# la traduction de référence chez les musulmans francophones.
# Elle n'est plus dans la liste de téléchargement de QuranEnc (décembre 2026) : on la lit sourate par sourate
# par l'API officielle (https://quranenc.com/api/v1/translation/sura/french_hameedullah/N).
# Texte et notes non modifiés, source citée (tr/info.json).
import json,os,urllib.request
KEY='french_hameedullah'
def get(u):return urllib.request.urlopen(urllib.request.Request(u,headers={'User-Agent':'miftah'}),timeout=120).read()
os.makedirs('tr',exist_ok=True)
n=0
for s in range(1,115):
  r=json.loads(get(f'https://quranenc.com/api/v1/translation/sura/{KEY}/{s}'))['result']
  json.dump([[a['translation'],a.get('footnotes') or ''] for a in r],open(f'tr/{s:03d}.json','w',encoding='utf-8'),ensure_ascii=False,separators=(',',':'))
  n+=len(r)
assert n==6236,n
json.dump({'key':KEY,'title':'Traduction des sens du Noble Coran en français - Muhammad Hamidullah','publisher':'QuranEnc.com','source':'QuranEnc.com','url':'https://quranenc.com/fr/browse/'+KEY},open('tr/info.json','w',encoding='utf-8'),ensure_ascii=False,indent=1)
print('ok',n)
