import re,sys,glob
# uso: dialogos.py libro c1 c2  -> versículos que contienen diálogo, compactos
lib,a,b=sys.argv[1],int(sys.argv[2]),int(sys.argv[3])
for c in range(a,b+1):
    fs=[x for x in glob.glob(f'libros/*/{lib}-*.md') if re.search(rf'-0*{c}\.md$',x)]
    if not fs: continue
    t=re.split(r'\n## (Para tu vida|Notas)',open(fs[0]).read())[0]
    t=re.sub(r'\n#+ [^\n]*','',t); t=re.sub(r'>[^\n]*','',t); t=re.sub(r'\s+',' ',t)
    vs=re.split(r'(?=[⁰¹²³⁴⁵⁶⁷⁸⁹]+ )',t)
    out=[v.strip() for v in vs if re.search(r'[—«]',v)]
    print(f'[{c}]',' '.join(out))
