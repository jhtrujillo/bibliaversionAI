#!/usr/bin/env python3
"""Crea las fichas iniciales de personajes de Génesis en contenido-extra/personajes/.
No sobrescribe una ficha que ya exista (para no borrar tus correcciones).
Uso: python3 herramientas/personajes/crear_fichas_genesis.py
"""
import os, sys

RAIZ = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..'))
D = os.path.join(RAIZ, 'contenido-extra', 'personajes')
os.makedirs(D, exist_ok=True)
P = []
def f(id, **k): P.append((id, k))

f('adan', nombre='Adán', orden=10, etapa=1, original='אָדָם', significado='Ser humano', nota_nombre='Su nombre suena como «adamá», tierra: fue formado del polvo.', fecha='Al principio', frase='El primer ser humano, hecho a imagen de Dios', historia='genesis 1-5', strong='H0121G, H0120H, G0076', clave='genesis 1:27',
  quien='Dios lo formó del polvo y sopló en él su propio aliento. Le dio un huerto, un trabajo y una compañera. Cuando él y Eva desobedecieron, el pecado y la muerte entraron al mundo, pero Dios no los abandonó: los buscó, los vistió y prometió que un descendiente de la mujer vencería a la serpiente.',
  momentos=['genesis 1 | Creados a imagen de Dios | Hombre y mujer', 'genesis 2 | Del polvo y del aliento de Dios | El huerto del Edén', 'genesis 3 | La primera desobediencia | «¿Dónde estás?»', 'genesis 5 | Su descendencia | De Adán a Noé'],
  familia=['eva | Esposa', 'cain | Hijo', 'abel | Hijo', 'Set | Hijo'],
  aprendo='Fuiste hecho a imagen de Dios: tu valor no depende de lo que haces. Y cuando fallas, Dios no se aleja; sale a buscarte.')
f('eva', nombre='Eva', orden=11, etapa=1, junto_a='adan', grupos='mujeres', original='חַוָּה', significado='Viva', nota_nombre='Adán la llamó así porque sería la madre de todos los seres vivientes (Génesis 3:20).', frase='La madre de todos los que viven', historia='genesis 2-4', strong='H2332, G2096', clave='genesis 3:20',
  quien='Fue creada como compañera de Adán, igual a él en dignidad. La serpiente la llevó a dudar de la bondad de Dios, y ella comió del fruto prohibido. Aun así, en medio del juicio, Dios anunció que de su descendencia vendría quien aplastaría a la serpiente.',
  momentos=['genesis 2 | Una compañera para Adán | Carne de su carne', 'genesis 3 | La voz de la serpiente | «¿Conque Dios les dijo…?»', 'genesis 4 | Madre de Caín, Abel y Set | La vida sigue'],
  familia=['adan | Esposo', 'cain | Hijo', 'abel | Hijo'],
  aprendo='La primera mentira fue hacerla dudar de que Dios es bueno. Cuando dudes, vuelve a lo que Dios ya dijo.')
f('cain', nombre='Caín', orden=20, etapa=1, original='קַיִן', significado='Adquirido', nota_nombre='Eva dijo al tenerlo: «He adquirido un hijo con la ayuda de Jehová» (Génesis 4:1).', frase='El primer hermano que dejó ganar a la envidia', historia='genesis 4', strong='H7014B, G2535', clave='genesis 4:7',
  quien='Hijo mayor de Adán y Eva, agricultor. Cuando Dios aceptó la ofrenda de su hermano y no la suya, se llenó de enojo. Dios le advirtió que el pecado lo acechaba y que podía dominarlo, pero Caín no escuchó y mató a Abel. Aun castigado, Dios le puso una señal para protegerlo.',
  momentos=['genesis 4 | Dos ofrendas, dos corazones | La advertencia de Dios'],
  familia=['adan | Padre', 'eva | Madre', 'abel | Hermano'],
  aprendo='El enojo no tiene la última palabra: Dios le dijo a Caín que podía dominarlo. Siempre hay una salida antes de caer.')
f('abel', nombre='Abel', orden=21, etapa=1, junto_a='cain', original='הֶבֶל', significado='Soplo, aliento', frase='Ofreció lo mejor que tenía', historia='genesis 4', strong='H1893, G0006', clave='genesis 4:4',
  quien='Hijo de Adán y Eva, pastor de ovejas. Le ofreció a Dios lo mejor de su rebaño, y Dios lo aceptó. Su hermano Caín lo mató por envidia. Hebreos dice que, por su fe, aunque murió, todavía habla.',
  momentos=['genesis 4 | La ofrenda que agradó a Dios | Lo mejor del rebaño'],
  familia=['adan | Padre', 'eva | Madre', 'cain | Hermano'],
  aprendo='Dios mira el corazón detrás de lo que le das. No se trata de cuánto, sino de darle lo primero y lo mejor.')
f('enoc', nombre='Enoc', orden=30, etapa=1, original='חֲנוֹךְ', significado='Dedicado', frase='Caminó con Dios, y Dios se lo llevó', historia='genesis 5', strong='H2585H, G1802', clave='genesis 5:24',
  quien='Descendiente de Set, de la séptima generación desde Adán. En una lista donde cada vida termina con «y murió», la suya es distinta: caminó con Dios durante trescientos años, y un día Dios se lo llevó.',
  momentos=['genesis 5 | Caminó con Dios | De Adán a Noé'],
  familia=['Matusalén | Hijo'],
  aprendo='Caminar con Dios no es un momento especial, es algo de todos los días, paso a paso, durante años.')
f('noe', nombre='Noé', orden=40, etapa=1, importante='si', original='נֹחַ', significado='Descanso', nota_nombre='Su padre lo llamó así esperando que él les trajera consuelo (Génesis 5:29).', fecha='Antes del diluvio', frase='Construyó el arca cuando nadie creía', historia='genesis 5-9', strong='H5146, G3575', clave='genesis 6:8',
  quien='Vivió cuando la tierra estaba llena de violencia. Dios le pidió construir un arca para salvar a su familia y a los animales, y él obedeció en todo. Después del diluvio, Dios hizo un pacto con él y con toda la tierra, y puso el arcoíris como señal.',
  momentos=['genesis 6 | Halló gracia ante Dios | La orden de construir', 'genesis 7 | El diluvio | Dios cerró la puerta', 'genesis 8 | Dios se acordó de Noé | La paloma y el olivo', 'genesis 9 | El pacto del arcoíris | Un nuevo comienzo'],
  familia=['Sem | Hijo', 'Cam | Hijo', 'Jafet | Hijo'],
  aprendo='Obedecer cuando todos se burlan cuesta. Noé no tenía aplausos: tenía la palabra de Dios, y eso le bastó.')
f('abraham', nombre='Abraham', orden=50, etapa=1, importante='si', original='אַבְרָהָם', significado='Padre de multitudes', nota_nombre='Antes se llamaba Abram, «padre exaltado». Dios le cambió el nombre en Génesis 17:5.', fecha='c. 2000 a. C.', frase='Creyó la promesa sin ver el camino', historia='genesis 11-25', strong='H0085, H0087, G0011', clave='genesis 15:6',
  quien='Un hombre de Ur al que Dios le pidió dejarlo todo sin decirle a dónde iba. Le prometió una tierra, una descendencia tan grande como las estrellas y que por medio de él serían bendecidas todas las naciones. Se equivocó varias veces, pero siguió confiando. Por eso la Biblia lo llama el padre de los que creen.',
  momentos=['genesis 12 | El llamado | Sal de tu tierra', 'genesis 15 | La promesa de las estrellas | Creyó, y Dios lo contó como justo', 'genesis 17 | Un nombre nuevo | De Abram a Abraham', 'genesis 18 | Intercede por Sodoma | Habla con Dios como un amigo', 'genesis 21 | Nace Isaac | La risa de Sara', 'genesis 22 | La prueba en el monte | Dios proveerá'],
  familia=['sara | Esposa', 'isaac | Hijo', 'ismael | Hijo, con Agar', 'Taré | Padre', 'lot | Sobrino', 'melquisedec | Lo bendijo'],
  aprendo='Confiar en Dios no es tener el mapa completo. Es dar el siguiente paso aunque no veas el final del camino.')
f('sara', nombre='Sara', orden=51, etapa=1, junto_a='abraham', grupos='mujeres', original='שָׂרָה', significado='Princesa', nota_nombre='Antes se llamaba Sarai. Dios le dio el nombre Sara en Génesis 17:15.', frase='Se rió de la promesa, y la promesa se cumplió', historia='genesis 11-23', strong='H8283, H8297, G4564', clave='genesis 18:14',
  quien='Esposa de Abraham. Lo acompañó en su viaje hacia una tierra desconocida. Durante años no pudo tener hijos, y cuando escuchó que tendría uno a los noventa años, se rió. Dios cumplió su palabra y nació Isaac, cuyo nombre recuerda esa risa.',
  momentos=['genesis 12 | Deja su tierra | Junto a Abram', 'genesis 16 | La impaciencia | Agar e Ismael', 'genesis 18 | Se ríe detrás de la tienda | ¿Hay algo difícil para Dios?', 'genesis 21 | Nace Isaac | Dios me ha hecho reír', 'genesis 23 | Su muerte | La cueva de Macpela'],
  familia=['abraham | Esposo', 'isaac | Hijo', 'agar | Su sierva'],
  aprendo='Para Dios no hay nada imposible, ni siquiera cuando tú ya dejaste de esperar.')
f('lot', nombre='Lot', orden=52, etapa=1, junto_a='abraham', original='לוֹט', significado='Incierto', nota_nombre='No se sabe con seguridad qué significa su nombre.', frase='Eligió por lo que veía y casi lo pierde todo', historia='genesis 11-19', strong='H3876, G3091', clave='genesis 19:16',
  quien='Sobrino de Abraham, viajó con él desde Harán. Cuando tuvieron que separarse, escogió el valle verde del Jordán y terminó viviendo en Sodoma. Abraham lo rescató una vez de la guerra y, cuando Dios destruyó la ciudad, los ángeles lo sacaron de la mano.',
  momentos=['genesis 13 | Escoge el valle | Lo que se veía mejor', 'genesis 14 | Capturado y rescatado | Abraham sale por él', 'genesis 19 | Sale de Sodoma | Por la compasión de Dios'],
  familia=['abraham | Tío', 'Harán | Padre'],
  aprendo='Lo que se ve atractivo no siempre es lo mejor. Y aun así, Dios tuvo compasión de él y lo sacó de la mano.')
f('melquisedec', nombre='Melquisedec', orden=53, etapa=1, junto_a='abraham', original='מַלְכִּי־צֶדֶק', significado='Rey de justicia', frase='Rey y sacerdote que bendijo a Abraham', historia='genesis 14', strong='H4442, H4442+, G3198', clave='genesis 14:18',
  quien='Rey de Salem y sacerdote del Dios Altísimo. Salió al encuentro de Abraham con pan y vino, lo bendijo, y Abraham le dio la décima parte de todo. Aparece apenas unos versículos, pero el Salmo 110 y Hebreos lo ven como una imagen de Jesús, rey y sacerdote para siempre.',
  momentos=['genesis 14 | Pan, vino y bendición | El encuentro con Abraham'],
  familia=['abraham | Lo bendijo'],
  aprendo='Una aparición corta puede tener un gran significado. Melquisedec apunta a Jesús, nuestro rey y sacerdote.')
f('agar', nombre='Agar', orden=55, etapa=1, grupos='mujeres', original='הָגָר', significado='Incierto', nota_nombre='No se sabe con seguridad qué significa su nombre.', frase='Dios la vio en el desierto', historia='genesis 16-21', strong='H1904, G0028', clave='genesis 16:13',
  quien='Sierva egipcia de Sara. Sara se la dio a Abraham para tener un hijo por medio de ella, y nació Ismael. Dos veces terminó sola en el desierto, y las dos veces Dios la encontró, la escuchó y cuidó de ella y de su hijo.',
  momentos=['genesis 16 | El Dios que me ve | Junto a un manantial', 'genesis 21 | Un pozo en el desierto | Dios abrió sus ojos'],
  familia=['ismael | Hijo', 'abraham | Padre de su hijo', 'sara | Su señora'],
  aprendo='Aunque te sientas invisible o sola, hay un Dios que te ve y te escucha.')
f('ismael', nombre='Ismael', orden=56, etapa=1, junto_a='agar', original='יִשְׁמָעֵאל', significado='Dios oye', nota_nombre='El ángel le dio este nombre porque Jehová había escuchado la aflicción de Agar (Génesis 16:11).', frase='Dios escuchó su llanto', historia='genesis 16-25', strong='H3458G', clave='genesis 21:17',
  quien='Hijo de Abraham y Agar. No era el hijo de la promesa, pero Dios también lo bendijo y prometió hacer de él una gran nación. Cuando murió Abraham, Ismael e Isaac lo sepultaron juntos.',
  momentos=['genesis 16 | Su nombre | Dios oye', 'genesis 21 | Dios oye al muchacho | En el desierto', 'genesis 25 | Junto a Isaac | Sepultan a su padre'],
  familia=['abraham | Padre', 'agar | Madre', 'isaac | Medio hermano'],
  aprendo='Tu historia puede ser distinta a la que esperabas, y aun así Dios escucha tu voz.')
f('isaac', nombre='Isaac', orden=60, etapa=1, original='יִצְחָק', significado='Él ríe', nota_nombre='Sara dijo: «Dios me ha hecho reír» (Génesis 21:6).', frase='El hijo de la promesa', historia='genesis 21-35', strong='H3327, H3446, G2464', clave='genesis 26:24',
  quien='El hijo que Dios prometió a Abraham y Sara. De joven subió con su padre al monte Moriá, donde Dios proveyó un carnero en su lugar. Se casó con Rebeca, fue padre de Esaú y Jacob, y vivió una vida tranquila, cavando pozos y buscando la paz.',
  momentos=['genesis 21 | Nace el hijo prometido | La risa', 'genesis 22 | En el monte | Dios proveerá', 'genesis 24 | Rebeca | Un amor que consuela', 'genesis 26 | Los pozos | Cavar otra vez', 'genesis 27 | La bendición | Jacob y Esaú'],
  familia=['abraham | Padre', 'sara | Madre', 'rebeca | Esposa', 'esau | Hijo', 'jacob | Hijo', 'ismael | Medio hermano'],
  aprendo='Isaac no peleó por los pozos que le quitaban: siguió cavando, y Dios le dio lugar.')
f('rebeca', nombre='Rebeca', orden=61, etapa=1, junto_a='isaac', grupos='mujeres', original='רִבְקָה', significado='Incierto', nota_nombre='No se sabe con seguridad qué significa su nombre.', frase='Dijo «sí, iré» a un viaje sin regreso', historia='genesis 24-27', strong='H7259, G4479', clave='genesis 24:58',
  quien='Una joven generosa que dio de beber al siervo de Abraham y a todos sus camellos. Aceptó dejar su casa para casarse con Isaac. Fue madre de Esaú y Jacob, y su preferencia por Jacob terminó dividiendo a la familia.',
  momentos=['genesis 24 | Junto al pozo | «Sí, iré»', 'genesis 25 | Mellizos | Dos naciones en su vientre', 'genesis 27 | El engaño | Por amor a Jacob'],
  familia=['isaac | Esposo', 'esau | Hijo', 'jacob | Hijo', 'Labán | Hermano'],
  aprendo='Su valentía abrió un camino; su favoritismo dividió a su familia. Las dos cosas nos enseñan.')
f('esau', nombre='Esaú', orden=62, etapa=1, original='עֵשָׂו', significado='Velludo', nota_nombre='Nació rojizo y cubierto de vello (Génesis 25:25). También lo llamaron Edom, «rojo».', frase='Cambió su herencia por un plato de lentejas', historia='genesis 25-36', strong='H6215G, G2269G, G2269H', clave='genesis 33:4',
  quien='Hijo mayor de Isaac y Rebeca, cazador. Un día, por hambre, vendió sus derechos de hijo mayor por un plato de lentejas. Después Jacob le quitó la bendición y Esaú quiso matarlo. Años más tarde, cuando se volvieron a ver, corrió a abrazarlo.',
  momentos=['genesis 25 | Vende su primogenitura | Un plato de lentejas', 'genesis 27 | Pierde la bendición | El llanto de Esaú', 'genesis 33 | Abraza a Jacob | El perdón'],
  familia=['isaac | Padre', 'rebeca | Madre', 'jacob | Hermano mellizo'],
  aprendo='Lo inmediato puede robarte lo valioso. Y aun después de años de enojo, todavía se puede perdonar.')
f('jacob', nombre='Jacob', orden=63, etapa=1, importante='si', original='יַעֲקֹב', significado='El que agarra el talón', nota_nombre='Nació agarrado del talón de Esaú. Dios le dio el nombre Israel, «el que lucha con Dios» (Génesis 32:28).', fecha='c. 1950 a. C.', frase='Luchó con Dios y recibió el nombre Israel', historia='genesis 25-50', strong='H3290, G2384H', clave='genesis 28:15',
  quien='Hijo de Isaac, astuto desde que nació. Engañó a su hermano y a su padre, y tuvo que huir. Dios se le apareció en un sueño y le prometió estar con él. Fue engañado por su tío Labán, formó una gran familia y, una noche, luchó con Dios hasta recibir su bendición. Sus doce hijos dieron origen a las tribus de Israel.',
  momentos=['genesis 25 | Mellizos | Agarrado del talón', 'genesis 27 | La bendición robada | Huye de casa', 'genesis 28 | La escalera | «Yo estoy contigo»', 'genesis 29 | Lea y Raquel | El engañador engañado', 'genesis 32 | Lucha con Dios | Un nombre nuevo: Israel', 'genesis 46 | Baja a Egipto | Vuelve a ver a José'],
  familia=['isaac | Padre', 'rebeca | Madre', 'esau | Hermano mellizo', 'lea | Esposa', 'raquel | Esposa', 'jose | Hijo'],
  aprendo='Dios no espera a que seas perfecto para acompañarte. Jacob fue cambiado poco a poco, hasta llevar un nombre nuevo.')
f('lea', nombre='Lea', orden=64, etapa=1, junto_a='jacob', grupos='mujeres', original='לֵאָה', significado='Incierto', nota_nombre='No se sabe con seguridad qué significa su nombre.', frase='No la escogieron, pero Dios la vio', historia='genesis 29-35', strong='H3812', clave='genesis 29:35',
  quien='Hija mayor de Labán. Su padre la casó con Jacob con engaño, y Jacob amaba más a su hermana Raquel. Dios vio que no era amada y le dio hijos, entre ellos Leví, de quien vendrían los sacerdotes, y Judá, de quien vendría el rey David y, después, Jesús.',
  momentos=['genesis 29 | La boda con engaño | Y luego: «Esta vez alabaré»', 'genesis 30 | Una familia que crece | Hijos e hijas'],
  familia=['jacob | Esposo', 'raquel | Hermana', 'Judá | Hijo', 'Leví | Hijo'],
  aprendo='Aunque otros no te escojan, Dios te ve. Lea dejó de buscar la aprobación de Jacob y empezó a alabar a Dios.')
f('raquel', nombre='Raquel', orden=65, etapa=1, junto_a='jacob', grupos='mujeres', original='רָחֵל', significado='Oveja', frase='Jacob trabajó catorce años por ella', historia='genesis 29-35', strong='H7354, G4478', clave='genesis 30:22',
  quien='Hija menor de Labán, pastora. Jacob la amó desde que la vio junto al pozo. Durante años no pudo tener hijos y sufrió por eso, hasta que Dios se acordó de ella y nació José. Murió al dar a luz a Benjamín, camino a Belén.',
  momentos=['genesis 29 | Junto al pozo | Amor a primera vista', 'genesis 30 | Nace José | Dios se acordó de ella', 'genesis 35 | Nace Benjamín | Su muerte camino a Belén'],
  familia=['jacob | Esposo', 'lea | Hermana', 'jose | Hijo', 'Benjamín | Hijo'],
  aprendo='Dios no se olvida de tu dolor. A su tiempo, él se acuerda y responde.')
f('jose', nombre='José', orden=70, etapa=1, importante='si', original='יוֹסֵף', significado='Que Dios añada', nota_nombre='Raquel dijo: «Que Jehová me añada otro hijo» (Génesis 30:24).', fecha='c. 1900 a. C.', frase='De esclavo a gobernador de Egipto', historia='genesis 37-50', strong='H3130G, G2501N', clave='genesis 50:20',
  quien='El hijo preferido de Jacob. Sus hermanos, celosos, lo vendieron como esclavo. En Egipto fue acusado injustamente y terminó en la cárcel, pero Dios estaba con él. Interpretó los sueños del faraón y llegó a gobernar Egipto. Cuando sus hermanos llegaron buscando comida, los perdonó y salvó a toda su familia.',
  momentos=['genesis 37 | Los sueños y la traición | Vendido por sus hermanos', 'genesis 39 | Fiel en casa de Potifar | Huye de la tentación', 'genesis 41 | Gobernador de Egipto | Los sueños del faraón', 'genesis 45 | «Yo soy José» | El perdón', 'genesis 50 | Dios lo encaminó para bien | Lo que pensaron para mal'],
  familia=['jacob | Padre', 'raquel | Madre', 'Benjamín | Hermano', 'Judá | Hermano'],
  aprendo='Lo que otros hacen para hacerte daño no tiene la última palabra. Dios puede usarlo para bien.')

CLAVES = ['etapa', 'orden', 'fecha', 'original', 'significado', 'nota_nombre', 'frase', 'grupos', 'importante', 'junto_a', 'historia', 'strong', 'clave']
creadas = 0
for id, k in P:
    ruta = os.path.join(D, id + '.md')
    if os.path.exists(ruta) and '--forzar' not in sys.argv:
        continue
    L = ['# ' + k['nombre'], '']
    for key in CLAVES:
        if key in k:
            L.append(f'- {key}: {k[key]}')
    L += ['', '## Quién fue', '', k['quien'], '', '## Momentos clave', '']
    L += ['- ' + m for m in k['momentos']]
    L += ['', '## Familia', ''] + ['- ' + m for m in k['familia']]
    L += ['', '## Lo que aprendo', '', k['aprendo'], '']
    with open(ruta, 'w', encoding='utf-8') as fh:
        fh.write('\n'.join(L))
    creadas += 1

LEEME = '''# Fichas de personajes

Un archivo .md por personaje. El nombre del archivo es su identificador (abraham.md → abraham).
Los archivos que empiezan con _ o se llaman LEEME no son fichas.

Campos de la cabecera (líneas «- campo: valor»):
- etapa: número de etapa (1 a 9)
- orden: posición en la línea de tiempo (números más bajos van primero)
- fecha: fecha aproximada; opcional (en la app se muestra con «aprox.»)
- original: nombre en hebreo o griego
- significado / nota_nombre: qué significa su nombre
- frase: una línea que lo resume
- grupos: mujeres, reyes, profetas, apóstoles (separados por coma)
- importante: si → tarjeta grande en la línea de tiempo
- junto_a: id de otro personaje → aparece en «Al mismo tiempo» debajo de él
- historia: capítulos de su historia, por ejemplo «genesis 11-25» (varios tramos separados por coma)
- strong: códigos STEPBible del texto original que identifican a esta persona; con ellos se calcula «Dónde aparece»
- clave: versículo clave, por ejemplo «genesis 15:6» (el texto se toma de tu traducción)

Secciones:
- ## Quién fue
- ## Momentos clave → «- libro capítulo | título | detalle»
- ## Familia → «- id o nombre | relación» (si el id tiene ficha, se convierte en enlace)
- ## Lo que aprendo

Después de agregar personajes o cambiar códigos strong, ejecuta:
  python3 herramientas/personajes/apariciones.py
'''
with open(os.path.join(D, 'LEEME.md'), 'w', encoding='utf-8') as fh:
    fh.write(LEEME)
print(f'{creadas} fichas creadas en {D}')
