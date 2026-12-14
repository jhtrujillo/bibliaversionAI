# Diseño de BibliaversionAI

Copia local del lienzo de diseño hecho en Claude (2 de diciembre de 2026).

- Lienzo original (para verlo y probarlo): https://claude.ai/artifact/6fY6h3xLULw923BrsbhDk3
- Estos archivos son la fuente de cada pantalla. No se abren solos en el navegador:
  necesitan el editor del lienzo. Sirven como respaldo y como base para programar el sitio en Astro.

## Pantallas

| Archivo | Pantalla |
|---|---|
| Main.dc.html | 1 · Inicio |
| Capitulo.dc.html | 2 · Capítulo (Génesis 1, lectura vertical) |
| Estudio.dc.html | 3 · Modo Estudio |
| Historias.dc.html | 4 · Génesis 1 en historias (celular) |
| HistoriasPantalla.dc.html | 5 · Historias en tableta y computador |
| Ilustracion.dc.html | Componente de ilustraciones por escena |
| canvas.json | Índice del lienzo (posición y tamaño de cada pantalla) |

## Decisiones de diseño

- Lectura calmada, navegación expresiva. Tarjetas con una esquina más cerrada.
- Color por etapa (Orígenes = verde #1F7A4D) y color por escena dentro del capítulo.
- Tipografías: Fraunces (títulos), Literata (texto bíblico), DM Sans (interfaz), Noto Serif Hebrew (hebreo).
- Modo historias (tarjetas horizontales) como principal, con opción "Leer de corrido".
- Funciones: palabras del original tocables, botón Aa (tamaño, tema, animaciones), versículo clave,
  mini quiz, reto con campos para escribir, compartir como imagen.
