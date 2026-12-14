#!/usr/bin/env python3
"""Calcula en qué capítulos aparece cada personaje, usando los códigos «strong» de su ficha.

Lee contenido-extra/personajes/*.md y contenido-original/*.json, y escribe
contenido-extra/personajes/_apariciones.json → {"abraham": ["genesis:11", ...], ...}
en el orden de los libros de la Biblia.

Uso: python3 herramientas/personajes/apariciones.py
"""
import glob, json, os, re

RAIZ = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..'))
DIR_P = os.path.join(RAIZ, 'contenido-extra', 'personajes')
DIR_O = os.path.join(RAIZ, 'contenido-original')
DIR_L = os.path.join(RAIZ, 'libros')

orden_libro = {}
for c in os.listdir(DIR_L):
    m = re.match(r'^(\d+)-([a-z0-9-]+)$', c)
    if m:
        orden_libro[m.group(2)] = int(m.group(1))

codigos = {}  # código strong → [ids]
for ruta in sorted(glob.glob(os.path.join(DIR_P, '*.md'))):
    id_ = os.path.basename(ruta)[:-3]
    if id_.startswith('_') or id_.upper() == 'LEEME':
        continue
    with open(ruta, encoding='utf-8') as fh:
        for linea in fh:
            m = re.match(r'^-\s*strong\s*:\s*(.+)$', linea.strip())
            if m:
                for c in re.split(r'[,\s]+', m.group(1).strip()):
                    if c:
                        codigos.setdefault(c, []).append(id_)

apar = {}
for ruta in glob.glob(os.path.join(DIR_O, '*.json')):
    base = os.path.basename(ruta)[:-5]
    m = re.match(r'^(.+)-(\d+)$', base)
    if not m:
        continue
    libro, cap = m.group(1), int(m.group(2))
    with open(ruta, encoding='utf-8') as fh:
        datos = json.load(fh)
    vistos = set()
    for palabras in datos.get('versos', {}).values():
        for w in palabras:
            for id_ in codigos.get(w.get('l', ''), []):
                vistos.add(id_)
    for id_ in vistos:
        apar.setdefault(id_, set()).add((libro, cap))

salida = {}
for id_, caps in sorted(apar.items()):
    caps = sorted(caps, key=lambda lc: (orden_libro.get(lc[0], 999), lc[1]))
    salida[id_] = [f'{l}:{c}' for l, c in caps]

with open(os.path.join(DIR_P, '_apariciones.json'), 'w', encoding='utf-8') as fh:
    json.dump(salida, fh, ensure_ascii=False, indent=0)

sin = sorted({i for ids in codigos.values() for i in ids} - set(salida))
for id_, caps in salida.items():
    print(f'{id_:12} {len(caps):4} capítulos')
if sin:
    print('Sin apariciones (revisa sus códigos strong):', ', '.join(sin))
