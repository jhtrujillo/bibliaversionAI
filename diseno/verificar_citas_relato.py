import re,sys,glob,unicodedata
libs={}
for d in glob.glob('libros/*'):
    for f in glob.glob(d+'/*.md'):
        m=re.match(r'(.+)-(\d+)\.md$',f.split('/')[-1])
        if m: libs.setdefault(m[1],{})[int(m[2])]=f
def slug(n):
    n=unicodedata.normalize('NFD',n.lower()); n=''.join(ch for ch in n if unicodedata.category(ch)!='Mn')
    return {'salmo':'salmos'}.get(n,n).replace(' ','-')
def norm(s):
    s=unicodedata.normalize('NFC',s.lower())
    s=re.sub(r'[⁰¹²³⁴⁵⁶⁷⁸⁹]',' ',s)
    s=re.sub(r'[^\wáéíóúñü ]',' ',s); return ' '.join(s.split())
cache={}
def cap(lib,c):
    if (lib,c) not in cache:
        f=libs.get(lib,{}).get(c)
        t=open(f).read() if f else ''
        cache[(lib,c)]=norm(re.split(r'\n## (Para tu vida|Notas)',t)[0])
    return cache[(lib,c)]
RE=re.compile(r'\(((?:\d\s)?[A-ZÁÉÍÓÚ][\wáéíóúñ]+(?:\sde\slos\s[A-Z][\wáéíóúñ]+)?)\s+(\d+):')
tot=0;mal=0
for F in sys.argv[1:]:
    txt=open(F).read()
    if '## Su historia' in txt: txt=txt[txt.index('## Su historia'):]
    for m in re.finditer(r'«([^»]+)»',txt):
        q=m[1]; r=RE.search(txt[m.end():m.end()+500])
        if not r: print(F,'SIN REF:',q[:60]); mal+=1; continue
        lib=slug(r[1]); c=int(r[2])
        if lib not in libs: print(F,'LIBRO?',r[1]); mal+=1; continue
        hay=cap(lib,c-1)+' '+cap(lib,c)+' '+cap(lib,c+1)
        for frag in re.split(r'\[…\]|…',q):
            f=norm(frag)
            if len(f)<4: continue
            tot+=1
            if f not in hay: mal+=1; print(F.split('/')[-1],'|',r[1],c,'|',frag.strip()[:110])
print(tot,'fragmentos,',mal,'problemas')
