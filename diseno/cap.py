import re,sys,glob
lib,a,b=sys.argv[1],int(sys.argv[2]),int(sys.argv[3])
for c in range(a,b+1):
    fs=[x for x in glob.glob(f'libros/*/{lib}-*.md') if re.search(rf'-0*{c}\.md$',x)]
    if not fs: continue
    t=re.split(r'\n## (Para tu vida|Notas)',open(fs[0]).read())[0]
    t=re.sub(r'\n# [^\n]*','',t); t=re.sub(r'\n>[^\n]*','',t); t=re.sub(r'\n## ([^\n]*)',r' [\1]',t); t=re.sub(r'\s+',' ',t).replace('---','')
    print(f'=={c}==',t.strip())
