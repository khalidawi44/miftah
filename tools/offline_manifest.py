#!/usr/bin/env python3
"""Fabrique offline.json : la liste des fichiers que l'appli garde pour marcher sans connexion.
A relancer après tout ajout de fichier de données (python3 tools/offline_manifest.py)."""
import os, json
R = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
def ls(d, ext=None):
    p = os.path.join(R, d)
    if not os.path.isdir(p): return []
    out = []
    for root, _, fs in os.walk(p):
        for f in sorted(fs):
            if ext and not f.endswith(ext): continue
            fp = os.path.join(root, f)
            out.append([os.path.relpath(fp, R).replace(os.sep, '/'), os.path.getsize(fp)])
    return sorted(out)
def one(*names):
    return [[n, os.path.getsize(os.path.join(R, n))] for n in names if os.path.exists(os.path.join(R, n))]
packs = {
 'base': ['Le Coran, la traduction, les leçons et l\'appli',
   one('manifest.webmanifest', 'icon-180.png', 'icon-192.png', 'icon-512.png', 'icon-maskable-512.png', 'favicon.ico', 'silence.mp3',
       'main.json', 'cov.json', 'courses.json', 'hist.json', 'nz.json', 'occ.json', 'beau.json', 'h/index.json', 'bib/c/index.json', 'bib/f/index.json', 'villes.json', 'mushaf.json', 'glo.json', 'voix.json')
   + ls('lib') + ls('fonts') + ls('s', '.json') + ls('tr', '.json') + ls('mx', '.json') + ls('bib/c/th') + ls('bib/f/th') + ls('adhan')],
 'h': ['Les hadiths (textes et explications)', [x for x in ls('h', '.json') if x[0] != 'h/index.json']],
 'svg': ['Calligraphies et décors à colorier', ls('bib/c/svg') + ls('bib/f/svg')],
 't': ['Suivi mot à mot pendant la récitation', ls('t') + ls('mt')],
 'pdf': ['PDF prêts à imprimer (catalogues, planches)', ls('bib/c/pdf') + ls('bib/f/pdf')],
}
json.dump({k: {'n': v[0], 'f': v[1], 'o': sum(x[1] for x in v[1])} for k, v in packs.items()},
          open(os.path.join(R, 'offline.json'), 'w', encoding='utf-8'), ensure_ascii=False, separators=(',', ':'))
for k, v in packs.items(): print(k, len(v[1]), round(sum(x[1] for x in v[1]) / 1e6, 1), 'Mo')
