#!/usr/bin/env python3
"""Crea las fichas de personajes de las etapas 2 a 8 en contenido-extra/personajes/.
No sobrescribe una ficha que ya exista (usa --forzar para rehacerlas).
Uso: python3 herramientas/personajes/crear_fichas_resto.py
"""
import os, sys

RAIZ = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..'))
D = os.path.join(RAIZ, 'contenido-extra', 'personajes')
os.makedirs(D, exist_ok=True)
P = []
def f(id, **k): P.append((id, k))

# ---------------- Etapa 2 · Éxodo y desierto ----------------
f('moises', etapa=2, orden=10, nombre='Moisés', importante='si', original='מֹשֶׁה', significado='Sacado', nota_nombre='La hija del faraón lo llamó así porque lo sacó de las aguas (Éxodo 2:10).', fecha='c. 1400 a. C.', frase='Sacó a su pueblo de la esclavitud', historia='exodo 2-20, exodo 32-34, numeros 11-21, deuteronomio 34', strong='H4872, H4873, G3475', clave='exodo 14:14',
  quien='Nació hebreo cuando el faraón mandaba matar a los niños. Su madre lo escondió en una canasta en el Nilo y la hija del faraón lo crió. Huyó al desierto y allí Dios le habló desde una zarza ardiente para enviarlo a liberar a Israel. Guió al pueblo a través del mar, recibió la ley en el Sinaí y lo condujo cuarenta años por el desierto. Al final vio la tierra prometida desde lejos.',
  momentos=['exodo 2 | Salvado de las aguas | Una canasta en el Nilo', 'exodo 3 | La zarza ardiente | «Yo soy el que soy»', 'exodo 12 | La Pascua | La noche de la liberación', 'exodo 14 | El mar abierto | Jehová peleará por ustedes', 'exodo 20 | Los Diez Mandamientos | En el monte Sinaí', 'exodo 32 | El becerro de oro | Intercede por el pueblo', 'deuteronomio 34 | Su muerte | Mira la tierra desde el monte Nebo'],
  familia=['aaron | Hermano', 'miriam | Hermana', 'jetro | Suegro', 'Séfora | Esposa', 'josue | Su ayudante'],
  aprendo='Moisés preguntó «¿quién soy yo?», y Dios le respondió «yo estaré contigo». Lo que importa no es cuánto puedes, sino quién va contigo.')
f('aaron', etapa=2, orden=11, nombre='Aarón', junto_a='moises', original='אַהֲרֹן', significado='Incierto', nota_nombre='No se sabe con seguridad qué significa su nombre.', frase='La voz de Moisés y el primer sumo sacerdote', historia='exodo 4-12, exodo 28-32, levitico 8-10, numeros 12, numeros 16-17, numeros 20', strong='H0175, G0002', clave='numeros 6:24',
  quien='Hermano mayor de Moisés. Dios lo envió a hablar por él ante el faraón, y fue el primer sumo sacerdote de Israel. Pero cuando Moisés tardó en bajar del monte, cedió ante la presión del pueblo e hizo un becerro de oro. Aun así, Dios no lo desechó: su vara floreció como señal de que él lo había escogido.',
  momentos=['exodo 4 | Enviado a hablar | Junto a Moisés', 'exodo 7 | Ante el faraón | La vara y la serpiente', 'exodo 32 | El becerro de oro | Cedió a la presión', 'levitico 8 | Sacerdote de Israel | Consagrado para servir', 'numeros 17 | La vara que floreció | Escogido por Dios'],
  familia=['moises | Hermano', 'miriam | Hermana', 'Eleazar | Hijo'],
  aprendo='Ceder a la presión del grupo puede llevarte lejos de Dios. Pero un error no borra tu llamado: Dios restaura.')
f('miriam', etapa=2, orden=12, nombre='Miriam', junto_a='moises', grupos='mujeres, profetas', original='מִרְיָם', significado='Incierto', nota_nombre='No se sabe con seguridad qué significa su nombre. María viene de él.', frase='Dirigió el primer canto de victoria', historia='exodo 2, exodo 15, numeros 12, numeros 20', strong='H4813G', clave='exodo 15:21',
  quien='Hermana de Moisés y Aarón. De niña cuidó la canasta en el Nilo y se atrevió a hablar con la hija del faraón para que su propia madre criara al bebé. Después del cruce del mar, tomó una pandereta y dirigió a las mujeres en un canto a Dios. Una vez criticó a Moisés por celos y fue corregida, pero el pueblo entero la esperó hasta que fue sanada.',
  momentos=['exodo 2 | Cuida a su hermano | Junto al río', 'exodo 15 | El canto junto al mar | Profetisa y líder', 'numeros 12 | Celos y corrección | Moisés ora por ella', 'numeros 20 | Su muerte | En Cades'],
  familia=['moises | Hermano', 'aaron | Hermano'],
  aprendo='Tu voz puede guiar a otros a alabar a Dios. Y cuidado con los celos: hasta los líderes necesitan corrección.')
f('jetro', etapa=2, orden=13, nombre='Jetro', junto_a='moises', original='יִתְרוֹ', significado='Incierto', nota_nombre='También se le llama Reuel (Éxodo 2:18).', frase='El suegro que le enseñó a delegar', historia='exodo 2-4, exodo 18', strong='H3503, H7467J', clave='exodo 18:18',
  quien='Sacerdote de Madián. Recibió a Moisés cuando huyó de Egipto y le dio a su hija Séfora como esposa. Años después, al ver a Moisés agotado atendiendo al pueblo de la mañana a la noche, le aconsejó escoger hombres capaces que le ayudaran.',
  momentos=['exodo 2 | Recibe al fugitivo | En Madián', 'exodo 18 | Un buen consejo | No puedes hacerlo solo'],
  familia=['moises | Yerno', 'Séfora | Hija'],
  aprendo='Pedir ayuda no es debilidad. Nadie puede cargar todo solo.')
f('balaam', etapa=2, orden=20, nombre='Balaam', original='בִּלְעָם', significado='Incierto', nota_nombre='No se sabe con seguridad qué significa su nombre.', frase='Quiso maldecir y solo pudo bendecir', historia='numeros 22-24', strong='H1109A, G0903', clave='numeros 23:19',
  quien='Un adivino famoso al que el rey de Moab le pagó para maldecir a Israel. En el camino, su burra vio al ángel de Jehová antes que él. Cada vez que abrió la boca para maldecir, de ella salieron bendiciones. Pero su corazón seguía atado al dinero, y el Nuevo Testamento lo recuerda como advertencia.',
  momentos=['numeros 22 | La burra que habló | El ángel en el camino', 'numeros 23 | Bendiciones en vez de maldición | Dios no miente', 'numeros 24 | Una estrella saldrá de Jacob | Una profecía sobre un rey'],
  familia=['Balac | Rey que lo contrató'],
  aprendo='Nadie puede maldecir a quien Dios bendice. Y el amor al dinero puede torcer incluso a quien conoce la verdad.')

# ---------------- Etapa 3 · Conquista y jueces ----------------
f('josue', etapa=3, orden=10, nombre='Josué', importante='si', original='יְהוֹשֻׁעַ', significado='Jehová salva', nota_nombre='Se llamaba Oseas y Moisés le cambió el nombre (Números 13:16). Es el mismo nombre que Jesús.', fecha='c. 1400 a. C.', frase='Valiente porque Dios iba con él', historia='exodo 17, numeros 13-14, josue 1-24', strong='H3091G, G2424I', clave='josue 1:9',
  quien='Fue el ayudante de Moisés desde joven y uno de los dos espías que confiaron en que Dios les daría la tierra. Cuando Moisés murió, Dios le dijo «sé fuerte y valiente» y lo puso a guiar al pueblo. Cruzó el Jordán, vio caer los muros de Jericó y repartió la tierra entre las tribus. Al final de su vida retó al pueblo a decidir a quién iba a servir.',
  momentos=['numeros 14 | Un espía con fe | Junto a Caleb', 'josue 1 | Sé fuerte y valiente | Toma el lugar de Moisés', 'josue 3 | Cruza el Jordán | El río se detiene', 'josue 6 | Los muros de Jericó | Siete días alrededor', 'josue 24 | «Yo y mi casa serviremos a Jehová» | Su despedida'],
  familia=['moises | Su mentor', 'caleb | Compañero espía'],
  aprendo='El valor no es no tener miedo. Es avanzar sabiendo que Dios va contigo.')
f('caleb', etapa=3, orden=11, nombre='Caleb', junto_a='josue', original='כָּלֵב', significado='Incierto', nota_nombre='No se sabe con seguridad qué significa su nombre.', frase='Confió en Dios cuando todos tenían miedo', historia='numeros 13-14, josue 14-15', strong='H3612G', clave='numeros 14:24',
  quien='Uno de los doce espías enviados a explorar Canaán. Diez volvieron asustados por los gigantes; él y Josué dijeron que con Dios podían entrar. Cuarenta y cinco años después, a los ochenta y cinco, pidió la montaña que Dios le había prometido y la conquistó.',
  momentos=['numeros 13 | Explora la tierra | «Podemos hacerlo»', 'numeros 14 | Otro espíritu | Siguió a Dios por completo', 'josue 14 | «Dame este monte» | Con ochenta y cinco años'],
  familia=['josue | Compañero espía', 'Acsa | Hija'],
  aprendo='La edad no apaga una fe firme. Lo que Dios promete, lo cumple, aunque pasen años.')
f('rahab', etapa=3, orden=12, nombre='Rahab', junto_a='josue', grupos='mujeres', original='רָחָב', significado='Amplia', frase='Escondió a los espías y salvó a su familia', historia='josue 2, josue 6', strong='H7343, G4460, G4477', clave='josue 2:11',
  quien='Una mujer de Jericó con un pasado que otros señalaban. Había oído lo que Dios hizo por Israel y creyó que él era el verdadero Dios. Escondió a los espías y ató un cordón rojo en su ventana. Cuando cayó Jericó, ella y su familia fueron salvadas. Aparece en la genealogía de Jesús y en la lista de la fe de Hebreos 11.',
  momentos=['josue 2 | Esconde a los espías | El cordón rojo', 'josue 6 | Salvada en Jericó | Su casa quedó en pie'],
  familia=['booz | Hijo, según Mateo 1:5'],
  aprendo='Tu pasado no decide tu futuro con Dios. Rahab terminó en la familia de Jesús.')
f('debora', etapa=3, orden=20, nombre='Débora', grupos='mujeres, profetas', original='דְּבוֹרָה', significado='Abeja', frase='Jueza y profetisa que animó a Israel', historia='jueces 4-5', strong='H1683H', clave='jueces 4:14',
  quien='Profetisa y jueza de Israel. Se sentaba bajo una palmera y el pueblo iba a ella a buscar justicia. Cuando Israel estaba oprimido, llamó a Barac a pelear y fue con él a la batalla. Después de la victoria, cantó una canción que celebra lo que Dios hizo.',
  momentos=['jueces 4 | Llama a Barac | ¿No ha salido Jehová delante de ti?', 'jueces 5 | El canto de Débora | La victoria es de Dios'],
  familia=['Barac | Comandante que ella llamó'],
  aprendo='Dios usa a quien está dispuesto. Débora no esperó a que otro tomara la iniciativa.')
f('gedeon', etapa=3, orden=21, nombre='Gedeón', original='גִּדְעוֹן', significado='El que derriba', nota_nombre='Su primera misión fue derribar el altar de Baal de su padre (Jueces 6).', frase='El más pequeño, llamado guerrero valiente', historia='jueces 6-8', strong='H1439, G1066', clave='jueces 6:12',
  quien='Estaba escondido sacando trigo cuando el ángel lo llamó «guerrero valiente». Se sentía el menor de la familia más pobre. Pidió señales con un vellón de lana, y Dios tuvo paciencia con él. Con solo trescientos hombres, cántaros y antorchas, Dios le dio la victoria sobre un ejército enorme.',
  momentos=['jueces 6 | El llamado y el vellón | Dios ve lo que serás', 'jueces 7 | Trescientos hombres | Cántaros, antorchas y trompetas', 'jueces 8 | Después de la victoria | «Jehová reinará sobre ustedes»'],
  familia=['Joás | Padre'],
  aprendo='Dios te ve como él te hizo, no como tú te sientes. Y a veces reduce tus fuerzas para que se note que la victoria es suya.')
f('sanson', etapa=3, orden=22, nombre='Sansón', original='שִׁמְשׁוֹן', significado='Pequeño sol', frase='Fuerte por fuera, débil por dentro', historia='jueces 13-16', strong='H8123, G4546', clave='jueces 16:28',
  quien='Fue apartado para Dios desde antes de nacer, con una fuerza que venía del Espíritu de Jehová. Pero vivía según sus deseos y jugaba con su llamado. Dalila lo traicionó, y perdió su fuerza, su vista y su libertad. Al final, en la cárcel, clamó a Dios, y Dios le respondió una última vez.',
  momentos=['jueces 13 | Un niño apartado | La promesa del ángel', 'jueces 14 | El león y el acertijo | Una fuerza que no era suya', 'jueces 16 | Dalila y su último clamor | «Acuérdate de mí»'],
  familia=['Manoa | Padre'],
  aprendo='Los dones de Dios no reemplazan un corazón obediente. Y aunque hayas caído muy bajo, todavía puedes clamar.')
f('rut', etapa=3, orden=30, nombre='Rut', importante='si', grupos='mujeres', original='רוּת', significado='Incierto', nota_nombre='No se sabe con seguridad qué significa su nombre.', fecha='En tiempos de los jueces', frase='Eligió al Dios de su suegra', historia='rut 1-4', strong='H7327, G4503', clave='rut 1:16',
  quien='Una joven moabita que quedó viuda. En vez de volver con su gente, se quedó con su suegra Noemí y abrazó al Dios de Israel. Trabajó recogiendo espigas en el campo de Booz, que la protegió y se casó con ella. Fue bisabuela del rey David y está en la genealogía de Jesús.',
  momentos=['rut 1 | «A donde tú vayas, yo iré» | Lealtad', 'rut 2 | En el campo de Booz | Bajo las alas de Dios', 'rut 3 | Una noche en la era | Valentía y respeto', 'rut 4 | El redentor | Una nueva familia'],
  familia=['noemi | Suegra', 'booz | Esposo', 'Obed | Hijo', 'david | Bisnieto'],
  aprendo='La lealtad y la bondad no pasan desapercibidas para Dios. Una extranjera terminó en la familia del Mesías.')
f('noemi', etapa=3, orden=31, nombre='Noemí', junto_a='rut', grupos='mujeres', original='נָעֳמִי', significado='Agradable', nota_nombre='En su dolor pidió que la llamaran Mara, «amarga» (Rut 1:20).', frase='De la amargura a la alegría', historia='rut 1-4', strong='H5281', clave='rut 4:14',
  quien='Una mujer de Belén que se fue a Moab con su familia por el hambre. Allí murieron su esposo y sus dos hijos. Volvió vacía y amargada, pero no sola: Rut iba con ella. Dios usó su consejo para que Rut encontrara a Booz, y terminó con un nieto en los brazos.',
  momentos=['rut 1 | Vuelve a Belén | «Llámenme Mara»', 'rut 3 | Un consejo para Rut | Busca un hogar para ella', 'rut 4 | Un nieto en sus brazos | Dios no la dejó'],
  familia=['rut | Nuera', 'booz | Pariente', 'Elimelec | Esposo'],
  aprendo='Puedes ser honesto con Dios en tu dolor. La amargura de hoy no es el final de tu historia.')
f('booz', etapa=3, orden=32, nombre='Booz', junto_a='rut', original='בֹּעַז', significado='Incierto', nota_nombre='No se sabe con seguridad qué significa su nombre.', frase='Un redentor generoso', historia='rut 2-4', strong='H1162G, G1003', clave='rut 2:12',
  quien='Un hombre rico de Belén, pariente de Noemí. Trató a Rut con bondad, la protegió y dejó que recogiera más espigas de las que le tocaban. Como pariente redentor, rescató la herencia de la familia y se casó con ella. Su historia es una imagen de Jesús, que nos redime.',
  momentos=['rut 2 | Bondad en el campo | «Que Jehová te recompense»', 'rut 4 | El redentor | Rescata la herencia y se casa con Rut'],
  familia=['rut | Esposa', 'Obed | Hijo', 'rahab | Madre, según Mateo 1:5', 'david | Bisnieto'],
  aprendo='La verdadera fuerza se ve en cómo tratas a quien no te puede pagar.')

# ---------------- Etapa 4 · Reino unido ----------------
f('ana', etapa=4, orden=10, nombre='Ana', grupos='mujeres', original='חַנָּה', significado='Gracia', frase='Oró con todo el corazón y Dios la escuchó', historia='1-samuel 1-2', strong='H2584', clave='1-samuel 1:27',
  quien='No podía tener hijos y otra mujer se burlaba de ella cada año. En el santuario de Siló oró llorando, tan intensamente que el sacerdote creyó que estaba borracha. Prometió que, si Dios le daba un hijo, se lo devolvería. Nació Samuel, y ella cumplió su promesa y cantó de alegría.',
  momentos=['1-samuel 1 | Una oración en silencio | Derrama su alma', '1-samuel 2 | El canto de Ana | Dios levanta al humilde'],
  familia=['samuel | Hijo', 'Elcana | Esposo'],
  aprendo='Puedes llevarle a Dios tu dolor tal como es. Él escucha la oración que nadie más entiende.')
f('samuel', etapa=4, orden=11, nombre='Samuel', importante='si', grupos='profetas', original='שְׁמוּאֵל', significado='Pedido a Dios', nota_nombre='Ana lo llamó así porque se lo había pedido a Jehová (1 Samuel 1:20).', fecha='c. 1050 a. C.', frase='Escuchó a Dios desde niño', historia='1-samuel 1-16', strong='H8050G, G4545', clave='1-samuel 3:10',
  quien='Creció en el santuario, al servicio del sacerdote Elí. Una noche, siendo niño, Dios lo llamó por su nombre y él respondió: «Habla, que tu siervo escucha». Fue profeta, sacerdote y el último de los jueces. Ungió a los dos primeros reyes de Israel: Saúl y, después, David.',
  momentos=['1-samuel 1 | Un niño pedido a Dios | La oración de Ana', '1-samuel 3 | «Habla, que tu siervo escucha» | Dios lo llama de noche', '1-samuel 8 | El pueblo pide un rey | Dios le dice que los escuche', '1-samuel 10 | Unge a Saúl | El primer rey', '1-samuel 16 | Unge a David | Dios mira el corazón'],
  familia=['ana | Madre', 'Elí | Su maestro', 'saul | Ungido por él', 'david | Ungido por él'],
  aprendo='Escuchar a Dios empieza por estar disponible: «Habla, que tu siervo escucha».')
f('saul', etapa=4, orden=20, nombre='Saúl', grupos='reyes', original='שָׁאוּל', significado='Pedido', frase='Empezó humilde y terminó lejos de Dios', historia='1-samuel 9-31', strong='H7586G, G4549H', clave='1-samuel 15:22',
  quien='El primer rey de Israel: alto, guapo y al principio humilde, tanto que se escondió entre el equipaje el día que lo eligieron. Con el tiempo empezó a hacer las cosas a su manera y a desobedecer a Dios. Tuvo celos de David y lo persiguió durante años. Murió en batalla contra los filisteos.',
  momentos=['1-samuel 10 | Elegido rey | Escondido entre el equipaje', '1-samuel 13 | Se impacienta | No esperó a Samuel', '1-samuel 15 | Obedecer es mejor | Dios lo rechaza como rey', '1-samuel 18 | Los celos | «David mató a sus diez miles»', '1-samuel 31 | Su muerte | En el monte Gilboa'],
  familia=['jonatan | Hijo', 'Mical | Hija', 'david | Yerno'],
  aprendo='Obedecer a Dios vale más que cualquier sacrificio. Los celos pueden consumir lo que Dios te dio.')
f('david', etapa=4, orden=21, nombre='David', importante='si', grupos='reyes', original='דָּוִד', significado='Amado', fecha='c. 1000 a. C.', frase='Un rey conforme al corazón de Dios', historia='1-samuel 16-31, 2-samuel 1-24, 1-reyes 1-2', strong='H1732, G1138', clave='1-samuel 16:7',
  quien='El menor de los hijos de Isaí, un pastor que nadie tomaba en cuenta. Dios lo escogió porque mira el corazón. Venció a Goliat confiando en Jehová, huyó de Saúl durante años y llegó a ser el gran rey de Israel. Cayó gravemente con Betsabé, pero se arrepintió de verdad. Escribió muchos salmos, y Dios le prometió que de su familia vendría un rey eterno: Jesús.',
  momentos=['1-samuel 16 | Ungido siendo pastor | Dios mira el corazón', '1-samuel 17 | David y Goliat | En el nombre de Jehová', '1-samuel 24 | Perdona la vida a Saúl | No toca al ungido de Dios', '2-samuel 5 | Rey de todo Israel | Jerusalén, su ciudad', '2-samuel 7 | La promesa de un reino eterno | Una casa para siempre', '2-samuel 11 | Su gran caída | Betsabé', '2-samuel 12 | El arrepentimiento | «Tú eres ese hombre»'],
  familia=['Isaí | Padre', 'jonatan | Su mejor amigo', 'betsabe | Esposa', 'salomon | Hijo', 'saul | Suegro', 'rut | Bisabuela'],
  aprendo='Dios no busca a quien se ve bien por fuera, sino un corazón que lo busca. Y cuando caes, el camino de vuelta es el arrepentimiento sincero.')
f('jonatan', etapa=4, orden=22, nombre='Jonatán', junto_a='david', original='יְהוֹנָתָן', significado='Jehová ha dado', frase='El amigo que no tuvo celos', historia='1-samuel 13-14, 1-samuel 18-20, 1-samuel 23', strong='H3083H, H3129N', clave='1-samuel 14:6',
  quien='Hijo del rey Saúl y heredero al trono. Era valiente: con solo su escudero atacó a los filisteos confiando en Dios. Cuando conoció a David, lo quiso como a sí mismo. Aunque David iba a ser rey en su lugar, lo protegió de su propio padre y lo animó a confiar en Dios.',
  momentos=['1-samuel 14 | Valiente con su escudero | Dios salva con muchos o con pocos', '1-samuel 18 | Un pacto de amistad | Le da su manto y su espada', '1-samuel 20 | Salva a David | La señal de las flechas', '1-samuel 23 | Fortalece su fe | «No temas»'],
  familia=['saul | Padre', 'david | Su mejor amigo', 'Mefiboset | Hijo'],
  aprendo='Un verdadero amigo se alegra de lo que Dios hace en tu vida, aunque eso no lo ponga a él primero.')
f('betsabe', etapa=4, orden=23, nombre='Betsabé', junto_a='david', grupos='mujeres', original='בַּת־שֶׁבַע', significado='Hija del juramento', frase='Madre del rey Salomón', historia='2-samuel 11-12, 1-reyes 1-2', strong='H1339, H1339+', clave='2-samuel 12:24',
  quien='Esposa de Urías, un soldado de David. El rey la tomó y mandó matar a su esposo para ocultar su pecado. Su primer hijo murió. Después, Dios le dio otro hijo, Salomón, y lo amó. Al final de la vida de David, ella intervino para que Salomón fuera rey, como se le había prometido. Aparece en la genealogía de Jesús.',
  momentos=['2-samuel 11 | Víctima del poder | El pecado de David', '2-samuel 12 | Nace Salomón | Jehová lo amó', '1-reyes 1 | Defiende la promesa | Salomón será rey'],
  familia=['david | Esposo', 'salomon | Hijo', 'Urías | Primer esposo'],
  aprendo='Dios puede traer consuelo y propósito aun después de una historia de dolor.')
f('natan', etapa=4, orden=24, nombre='Natán', junto_a='david', grupos='profetas', original='נָתָן', significado='Él dio', frase='El profeta que se atrevió a confrontar al rey', historia='2-samuel 7, 2-samuel 12, 1-reyes 1', strong='H5416H', clave='2-samuel 12:7',
  quien='Profeta en tiempos de David. Le anunció la promesa de Dios de un reino eterno. Cuando David pecó con Betsabé, fue a verlo y le contó la historia de un rico que le quita su única oveja a un pobre. Cuando David se indignó, Natán le dijo: «Tú eres ese hombre».',
  momentos=['2-samuel 7 | La promesa a David | Un reino para siempre', '2-samuel 12 | «Tú eres ese hombre» | La historia de la oveja', '1-reyes 1 | Ayuda a coronar a Salomón | Cumple la promesa'],
  familia=['david | El rey al que sirvió'],
  aprendo='Decir la verdad con amor, aunque cueste, es un regalo. Y dejarse confrontar es de sabios.')
f('salomon', etapa=4, orden=30, nombre='Salomón', importante='si', grupos='reyes', original='שְׁלֹמֹה', significado='Pacífico', nota_nombre='Su nombre viene de shalom, paz.', fecha='c. 950 a. C.', frase='Pidió sabiduría en vez de riquezas', historia='1-reyes 1-11', strong='H8010, G4672G, G4672H', clave='1-reyes 3:9',
  quien='Hijo de David y Betsabé. Cuando Dios le ofreció lo que quisiera, pidió un corazón sabio para gobernar. Dios se lo dio, junto con riquezas y fama. Construyó el templo de Jerusalén. Pero se casó con muchas mujeres extranjeras que lo llevaron a adorar a otros dioses, y al final de su vida su corazón se apartó.',
  momentos=['1-reyes 3 | Pide sabiduría | Un corazón que sabe escuchar', '1-reyes 6 | Construye el templo | Una casa para Jehová', '1-reyes 8 | La oración de dedicación | La gloria llena el templo', '1-reyes 10 | La reina de Sabá | Su fama llega lejos', '1-reyes 11 | Su corazón se desvía | Un final triste'],
  familia=['david | Padre', 'betsabe | Madre', 'roboam | Hijo'],
  aprendo='Empezar bien no basta: hay que terminar bien. La sabiduría también es cuidar a quién le entregas tu corazón.')

# ---------------- Etapa 5 · Reino dividido ----------------
f('jeroboam', etapa=5, orden=10, nombre='Jeroboam', grupos='reyes', original='יָרָבְעָם', significado='Incierto', nota_nombre='No se sabe con seguridad qué significa su nombre.', frase='El rey del norte que llevó al pueblo a la idolatría', historia='1-reyes 11-14', strong='H3379G', clave='1-reyes 11:38',
  quien='Un funcionario de Salomón a quien el profeta Ahías le anunció que reinaría sobre diez tribus. Cuando el reino se dividió, fue el primer rey del norte, Israel. Dios le prometió bendición si obedecía, pero por miedo a perder al pueblo hizo dos becerros de oro para que no fueran a adorar a Jerusalén.',
  momentos=['1-reyes 11 | El manto en doce pedazos | La promesa de Ahías', '1-reyes 12 | Los becerros de oro | El miedo que lleva al pecado', '1-reyes 14 | La palabra contra su casa | Las consecuencias'],
  familia=['salomon | Su antiguo rey', 'roboam | Rey rival'],
  aprendo='El miedo a perder el control puede llevarte a decisiones que te alejan de Dios.')
f('roboam', etapa=5, orden=11, nombre='Roboam', junto_a='jeroboam', grupos='reyes', original='רְחַבְעָם', significado='Incierto', nota_nombre='No se sabe con seguridad qué significa su nombre.', frase='Escuchó el consejo equivocado', historia='1-reyes 12, 1-reyes 14', strong='H7346, G4497', clave='1-reyes 12:8',
  quien='Hijo de Salomón. Cuando el pueblo le pidió que aliviara la carga, despreció el consejo de los ancianos y siguió el de sus amigos jóvenes: endurecer aún más el yugo. Diez tribus se separaron, y el reino quedó dividido.',
  momentos=['1-reyes 12 | Dos consejos | Escoge el más duro', '1-reyes 14 | Un reino debilitado | Judá se aparta de Dios'],
  familia=['salomon | Padre', 'jeroboam | Rey rival'],
  aprendo='Rodéate de consejeros sabios, no solo de quienes te dicen lo que quieres oír.')
f('elias', etapa=5, orden=20, nombre='Elías', importante='si', grupos='profetas', original='אֵלִיָּהוּ', significado='Mi Dios es Jehová', fecha='c. 860 a. C.', frase='Desafió a los profetas de Baal', historia='1-reyes 17-21, 2-reyes 1-2', strong='H0452G, G2243', clave='1-reyes 18:21',
  quien='Profeta en tiempos del rey Acab, cuando Israel adoraba a Baal. Anunció una sequía y fue alimentado por cuervos y por una viuda pobre. En el monte Carmelo desafió a los profetas de Baal, y Dios respondió con fuego. Después, agotado y con miedo, huyó y quiso morir, pero Dios lo cuidó y le habló en un susurro suave. Fue llevado al cielo en un torbellino.',
  momentos=['1-reyes 17 | Cuervos y una viuda | Dios provee en la sequía', '1-reyes 18 | Fuego en el Carmelo | ¿Hasta cuándo dudarán?', '1-reyes 19 | Un susurro suave | Dios cuida al cansado', '2-reyes 2 | Un carro de fuego | Llevado al cielo'],
  familia=['eliseo | Su discípulo', 'acab | Rey al que confrontó'],
  aprendo='Hasta los más valientes se cansan y tienen miedo. Dios no te regaña: te da descanso, comida y su voz.')
f('acab', etapa=5, orden=21, nombre='Acab', junto_a='elias', grupos='reyes', original='אַחְאָב', significado='Hermano del padre', frase='El rey que se vendió para hacer lo malo', historia='1-reyes 16-22', strong='H0256G', clave='1-reyes 21:29',
  quien='Rey de Israel, casado con Jezabel. Juntos promovieron la adoración de Baal. Elías lo confrontó varias veces. Cuando se quedó con la viña de Nabot, Dios lo juzgó, y por un momento Acab se humilló, y Dios tuvo misericordia. Murió en batalla, como había dicho el profeta.',
  momentos=['1-reyes 16 | Rey de Israel | Más malvado que los anteriores', '1-reyes 18 | Frente a Elías | ¿Quién turba a Israel?', '1-reyes 21 | La viña de Nabot | Se humilla', '1-reyes 22 | Su muerte | Como dijo el profeta'],
  familia=['jezabel | Esposa', 'elias | Profeta que lo confrontó'],
  aprendo='Dios se fija aun en un momento de humildad sincera. Su misericordia es más grande de lo que imaginamos.')
f('jezabel', etapa=5, orden=22, nombre='Jezabel', junto_a='elias', grupos='mujeres', original='אִיזֶבֶל', significado='Incierto', nota_nombre='No se sabe con seguridad qué significa su nombre.', frase='La reina que persiguió a los profetas', historia='1-reyes 16, 1-reyes 18-19, 1-reyes 21, 2-reyes 9', strong='H0348', clave='1-reyes 21:25',
  quien='Princesa de Sidón y esposa del rey Acab. Trajo la adoración de Baal a Israel y mandó matar a los profetas de Jehová. Amenazó de muerte a Elías y tramó el asesinato de Nabot para quedarse con su viña. Murió como había anunciado el profeta.',
  momentos=['1-reyes 18 | Persigue a los profetas | Abdías esconde a cien', '1-reyes 19 | Amenaza a Elías | El profeta huye', '1-reyes 21 | La viña de Nabot | Un plan perverso', '2-reyes 9 | Su final | Como dijo el profeta'],
  familia=['acab | Esposo'],
  aprendo='El poder usado para manipular y destruir termina mal. Dios ve la injusticia, aunque parezca que nadie la frena.')
f('eliseo', etapa=5, orden=23, nombre='Eliseo', grupos='profetas', original='אֱלִישָׁע', significado='Dios es salvación', frase='Recibió una doble porción del espíritu de Elías', historia='1-reyes 19, 2-reyes 2-9, 2-reyes 13', strong='H0477, G1666', clave='2-reyes 6:16',
  quien='Un joven agricultor que estaba arando cuando Elías le echó su manto encima. Lo dejó todo y lo siguió. Cuando Elías fue llevado al cielo, recibió su manto y una doble porción de su espíritu. Hizo muchos milagros: multiplicó el aceite de una viuda, devolvió la vida a un niño y sanó a Naamán de su lepra.',
  momentos=['1-reyes 19 | El manto de Elías | Deja el arado', '2-reyes 2 | Doble porción | El Jordán se abre', '2-reyes 4 | El aceite y el niño | Dios cuida a dos familias', '2-reyes 5 | Naamán se sana | Siete veces en el Jordán', '2-reyes 6 | Ejércitos de fuego | Son más los que están con nosotros'],
  familia=['elias | Su maestro'],
  aprendo='Lo que no ves también es real. Dios te rodea con más protección de la que imaginas.')
f('jonas', etapa=5, orden=30, nombre='Jonás', grupos='profetas', original='יוֹנָה', significado='Paloma', frase='Huyó de Dios y Dios lo alcanzó', historia='jonas 1-4', strong='H3124, G2495H', clave='jonas 4:2',
  quien='Dios lo envió a Nínive, la capital de un pueblo enemigo, a anunciar su juicio. Jonás huyó en un barco en dirección contraria. Una tormenta, un gran pez y tres días después, obedeció. Nínive se arrepintió y Dios la perdonó, y Jonás se enojó porque sabía que Dios es compasivo. Jesús usó su historia como señal de su resurrección.',
  momentos=['jonas 1 | Huye a Tarsis | La tormenta', 'jonas 2 | Dentro del pez | Ora desde lo profundo', 'jonas 3 | Nínive se arrepiente | Dios perdona', 'jonas 4 | El enojo de Jonás | La compasión de Dios'],
  familia=['Amitai | Padre'],
  aprendo='La compasión de Dios es más grande que nuestros prejuicios. Él ama incluso a quienes nosotros no queremos ver perdonados.')
f('isaias', etapa=5, orden=40, nombre='Isaías', importante='si', grupos='profetas', original='יְשַׁעְיָהוּ', significado='Jehová es salvación', fecha='c. 700 a. C.', frase='«Aquí estoy yo, envíame a mí»', historia='isaias 6, 2-reyes 19-20, isaias 36-39', strong='H3470A, G2268', clave='isaias 6:8',
  quien='Profeta en Jerusalén durante el reinado de varios reyes. En una visión vio la santidad de Dios y se sintió indigno, pero Dios lo purificó y él respondió: «Envíame a mí». Aconsejó al rey Ezequías cuando Asiria amenazó la ciudad. Anunció siglos antes al Mesías: un niño que nacería y un siervo que sufriría por nuestros pecados.',
  momentos=['isaias 6 | La visión del trono | «Envíame a mí»', 'isaias 9 | Un niño nos es nacido | La promesa del Mesías', '2-reyes 19 | Asiria amenaza | Dios defiende Jerusalén', 'isaias 38 | Ezequías enfermo | Quince años más', 'isaias 53 | El siervo sufriente | Herido por nuestros pecados'],
  familia=['ezequias | Rey al que aconsejó'],
  aprendo='Ver a Dios como es nos hace humildes y valientes a la vez. Su respuesta empieza con «aquí estoy».')
f('ezequias', etapa=5, orden=41, nombre='Ezequías', junto_a='isaias', grupos='reyes', original='חִזְקִיָּהוּ', significado='Jehová es mi fuerza', frase='Confió en Dios frente a un imperio', historia='2-reyes 18-20', strong='H2396G, G1478', clave='2-reyes 18:5',
  quien='Rey de Judá que destruyó los ídolos y volvió el pueblo a Dios. Cuando el ejército de Asiria rodeó Jerusalén y se burló de Dios, llevó la carta amenazante al templo y la extendió delante de Jehová. Dios defendió la ciudad. Cuando se enfermó de muerte, oró llorando, y Dios le dio quince años más.',
  momentos=['2-reyes 18 | Confía en Jehová | Destruye los ídolos', '2-reyes 19 | La carta ante Dios | Jerusalén es librada', '2-reyes 20 | Quince años más | La sombra que retrocede'],
  familia=['isaias | Profeta que lo aconsejó', 'Manasés | Hijo'],
  aprendo='Cuando algo te sobrepasa, llévalo delante de Dios, como Ezequías con su carta.')
f('josias', etapa=5, orden=50, nombre='Josías', grupos='reyes', original='יֹאשִׁיָּהוּ', significado='Incierto', nota_nombre='No se sabe con seguridad qué significa su nombre.', frase='Rey a los ocho años, buscó a Dios desde joven', historia='2-reyes 22-23', strong='H2977G, G2502', clave='2-reyes 23:25',
  quien='Llegó a ser rey de Judá con solo ocho años, y de joven buscó a Dios. Mientras reparaban el templo encontraron el libro de la ley, que estaba olvidado. Al escucharlo, rasgó sus ropas, se humilló y guió a todo el pueblo a renovar el pacto con Dios y a celebrar la Pascua como hacía siglos no se celebraba.',
  momentos=['2-reyes 22 | El libro encontrado | Un corazón sensible', '2-reyes 23 | Renueva el pacto | Una Pascua como ninguna'],
  familia=['Amón | Padre'],
  aprendo='No necesitas ser grande para empezar a buscar a Dios. Y su Palabra, cuando la escuchas de verdad, lo cambia todo.')
f('jeremias', etapa=5, orden=51, nombre='Jeremías', importante='si', grupos='profetas', original='יִרְמְיָהוּ', significado='Incierto', nota_nombre='No se sabe con seguridad qué significa su nombre.', fecha='c. 600 a. C.', frase='El profeta que lloró por su pueblo', historia='jeremias 1, jeremias 18-20, jeremias 36-39', strong='H3414L, G2408', clave='jeremias 1:5',
  quien='Dios lo llamó siendo muy joven, y él respondió: «No sé hablar, soy un muchacho». Durante décadas advirtió a Judá que volviera a Dios, y casi nadie lo escuchó. Lo golpearon, lo encarcelaron y lo tiraron en un pozo de barro. Vio caer Jerusalén. Aun así, anunció un nuevo pacto, escrito en el corazón.',
  momentos=['jeremias 1 | «Soy un muchacho» | Dios lo conocía antes de nacer', 'jeremias 18 | En casa del alfarero | Dios puede rehacer', 'jeremias 20 | Fuego en los huesos | No pudo callar', 'jeremias 31 | El nuevo pacto | Escrito en el corazón', 'jeremias 38 | En el pozo de barro | Rescatado por un extranjero', 'jeremias 39 | Cae Jerusalén | Lo que había anunciado'],
  familia=['Baruc | Su escriba', 'josias | Rey de su juventud'],
  aprendo='Tu edad no limita lo que Dios puede hacer contigo. Ser fiel no siempre es popular, pero vale la pena.')

# ---------------- Etapa 6 · Exilio y regreso ----------------
f('daniel', etapa=6, orden=10, nombre='Daniel', importante='si', grupos='profetas', original='דָּנִיֵּאל', significado='Dios es mi juez', fecha='c. 600 a. C.', frase='Fiel a Dios en una tierra extranjera', historia='daniel 1-12', strong='H1840G, H1841H, G1158', clave='daniel 1:8',
  quien='Fue llevado a Babilonia siendo joven. Allí decidió no contaminarse con la comida del rey, y Dios le dio sabiduría. Interpretó los sueños de Nabucodonosor y sirvió a varios reyes. Cuando prohibieron orar, siguió orando tres veces al día con la ventana abierta, y Dios cerró la boca de los leones.',
  momentos=['daniel 1 | Una firme decisión | La comida del rey', 'daniel 2 | El sueño de la estatua | Dios revela los secretos', 'daniel 5 | La escritura en la pared | El fin de Babilonia', 'daniel 6 | En el foso de los leones | Siguió orando', 'daniel 9 | Su oración por el pueblo | Confiesa y pide perdón'],
  familia=['Sadrac, Mesac y Abednego | Sus amigos'],
  aprendo='Las decisiones firmes se toman antes de la presión. Daniel decidió en su corazón, y eso lo sostuvo toda la vida.')
f('nabucodonosor', etapa=6, orden=11, nombre='Nabucodonosor', junto_a='daniel', grupos='reyes', original='נְבוּכַדְנֶאצַּר', significado='Incierto', nota_nombre='Es un nombre babilonio que invoca al dios Nabú.', frase='El rey más poderoso, humillado y alabando a Dios', historia='2-reyes 24-25, daniel 1-4', strong='H5019, H5020', clave='daniel 4:37',
  quien='Rey de Babilonia, el imperio más poderoso de su tiempo. Conquistó Jerusalén y se llevó cautivo al pueblo. Daniel le interpretó sus sueños. Hizo una estatua de oro y echó al horno a los amigos de Daniel, pero Dios los salvó. Su orgullo lo llevó a vivir como un animal, hasta que reconoció que Dios es quien reina.',
  momentos=['2-reyes 25 | Destruye Jerusalén | El exilio', 'daniel 2 | El sueño de la estatua | Reinos que pasan', 'daniel 3 | El horno de fuego | Un cuarto hombre en el fuego', 'daniel 4 | Humillado y restaurado | Alaba al Rey del cielo'],
  familia=['daniel | Su consejero'],
  aprendo='Ningún poder humano está por encima de Dios. Hasta el rey más orgulloso puede terminar alabándolo.')
f('ezequiel', etapa=6, orden=12, nombre='Ezequiel', grupos='profetas', original='יְחֶזְקֵאל', significado='Dios fortalece', frase='Vio huesos secos volver a la vida', historia='ezequiel 1-3, ezequiel 37', strong='H3168H', clave='ezequiel 37:5',
  quien='Sacerdote llevado a Babilonia con los exiliados. Junto a un río vio una visión asombrosa de la gloria de Dios. Dios lo llamó a hablarle a un pueblo terco, quisiera escuchar o no. En otra visión vio un valle lleno de huesos secos que volvían a la vida: la promesa de que Dios levantaría a su pueblo.',
  momentos=['ezequiel 1 | La gloria de Dios | Junto al río Quebar', 'ezequiel 3 | Atalaya de su pueblo | Hablar, escuchen o no', 'ezequiel 36 | Un corazón nuevo | Un espíritu nuevo', 'ezequiel 37 | Los huesos secos | Dios da vida'],
  familia=['Buzi | Padre'],
  aprendo='No hay nada tan muerto que Dios no pueda volver a la vida, tampoco tu esperanza.')
f('ester', etapa=6, orden=20, nombre='Ester', importante='si', grupos='mujeres', original='אֶסְתֵּר', significado='Estrella', nota_nombre='Es un nombre persa. Su nombre hebreo era Hadasa, «mirto» (Ester 2:7).', fecha='c. 480 a. C.', frase='Arriesgó su vida para salvar a su pueblo', historia='ester 1-10', strong='H0635', clave='ester 4:14',
  quien='Una joven judía huérfana, criada por su primo Mardoqueo en Persia. Llegó a ser reina sin revelar su origen. Cuando Amán tramó exterminar a los judíos, Mardoqueo le dijo que quizá había llegado a ser reina para un momento como ese. Ayunó, se presentó ante el rey sin ser llamada y logró salvar a su pueblo. Dios no se nombra en el libro, pero está en cada detalle.',
  momentos=['ester 2 | Elegida reina | Una huérfana en el palacio', 'ester 4 | «Para un momento como este» | Si perezco, que perezca', 'ester 5 | Ante el rey | Un banquete con un plan', 'ester 7 | Desenmascara a Amán | La verdad sale a la luz', 'ester 9 | La liberación | Nace la fiesta de Purim'],
  familia=['mardoqueo | Primo que la crió', 'Asuero | Esposo, rey de Persia'],
  aprendo='Estás donde estás por una razón. A veces la valentía es hablar cuando callar sería más cómodo.')
f('mardoqueo', etapa=6, orden=21, nombre='Mardoqueo', junto_a='ester', original='מָרְדֳּכַי', significado='Incierto', nota_nombre='No se sabe con seguridad qué significa su nombre.', frase='No se inclinó ante el orgullo de Amán', historia='ester 2-10', strong='H4782H', clave='ester 10:3',
  quien='Un judío de Susa que crió a su prima Ester como a una hija. Descubrió un complot para matar al rey y lo denunció. Se negó a inclinarse ante Amán, y eso desató el plan contra los judíos. Animó a Ester a actuar y terminó siendo el segundo en el reino, buscando el bien de su pueblo.',
  momentos=['ester 2 | Cría a Ester | Y salva al rey', 'ester 3 | No se inclina | La ira de Amán', 'ester 4 | Anima a Ester | ¿Y si fue para esto?', 'ester 6 | Honrado por el rey | El orgullo de Amán cae'],
  familia=['ester | Prima a la que crió'],
  aprendo='Cuidar y animar a otros es parte del plan de Dios. Mardoqueo no fue rey, pero formó a una reina.')
f('esdras', etapa=6, orden=30, nombre='Esdras', original='עֶזְרָא', significado='Ayuda', frase='Estudió, vivió y enseñó la Palabra', historia='esdras 7-10, nehemias 8', strong='H5830G, H5831', clave='esdras 7:10',
  quien='Sacerdote y maestro de la ley, experto en las Escrituras. Volvió de Babilonia a Jerusalén con un grupo de exiliados. Se había propuesto estudiar la ley, ponerla en práctica y enseñarla. Lloró por los pecados del pueblo y lo guió a volver a Dios. En tiempos de Nehemías leyó la ley en público desde el amanecer hasta el mediodía.',
  momentos=['esdras 7 | Vuelve a Jerusalén | La mano de Dios sobre él', 'esdras 9 | Su oración | Confiesa por el pueblo', 'nehemias 8 | Lee la ley | El pueblo llora y se alegra'],
  familia=['nehemias | Compañero en Jerusalén'],
  aprendo='Primero estudiar, luego vivir y después enseñar. Ese orden le da peso a la Palabra en tu vida.')
f('nehemias', etapa=6, orden=31, nombre='Nehemías', original='נְחֶמְיָה', significado='Jehová consuela', fecha='c. 445 a. C.', frase='Reconstruyó los muros en 52 días', historia='nehemias 1-13', strong='H5166H', clave='nehemias 8:10',
  quien='Copero del rey de Persia. Cuando supo que los muros de Jerusalén estaban en ruinas, lloró, ayunó y oró. Pidió permiso al rey y volvió para reconstruirlos. Enfrentó burlas, amenazas y planes contra él, pero organizó al pueblo para trabajar y vigilar al mismo tiempo. Terminaron en cincuenta y dos días.',
  momentos=['nehemias 1 | Llora y ora | Por una ciudad en ruinas', 'nehemias 2 | Una oración rápida | Ante el rey', 'nehemias 4 | Burlas y amenazas | Trabajar y vigilar', 'nehemias 6 | El muro terminado | En 52 días', 'nehemias 8 | La alegría de Jehová | Es nuestra fuerza'],
  familia=['esdras | Compañero en Jerusalén', 'Hanani | Hermano'],
  aprendo='Antes de actuar, Nehemías oró. Y cuando llegó la oposición, siguió trabajando: lo que Dios empieza, él lo termina.')

# ---------------- Etapa 7 · Vida de Jesús ----------------
f('jesus', etapa=7, orden=10, nombre='Jesús', importante='si', original='Ἰησοῦς', significado='Jehová salva', nota_nombre='Es el mismo nombre que Josué. El ángel dijo que él salvaría a su pueblo de sus pecados (Mateo 1:21).', fecha='c. 30 d. C.', frase='Dios con nosotros, el centro de toda la historia', historia='lucas 1-24', strong='G2424G', clave='juan 14:6',
  quien='Toda la Biblia apunta a él. Nació en Belén, de una joven virgen, como habían anunciado los profetas. Creció en Nazaret, trabajó como carpintero y a los treinta años empezó a enseñar, sanar y llamar a la gente a seguirlo. Comió con pecadores, perdonó, resucitó muertos y mostró cómo es Dios. Fue crucificado por nuestros pecados y al tercer día resucitó. Volvió al Padre y prometió regresar.',
  momentos=['lucas 2 | Nace en Belén | Un salvador en un pesebre', 'lucas 3 | Su bautismo | «Tú eres mi Hijo amado»', 'lucas 4 | Tentado en el desierto | Vence con la Palabra', 'lucas 15 | Las parábolas de lo perdido | Dios busca y celebra', 'lucas 19 | Entra en Jerusalén | Vino a buscar lo perdido', 'lucas 23 | La cruz | «Padre, perdónalos»', 'lucas 24 | ¡Resucitó! | El sepulcro vacío'],
  familia=['maria | Madre', 'jose-de-nazaret | Padre adoptivo', 'juan-el-bautista | Pariente', 'david | Antepasado', 'abraham | Antepasado'],
  aprendo='Para conocer a Dios, mira a Jesús. Él no vino por los que se creen buenos, sino a buscar a los que estaban perdidos.')
f('maria', etapa=7, orden=11, nombre='María', junto_a='jesus', grupos='mujeres', original='Μαριάμ', significado='Incierto', nota_nombre='Es la forma griega de Miriam, el nombre de la hermana de Moisés.', frase='«Aquí estoy, soy la sierva del Señor»', historia='lucas 1-2, juan 2, juan 19, hechos 1', strong='G3137G', clave='lucas 1:38',
  quien='Una joven de Nazaret, comprometida con José. El ángel Gabriel le anunció que sería la madre del Hijo de Dios, y ella respondió con fe. Guardaba en su corazón todo lo que vivía. Acompañó a Jesús durante su vida y estuvo al pie de la cruz. Después de la resurrección, oraba con los discípulos esperando al Espíritu Santo.',
  momentos=['lucas 1 | El anuncio del ángel | «Aquí estoy»', 'lucas 2 | Nace Jesús | Guardaba todo en su corazón', 'juan 2 | Las bodas de Caná | «Hagan lo que él les diga»', 'juan 19 | Al pie de la cruz | «Ahí tienes a tu madre»', 'hechos 1 | Orando con los discípulos | Esperando al Espíritu'],
  familia=['jesus | Hijo', 'jose-de-nazaret | Esposo', 'Elisabet | Pariente'],
  aprendo='La fe de María no fue entenderlo todo, sino confiar: «Que se cumpla en mí lo que has dicho».')
f('jose-de-nazaret', etapa=7, orden=12, nombre='José de Nazaret', junto_a='jesus', original='Ἰωσήφ', significado='Que Dios añada', frase='Obedeció sin decir una palabra', historia='mateo 1-2, lucas 2', strong='G2501G', clave='mateo 1:24',
  quien='Un carpintero de Nazaret, descendiente del rey David, comprometido con María. Cuando supo que ella estaba embarazada, pensó dejarla en secreto para no exponerla a la vergüenza. Un ángel le explicó todo en sueños, y él obedeció de inmediato. Protegió a la familia huyendo a Egipto y crió a Jesús como su hijo. La Biblia no registra ni una palabra suya: solo lo que hizo.',
  momentos=['mateo 1 | Un sueño | Recibe a María', 'mateo 2 | Huye a Egipto | Protege al niño', 'lucas 2 | En el templo | Busca a Jesús con María'],
  familia=['maria | Esposa', 'jesus | Hijo adoptivo', 'david | Antepasado'],
  aprendo='Se puede predicar sin palabras. José mostró su fe con obediencia rápida y cuidado silencioso.')
f('juan-el-bautista', etapa=7, orden=20, nombre='Juan el Bautista', grupos='profetas', original='Ἰωάννης', significado='Dios ha tenido misericordia', frase='Preparó el camino para Jesús', historia='lucas 1, lucas 3, mateo 3, mateo 11, mateo 14, juan 1', strong='G2491G', clave='juan 3:30',
  quien='Hijo de Zacarías y Elisabet, que ya eran ancianos cuando nació. Vivía en el desierto, vestido con pelo de camello, y llamaba al pueblo a arrepentirse y bautizarse. Bautizó a Jesús y lo presentó como el Cordero de Dios. Nunca buscó ser el centro. Murió en la cárcel por decirle la verdad al rey Herodes.',
  momentos=['lucas 1 | Un nacimiento anunciado | Zacarías y Elisabet', 'lucas 3 | La voz en el desierto | Prepara el camino', 'juan 1 | «Ahí está el Cordero de Dios» | Señala a Jesús', 'mateo 11 | Dudas en la cárcel | Jesús le responde', 'mateo 14 | Su muerte | Fiel hasta el final'],
  familia=['Zacarías | Padre', 'Elisabet | Madre', 'jesus | Pariente'],
  aprendo='La grandeza no está en ser el centro, sino en señalar a Jesús: «Él tiene que crecer y yo disminuir».')
f('pedro', etapa=7, orden=30, nombre='Pedro', importante='si', grupos='apostoles', original='Πέτρος', significado='Piedra', nota_nombre='Se llamaba Simón. Jesús lo llamó Cefas, que en arameo también significa «piedra» (Juan 1:42).', fecha='c. 30 d. C.', frase='Negó a Jesús y fue restaurado', historia='mateo 4, mateo 14, mateo 16-17, lucas 22, juan 21, hechos 1-5, hechos 10-12', strong='G4074G, G4613O, G2786', clave='mateo 16:16',
  quien='Un pescador impulsivo de Galilea que lo dejó todo para seguir a Jesús. Caminó sobre el agua y se hundió cuando dudó. Fue el primero en decir que Jesús era el Cristo, pero la noche del arresto lo negó tres veces. Jesús resucitado lo restauró con tres preguntas. En Pentecostés predicó y miles creyeron, y llegó a ser uno de los líderes de la iglesia.',
  momentos=['mateo 4 | Pescador de personas | Deja las redes', 'mateo 14 | Camina sobre el agua | Se hunde cuando duda', 'mateo 16 | «Tú eres el Cristo» | Una confesión firme', 'lucas 22 | Las tres negaciones | Llora amargamente', 'juan 21 | «¿Me amas?» | Restaurado junto al mar', 'hechos 2 | Pentecostés | Su primer sermón', 'hechos 10 | En casa de Cornelio | El evangelio para todos'],
  familia=['andres | Hermano', 'juan | Compañero', 'santiago | Compañero'],
  aprendo='Tus fracasos no son el final si vuelves a Jesús. Él restaura y vuelve a confiar en ti.')
f('andres', etapa=7, orden=31, nombre='Andrés', junto_a='pedro', grupos='apostoles', original='Ἀνδρέας', significado='Valiente', frase='Llevó a su hermano a Jesús', historia='juan 1, juan 6, juan 12', strong='G0406', clave='juan 1:41',
  quien='Pescador, hermano de Pedro y antes discípulo de Juan el Bautista. Cuando Juan señaló a Jesús, fue de los primeros en seguirlo, y lo primero que hizo fue buscar a su hermano. En la multiplicación de los panes, fue quien encontró al muchacho que tenía cinco panes y dos peces.',
  momentos=['juan 1 | «Encontramos al Mesías» | Busca a su hermano', 'juan 6 | Cinco panes y dos peces | Lleva al muchacho', 'juan 12 | Lleva a unos griegos | Quieren ver a Jesús'],
  familia=['pedro | Hermano'],
  aprendo='No hace falta ser el más famoso. Andrés llevó a otros a Jesús, y eso cambió la historia.')
f('juan', etapa=7, orden=33, nombre='Juan', importante='si', grupos='apostoles', original='Ἰωάννης', significado='Dios ha tenido misericordia', nota_nombre='Escribió el Evangelio de Juan, tres cartas y el Apocalipsis.', frase='El discípulo amado', historia='mateo 4, marcos 10, juan 13, juan 19-21, hechos 3-4, apocalipsis 1', strong='G2491H', clave='juan 19:27',
  quien='Pescador, hijo de Zebedeo y hermano de Santiago. Jesús los llamó «hijos del trueno» por su carácter. Fue parte del grupo más cercano a Jesús: se recostó junto a él en la última cena y estuvo al pie de la cruz, donde Jesús le encargó cuidar a su madre. Corrió al sepulcro vacío. Ya anciano, desterrado en la isla de Patmos, recibió la visión del Apocalipsis.',
  momentos=['mateo 4 | Deja la barca | Junto a su hermano', 'marcos 10 | Pide el primer lugar | Jesús le enseña a servir', 'juan 13 | Junto a Jesús en la cena | El discípulo amado', 'juan 19 | Al pie de la cruz | Recibe a María', 'juan 20 | Corre al sepulcro | Vio y creyó', 'apocalipsis 1 | En Patmos | Ve a Jesús glorificado'],
  familia=['santiago | Hermano', 'Zebedeo | Padre', 'pedro | Compañero'],
  aprendo='El amor de Jesús transforma. El «hijo del trueno» terminó escribiendo que Dios es amor.')
f('santiago', etapa=7, orden=34, nombre='Santiago', junto_a='juan', grupos='apostoles', original='Ἰάκωβος', significado='El que agarra el talón', nota_nombre='Es la forma griega de Jacob. En español también se le llama Jacobo.', frase='El primer apóstol en dar su vida', historia='mateo 4, mateo 17, marcos 10, hechos 12', strong='G2385G', clave='mateo 4:22',
  quien='Hermano de Juan, hijo de Zebedeo. Junto con Pedro y Juan fue testigo de momentos únicos, como la transfiguración. Con su hermano pidió los primeros lugares en el reino, y Jesús les habló de beber su copa. Fue el primer apóstol en morir por su fe, ejecutado por el rey Herodes.',
  momentos=['mateo 4 | Lo deja todo | La barca y a su padre', 'mateo 17 | La transfiguración | En el monte con Jesús', 'marcos 10 | ¿Pueden beber mi copa? | Ser grande es servir', 'hechos 12 | Muere por su fe | El primer apóstol mártir'],
  familia=['juan | Hermano', 'Zebedeo | Padre'],
  aprendo='Seguir a Jesús puede costar mucho, pero él vale más que todo.')
f('mateo', etapa=7, orden=40, nombre='Mateo', grupos='apostoles', original='Ματθαῖος', significado='Regalo de Dios', nota_nombre='También se llamaba Leví (Marcos 2:14).', frase='Dejó los impuestos y siguió a Jesús', historia='mateo 9, marcos 2, lucas 5', strong='G3156, G3017I', clave='mateo 9:9',
  quien='Cobrador de impuestos, un oficio odiado porque trabajaban para Roma y solían cobrar de más. Jesús lo vio en su puesto y le dijo: «Sígueme», y él se levantó y lo siguió. Hizo una fiesta en su casa con otros cobradores y pecadores, y Jesús comió con ellos. Escribió el Evangelio que lleva su nombre.',
  momentos=['mateo 9 | «Sígueme» | Se levanta y lo sigue', 'lucas 5 | Una gran fiesta | Jesús vino por los enfermos'],
  familia=['Alfeo | Padre'],
  aprendo='Nadie está demasiado lejos para que Jesús lo llame. Él no espera a que cambies para invitarte.')
f('tomas', etapa=7, orden=41, nombre='Tomás', grupos='apostoles', original='Θωμᾶς', significado='Mellizo', nota_nombre='También lo llamaban Dídimo, que en griego también significa mellizo (Juan 11:16).', frase='De la duda a «Señor mío y Dios mío»', historia='juan 11, juan 14, juan 20', strong='G2381', clave='juan 20:28',
  quien='Uno de los doce. Fue valiente cuando dijo: «Vamos también nosotros, para morir con él». Fue honesto cuando preguntó: «¿Cómo vamos a saber el camino?». No estaba cuando Jesús resucitado se apareció, y dijo que no creería sin ver. Ocho días después, Jesús le mostró sus heridas, y Tomás hizo una de las confesiones más grandes de la Biblia.',
  momentos=['juan 11 | «Vamos a morir con él» | Valiente', 'juan 14 | «¿Cómo sabremos el camino?» | Jesús es el camino', 'juan 20 | «¡Señor mío y Dios mío!» | Ver y creer'],
  familia=['pedro | Compañero'],
  aprendo='Tus dudas no asustan a Jesús. Llévaselas con honestidad: él sabe cómo encontrarte.')
f('judas-iscariote', etapa=7, orden=42, nombre='Judas Iscariote', grupos='apostoles', original='Ἰούδας', significado='Alabanza', nota_nombre='Es la forma griega de Judá. «Iscariote» probablemente indica el lugar de donde venía.', frase='El amigo que traicionó a Jesús', historia='mateo 26-27, juan 13, juan 18', strong='G2455H', clave='mateo 26:50',
  quien='Uno de los doce, encargado de la bolsa del dinero, de la que robaba. Vendió a Jesús por treinta monedas de plata y lo entregó con un beso. Aun así, Jesús lo llamó «amigo». Cuando vio que Jesús fue condenado, sintió remordimiento y devolvió el dinero, pero no volvió a Jesús, y su vida terminó en desesperación.',
  momentos=['juan 12 | La bolsa del dinero | El perfume de María', 'mateo 26 | Treinta monedas | «Amigo, haz lo que viniste a hacer»', 'juan 13 | Sale de noche | La última cena', 'mateo 27 | El remordimiento | Devuelve el dinero'],
  familia=['pedro | Compañero'],
  aprendo='Estar cerca de Jesús no es lo mismo que seguirlo de corazón. Y el remordimiento no basta: el camino es volver a él.')
f('maria-magdalena', etapa=7, orden=50, nombre='María Magdalena', grupos='mujeres', original='Μαρία ἡ Μαγδαληνή', significado='María de Magdala', nota_nombre='Magdala era un pueblo junto al mar de Galilea.', frase='La primera en ver a Jesús resucitado', historia='lucas 8, juan 19-20', strong='G3137I', clave='juan 20:18',
  quien='Jesús la libró de siete demonios, y desde entonces lo siguió y lo ayudó con sus bienes. Estuvo al pie de la cruz cuando casi todos habían huido. Fue al sepulcro temprano el domingo y lloraba porque no encontraba el cuerpo. Jesús resucitado la llamó por su nombre, y fue la primera en anunciar a los discípulos: «¡He visto al Señor!».',
  momentos=['lucas 8 | Liberada y agradecida | Sigue a Jesús', 'juan 19 | Al pie de la cruz | No se fue', 'juan 20 | «¡María!» | Jesús la llama por su nombre'],
  familia=['jesus | Su Señor'],
  aprendo='Jesús te conoce por tu nombre. Y quien ha sido muy liberado, ama y sirve mucho.')
f('marta', etapa=7, orden=51, nombre='Marta', grupos='mujeres', original='Μάρθα', significado='Señora', nota_nombre='Es una palabra aramea.', frase='Servía mucho y aprendió a confiar', historia='lucas 10, juan 11-12', strong='G3136', clave='juan 11:27',
  quien='Hermana de María y Lázaro, de Betania. Recibía a Jesús en su casa y se afanaba sirviendo. Cuando se quejó de que su hermana no la ayudaba, Jesús le dijo con cariño que solo una cosa era necesaria. Cuando murió Lázaro, salió al encuentro de Jesús y le hizo una de las confesiones de fe más claras del Evangelio.',
  momentos=['lucas 10 | Afanada y preocupada | Una sola cosa es necesaria', 'juan 11 | «Yo soy la resurrección» | Su confesión de fe', 'juan 12 | Sirve otra vez | Una cena en Betania'],
  familia=['maria-de-betania | Hermana', 'lazaro | Hermano'],
  aprendo='Servir es bueno, pero estar con Jesús es lo primero. De ahí nace todo lo demás.')
f('maria-de-betania', etapa=7, orden=52, nombre='María de Betania', junto_a='marta', grupos='mujeres', original='Μαρία', significado='Incierto', nota_nombre='Es la forma griega de Miriam.', frase='Eligió sentarse a los pies de Jesús', historia='lucas 10, juan 11-12', strong='G3137J', clave='lucas 10:42',
  quien='Hermana de Marta y Lázaro. Se sentaba a los pies de Jesús para escucharlo, y él dijo que había escogido lo mejor. Lloró cuando murió su hermano, y Jesús lloró con ella. Antes de la cruz derramó un perfume muy caro sobre Jesús, y él defendió su gesto ante los que la criticaban.',
  momentos=['lucas 10 | A los pies de Jesús | La mejor parte', 'juan 11 | Jesús llora con ella | La muerte de Lázaro', 'juan 12 | El perfume | Un regalo sin medida'],
  familia=['marta | Hermana', 'lazaro | Hermano'],
  aprendo='Pasar tiempo con Jesús nunca es tiempo perdido. Y amarlo de verdad hace que des lo mejor sin calcular.')
f('lazaro', etapa=7, orden=53, nombre='Lázaro', junto_a='marta', original='Λάζαρος', significado='Dios ayuda', nota_nombre='Es la forma griega de Eleazar.', frase='Cuatro días muerto, y Jesús lo llamó por su nombre', historia='juan 11-12', strong='G2976H', clave='juan 11:43',
  quien='Amigo de Jesús, hermano de Marta y María. Cuando enfermó, Jesús tardó en llegar, y Lázaro murió. Cuatro días después, Jesús lloró ante su tumba y gritó: «¡Lázaro, sal fuera!», y salió vivo. Muchos creyeron en Jesús por eso, y los líderes quisieron matar también a Lázaro.',
  momentos=['juan 11 | «¡Lázaro, sal fuera!» | Jesús resucita a su amigo', 'juan 12 | A la mesa con Jesús | Una prueba viva'],
  familia=['marta | Hermana', 'maria-de-betania | Hermana'],
  aprendo='Cuando Dios parece llegar tarde, puede estar preparando algo más grande de lo que pediste.')
f('nicodemo', etapa=7, orden=60, nombre='Nicodemo', original='Νικόδημος', significado='Vencedor del pueblo', frase='Buscó a Jesús de noche y lo honró a la luz', historia='juan 3, juan 7, juan 19', strong='G3530', clave='juan 3:16',
  quien='Un fariseo y maestro de Israel, miembro del Consejo judío. Fue a ver a Jesús de noche, con preguntas, y Jesús le habló de nacer de nuevo y del amor de Dios por el mundo. Más tarde lo defendió ante los otros líderes. Después de la crucifixión ayudó a sepultarlo, ya sin esconderse.',
  momentos=['juan 3 | Una visita de noche | Nacer de nuevo', 'juan 7 | Lo defiende | ¿No hay que escuchar primero?', 'juan 19 | Sepulta a Jesús | Ya no a escondidas'],
  familia=['José de Arimatea | Compañero en la sepultura'],
  aprendo='La fe puede empezar con preguntas, de noche y con miedo. Lo importante es seguir acercándote a Jesús.')
f('zaqueo', etapa=7, orden=61, nombre='Zaqueo', original='Ζακχαῖος', significado='Puro', frase='Subió a un árbol para ver a Jesús', historia='lucas 19', strong='G2195', clave='lucas 19:8',
  quien='Jefe de los cobradores de impuestos en Jericó, rico y despreciado. Era bajo de estatura, así que se subió a un árbol para ver pasar a Jesús. Jesús se detuvo, lo llamó por su nombre y le dijo que quería quedarse en su casa. Ese encuentro lo cambió: dio la mitad de sus bienes a los pobres y devolvió cuatro veces lo que había cobrado de más.',
  momentos=['lucas 19 | «Hoy me quedo en tu casa» | Un encuentro que lo cambia'],
  familia=[],
  aprendo='Cuando Jesús entra en tu casa, tu vida cambia de verdad, también tu forma de usar lo que tienes.')
f('pilato', etapa=7, orden=70, nombre='Poncio Pilato', original='Πιλᾶτος', significado='Incierto', nota_nombre='No se sabe con seguridad qué significa su nombre.', frase='Sabía que Jesús era inocente y lo entregó', historia='mateo 27, juan 18-19', strong='G4091', clave='juan 18:38',
  quien='Gobernador romano de Judea. Interrogó a Jesús y no encontró en él ningún delito. Su esposa le advirtió que no se metiera con ese hombre justo. Aun así, por miedo a la multitud y a perder su puesto, se lavó las manos y lo entregó para ser crucificado.',
  momentos=['juan 18 | «¿Qué es la verdad?» | Frente a frente con Jesús', 'mateo 27 | Se lava las manos | Cede ante la multitud', 'juan 19 | «Aquí tienen al hombre» | Lo entrega'],
  familia=[],
  aprendo='No decidir también es decidir. Lavarse las manos no quita la responsabilidad.')

# ---------------- Etapa 8 · Iglesia primitiva ----------------
f('esteban', etapa=8, orden=10, nombre='Esteban', original='Στέφανος', significado='Corona', frase='El primer mártir, perdonando como Jesús', historia='hechos 6-7', strong='G4736', clave='hechos 7:60',
  quien='Uno de los siete hombres elegidos para atender a las viudas en la iglesia de Jerusalén, lleno de fe y del Espíritu Santo. Hacía grandes señales, y nadie podía contradecir su sabiduría. Lo acusaron falsamente, y ante el Consejo contó la historia de Israel hasta Jesús. Mientras lo apedreaban, vio a Jesús en el cielo y oró por los que lo mataban.',
  momentos=['hechos 6 | Elegido para servir | Lleno del Espíritu', 'hechos 7 | Su defensa y su muerte | «No les tomes en cuenta este pecado»'],
  familia=['felipe | Compañero en el servicio', 'pablo | Presenció su muerte'],
  aprendo='Servir mesas también es un ministerio. Y perdonar a quien te hace daño es la señal más clara de Jesús en ti.')
f('felipe', etapa=8, orden=11, nombre='Felipe', junto_a='esteban', original='Φίλιππος', significado='Amigo de los caballos', nota_nombre='No es el apóstol Felipe, sino uno de los siete servidores de la iglesia.', frase='Llevó el evangelio a Samaria y al desierto', historia='hechos 6, hechos 8, hechos 21', strong='G5376J', clave='hechos 8:35',
  quien='Uno de los siete servidores de Jerusalén. Cuando la persecución dispersó a la iglesia, llevó las buenas noticias a Samaria. Después, Dios lo envió a un camino del desierto, donde encontró a un funcionario etíope que leía a Isaías. Le explicó que el texto hablaba de Jesús y lo bautizó ese mismo día. Años después recibió a Pablo en su casa.',
  momentos=['hechos 6 | Elegido para servir | Uno de los siete', 'hechos 8 | El etíope en el desierto | ¿Entiendes lo que lees?', 'hechos 21 | Recibe a Pablo | Un hogar abierto'],
  familia=['esteban | Compañero', 'Sus cuatro hijas | Profetisas'],
  aprendo='Estar atento a Dios te lleva a la persona correcta en el momento correcto.')
f('pablo', etapa=8, orden=20, nombre='Pablo', importante='si', grupos='apostoles', original='Παῦλος', significado='Pequeño', nota_nombre='Su nombre hebreo era Saulo, como el del rey Saúl.', fecha='c. 50 d. C.', frase='De perseguidor a apóstol de las naciones', historia='hechos 7-9, hechos 13-28', strong='G3972G, G4569G, G4549G', clave='hechos 20:24',
  quien='Un fariseo brillante que perseguía a los cristianos. En el camino a Damasco, Jesús resucitado se le apareció, y quedó ciego tres días. Desde entonces dedicó su vida a anunciar a Jesús a los que no eran judíos. Hizo tres grandes viajes, fundó iglesias, sufrió naufragios, cárceles y golpes, y escribió cartas que forman buena parte del Nuevo Testamento. Llegó preso a Roma, donde siguió predicando.',
  momentos=['hechos 7 | Testigo de Esteban | Aprueba su muerte', 'hechos 9 | El camino a Damasco | Jesús lo encuentra', 'hechos 13 | Su primer viaje | Enviado con Bernabé', 'hechos 16 | Cantando en la cárcel | Un terremoto en Filipos', 'hechos 17 | En Atenas | El Dios no conocido', 'hechos 27 | El naufragio | Dios cuida a todos', 'hechos 28 | Preso en Roma | Predica sin estorbo'],
  familia=['bernabe | Compañero', 'silas | Compañero', 'timoteo | Su hijo en la fe', 'priscila | Amiga y colaboradora', 'lidia | Lo hospedó en Filipos'],
  aprendo='Nadie está demasiado lejos para Jesús. Tu historia, aun la peor parte, puede convertirse en testimonio de su gracia.')
f('bernabe', etapa=8, orden=21, nombre='Bernabé', junto_a='pablo', original='Βαρναβᾶς', significado='Hijo de consolación', nota_nombre='Se llamaba José; los apóstoles le pusieron este nombre (Hechos 4:36).', frase='El que creyó en Pablo cuando nadie lo hacía', historia='hechos 4, hechos 9, hechos 11-15', strong='G0921G', clave='hechos 11:24',
  quien='Un levita de Chipre que vendió un terreno y entregó el dinero a los apóstoles. Cuando todos temían a Pablo, recién convertido, él lo llevó ante los apóstoles. Animó a la nueva iglesia de Antioquía y viajó con Pablo en su primer viaje. Más tarde le dio una segunda oportunidad a Juan Marcos.',
  momentos=['hechos 4 | Da su campo | Hijo de consolación', 'hechos 9 | Defiende a Pablo | Cuando nadie confiaba', 'hechos 11 | Anima en Antioquía | Un hombre bueno', 'hechos 13 | Enviado con Pablo | El primer viaje', 'hechos 15 | Una segunda oportunidad | Juan Marcos'],
  familia=['pablo | Compañero', 'Juan Marcos | Primo'],
  aprendo='Animar a otros es un don. Bernabé vio lo que Dios podía hacer en alguien antes que los demás.')
f('silas', etapa=8, orden=22, nombre='Silas', junto_a='pablo', original='Σιλᾶς', significado='Incierto', nota_nombre='En las cartas se le llama Silvano.', frase='Cantó en la cárcel junto a Pablo', historia='hechos 15-18', strong='G4609, G4610', clave='hechos 16:25',
  quien='Un líder de la iglesia de Jerusalén y profeta. Llevó la carta del concilio de Jerusalén a Antioquía y luego acompañó a Pablo en su segundo viaje. En Filipos los azotaron y los metieron en la cárcel, y a medianoche estaban orando y cantando cuando un terremoto abrió las puertas. El carcelero y su familia creyeron.',
  momentos=['hechos 15 | Lleva la carta | Animando a los hermanos', 'hechos 16 | Canta en la cárcel | El carcelero cree', 'hechos 17 | En Tesalónica y Berea | Más gente cree'],
  familia=['pablo | Compañero', 'timoteo | Compañero'],
  aprendo='Alabar a Dios en medio del dolor no solo cambia tu corazón; también impacta a quienes te escuchan.')
f('timoteo', etapa=8, orden=23, nombre='Timoteo', junto_a='pablo', original='Τιμόθεος', significado='El que honra a Dios', frase='Joven, pero ejemplo para los creyentes', historia='hechos 16, 1-timoteo 1-6, 2-timoteo 1-4', strong='G5095', clave='1-timoteo 4:12',
  quien='Hijo de madre judía creyente y padre griego. Su madre Eunice y su abuela Loida le enseñaron las Escrituras desde niño. Pablo lo llevó en sus viajes y lo trató como a un hijo. Siendo joven, quedó a cargo de la iglesia de Éfeso, y Pablo le escribió dos cartas para animarlo a no tener miedo y a ser ejemplo.',
  momentos=['hechos 16 | Se une a Pablo | Un joven con buen testimonio', '1-timoteo 4 | Sé ejemplo | Que nadie te menosprecie', '2-timoteo 1 | No tengas miedo | La fe de tu abuela y tu madre'],
  familia=['pablo | Su padre en la fe', 'Eunice | Madre', 'Loida | Abuela'],
  aprendo='Ser joven no te descalifica. Puedes ser ejemplo hoy en cómo hablas, amas y vives.')
f('lidia', etapa=8, orden=30, nombre='Lidia', grupos='mujeres', original='Λυδία', significado='La de Lidia', nota_nombre='Lidia era una región de Asia Menor. Ella venía de Tiatira, una ciudad de esa zona.', frase='La primera creyente en Europa', historia='hechos 16', strong='G3070', clave='hechos 16:14',
  quien='Una comerciante de telas de púrpura, un producto caro. En Filipos se reunía con otras mujeres a orar junto al río. Cuando Pablo habló, Dios abrió su corazón y creyó. Se bautizó con su familia y abrió su casa a los misioneros, que llegó a ser un lugar de reunión de la iglesia.',
  momentos=['hechos 16 | Junto al río | El Señor abrió su corazón'],
  familia=['pablo | Lo hospedó'],
  aprendo='Cuando Dios abre tu corazón, también se abre tu casa. La hospitalidad es una forma de servir.')
f('priscila', etapa=8, orden=31, nombre='Priscila', grupos='mujeres', original='Πρίσκιλλα', significado='Incierto', nota_nombre='Pablo la llama Prisca en sus cartas.', frase='Junto a su esposo, enseñó el camino de Dios', historia='hechos 18, romanos 16', strong='G4251, G4252', clave='hechos 18:26',
  quien='Ella y su esposo Aquila hacían tiendas, como Pablo, y lo hospedaron en Corinto. Viajaron con él a Éfeso. Cuando escucharon a Apolos, un predicador elocuente que no conocía toda la verdad, lo invitaron aparte y le explicaron mejor el camino de Dios. Pablo dice que arriesgaron su vida por él.',
  momentos=['hechos 18 | Hospeda a Pablo y enseña a Apolos | Una casa abierta', 'romanos 16 | Colaboradores de Pablo | Arriesgaron su vida'],
  familia=['pablo | Amigo y colaborador', 'Aquila | Esposo'],
  aprendo='Corregir con amor y en privado ayuda a otros a crecer. Priscila y Aquila hicieron de su casa una escuela.')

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
print(f'{creadas} fichas creadas ({len(P)} en total en este archivo)')
