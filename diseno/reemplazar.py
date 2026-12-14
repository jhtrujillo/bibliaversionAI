import json,sys
# uso: reemplazar.py cambios.json  -> {"archivo": [[viejo, nuevo], ...]}
for f,rs in json.load(open(sys.argv[1])).items():
    s=open(f).read()
    for o,n in rs:
        if o not in s: print('NO ENCONTRADO',f,o[:60]); continue
        s=s.replace(o,n)
    open(f,'w').write(s)
