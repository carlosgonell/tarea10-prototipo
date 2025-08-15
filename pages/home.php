<section class="view active">
  <div class="hero">
    <div>
      <h1>Monitorea y reporta <span style="color:var(--primary)">incidencias</span> en RD</h1>
      <p class="muted">...</p>
      <div style="margin-top:14px; display:flex; gap:10px">
        <a class="btn primary" href="index.php?p=report">Reportar incidencia</a>
        <a class="btn" href="index.php?p=list">Ver lista</a>
      </div>
    </div>
    <div class="illus card">
      <div class="map">[Mapa de demostración — últimas 24h]</div>
    </div>
  </div>

  <div class="card">
    <div class="grid cols-3">
      <div>
        <h3 style="margin:0">Filtros rápidos</h3>
        <p class="muted">Provincia, tipo, fecha</p>
      </div>
      <div class="grid cols-2">
        <div class="input">
          <label>Provincia</label>
          <select>
            <option value="">Todas</option>
            <option>Santiago</option>
            <option>Distrito Nacional</option>
            <option>La Vega</option>
          </select>
        </div>
        <div class="input">
          <label>Tipo</label>
          <select>
            <option value="">Todos</option>
            <option>Accidente</option>
            <option>Robo</option>
            <option>Pelea</option>
            <option>Desastre</option>
          </select>
        </div>
      </div>
      <div class="grid cols-2">
        <div class="input">
          <label>Desde</label>
          <input type="date">
        </div>
        <div class="input">
          <label>Hasta</label>
          <input type="date">
        </div>
      </div>
    </div>
    <div style="margin-top:12px">
      <button id="applyFilters" class="btn primary">Aplicar filtros</button>
    </div>
  </div>
</section>
