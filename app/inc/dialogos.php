<dialog id="dlg-nota" class="hoja" aria-labelledby="dlg-nota-titulo">
  <div class="hoja-tirador" aria-hidden="true"></div>
  <div class="nota-grande"><span data-nota-original></span></div>
  <p class="nota-ref" id="dlg-nota-titulo"><span data-nota-ref></span> · <span data-nota-termino></span></p>
  <p data-nota-texto></p>
  <form method="dialog"><button class="boton boton-oscuro boton-ancho">Seguir leyendo</button></form>
</dialog>

<dialog id="dlg-aa" class="hoja" aria-labelledby="dlg-aa-titulo">
  <div class="hoja-tirador" aria-hidden="true"></div>
  <h2 id="dlg-aa-titulo">Ajustes de lectura</h2>
  <p class="sobretitulo">Tamaño de letra</p>
  <div class="opciones opciones-4" role="group" aria-label="Tamaño de letra">
    <?php foreach ([16, 18, 20, 22] as $t): ?><button type="button" data-tamano="<?= $t ?>"><?= $t ?> px</button><?php endforeach; ?>
  </div>
  <p class="sobretitulo">Tema</p>
  <div class="opciones opciones-3" role="group" aria-label="Tema">
    <button type="button" data-tema="claro">Claro</button><button type="button" data-tema="sepia">Sepia</button><button type="button" data-tema="oscuro">Oscuro</button>
  </div>
  <p class="sobretitulo">Fondo de color</p>
  <div class="opciones opciones-4" role="group" aria-label="Fondo de color">
    <button type="button" data-fondo="color">De color</button><button type="button" data-fondo="suave">Suave</button><button type="button" data-fondo="neutro">Neutro</button><button type="button" data-fondo="oscuro">Oscuro</button>
  </div>
  <button type="button" class="boton boton-claro boton-ancho" data-interlineal-toggle aria-pressed="false" hidden>Hebreo bajo cada versículo: no</button>
  <button type="button" class="boton boton-claro boton-ancho" data-animaciones-toggle>Animaciones: activadas</button>
  <button type="button" class="boton boton-claro boton-ancho" data-ilustraciones-toggle aria-pressed="true">Ilustración de fondo: visible</button>
  <form method="dialog"><button class="boton boton-oscuro boton-ancho">Listo</button></form>
</dialog>

<dialog id="dlg-compartir" class="hoja" aria-labelledby="dlg-compartir-titulo">
  <div class="hoja-tirador" aria-hidden="true"></div>
  <h2 id="dlg-compartir-titulo">Compartir versículo</h2>
  <canvas width="1080" height="1080" data-lienzo aria-label="Vista previa de la imagen para compartir"></canvas>
  <div class="opciones opciones-2">
    <button type="button" class="boton" data-compartir-nativo>Compartir</button>
    <button type="button" class="boton boton-claro" data-descargar>Descargar imagen</button>
  </div>
  <form method="dialog"><button class="boton boton-oscuro boton-ancho">Cerrar</button></form>
</dialog>

<dialog id="dlg-original" class="hoja hoja-original" aria-labelledby="dlg-original-ref">
  <div class="hoja-tirador" aria-hidden="true"></div>
  <div class="orig-cab">
    <button type="button" class="boton-redondo boton-borde" data-orig-ant aria-label="Versículo anterior"><?= icono('atras', 18) ?></button>
    <div class="orig-titulo"><p class="sobretitulo" data-orig-idioma>Hebreo original</p><h2 id="dlg-original-ref" data-orig-ref></h2></div>
    <button type="button" class="boton-redondo boton-borde" data-orig-sig aria-label="Versículo siguiente"><?= icono('adelante', 18) ?></button>
  </div>
  <p class="orig-es" data-orig-es></p>
  <p class="orig-ayuda" data-orig-ayuda>Se lee de derecha a izquierda ← Toca una palabra para ver qué significa.</p>
  <div class="orig-palabras" dir="rtl" lang="he" data-orig-palabras></div>
  <div class="orig-detalle" data-orig-detalle aria-live="polite" hidden></div>
  <p class="orig-fuente" data-fuente-griego hidden>Texto griego y análisis palabra por palabra, con su traducción literal al español: <a href="https://www.stepbible.org" target="_blank" rel="noopener">STEPBible.org</a> (<em>Translators Amalgamated Greek NT</em>, Tyndale House, CC BY 4.0). Significados del diccionario: <a href="https://github.com/ubsicap/ubs-open-license" target="_blank" rel="noopener">Diccionario Griego del Nuevo Testamento de las Sociedades Bíblicas Unidas</a> (CC BY-SA 4.0).</p>
  <p class="orig-fuente" data-fuente-hebreo>Texto hebreo: Códice de Leningrado. Análisis palabra por palabra: <a href="https://www.stepbible.org" target="_blank" rel="noopener">STEPBible.org</a> (Tyndale House, CC BY 4.0). Significados en español: <a href="https://github.com/ubsicap/ubs-open-license" target="_blank" rel="noopener">Diccionario de Hebreo Bíblico de las Sociedades Bíblicas Unidas</a> (CC BY-SA 4.0), adaptados por BibliaversionAI.</p>
  <form method="dialog"><button class="boton boton-oscuro boton-ancho">Seguir leyendo</button></form>
</dialog>

<dialog id="dlg-verso" class="hoja hoja-verso" aria-labelledby="dlg-verso-ref">
  <div class="verso-cab">
    <div class="hoja-tirador" aria-hidden="true"></div>
    <div class="verso-cab-fila">
      <button type="button" class="verso-nav" data-verso-ant aria-label="Versículo anterior"><?= icono('atras', 18) ?></button>
      <h2 class="verso-ref" id="dlg-verso-ref" data-verso-ref></h2>
      <button type="button" class="verso-nav" data-verso-sig aria-label="Versículo siguiente"><?= icono('adelante', 18) ?></button>
      <button type="button" class="hoja-cerrar" aria-label="Cerrar"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
    </div>
  </div>
  <blockquote class="verso-cita" data-verso-texto></blockquote>
  <div class="verso-explica" data-verso-explica hidden>
    <p class="sobretitulo">Qué significa · <span data-verso-explica-ref></span></p>
    <div data-verso-explica-texto></div>
  </div>
  <div data-verso-cuenta>
    <p class="sobretitulo">Resaltar</p>
    <div class="colores-resaltado" role="group" aria-label="Color de resaltado">
      <?php foreach (COLORES_RESALTADO as $k => [$nombre, $hex, , $desc]): ?><button type="button" class="color-res" data-color="<?= $k ?>" style="--c:<?= $hex ?>" aria-pressed="false" title="<?= e($desc) ?>"><i aria-hidden="true"></i><span><?= e($nombre) ?></span></button><?php endforeach; ?>
      <button type="button" class="color-res color-quitar" data-color="" aria-label="Quitar resaltado"><i aria-hidden="true"><?= icono('cerrar', 16) ?></i><span>Quitar</span></button>
    </div>
    <p class="sobretitulo">Mis notas sobre este versículo</p>
    <ul class="lista-simple notas-verso" data-verso-notas></ul>
    <form class="formulario" data-verso-form>
      <label class="campo">Escribe lo que te habla este versículo<textarea name="texto" maxlength="1200" required placeholder="Una idea, una pregunta, una oración…"></textarea></label>
      <label class="check-compartir"><input type="checkbox" name="publica"> Compartir también con la comunidad (se revisa antes de publicarse)</label>
      <button class="boton">Guardar nota</button>
      <p class="ayuda" data-verso-estado aria-live="polite" style="margin:0">Tus resaltados y notas solo los ves tú.</p>
    </form>
  </div>
  <div class="formulario" data-verso-invitado hidden>
    <p style="margin:0">Para resaltar versículos y guardar tus notas necesitas una cuenta. Leer siempre es libre.</p>
    <a class="boton" data-verso-entrar href="<?= e(base_url('entrar.php')) ?>">Entrar o crear cuenta</a>
  </div>
  <div class="opciones opciones-2">
    <button type="button" class="boton boton-claro" data-verso-original>Ver en el original</button>
    <button type="button" class="boton boton-claro" data-verso-compartir>Compartir imagen</button>
  </div>
  <form method="dialog"><button class="boton boton-oscuro boton-ancho">Seguir leyendo</button></form>
</dialog>
