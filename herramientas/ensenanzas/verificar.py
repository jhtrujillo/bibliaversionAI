#!/usr/bin/env python3
"""Verifica enseñanzas y explicaciones de un libro.
- Que cada versículo del capítulo tenga explicación (sin huecos ni repetidos).
- Que cada referencia citada exista en la traducción, e imprime su texto para revisarla.
Uso: python3 herramientas/ensenanzas/verificar.py eclesiastes 2 6
"""
import glob, os, re, sys, unicodedata

RAIZ = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..'))
SUP = str.maketrans('⁰¹²³⁴⁵⁶⁷⁸⁹', '0123456789')

def sin_tildes(t):
    return ''.join(c for c in unicodedata.normalize('NFD', t.lower()) if unicodedata.category(c) != 'Mn')

libros = {}
for c in os.listdir(os.path.join(RAIZ, 'libros')):
    m = re.match(r'^(\d+)-([a-z0-9-]+)$', c)
    if not m:
        continue
    slug = m.group(2)
    f = sorted(glob.glob(os.path.join(RAIZ, 'libros', c, '*.md')))[0]
    nombre = re.sub(r'\s+\d+$', '', open(f, encoding='utf-8').readline().strip('# \n'))
    libros[sin_tildes(nombre)] = (slug, c)
    if slug == 'salmos':
        libros['salmo'] = (slug, c); libros['salmos'] = (slug, c)

def archivo(slug, cap):
    carpeta = [c for s, c in libros.values() if s == slug][0]
    for fmt in ('%s-%02d.md', '%s-%03d.md'):
        p = os.path.join(RAIZ, 'libros', carpeta, fmt % (slug, cap))
        if os.path.exists(p):
            return p

def versos(slug, cap):
    p = archivo(slug, cap)
    if not p:
        return {}
    s = re.split(r'\n##\s+(Para tu vida|Notas del texto)', open(p, encoding='utf-8').read())[0]
    partes = re.split(r'([⁰¹²³⁴⁵⁶⁷⁸⁹]+)', s)
    out = {}
    for i in range(1, len(partes), 2):
        out.setdefault(int(partes[i].translate(SUP)), re.sub(r'\s+', ' ', re.split(r'\n#|\n---', partes[i + 1])[0]).strip())
    return out

nombres = sorted(libros, key=len, reverse=True)
RE = re.compile(r'(?<![a-z])(' + '|'.join(re.escape(n) for n in nombres) + r')\s+(\d+):(\d+)(?:[–-](\d+))?')

libro, ini, fin = sys.argv[1], int(sys.argv[2]), int(sys.argv[3])
problemas = 0
for cap in range(ini, fin + 1):
    vs = versos(libro, cap)
    for tipo in ('ensenanzas', 'explicaciones'):
        p = os.path.join(RAIZ, 'contenido-extra', tipo, '%s-%02d.md' % (libro, cap))
        if not os.path.exists(p):
            print(f'FALTA {tipo} {cap}'); problemas += 1; continue
        texto = open(p, encoding='utf-8').read()
        if tipo == 'explicaciones':
            cubiertos = []
            for a, b in re.findall(r'^##\s*vv?\.\s*(\d+)(?:\s*[–-]\s*(\d+))?', texto, re.M):
                cubiertos += list(range(int(a), int(b or a) + 1))
            if sorted(cubiertos) != sorted(vs) or len(cubiertos) != len(set(cubiertos)):
                print(f'COBERTURA cap {cap}: faltan {sorted(set(vs) - set(cubiertos))}, sobran {sorted(set(cubiertos) - set(vs))}, repetidos {sorted({x for x in cubiertos if cubiertos.count(x) > 1})}')
                problemas += 1
        for m in RE.finditer(sin_tildes(texto)):
            slug = libros[m.group(1)][0]
            c, v = int(m.group(2)), int(m.group(3))
            t = versos(slug, c).get(v)
            if not t:
                print(f'NO EXISTE {m.group(0)} ({tipo} {cap})'); problemas += 1
            elif '-v' in sys.argv:
                print(f'  {tipo[:4]} {cap} · {m.group(0)}: {t[:110]}')
print('Problemas:', problemas)
