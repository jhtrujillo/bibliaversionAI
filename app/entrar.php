<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/auth.php';

$error = '';
// Volver solo a rutas internas del sitio
$volver = (string)($_GET['volver'] ?? $_SESSION['volver'] ?? '');
if ($volver === '' || !str_starts_with($volver, rtrim((string)cfg('base'), '/') . '/') || str_contains($volver, '//')) $volver = base_url('');
$_SESSION['volver'] = $volver;

if (!db_ok()) {
    cabecera('Entrar · BibliaversionAI');
    echo '<section class="entrar"><div class="panel"><h1>Falta la base de datos</h1><p>Revisa <code>inc/config.php</code> y abre <a href="' . e(base_url('install.php')) . '">install.php</a>.</p></div></section>';
    pie();
    exit;
}

if (isset($_GET['token'])) {
    $email = consumir_token((string)$_GET['token']);
    if ($email) {
        try {
            $nuevo = iniciar_sesion_email($email);
            unset($_SESSION['volver']);
            // Si aún no tiene contraseña, lo llevamos a crearla (puede saltarse el paso)
            if (!usuario_tiene_clave((int)$nuevo['id'])) {
                $_SESSION['tras_clave'] = $volver;
                header('Location: ' . base_url('perfil.php?crear_clave=1#contrasena'));
                exit;
            }
            header('Location: ' . $volver);
            exit;
        } catch (RuntimeException $e) { $error = $e->getMessage(); }
    } else {
        $error = 'El enlace ya se usó o venció. Pide uno nuevo.';
    }
}

if (usuario_actual()) { header('Location: ' . base_url('perfil.php')); exit; }
$gid = (string)cfg('google_client_id', '');

cabecera('Entrar · BibliaversionAI', ['activo' => 'perfil']);
?>
<section class="entrar">
  <div class="hero hero-compacto"><p class="sobretitulo">Tu cuenta</p><h1>Entra o crea tu cuenta</h1>
    <p class="hero-sub">Guarda tu progreso en todos tus dispositivos, escribe notas y participa en la comunidad. Leer no requiere cuenta. Después de entrar, este dispositivo queda recordado por un año.</p></div>
  <?php if ($error): ?><p class="aviso aviso-error"><?= e($error) ?></p><?php endif; ?>
  <div class="panel">
    <div class="modo-entrar" role="tablist" aria-label="Forma de entrar">
      <button type="button" role="tab" id="tab-enlace" aria-controls="form-enlace" aria-selected="true">Enlace al correo</button>
      <button type="button" role="tab" id="tab-clave" aria-controls="form-clave" aria-selected="false">Con contraseña</button>
    </div>
    <form class="formulario" style="border:0;padding:0" id="form-clave" role="tabpanel" aria-labelledby="tab-clave" hidden>
      <label class="campo">Tu correo<input type="email" name="email" required autocomplete="username" inputmode="email" placeholder="tucorreo@ejemplo.com"></label>
      <label class="campo">Tu contraseña<input type="password" name="clave" required autocomplete="current-password"></label>
      <button class="boton boton-grande">Entrar</button>
      <p class="ayuda" style="margin:0">¿Aún no tienes contraseña o la olvidaste? Pide un <button type="button" class="enlace-texto" data-ir-enlace>enlace al correo</button>. El correo no trae una contraseña: trae un enlace para entrar, y al abrirlo te mostraremos dónde crearla.</p>
      <div id="resultado-clave" aria-live="polite"></div>
    </form>
    <form class="formulario" style="border:0;padding:0" id="form-enlace" role="tabpanel" aria-labelledby="tab-enlace">
      <label class="campo">Tu correo<input type="email" name="email" required autocomplete="email" inputmode="email" placeholder="tucorreo@ejemplo.com"></label>
      <label class="check"><input type="checkbox" name="acepto" required> <span>Acepto la <a href="<?= e(base_url('privacidad.php')) ?>" target="_blank">política de tratamiento de datos</a>. Si soy menor de edad, cuento con la autorización de mi madre, padre o acudiente.</span></label>
      <button class="boton boton-grande">Enviarme el enlace para entrar</button>
      <div id="resultado-enlace" aria-live="polite"></div>
    </form>
    <?php if ($gid): ?>
      <div class="separador">o</div>
      <div id="g_id_onload" data-client_id="<?= e($gid) ?>" data-callback="bvGoogle" data-auto_prompt="false"></div>
      <div class="g_id_signin" data-type="standard" data-size="large" data-text="continue_with" data-shape="pill" data-locale="es"></div>
      <p class="ayuda">Al continuar con Google aceptas la política de tratamiento de datos.</p>
      <script src="https://accounts.google.com/gsi/client" async defer></script>
    <?php endif; ?>
  </div>
</section>
<script>
(() => {
  const csrf = document.querySelector('meta[name="csrf"]').content;
  const base = document.body.dataset.base;
  const volver = <?= json_encode($volver) ?>;
  const post = (body) => fetch(base + '/api/auth.php', { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf }, body: JSON.stringify(body) }).then((r) => r.json());
  const f = document.getElementById('form-enlace'), out = document.getElementById('resultado-enlace');
  // Pestañas: «Con contraseña» por defecto si este navegador ya la usó antes
  const fc = document.getElementById('form-clave'), outc = document.getElementById('resultado-clave');
  const tabs = { enlace: document.getElementById('tab-enlace'), clave: document.getElementById('tab-clave') };
  const modo = (m) => {
    fc.hidden = m !== 'clave'; f.hidden = m !== 'enlace';
    tabs.clave.setAttribute('aria-selected', String(m === 'clave')); tabs.enlace.setAttribute('aria-selected', String(m === 'enlace'));
  };
  tabs.enlace.addEventListener('click', () => modo('enlace'));
  tabs.clave.addEventListener('click', () => modo('clave'));
  document.querySelector('[data-ir-enlace]').addEventListener('click', () => { modo('enlace'); if (fc.email.value) f.email.value = fc.email.value; f.email.focus(); });
  try { if (localStorage.getItem('bv_tiene_clave') === '1') modo('clave'); } catch (e) {}
  fc.addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const b = fc.querySelector('button.boton'); b.disabled = true;
    const r = await post({ accion: 'clave', email: fc.email.value, clave: fc.clave.value });
    if (r.ok) { try { localStorage.setItem('bv_tiene_clave', '1'); } catch (e) {} location.href = volver; return; }
    outc.className = 'aviso aviso-error'; outc.textContent = r.error || 'No se pudo entrar.';
    b.disabled = false;
  });
  f.addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const b = f.querySelector('button'); b.disabled = true;
    const r = await post({ accion: 'enlace', email: f.email.value, acepto: f.acepto.checked });
    out.className = 'aviso' + (r.ok ? '' : ' aviso-error');
    out.textContent = r.ok ? r.mensaje : r.error;
    if (r.enlace_local) { const a = document.createElement('a'); a.href = r.enlace_local; a.textContent = ' Entrar ahora →'; a.style.fontWeight = '700'; out.appendChild(a); }
    b.disabled = false;
  });
  window.bvGoogle = async (resp) => {
    const r = await post({ accion: 'google', credencial: resp.credential });
    if (r.ok) location.href = volver; else { out.className = 'aviso aviso-error'; out.textContent = r.error; }
  };
})();
</script>
<?php pie(['activo' => 'perfil']);
