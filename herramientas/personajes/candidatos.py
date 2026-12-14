#!/usr/bin/env python3
"""Ayuda a encontrar los códigos STEPBible de un personaje.
Para cada personaje (id, nombres posibles, capítulos de su historia) lista los códigos
de nombre propio cuya traducción coincide, con cuántos capítulos caen dentro de su historia.
Uso: python3 herramientas/personajes/candidatos.py specs.json
"""
import glob, json, os, re, sys, unicodedata
RAIZ = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..'))
DIR_O = os.path.join(RAIZ, 'contenido-original')
PART = {'y', 'a', 'de', 'del', 'al', 'en', 'por', 'para', 'con', 'que', 'oh', 'e', 'la', 'el', 'los', 'las', 'u', 'o', 'hacia', 'desde', 'como', 'sobre', 'entre', 'hasta', 'contra'}

def norm(t):
    t = unicodedata.normalize('NFD', t.lower())
    t = ''.join(c for c in t if unicodedata.category(c) != 'Mn')
    return re.sub(r'[^a-z ]', ' ', t).split()

def limpia(g):
    ws = norm(g)
    while ws and ws[0] in PART:
        ws = ws[1:]
    return ' '.join(ws)

def caps(hist):
    out = set()
    for seg in re.split(r'\s*,\s*', hist.strip()):
        m = re.match(r'^([a-z0-9-]+)\s+(\d+)(?:\s*-\s*(\d+))?$', seg)
        if m:
            for c in range(int(m.group(2)), int(m.group(3) or m.group(2)) + 1):
                out.add(f'{m.group(1)}:{c}')
    return out

specs = json.load(open(sys.argv[1], encoding='utf-8'))
idx = {}  # código → (glosa, set de capítulos)
for ruta in glob.glob(os.path.join(DIR_O, '*.json')):
    m = re.match(r'^(.+)-(\d+)$', os.path.basename(ruta)[:-5])
    k = f'{m.group(1)}:{int(m.group(2))}'
    d = json.load(open(ruta, encoding='utf-8'))
    for ws in d['versos'].values():
        for w in ws:
            if 'nombre propio' not in (w.get('gr') or ''):
                continue
            l = w.get('l', '')
            e = idx.setdefault(l, [set(), set()])
            e[0].add(limpia(w.get('g', '')))
            e[1].add(k)
for s in specs:
    h = caps(s['historia'])
    vs = {' '.join(norm(n)) for n in s['nombres']}
    filas = []
    for l, (gl, cs) in idx.items():
        if gl & vs:
            dentro = len(cs & h)
            filas.append((dentro, len(cs), l, '/'.join(sorted(gl))[:30], sorted(cs)[:3]))
    filas.sort(reverse=True)
    print(f"== {s['id']}")
    for f in filas[:8]:
        print(f'   {f[2]:9} dentro={f[0]:3} total={f[1]:4}  {f[3]}  {f[4]}')
