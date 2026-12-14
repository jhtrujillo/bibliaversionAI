# Reglas del Proyecto: Biblia para Jóvenes (Enfoque Cristocéntrico y Cronológico)

Cuando el usuario pida generar, traducir o editar cualquier libro o capítulo de la Biblia en este proyecto, **aplica automáticamente todas estas reglas** (el detalle completo está en `GUIA_DE_ESTILO.md` y `FUENTES_Y_LICENCIAS.md`):

## 1. Idioma, tono y público
* **Audiencia:** Jóvenes y lectores actuales.
* **Idioma:** Español latinoamericano natural, directo y fácil de entender.
* **Prohibido castellano peninsular:** Nunca usar *vosotros*, *os*, *vuestro*, *tenéis*, *decís*, *venid*, etc. Usar siempre **ustedes**, **les**, **su/de ustedes**, **tienen**, **dicen**, **vengan**.
* **Sin arcaísmos:** Evitar *he aquí*, *aconteció*, *de cierto*, *menester*, *mas*, *empero*.

## 2. Enfoque teológico y fuentes libres (aptas para venta)
* **Cristocéntrico:** Toda la obra —narrativa, aplicaciones y notas— apunta a **Jesús como el Hijo de Dios y el Salvador**.
* **Fuentes permitidas:** Solo traducir desde idiomas originales y apoyos libres/comerciales citados en `FUENTES_Y_LICENCIAS.md` (*WLC*, *OSHB*, *SBLGNT*, *Nestle 1904*, *Swete LXX*, *RV1909*, *WEB*, *BSB*). **Prohibido** copiar traducciones modernas con copyright.
* **Fidelidad:** No inventar hechos ni doctrinas ajenas al texto original.

## 3. Glosario obligatorio
* **YHWH (AT):** Traducir como **Jehová**. (En citas del AT dentro del NT mantener **Señor** fiel al griego y aclarar en nota que el original hebreo dice **Jehová**).
* **Lógos (Juan):** **La Palabra** (explicar *Verbo / Lógos* en nota).
* **Carne (*Sárx / Basar*):** Distinguir entre **ser humano / cuerpo** y **deseos egoístas / naturaleza pecaminosa**.
* **Temor de Jehová:** **Respeto profundo** o **reverencia** (aclarar en nota).
* **Seol / Hades vs. Gehena:** Distinguir el **lugar de los muertos** del **juicio final / infierno**.
* **Amén, amén:** **«En verdad, en verdad»** o **«Les aseguro»** (con nota).
* **Modismos y medidas:** Naturalizar expresiones antiguas y horas (ej. «como las cuatro de la tarde»), explicando el dato literal en las notas.

## 4. Género literario y estructura de cada capítulo
* **Género:**
  * *Narrativa e historia:* Párrafos fluidos y diálogos con guiones largos (`—`), como una historia continua.
  * *Poesía y sabiduría:* Versos y estrofas claras manteniendo el ritmo hebreo.
  * *Cartas y profecías:* Tono cercano y directo de carta real o mensaje urgente.
* **Estructura obligatoria en cada archivo** (`libros/<num>-<libro>/<libro>-<cap>.md`):
  1. `# <Libro> <Capítulo>`
  2. `> **Antes de leer:**` Contexto en 2–3 líneas (escena, participantes y qué revela de Jesús).
  3. **Texto bíblico limpio** con versículos discretos en superíndice (`¹`, `²`, `³`…) sin saltarse ninguno y sin corchetes intercalados.
  4. `## Para tu vida hoy (Aplicación diaria)` — 100 % Cristocéntrico, adaptado a jóvenes, incluyendo `¿Dónde vemos a Jesús aquí?` en el Antiguo Testamento, y cerrado con `**Reto del día:**` u `**Oración breve:**`.
  5. `## Notas del texto original` — Explicaciones breves de 4–6 términos clave en hebreo, arameo o griego.

## 5. Orden cronológico y modelo recomendado
* El orden oficial de lectura y publicación es el **cronológico** definido en `GUIA_DE_ESTILO.md` (sección 6).
* Si el usuario pide un libro poético o teológicamente denso (Salmos, Job, Proverbios, Isaías, Romanos, Hebreos, Apocalipsis) usando un modelo rápido, recordarle brevemente si desea cambiar a **Neon** o **Carbon** (`High`), aunque siempre cumplir la tarea si confirma.
