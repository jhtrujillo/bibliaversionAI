"""Conjugación española con caché (verbecc), pensada para glosas de una o pocas palabras."""
import json
import logging
import re

logging.disable(logging.CRITICAL)
from verbecc import CompleteConjugator  # noqa: E402

_C = CompleteConjugator(lang='es')
_cache = {}

PRON_IDX = {('1', 's'): 'yo', ('2', 's'): 'tú', ('3', 's'): 'él', ('1', 'p'): 'nosotros', ('2', 'p'): 'ellos', ('3', 'p'): 'ellos'}
REFLEX = {'yo': 'me', 'tú': 'te', 'él': 'se', 'nosotros': 'nos', 'ellos': 'se'}


def _tabla(inf):
    if inf in _cache:
        return _cache[inf]
    try:
        d = json.loads(_C.conjugate(inf).to_json())['moods']
    except Exception:
        d = None
    _cache[inf] = d
    return d


def _forma(d, modo, tiempo, pron):
    try:
        filas = d[modo][tiempo]
    except Exception:
        return None
    for f in filas:
        if f.get('pr') == pron or (pron == 'ellos' and f.get('pr') in ('ellos', 'ellas')):
            c = f['c'][0]
            return c.split(' ', 1)[1] if ' ' in c and c.split(' ', 1)[0] in ('yo', 'tú', 'vos', 'él', 'ella', 'usted', 'nosotros', 'nosotras', 'vosotros', 'vosotras', 'ellos', 'ellas', 'ustedes') else c
    return None


def es_infinitivo(palabra):
    return bool(re.fullmatch(r"[a-záéíóúñü]*(ar|er|ir|ír)(se)?", palabra))


def conjugar(glosa, modo, tiempo, persona=None, numero=None):
    """Conjuga el primer verbo de la glosa. modo/tiempo como verbecc; para gerundio/participio/infinitivo usa modo especial."""
    palabras = glosa.split(' ')
    v = palabras[0]
    if not es_infinitivo(v):
        return glosa
    reflexivo = v.endswith(('arse', 'erse', 'irse', 'írse'))
    inf = v[:-2] if reflexivo else v
    d = _tabla(inf)
    if not d:
        return glosa
    resto = (' ' + ' '.join(palabras[1:])) if len(palabras) > 1 else ''
    if modo == 'infinitivo':
        return glosa
    if modo == 'participio':
        f = _forma(d, 'participo', 'participo', None) or d.get('participo', {}).get('participo', [{}])[0].get('c', [inf])[0]
        return (f + resto)
    if modo == 'gerundio':
        f = d['gerundio']['gerundio'][0]['c'][0]
        return (enclitico(f, 'se') if reflexivo else f) + resto
    pron = PRON_IDX.get((persona or '3', numero or 's'), 'él')
    if modo == 'imperativo':
        p = 'tú' if (numero or 's') == 's' else 'ustedes'
        f = None
        for fila in d['imperativo']['afirmativo']:
            if fila.get('pr') == p:
                f = fila['c'][0]
        if f is None:
            filas = d['imperativo']['afirmativo']
            f = filas[0]['c'][0] if p == 'tú' else filas[-1]['c'][0]
        if reflexivo:
            f = enclitico(f, 'te' if p == 'tú' else 'se')
        return f + resto
    f = _forma(d, modo, tiempo, pron)
    if not f:
        return glosa
    if reflexivo:
        f = REFLEX[pron] + ' ' + f
    return f + resto


_VOC = 'aeiouáéíóú'
_TILDE = {'a': 'á', 'e': 'é', 'i': 'í', 'o': 'ó', 'u': 'ú'}


def enclitico(forma, clitico):
    """Une un pronombre a un imperativo/infinitivo/gerundio y pone tilde si la palabra queda esdrújula."""
    if any(c in forma for c in 'áéíóú'):
        return forma + clitico
    grupos = [m for m in re.finditer(r'[aeiouü]+', forma)]
    # sílaba tónica: llana si termina en vocal, n o s; aguda si no
    if len(grupos) < 2:
        return forma + clitico
    if forma[-1] in 'aeiouns':
        g = grupos[-2]
    elif grupos:
        g = grupos[-1]
        if forma[-1] not in 'aeiouns':
            return forma + clitico  # aguda + clítico (tomar+lo) queda llana: sin tilde
    else:
        return forma + clitico
    if forma.endswith(('ar', 'er', 'ir')):
        return forma + clitico
    txt = g.group(0)
    # tilde en vocal fuerte del grupo, o en la última
    pos = None
    for i, ch in enumerate(txt):
        if ch in 'aeo':
            pos = i
            break
    if pos is None:
        pos = len(txt) - 1
    nueva = txt[:pos] + _TILDE.get(txt[pos], txt[pos]) + txt[pos + 1:]
    return forma[:g.start()] + nueva + forma[g.end():] + clitico
