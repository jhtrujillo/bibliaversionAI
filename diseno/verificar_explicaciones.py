#!/usr/bin/env python3
"""Revisa explicaciones: cubre todos los versículos, en orden, sin castellano de España.
Uso: python3 diseno/verificar_explicaciones.py [archivos...]   (sin argumentos: resumen de cobertura)"""
import sys, re, glob, os
SUP = str.maketrans('⁰¹²³⁴⁵⁶⁷⁸⁹', '0123456789')
def capitulo_md(slug, cap):
    for f in glob.glob(f'libros/*-{slug}/{slug}-*.md'):
        if re.search(rf'-0*{cap}\.md$', f): return f
def versos(f):
    t = open(f, encoding='utf-8').read()
    t = t.split('## Para tu vida hoy')[0]
    return sorted({int(m.translate(SUP)) for m in re.findall(r'[⁰¹²³⁴⁵⁶⁷⁸⁹]+', t)})
PROHIBIDO = re.compile(r'\b(vosotros|vosotras|vuestr[oa]s?|tenéis|decís|venid|he aquí|aconteció|empero|menester)\b', re.I)
def revisar(f):
    m = re.match(r'(.+)-(\d+)\.md$', os.path.basename(f))
    slug, cap = m.group(1), int(m.group(2))
    src = capitulo_md(slug, cap)
    if not src: return [f'{f}: no encuentro el capítulo']
    esperados = versos(src)
    cubiertos = []; probs = []
    texto = open(f, encoding='utf-8').read()
    for a, b in re.findall(r'^##\s*vv?\.\s*(\d+)(?:\s*[–—-]\s*(\d+))?\s*$', texto, re.M):
        a = int(a); b = int(b) if b else a
        cubiertos += list(range(a, b + 1))
    if cubiertos != sorted(cubiertos) or len(cubiertos) != len(set(cubiertos)): probs.append('orden o repetidos')
    faltan = sorted(set(esperados) - set(cubiertos)); sobran = sorted(set(cubiertos) - set(esperados))
    if faltan: probs.append(f'faltan {faltan}')
    if sobran: probs.append(f'sobran {sobran}')
    for p in PROHIBIDO.findall(texto): probs.append(f'palabra prohibida: {p}')
    if not texto.startswith('# '): probs.append('falta título')
    return [f'{f}: {p}' for p in probs]
if len(sys.argv) > 1:
    todos = [p for f in sys.argv[1:] for p in revisar(f)]
    print('\n'.join(todos) if todos else f'{len(sys.argv)-1} archivos OK')
else:
    tot = hechos = 0
    for d in sorted(glob.glob('libros/*/')):
        caps = glob.glob(d + '*.md'); slug = os.path.basename(d.rstrip('/')).split('-', 1)[1]
        n = sum(1 for c in caps if glob.glob(f'contenido-extra/explicaciones/{os.path.basename(c)}'))
        tot += len(caps); hechos += n
        if n: print(f'{slug}: {n}/{len(caps)}')
    print(f'TOTAL {hechos}/{tot}')
