# Texto original palabra por palabra

Estos scripts generan `contenido-original/<libro>-<capítulo>.json` para los 66 libros.

## Fuentes (descargar con git)
- STEPBible-Data (TAHOT y TAGNT, CC BY 4.0): https://github.com/STEPBible/STEPBible-Data — carpeta «Translators Amalgamated OT+NT»
- Diccionarios de las Sociedades Bíblicas Unidas en español (CC BY-SA 4.0): https://github.com/ubsicap/ubs-open-license — `dictionaries/hebrew/JSON/UBSHebrewDic-v0.9.4-es.JSON` y `dictionaries/greek/JSON/UBSGreekNTDic-v1.1-es.JSON`

## Uso
```bash
pip install verbecc
python3 -I construir_original.py "<STEPBible-Data>/Translators Amalgamated OT+NT" "<ubs-open-license>/dictionaries" <carpeta-salida> "<proyecto>/libros"
```

## Notas
- Antiguo Testamento: glosas armadas con el diccionario hebreo (sentido según el versículo) y la gramática (conjugación, artículo, plural, pronombres).
- Nuevo Testamento: glosa literal en español de STEPBible (TAGNT), texto de la edición SBL; numeración inglesa cuando difiere.
- Génesis se revisó a mano: al regenerar, conserva los archivos de Génesis y actualiza solo `caps`, `ncaps` y `n` de sus lemas.
