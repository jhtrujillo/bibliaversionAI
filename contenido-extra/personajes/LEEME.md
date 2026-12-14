# Fichas de personajes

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
- ## Su historia (opcional) → la vida contada como relato, en partes:
    ### Título de la parte | Génesis 12:1-9
    Párrafos narrativos, con escenas y diálogos. Toda cita entre «» debe copiarse
    exacta de la traducción y llevar su referencia entre paréntesis después.
    La última parte se llama «### Cómo apunta a Jesús» (obligatoria).
  Verificar citas:  python3 diseno/verificar_citas_relato.py contenido-extra/personajes/*.md

Después de agregar personajes o cambiar códigos strong, ejecuta:
  python3 herramientas/personajes/apariciones.py
