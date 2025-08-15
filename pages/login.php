<section class="view">
  <div class="grid cols-2">
    <div class="card">
      <h2 style="margin:0 0 12px">Ingresar</h2>
      <form id="loginForm" class="form">
        <div class="input"><label>Email</label><input required type="email" placeholder="tu@correo.com"></div>
        <div class="input"><label>Contraseña</label><input required type="password" placeholder="••••••••"></div>
        <div class="actions">
          <a class="btn" href="index.php?p=home">Cancelar</a>
          <button class="btn primary" type="submit">Entrar</button>
        </div>
      </form>
      <div style="margin-top:10px; display:flex; gap:8px; flex-wrap:wrap">
        <button class="btn">Entrar con Gmail</button>
        <button class="btn">Entrar con Office 365</button>
      </div>
    </div>
    <div class="card">
      <h3 style="margin:0 0 6px">/super</h3>
      <p class="muted" style="margin:0 0 10px">Acceso para validadores con usuario y contraseña.</p>
      <a class="btn primary" href="index.php?p=super">Ir a /super</a>
    </div>
  </div>
</section>
