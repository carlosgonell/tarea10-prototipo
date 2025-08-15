<section class="view">
  <div class="card">
    <h2 style="margin:0 0 10px">Panel Validador</h2>
    <div class="tabs">
      <button class="tab active" data-target="pendientes">Pendientes</button>
      <button class="tab" data-target="correcciones">Correcciones</button>
      <button class="tab" data-target="uniones">Uniones</button>
      <button class="tab" data-target="estadisticas">Estadísticas</button>
      <button class="tab" data-target="catalogos">Catálogos</button>
    </div>

    <div data-tab-panel="pendientes" style="display:block">
      <table class="table">
        <thead><tr><th>ID</th><th>Título</th><th>Provincia</th><th>Tipo</th><th></th></tr></thead>
        <tbody>
          <tr><td>#24</td><td>Colisión en autopista</td><td>Santo Domingo</td><td><span class="pill"><i class="icon"></i> Accidente</span></td><td><button class="btn">Aprobar</button> <button class="btn ghost">Rechazar</button></td></tr>
          <tr><td>#25</td><td>Robo a mano armada</td><td>Santiago</td><td><span class="pill"><i class="icon"></i> Robo</span></td><td><button class="btn">Aprobar</button> <button class="btn ghost">Rechazar</button></td></tr>
        </tbody>
      </table>
    </div>

    <div data-tab-panel="correcciones" style="display:none">
      <div class="grid cols-2">
        <div class="card">
          <strong>#12 • Cambiar heridos: 1 → 2</strong>
          <p class="muted">Motivo: Se trasladó una persona adicional al hospital.</p>
          <div style="display:flex; gap:8px"><button class="btn">Aprobar</button><button class="btn ghost">Rechazar</button></div>
        </div>
        <div class="card">
          <strong>#15 • Ajustar coordenadas</strong>
          <p class="muted">Motivo: La ubicación correcta es 19.44, -70.70</p>
          <div style="display:flex; gap:8px"><button class="btn">Aprobar</button><button class="btn ghost">Rechazar</button></div>
        </div>
      </div>
    </div>

    <div data-tab-panel="uniones" style="display:none">
      <div class="grid cols-2">
        <div class="input"><label>Incidente maestro</label><input placeholder="#ID"></div>
        <div class="input"><label>Incidentes a unir</label><input placeholder="#ID, #ID, #ID"></div>
      </div>
      <div class="actions"><button class="btn primary">Unir</button></div>
    </div>

    <div data-tab-panel="estadisticas" style="display:none">
      <div class="grid cols-3">
        <div class="card"><strong>Total hoy</strong><div style="font-size:40px; font-weight:800">18</div></div>
        <div class="card"><strong>Accidentes</strong><div style="font-size:40px; font-weight:800; color:var(--primary)">7</div></div>
        <div class="card"><strong>Robos</strong><div style="font-size:40px; font-weight:800">5</div></div>
      </div>
    </div>

    <div data-tab-panel="catalogos" style="display:none">
      <div class="grid cols-3">
        <div class="card"><strong>Provincias</strong><p class="muted">CRUD (demo)</p><button class="btn">Gestionar</button></div>
        <div class="card"><strong>Municipios</strong><p class="muted">CRUD (demo)</p><button class="btn">Gestionar</button></div>
        <div class="card"><strong>Barrios</strong><p class="muted">CRUD (demo)</p><button class="btn">Gestionar</button></div>
      </div>
    </div>
  </div>
</section>
