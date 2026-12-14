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
            iniciar_sesion_email($email);
            unset($_SESSION['volver']);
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
    <p class="hero-sub">Sin contraseñas. Guarda tu progreso en todos tus dispositivos, escribe notas y participa en la comunidad. Leer no requiere cuenta.</p></div>
  <?php if ($error): ?><p class="aviso aviso-error"><?= e($error) ?></p><?php endif; ?>
  <div class="panel">
    <form class="formulario" style="border:0;padding:0" id="form-enlace">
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
