"""Construye contenido-original/<libro>-<cap>.json para toda la Biblia.

Hebreo/arameo: STEPBible TAHOT + Diccionario de Hebreo Bíblico (UBS, es).
Griego: STEPBible TAGNT (incluye glosa en español) + Diccionario Griego del NT (UBS, es).
Uso: python3 -I construir_original.py <dir_step> <dir_ubs> <dir_salida> <libros_md_dir>
"""
import glob
import json
import os
import re
import sys
import unicodedata
from collections import defaultdict, OrderedDict

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from conjugar import conjugar, enclitico, es_infinitivo as es_inf  # noqa: E402

STEP, UBS, SALIDA, LIBROS = sys.argv[1:5]

ABREV = ['Gen', 'Exo', 'Lev', 'Num', 'Deu', 'Jos', 'Jdg', 'Rut', '1Sa', '2Sa', '1Ki', '2Ki', '1Ch', '2Ch', 'Ezr', 'Neh', 'Est', 'Job', 'Psa', 'Pro', 'Ecc', 'Sng', 'Isa', 'Jer', 'Lam', 'Ezk', 'Dan', 'Hos', 'Jol', 'Amo', 'Oba', 'Jon', 'Mic', 'Nam', 'Hab', 'Zep', 'Hag', 'Zec', 'Mal',
         'Mat', 'Mrk', 'Luk', 'Jhn', 'Act', 'Rom', '1Co', '2Co', 'Gal', 'Eph', 'Php', 'Col', '1Th', '2Th', '1Ti', '2Ti', 'Tit', 'Phm', 'Heb', 'Jas', '1Pe', '2Pe', '1Jn', '2Jn', '3Jn', 'Jud', 'Rev']
# slugs de la carpeta libros (NN-slug)
SLUG = {}
for d in sorted(os.listdir(LIBROS)):
    m = re.match(r'^(\d+)-([a-z0-9-]+)$', d)
    if m:
        SLUG[ABREV[int(m.group(1)) - 1]] = m.group(2)
ORDEN = {a: i for i, a in enumerate(ABREV)}

# ---------------------------------------------------------------- utilidades
def sin_cantilacion(h):
    out = []
    for ch in h:
        o = ord(ch)
        if 0x0591 <= o <= 0x05AF or o in (0x05BD, 0x05C0, 0x05C3, 0x05C6, 0x05BF) or ch in '/\\׀׃':
            continue
        out.append(ch)
    return unicodedata.normalize('NFC', ''.join(out)).strip()


TILDE = {'a': 'á', 'e': 'é', 'i': 'í', 'o': 'ó', 'u': 'ú'}


def translit_heb(t):
    t = t.replace('/', '').replace('\\', '').replace('-', '').strip()
    silabas = [s for s in t.split('.') if s]
    out = []
    for s in silabas:
        tonica = any(c.isupper() for c in s) and len(silabas) > 1
        s = s.lower()
        if tonica:
            m = re.search(r'[aeiou]', s)
            if m:
                s = s[:m.start()] + TILDE[s[m.start()]] + s[m.end():]
        out.append(s)
    w = ''.join(out)
    w = w.replace("'", '').replace('’', '').replace('ch', 'j').replace('kh', 'j').replace('tz', 'ts').replace('ph', 'f').replace('th', 't')
    return w


def translit_gr(t):
    t = unicodedata.normalize('NFD', t)
    t = ''.join(c for c in t if unicodedata.category(c) != 'Mn')
    return t.replace('ē', 'e').replace('ō', 'o')


def limpiar_glosa(g):
    g = re.sub(r'\s*\([^)]*\)', '', g).strip()
    g = re.sub(r'\s+', ' ', g)
    return g


def plural(g):
    if not g:
        return g
    p = g.split(' ')
    w = p[0]
    if w[0].isupper():
        return g
    if re.search(r'[aeiouáéó]$', w):
        w2 = w + 's'
    elif re.search(r'[íú]$', w):
        w2 = w + 'es'
    elif w.endswith('z'):
        w2 = w[:-1] + 'ces'
    elif w.endswith('ión'):
        w2 = w[:-3] + 'iones'
    elif w.endswith(('s', 'x')) and not re.search(r'[áéíóú]', w[-3:]):
        w2 = w
    else:
        w2 = w + 'es'
        w2 = w2.replace('án' + 'es', 'anes').replace('én' + 'es', 'enes').replace('ón' + 'es', 'ones').replace('ín' + 'es', 'ines')
    p[0] = w2
    return ' '.join(p)


FEM_EXC_M = {'día', 'mapa', 'problema', 'planeta', 'profeta', 'poeta', 'sistema', 'idioma', 'tema', 'clima', 'cometa', 'patriarca', 'monarca', 'levita', 'israelita', 'maná', 'sofá', 'papá', 'Mesías'}
FEM_EXC_F = {'mano', 'imagen', 'carne', 'sangre', 'muerte', 'noche', 'leche', 'fe', 'gente', 'llave', 'nube', 'nave', 'sal', 'piel', 'miel', 'ley', 'luz', 'voz', 'paz', 'cruz', 'raíz', 'red', 'sed', 'pared', 'vid', 'mujer', 'madre', 'calle', 'parte', 'serpiente', 'frente', 'fuente', 'torre', 'tarde', 'hambre', 'costumbre', 'cumbre', 'mente', 'suerte', 'simiente', 'tribu', 'nariz', 'cerviz', 'codorniz', 'perdiz', 'lombriz', 'flor', 'labor', 'cárcel', 'señal', 'mies', 'res', 'tos', 'ave', 'clase', 'base', 'fiebre', 'nieve', 'plebe', 'prole', 'sede', 'ubre', 'vejez', 'niñez', 'muchedumbre', 'cosecha'}


def es_fem(g):
    w = g.split(' ')[0].lower()
    if w in FEM_EXC_M:
        return False
    if w in FEM_EXC_F:
        return True
    return bool(re.search(r'(a|ión|dad|tad|tud|umbre|ie|is)$', w)) and not w.endswith(('ma', 'pa')) or w.endswith(('ción', 'sión'))


def articulo(g, pl, prep=None):
    f = es_fem(g)
    a = ('las' if f else 'los') if pl else ('la' if f else 'el')
    if prep == 'a' and a == 'el':
        return 'al'
    if prep == 'de' and a == 'el':
        return 'del'
    return (prep + ' ' + a) if prep else a


POSES = {'1cs': 'mi', '2ms': 'tu', '2fs': 'tu', '3ms': 'su', '3fs': 'su', '1cp': 'nuestro', '2mp': 'su', '2fp': 'su', '3mp': 'su', '3fp': 'su'}
OBJ = {'1cs': 'me', '2ms': 'te', '2fs': 'te', '3ms': 'lo', '3fs': 'la', '1cp': 'nos', '2mp': 'los', '2fp': 'las', '3mp': 'los', '3fp': 'las'}
TRAS_PREP = {'1cs': 'mí', '2ms': 'ti', '2fs': 'ti', '3ms': 'él', '3fs': 'ella', '1cp': 'nosotros', '2mp': 'ustedes', '2fp': 'ustedes', '3mp': 'ellos', '3fp': 'ellas'}
SUJ = {'1cs': 'yo', '2ms': 'tú', '2fs': 'tú', '3ms': 'él', '3fs': 'ella', '1cp': 'nosotros', '2mp': 'ustedes', '2fp': 'ustedes', '3mp': 'ellos', '3fp': 'ellas'}
PREP_ES = {'H9003': 'en', 'H9004': 'como', 'H9005': 'a', 'H9006': 'de'}

# ---------------------------------------------------------------- gramática hebrea en español
TALLOS_H = {'q': 'Qal (forma simple)', 'N': 'Nifal (pasiva o reflexiva)', 'p': 'Piel (intensiva)', 'P': 'Pual (pasiva intensiva)', 'h': 'Hifil (causativa: hacer que…)', 'H': 'Hofal (causativa pasiva)', 't': 'Hitpael (reflexiva: a sí mismo)',
            'o': 'Polel (intensiva)', 'O': 'Polal (pasiva intensiva)', 'r': 'Hitpolel (reflexiva)', 'm': 'Poel', 'M': 'Poal', 'k': 'Palel', 'K': 'Pulal', 'Q': 'Qal pasiva', 'l': 'Pilpel (repetitiva)', 'L': 'Polpal', 'f': 'Hitpalpel', 'D': 'Nitpael', 'j': 'Pealal', 'i': 'Pilel', 'u': 'Hotpaal', 'c': 'Tifil', 'v': 'Histafel', 'w': 'Nitpalel', 'y': 'Nitpoel', 'z': 'Hitpoel'}
TALLOS_A = {'q': 'Peal (forma simple)', 'Q': 'Peil (pasiva)', 'u': 'Hitpeel (pasiva o reflexiva)', 'p': 'Pael (intensiva)', 'P': 'Itpaal', 'M': 'Hitpaal (reflexiva)', 'a': 'Afel (causativa)', 'h': 'Hafel (causativa)', 's': 'Safel', 'e': 'Shafel', 'H': 'Hofal (causativa pasiva)', 'i': 'Itpeel (pasiva)',
            't': 'Histafel', 'v': 'Istafel', 'w': 'Hitafel', 'o': 'Polel', 'z': 'Itpoel', 'r': 'Hitpolel', 'f': 'Hitpalpel', 'b': 'Hefal', 'c': 'Tifel', 'm': 'Poel', 'l': 'Palpel', 'L': 'Itpalpel', 'O': 'Itpolel', 'G': 'Itafal'}
TIPOS_V = {'p': 'acción completa', 'q': 'secuencia: «y entonces…» (futuro o hábito)', 'i': 'acción incompleta (futuro, hábito o deseo)', 'w': 'narración: «y entonces…»', 'h': 'deseo: «que yo / que nosotros…»', 'j': 'deseo: «que él…»', 'v': 'orden',
           'r': 'participio activo (el que…)', 's': 'participio pasivo', 'a': 'infinitivo absoluto (da énfasis)', 'c': 'infinitivo'}
PERS = {'1c': 'yo', '1b': 'yo', '2m': 'tú (hombre)', '2f': 'tú (mujer)', '2c': 'tú', '3m': 'él', '3f': 'ella', '3c': 'él / ella'}
PERS_P = {'1': 'nosotros', '2m': 'ustedes (hombres)', '2f': 'ustedes (mujeres)', '2c': 'ustedes', '3m': 'ellos', '3f': 'ellas', '3c': 'ellos'}
GEN = {'m': 'masculino', 'f': 'femenino', 'b': 'masculino o femenino', 'c': 'común'}
NUM = {'s': 'singular', 'p': 'plural', 'd': 'dual (par)'}
ESTADO = {'c': 'en relación «de…»', 'd': 'con artículo arameo'}


def persona_txt(p, g, n):
    if n in ('p',):
        return PERS_P.get(p if p == '1' else p + g, PERS_P.get(p + 'c', ''))
    return PERS.get(p + g, PERS.get(p + 'c', ''))


def gram_seg(seg, lang):
    if not seg:
        return ''
    c = seg[0]
    r = seg[1:]
    if c == 'V':
        tallo = (TALLOS_A if lang == 'A' else TALLOS_H).get(r[0:1], '')
        tipo = r[1:2]
        partes = ['verbo', TIPOS_V.get(tipo, '')]
        if tipo in ('p', 'q', 'i', 'w', 'h', 'j', 'v') and len(r) >= 5:
            partes.append('sujeto: ' + persona_txt(r[2], r[3], r[4]))
        elif tipo in ('r', 's') and len(r) >= 4:
            partes.append(GEN.get(r[2], '') + ' ' + NUM.get(r[3], ''))
        partes.append(tallo)
        return ' · '.join(x for x in partes if x.strip())
    if c == 'N':
        t = {'c': 'sustantivo', 'g': 'gentilicio', 'p': 'nombre propio', 't': 'título'}.get(r[:1], 'sustantivo')
        if r[:1] == 'p':
            return t + {'m': ' (persona)', 'f': ' (persona)', 'l': ' (lugar)', 't': ' (título)'}.get(r[1:2], '')
        txt = t + ' ' + GEN.get(r[1:2], '') + ' ' + NUM.get(r[2:3], '')
        if r[3:4] in ESTADO:
            txt += ' · ' + ESTADO[r[3:4]]
        return re.sub(r'\s+', ' ', txt).strip()
    if c == 'A':
        t = {'a': 'adjetivo', 'c': 'número', 'g': 'gentilicio', 'o': 'número ordinal'}.get(r[:1], 'adjetivo')
        txt = t + ' ' + GEN.get(r[1:2], '') + ' ' + NUM.get(r[2:3], '')
        if r[3:4] in ESTADO:
            txt += ' · ' + ESTADO[r[3:4]]
        return re.sub(r'\s+', ' ', txt).strip()
    if c == 'C':
        return 'conjunción «y»'
    if c == 'D':
        return 'adverbio'
    if c == 'R':
        return 'preposición' + (' + artículo' if r[:1] == 'd' else '')
    if c == 'P':
        t = {'d': 'pronombre demostrativo', 'f': 'pronombre indefinido', 'i': 'pronombre interrogativo', 'p': 'pronombre personal', 'r': 'pronombre relativo'}.get(r[:1], 'pronombre')
        if r[:1] == 'p' and len(r) >= 4:
            t += ' · ' + persona_txt(r[1], r[2], r[3])
        return t
    if c == 'S':
        if r[:1] == 'p' and len(r) >= 4:
            return 'pronombre añadido · ' + persona_txt(r[1], r[2], r[3])
        return {'d': '«hacia» (dirección)', 'h': 'letra de énfasis', 'n': 'letra de énfasis'}.get(r[:1], 'sufijo')
    if c == 'T':
        return {'a': 'partícula de afirmación', 'd': 'artículo «el / la»', 'e': 'partícula de ánimo', 'i': 'partícula de pregunta', 'j': 'interjección', 'm': 'partícula demostrativa', 'n': 'negación', 'o': 'marca de objeto directo', 'r': 'partícula relativa «que»', 'c': 'conjunción'}.get(r[:1], 'partícula')
    return ''


def gramatica_heb(grammar):
    lang = grammar[:1]
    segs = grammar[1:].split('/')
    txts = []
    for s in segs:
        if s.startswith('S') and txts:
            txts.append(gram_seg(s, lang))
        else:
            txts.append(gram_seg(s, lang))
    # prefijos simplificados
    out = []
    for i, t in enumerate(txts):
        if not t:
            continue
        if t == 'conjunción «y»' and i < len(txts) - 1:
            out.append('«y»')
        elif t.startswith('preposición') and i < len(txts) - 1:
            out.append(t)
        elif t == 'artículo «el / la»' and i < len(txts) - 1:
            out.append('artículo «el / la»')
        else:
            out.append(t)
    return ' + '.join(out) + (' · arameo' if lang == 'A' else '')


# ---------------------------------------------------------------- diccionarios UBS
def cargar_ubs(path, testamento):
    d = json.load(open(path, encoding='utf-8-sig'))
    por_codigo = defaultdict(list)    # 'H0559' -> [entrada]
    refs = defaultdict(list)          # (libro, cap, v) -> [(pos, codigo, idx_sentido_global)]
    for e in d:
        sentidos = []
        for bf in e.get('BaseForms') or []:
            for m in bf.get('LEXMeanings') or []:
                ss = [s for s in (m.get('LEXSenses') or []) if s.get('LanguageCode') == 'es']
                if not ss:
                    continue
                s = ss[0]
                glosas = [g for g in (s.get('Glosses') or []) if g]
                defin = (s.get('DefinitionShort') or '').strip()
                formas = ' '.join(m.get('LEXForms') or [])
                sentidos.append({'glosas': glosas, 'def': defin, 'formas': formas, 'refs': m.get('LEXReferences') or []})
        ent = {'lema': e.get('Lemma', ''), 'sentidos': sentidos}
        for code in e.get('StrongCodes') or []:
            if not code:
                continue
            m = re.match(r'^([HAG])(\d+)', code)
            if m:
                raiz = m.group(1) + m.group(2).zfill(4)
                if ent not in por_codigo[raiz]:
                    por_codigo[raiz].append(ent)
        for si, s in enumerate(sentidos):
            for r in s['refs']:
                r = r[:14]
                if len(r) < 14 or not r.isdigit():
                    continue
                key = (int(r[0:3]), int(r[3:6]), int(r[6:9]))
                refs[key].append((int(r[9:14]), id(ent), si))
    ent_por_id = {}
    for lst in por_codigo.values():
        for e in lst:
            ent_por_id[id(e)] = e
    return por_codigo, refs, ent_por_id


def limpia_def(t):
    t = t.strip()
    t = re.sub(r'^=\s*', '', t)
    t = t.replace('►', '·').replace('≈', '·').replace(' = ', ': ')
    t = re.sub(r'\s+', ' ', t)
    if len(t) > 320:
        corte = t[:320]
        p = max(corte.rfind('. '), corte.rfind('; '), corte.rfind(' · '))
        t = (corte[:p] if p > 120 else corte.rsplit(' ', 1)[0]) + '…'
    return t


def resumen_lema(ent, max_glosas=5):
    vistos = []
    for s in ent['sentidos']:
        for g in s['glosas']:
            g2 = limpiar_glosa(g)
            if g2 and g2 not in vistos:
                vistos.append(g2)
            if len(vistos) >= max_glosas:
                break
        if len(vistos) >= max_glosas:
            break
    return ', '.join(vistos)


# ---------------------------------------------------------------- lectura de TAHOT
def leer_tahot():
    palabras = defaultdict(list)   # (abrev, cap, v) -> [fila]
    for f in sorted(glob.glob(os.path.join(STEP, 'TAHOT*.txt'))):
        for linea in open(f, encoding='utf-8'):
            m = re.match(r'^([1-3A-Za-z]{3})\.(\d+)\.(\d+)(?:\((\d+)\.(\d+)\))?#(\d+)=([^\t]+)\t', linea)
            if not m:
                continue
            ab, c, v, hc, hv, n, tipo = m.groups()
            if tipo.startswith('X') or tipo == 'V':
                continue
            col = linea.rstrip('\n').split('\t')
            palabras[(ab, int(c), int(v))].append({
                'n': int(n), 'heb': col[1], 'tr': col[2], 'en': col[3], 'strongs': col[4], 'gram': col[5],
                'raiz': col[8] if len(col) > 8 else '', 'exp': col[11] if len(col) > 11 else '',
                'hc': int(hc) if hc else int(c), 'hv': int(hv) if hv else int(v)})
    return palabras


def leer_tagnt():
    palabras = defaultdict(list)
    for f in sorted(glob.glob(os.path.join(STEP, 'TAGNT*.txt'))):
        for linea in open(f, encoding='utf-8'):
            m = re.match(r'^([1-3A-Za-z]{3})\.(\d+)\.(\d+)((?:[\(\[\{][^\)\]\}]*[\)\]\}])*)#(\d+)=([^\t]+)\t', linea)
            if not m:
                continue
            ab, c, v, alt, n, tipo = m.groups()
            ing = re.search(r'\[(\d+)\.(\d+)\]', alt or '')
            if ing:  # versificación inglesa (la que sigue la traducción al español)
                c, v = ing.groups()
            col = linea.rstrip('\n').split('\t')
            palabras[(ab, int(c), int(v))].append({
                'n': int(n), 'tipo': tipo, 'griego': col[1], 'en': col[2], 'sg': col[3], 'dic': col[4], 'ed': col[5],
                'es': col[8] if len(col) > 8 else '', 'sub': col[9] if len(col) > 9 else ''})
    return palabras


# ---------------------------------------------------------------- glosa hebrea
def codigo_ubs(strong, lang):
    num = re.match(r'H(\d+)', strong)
    if not num:
        return []
    n = num.group(1).zfill(4)
    return (['A' + n, 'H' + n] if lang == 'A' else ['H' + n, 'A' + n])


def elegir_sentido(ubs, strong, lang, ref_heb, pos_aprox):
    por_codigo, refs, ent_por_id = ubs
    cands = []
    for code in codigo_ubs(strong, lang):
        cands += por_codigo.get(code, [])
    if not cands:
        return None, None
    ids = {id(e) for e in cands}
    mejor = None
    for (pos, eid, si) in refs.get(ref_heb, []):
        if eid in ids:
            dist = abs(pos - pos_aprox)
            if mejor is None or dist < mejor[0]:
                mejor = (dist, eid, si)
    if mejor:
        return ent_por_id[mejor[1]], mejor[2]
    # sin referencia: la entrada con más referencias y su primer sentido
    e = max(cands, key=lambda e: sum(len(s['refs']) for s in e['sentidos']))
    return e, None


def glosa_base(ent, si, en_fallback):
    g = ''
    if ent and ent['sentidos']:
        s = ent['sentidos'][si if si is not None else 0]
        if si is None:
            # primer sentido con más referencias
            s = max(ent['sentidos'], key=lambda s: len(s['refs']))
        for x in s['glosas']:
            x = limpiar_glosa(x).split(',')[0].split(';')[0].split('>')[0].split('/')[0].strip()
            if x:
                g = x
                break
    return g


FALT = {}
FALT_EN = {}
TRADUCCION_EN = {}  # glosas inglesas -> español para palabras funcionales frecuentes
FUNC = {'H0853': '(objeto)', 'H3588A': 'porque', 'H0834A': 'que', 'H0408': 'no', 'H3808': 'no', 'H3605': 'todo', 'H5921A': 'sobre', 'H0413': 'a', 'H4480A': 'de', 'H5704': 'hasta', 'H0854': 'con', 'H5973A': 'con', 'H2009': '¡mira!', 'H1571': 'también', 'H3651C': 'así', 'H0518A': 'si', 'H3283': 'por', 'H8033': 'allí', 'H6258': 'ahora', 'H0389': 'ciertamente', 'H0637': 'aun', 'H0369': 'no hay', 'H3426': 'hay', 'H4994': 'por favor', 'H3644': 'como', 'H0310A': 'después', 'H8478A': 'debajo', 'H8432': 'en medio de', 'H1157': 'por', 'H0996': 'entre', 'H3651B': 'por eso', 'H0645': 'entonces', 'H0227': 'entonces', 'H4100': '¿qué?', 'H4310': '¿quién?', 'H0335': '¿dónde?', 'H0349': '¿cómo?', 'H4069': '¿por qué?', 'H5750': 'todavía', 'H2088': 'este', 'H2063': 'esta', 'H0428': 'estos', 'H1931': 'él', 'H1992': 'ellos', 'H0589': 'yo', 'H0595': 'yo', 'H0859a': 'tú', 'H0859': 'tú', 'H0587': 'nosotros', 'H0859b': 'ustedes', 'H0859c': 'ustedes', 'H0859d': 'tú', 'H1768': 'que', 'H0429': 'estos', 'H1836': 'este', 'H1791': 'este', 'H3809': 'no', 'H3606': 'todo', 'H5922': 'sobre', 'H4481': 'de', 'H5974': 'con', 'H6925': 'delante de', 'H0116': 'entonces', 'H3541': 'así', 'H2005': 'he aquí', 'H3966': 'mucho', 'H6435': 'para que no', 'H3588B': 'que', 'H5048': 'delante de', 'H3162B': 'juntos', 'H3162A': 'juntos', 'H5668': 'por causa de', 'H5978': 'conmigo', 'H3863': 'ojalá', 'H6903H': 'por eso', 'H0835': '¡dichoso!', 'H5973B': 'con', 'H1934': 'ser', 'H3068G': 'Jehová', 'H3068': 'Jehová', 'H3069': 'Jehová', 'H0136': 'Señor', 'H0430G': 'Dios', 'H2006A': 'si', 'H2006B': 'si', 'H3884': 'si no', 'H3588C': 'porque', 'H5921B': 'por cuanto', 'H3861': 'excepto', 'H0431': '¡mira!', 'H0718': '¡mira!', 'H0409': 'no', 'H0165': '¿dónde?', 'H3860': 'por eso', 'H6903G': 'delante de', 'H5751': 'todavía', 'H7535': 'ciertamente', 'H5049': 'frente a'}


def componer_heb(fila, ubs, abrev_idx):
    strongs = fila['strongs'].split('/')
    grams = fila['gram'][1:].split('/') if fila['gram'] else []
    lang = fila['gram'][:1] or 'H'
    ens = [x.strip() for x in fila['en'].split('/')]
    # índice del segmento principal (entre llaves)
    principal = next((i for i, s in enumerate(strongs) if s.startswith('{')), 0)
    pref = []
    suf = []
    for i, s in enumerate(strongs):
        cod = re.sub(r'[{}\\].*$', '', s.replace('{', ''))
        cod = re.sub(r'\\.*', '', cod)
        g = grams[i] if i < len(grams) else ''
        if i < principal:
            pref.append((cod, g))
        elif i > principal:
            suf.append((cod, g))
    s_main = re.sub(r'[{}]', '', strongs[principal]).split('\\')[0]
    g_main = grams[principal] if principal < len(grams) else ''
    # posición aproximada (en medias palabras) para cruzar con el diccionario
    pos_aprox = (fila['segpos'] + len(pref) + 1) * 2
    ref_heb = (abrev_idx + 1, fila['hc'], fila['hv'])
    ent, si = elegir_sentido(ubs, s_main, lang, ref_heb, pos_aprox)
    SUF_MAIN = {'H9030': 'mí', 'H9031': 'ti', 'H9032': 'ti', 'H9033': 'él', 'H9034': 'ella', 'H9035': 'nosotros', 'H9036': 'ustedes', 'H9037': 'ustedes', 'H9038': 'ellos', 'H9039': 'ellas',
                'H9020': 'mí', 'H9021': 'ti', 'H9022': 'ti', 'H9023': 'él', 'H9024': 'ella', 'H9025': 'nosotros', 'H9026': 'ustedes', 'H9027': 'ustedes', 'H9028': 'ellos', 'H9029': 'ellas',
                'H9040': 'yo', 'H9041': 'tú', 'H9042': 'tú', 'H9043': 'él', 'H9044': 'ella', 'H9045': 'nosotros', 'H9046': 'ustedes', 'H9047': 'ustedes', 'H9048': 'ellos', 'H9049': 'ellas',
                'H9003': 'en', 'H9004': 'como', 'H9005': 'a', 'H9006': 'de', 'H9001': 'y', 'H9002': 'y', 'H9009': 'el', 'H9007': 'que'}
    base = FUNC.get(s_main) or FUNC.get(re.sub(r'[A-Za-z]$', '', s_main)) or SUF_MAIN.get(s_main) or glosa_base(ent, si, None)
    if s_main in SUF_MAIN and s_main >= 'H9030' and any(c == 'H0853' for c, _ in pref) is False and not any(c in PREP_ES for c, _ in pref):
        base = 'a ' + base
    en_main = ens[principal] if principal < len(ens) else fila['en']
    if not base:
        base = en_main  # último recurso: se marca para revisión
        fila['_en'] = True
        FALT[s_main] = FALT.get(s_main, 0) + 1
        FALT_EN[s_main] = en_main
    es_func = s_main in FUNC or re.sub(r'[A-Za-z]$', '', s_main) in FUNC
    pos = g_main[:1]
    num = ''
    persona = ''
    tipo_v = ''
    if pos == 'V':
        tipo_v = g_main[2:3]
        if tipo_v in ('p', 'q', 'i', 'w', 'h', 'j', 'v') and len(g_main) >= 6:
            persona = g_main[3]
            num = g_main[5]
    elif pos in ('N', 'A'):
        num = g_main[3:4] if g_main[1:2] != 'p' else ''
    estado = g_main[4:5] if pos in ('N', 'A') else ''
    gl = base
    # verbo
    if pos == 'V' and ' ' not in base.split(' ')[0] and not base.startswith(('(', '¡', '¿')):
        n2 = 'p' if num in ('p', 'd') else 's'
        p2 = persona or '3'
        if tipo_v in ('p',):
            gl = conjugar(base, 'indicativo', 'pretérito-perfecto-simple', p2, n2)
        elif tipo_v == 'w':
            gl = conjugar(base, 'indicativo', 'pretérito-perfecto-simple', p2, n2)
        elif tipo_v in ('i', 'q'):
            gl = conjugar(base, 'indicativo', 'futuro', p2, n2)
        elif tipo_v == 'v':
            gl = conjugar(base, 'imperativo', None, '2', n2)
        elif tipo_v in ('j', 'h'):
            gl = 'que ' + conjugar(base, 'subjuntivo', 'presente', p2, n2)
        elif tipo_v == 'r':
            c2 = conjugar(base, 'indicativo', 'presente', '3', 'p' if g_main[4:5] in ('p', 'd') else 's')
            if c2 != base and not any(g.startswith('Sp') for _, g in suf):
                gl = 'que ' + c2
            elif g_main[4:5] in ('p', 'd') and not es_inf(base):
                gl = plural(base)
        elif tipo_v == 's':
            gl = conjugar(base, 'participio', None)
        elif tipo_v in ('a', 'c'):
            gl = base
    elif pos in ('N', 'A') and num in ('p', 'd') and g_main[1:2] not in ('p',) and not es_func:
        gl = plural(base)
    # sufijos
    pron_pos = None
    obj = None
    tras = None
    for cod, g in suf:
        if not g.startswith('S'):
            continue
        if g[1:2] == 'd':
            gl = 'hacia ' + gl
            continue
        if g[1:2] != 'p' or len(g) < 5:
            continue
        clave = g[2] + ('c' if g[3] in ('c', 'b') else g[3]) + ('p' if g[4] in ('p', 'd') else 's')
        clave = clave.replace('1m', '1c').replace('1f', '1c')
        if pos == 'V' and tipo_v in ('r', 's'):
            pron_pos = POSES.get(clave)
        elif pos == 'V' and tipo_v not in ('c', 'a'):
            obj = OBJ.get(clave)
        elif pos == 'V':
            tras = SUJ.get(clave)
        elif pos in ('R',) or s_main in FUNC:
            tras = TRAS_PREP.get(clave)
        else:
            pron_pos = POSES.get(clave)
    if pron_pos:
        pl = num in ('p', 'd') and gl != base and not base[:1].isupper()
        pp = pron_pos
        if pp == 'nuestro':
            pp = ('nuestras' if pl else 'nuestra') if es_fem(base) else ('nuestros' if pl else 'nuestro')
        elif pl:
            pp += 's'
        gl = pp + ' ' + gl
    elif estado == 'c' and pos in ('N', 'A') and not gl.endswith(' de') and not es_func:
        gl = gl + ' de'
    if obj:
        if pos == 'V' and tipo_v == 'v':
            w = gl.split(' ')
            w[0] = enclitico(w[0], obj)
            gl = ' '.join(w)
        elif gl.startswith('que '):
            gl = 'que ' + obj + ' ' + gl[4:]
        else:
            gl = obj + ' ' + gl
    if tras and base in ('después', 'debajo', 'delante de', 'en medio de', 'frente a', 'detrás'):
        gl = (gl if gl.endswith(' de') else gl + ' de') + ' ' + tras
        tras = None
    if tras and s_main == 'H0853':
        gl = 'a ' + tras
        tras = None
    if tras:
        if base == 'conmigo':
            pass
        elif gl == 'con' and tras == 'mí':
            gl = 'conmigo'
        elif gl == 'con' and tras == 'ti':
            gl = 'contigo'
        else:
            gl = gl + ' ' + tras
    # prefijos
    tiene_art = any(c in ('H9009', 'H9010') for c, _ in pref + suf) or (g_main[:1] == 'R' and g_main[1:2] == 'd') or (lang == 'A' and estado == 'd')
    prep = None
    resto = []
    for cod, g in pref:
        if cod in ('H9001', 'H9002'):
            resto.append('y')
        elif cod in PREP_ES:
            prep = PREP_ES[cod]
        elif cod == 'H9008':
            resto.append('¿')
        elif cod == 'H9007':
            resto.append('que')
    if any(c in ('H9009',) for c, g in pref) and g_main[:1] == 'V' and tipo_v in ('r', 's'):
        tiene_art = False
        gl = 'el ' + gl if not gl.startswith('que ') else 'el ' + gl
    if tiene_art and pos in ('N', 'A') and not pron_pos:
        art = articulo(base, num in ('p', 'd'), prep)
        gl = art + ' ' + gl
        prep = None
    if prep:
        gl = prep + ' ' + gl
    if resto:
        q = [x for x in resto if x != '¿']
        gl = ' '.join(q + [gl])
        if '¿' in resto:
            gl = '¿' + gl + '?'
    gl = re.sub(r'\s+', ' ', gl).strip()
    gl = re.sub(r'\b(en|de|a|y|como) \1\b', r'\1', gl)
    gl = re.sub(r'\ba el\b', 'al', gl)
    gl = re.sub(r'\bde el\b', 'del', gl)
    if lang == 'A':
        fila['_aram'] = True
    return gl, ent, si, s_main


# ---------------------------------------------------------------- gramática griega
CASOS = {'N': 'nominativo (sujeto)', 'G': 'genitivo (de…)', 'D': 'dativo (a / para…)', 'A': 'acusativo (objeto)', 'V': 'vocativo (llamado)'}
GEN_G = {'M': 'masculino', 'F': 'femenino', 'N': 'neutro'}
NUM_G = {'S': 'singular', 'P': 'plural'}
TIEMPO_G = {'P': 'presente (acción continua)', 'I': 'imperfecto (acción continua en el pasado)', 'F': 'futuro', 'A': 'aoristo (acción puntual)', 'R': 'perfecto (acción terminada con efecto presente)', 'L': 'pluscuamperfecto', '2A': 'aoristo (acción puntual)', '2F': 'futuro', '2R': 'perfecto (acción terminada con efecto presente)', '2L': 'pluscuamperfecto', '2P': 'presente'}
VOZ_G = {'A': 'activa', 'M': 'media (para sí mismo)', 'P': 'pasiva (recibe la acción)', 'E': 'media o pasiva', 'D': 'media', 'O': 'pasiva', 'N': 'media o pasiva', 'Q': 'pasiva', 'X': ''}
MODO_G = {'I': 'indicativo (hecho)', 'S': 'subjuntivo (posibilidad)', 'O': 'optativo (deseo)', 'M': 'imperativo (orden)', 'N': 'infinitivo', 'P': 'participio'}
PERS_G = {'1S': 'yo', '2S': 'tú', '3S': 'él / ella', '1P': 'nosotros', '2P': 'ustedes', '3P': 'ellos'}


def gramatica_gr(code):
    c = code.split('-')
    t = c[0]
    if t == 'V' and len(c) >= 2:
        m = re.match(r'^(2?[PIFARL])([AMPEDONQX])([ISOMNP])$', c[1])
        if not m:
            return 'verbo'
        tiempo, voz, modo = m.groups()
        partes = ['verbo', TIEMPO_G.get(tiempo, ''), 'voz ' + VOZ_G.get(voz, '') if VOZ_G.get(voz) else '', MODO_G.get(modo, '')]
        if len(c) >= 3:
            if modo == 'P':
                x = c[2]
                partes.append(' '.join(filter(None, [CASOS.get(x[0:1], ''), GEN_G.get(x[2:3], ''), NUM_G.get(x[1:2], '')])))
            else:
                partes.append('sujeto: ' + PERS_G.get(c[2][:2], c[2]))
        return ' · '.join(p for p in partes if p)
    nombres = {'N': 'sustantivo', 'A': 'adjetivo', 'T': 'artículo «el / la»', 'P': 'pronombre personal', 'R': 'pronombre relativo «que / quien»', 'C': 'pronombre recíproco', 'D': 'pronombre demostrativo', 'K': 'pronombre correlativo', 'I': 'pronombre interrogativo', 'X': 'pronombre indefinido', 'Q': 'pronombre correlativo', 'F': 'pronombre reflexivo', 'S': 'pronombre posesivo'}
    simples = {'ADV': 'adverbio', 'CONJ': 'conjunción', 'COND': 'conjunción condicional «si»', 'PRT': 'partícula', 'PREP': 'preposición', 'INJ': 'interjección', 'ARAM': 'palabra aramea', 'HEB': 'palabra hebrea', 'N-PRI': 'nombre propio', 'A-NUI': 'número', 'N-LI': 'letra', 'N-OI': 'sustantivo', 'ADV-I': 'adverbio interrogativo', 'ADV-N': 'adverbio de negación', 'PRT-N': 'negación', 'PRT-I': 'partícula de pregunta'}
    base = code.split('-')
    for k in (code, '-'.join(base[:2]), base[0]):
        if k in simples:
            return simples[k]
    if t in nombres:
        txt = nombres[t]
        resto = c[1] if len(c) > 1 else ''
        if t in ('P', 'F', 'S') and resto and resto[0] in '123':
            txt += ' · ' + PERS_G.get(resto[0] + (resto[-1] if resto[-1] in 'SP' else 'S'), '')
            resto = resto[1:]
        if resto:
            txt += ' · ' + ' '.join(filter(None, [CASOS.get(resto[0:1], ''), GEN_G.get(resto[2:3], ''), NUM_G.get(resto[1:2], '')]))
        if code.endswith('-P') or code.endswith('-L') or code.endswith('-T'):
            txt += ' · nombre propio'
        return txt
    return ''


# ---------------------------------------------------------------- índice de capítulos de la app
def verso_num_md(path):
    t = open(path, encoding='utf-8').read().split('## Para tu vida hoy')[0]
    tr = str.maketrans('⁰¹²³⁴⁵⁶⁷⁸⁹', '0123456789')
    return {int(x.translate(tr)) for x in re.findall(r'[⁰¹²³⁴⁵⁶⁷⁸⁹]+', t)}


def main():
    os.makedirs(SALIDA, exist_ok=True)
    stats = defaultdict(int)
    # ------------------------------------------- Antiguo Testamento
    ubs_h = cargar_ubs(os.path.join(UBS, 'hebrew/JSON/UBSHebrewDic-v0.9.4-es.JSON'), 'AT')
    tahot = leer_tahot()
    ubs_g = cargar_ubs(os.path.join(UBS, 'greek/JSON/UBSGreekNTDic-v1.1-es.JSON'), 'NT')
    tagnt = leer_tagnt()
    capitulos = defaultdict(lambda: defaultdict(list))  # (abrev, cap) -> v -> [palabra]
    lemas_glob = {}       # clave -> {h, s, sen: [..], n}
    apariciones = defaultdict(set)
    conteo = defaultdict(int)

    for (ab, c, v), filas in sorted(tahot.items(), key=lambda x: (ORDEN[x[0][0]], x[0][1], x[0][2])):
        if ab not in SLUG:
            continue
        idx = ORDEN[ab]
        segpos = 0
        for fila in sorted(filas, key=lambda f: f['n']):
            fila['segpos'] = segpos
            nseg = len(fila['strongs'].split('/'))
            gl, ent, si, s_main = componer_heb(fila, ubs_h, idx)
            segpos += nseg
            clave = s_main
            if fila.get('_en'):
                stats['sin_glosa_es'] += 1
            stats['palabras_at'] += 1
            # lema
            if clave not in lemas_glob:
                lema_h = ''
                m = re.search(r'\{' + re.escape(s_main) + r'=([^=]+)=([^}]*)\}', fila['exp'])
                if m:
                    lema_h = m.group(1)
                lemas_glob[clave] = {'h': lema_h or (ent['lema'] if ent else ''), 's': resumen_lema(ent) if ent else '', 'ent': ent, 'sen_map': {}, 'sen': []}
            L = lemas_glob[clave]
            sn = None
            if ent is not None and si is not None and L['ent'] is ent:
                if si not in L['sen_map']:
                    L['sen_map'][si] = len(L['sen'])
                    L['sen'].append(limpia_def(ent['sentidos'][si]['def']))
                sn = L['sen_map'][si]
            conteo[clave] += 1
            apariciones[clave].add((idx, c))
            w = OrderedDict([('h', sin_cantilacion(fila['heb'])), ('t', translit_heb(fila['tr'])), ('g', gl), ('gr', gramatica_heb(fila['gram'])), ('l', clave)])
            if sn is not None:
                w['sn'] = sn
            if fila.get('_aram'):
                w['ar'] = 1
            capitulos[(ab, c)][v].append(w)

    # ------------------------------------------- Nuevo Testamento
    for (ab, c, v), filas in sorted(tagnt.items(), key=lambda x: (ORDEN[x[0][0]], x[0][1], x[0][2])):
        if ab not in SLUG:
            continue
        idx = ORDEN[ab]
        sel = [f for f in filas if 'SBL' in f['ed']]
        if not sel:
            sel = [f for f in filas if 'N' in f['tipo'] or 'K' in f['tipo']] or filas
            stats['versos_sin_sbl'] += 1
        sel.sort(key=lambda f: f['n'])
        for pos_i, f in enumerate(sel):
            gm = re.match(r'^(G\d+[A-Z]?)=(.*)$', f['sg'])
            strong, gram = (gm.group(1), gm.group(2)) if gm else ('', '')
            num = re.match(r'G(\d+)', strong)
            code = 'G' + num.group(1).zfill(4) if num else ''
            gr_word = re.sub(r'\s*\(.*$', '', f['griego']).strip()
            tr = re.search(r'\(([^)]*)\)', f['griego'])
            tr = translit_gr(tr.group(1)) if tr else ''
            es = f['es'].strip()
            if not es:
                es = f['en']
                stats['sin_glosa_es_nt'] += 1
            es = es.replace('[', '').replace(']', '').replace('<', '').replace('>', '')
            es = re.sub(r'\ba el\b', 'al', es)
            es = re.sub(r'\bde el\b', 'del', es)
            # sentido del diccionario UBS
            por_codigo, refs, ent_por_id = ubs_g
            cands = por_codigo.get(code, [])
            ent = None
            si = None
            if cands:
                ids = {id(e) for e in cands}
                mejor = None
                for (p, eid, s_i) in refs.get((idx + 1, c, v), []):
                    if eid in ids:
                        dist = abs(p - (f['n'] * 2))
                        if mejor is None or dist < mejor[0]:
                            mejor = (dist, eid, s_i)
                if mejor:
                    ent, si = ent_por_id[mejor[1]], mejor[2]
                else:
                    ent = cands[0]
            clave = strong or gr_word
            if clave not in lemas_glob:
                lema = f['dic'].split('=')[0].strip() if f['dic'] else ''
                lemas_glob[clave] = {'h': lema or (ent['lema'] if ent else ''), 's': resumen_lema(ent) if ent else (f['dic'].split('=')[1] if '=' in f['dic'] else ''), 'ent': ent, 'sen_map': {}, 'sen': []}
            L = lemas_glob[clave]
            sn = None
            if ent is not None and si is not None and L['ent'] is ent:
                if si not in L['sen_map']:
                    L['sen_map'][si] = len(L['sen'])
                    L['sen'].append(limpia_def(ent['sentidos'][si]['def']))
                sn = L['sen_map'][si]
            conteo[clave] += 1
            apariciones[clave].add((idx, c))
            w = OrderedDict([('h', gr_word), ('t', tr), ('g', es), ('gr', gramatica_gr(gram)), ('l', clave)])
            if sn is not None:
                w['sn'] = sn
            capitulos[(ab, c)][v].append(w)
            stats['palabras_nt'] += 1

    # ------------------------------------------- escribir
    total = 0
    faltan = []
    for (ab, c), versos in capitulos.items():
        idx = ORDEN[ab]
        slug = SLUG[ab]
        nt = idx >= 39
        claves = {w['l'] for vv in versos.values() for w in vv}
        usados = defaultdict(list)
        for vv in versos.values():
            for w in vv:
                if 'sn' in w and w['sn'] not in usados[w['l']]:
                    usados[w['l']].append(w['sn'])
        mapa = {k: {g: i for i, g in enumerate(lst)} for k, lst in usados.items()}
        versos = {v: [dict(w, sn=mapa[w['l']][w['sn']]) if 'sn' in w else w for w in vv] for v, vv in versos.items()}
        lemas = {}
        for k in claves:
            L = lemas_glob[k]
            caps = sorted(apariciones[k])
            caps_k = [SLUG[ABREV[i]] + ':' + str(cc) for i, cc in caps]
            lemas[k] = {'h': L['h'], 's': L['s'], 'n': conteo[k], 'caps': caps_k[:13], 'ncaps': len(caps_k)}
            if usados.get(k):
                lemas[k]['sen'] = [L['sen'][g] for g in usados[k]]
        idioma = 'griego' if nt else ('arameo' if all(w.get('ar') for vv in versos.values() for w in vv) else 'hebreo')
        doc = OrderedDict([('libro', slug), ('cap', c), ('idioma', idioma), ('dir', 'ltr' if nt else 'rtl'),
                           ('fuente', 'STEPBible TAGNT (CC BY 4.0)' if nt else 'STEPBible TAHOT (CC BY 4.0)'),
                           ('versos', OrderedDict((str(v), versos[v]) for v in sorted(versos))), ('lemas', lemas)])
        # comparar con los versículos del capítulo en español
        carpeta = '%02d-%s' % (idx + 1, slug)
        md = glob.glob(os.path.join(LIBROS, carpeta, '%s-*%d.md' % (slug, c)))
        md = [p for p in md if re.search(r'-0*%d\.md$' % c, p)]
        if md:
            es_v = verso_num_md(md[0])
            orig_v = {v for v in versos if v > 0}
            if es_v - orig_v:
                faltan.append('%s %d sin original: %s' % (slug, c, sorted(es_v - orig_v)))
            if orig_v - es_v:
                faltan.append('%s %d sin español: %s' % (slug, c, sorted(orig_v - es_v)))
        with open(os.path.join(SALIDA, '%s-%02d.json' % (slug, c)), 'w', encoding='utf-8') as fh:
            json.dump(doc, fh, ensure_ascii=False, separators=(',', ':'))
        total += 1
    print('capítulos', total, dict(stats))
    print('\n'.join(faltan[:80]))
    print('diferencias', len(faltan))
    top = sorted(FALT.items(), key=lambda x: -x[1])[:150]
    print(' ; '.join('%s=%s(%d)' % (k, FALT_EN[k], n) for k, n in top))


if __name__ == '__main__':
    main()
