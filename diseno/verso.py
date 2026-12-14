import re,sys,glob
# uso: verso.py libro cap [v1 [v2]]
lib,c=sys.argv[1],int(sys.argv[2])
f=[x for x in glob.glob(f'libros/*/{lib}-*.md') if re.search(rf'-0*{c}\.md$',x)][0]
t=re.split(r'\n## (Para tu vida|Notas)',open(f).read())[0]
S='⁰¹²³⁴⁵⁶⁷⁸⁹'
def sup(n): return ''.join(S[int(d)] for d in str(n))
v1=int(sys.argv[3]) if len(sys.argv)>3 else 1; v2=int(sys.argv[4]) if len(sys.argv)>4 else v1
i=t.find(sup(v1)+' ') if v1>1 else 0
j=t.find(sup(v2+1)+' ',i+1); j=len(t) if j<0 else j
print(re.sub(r'\n+',' ',t[i:j]).strip())
