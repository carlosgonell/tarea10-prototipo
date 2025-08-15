<section class="view">
  <div class="card">
    <h2 style="margin:0 0 8px">Incidencias (vista lista)</h2>
    <table class="table">
      <thead>
        <tr>
          <th>ID</th><th>Fecha</th><th>Título</th><th>Tipo</th><th>Provincia</th><th>M/H</th><th></th>
        </tr>
      </thead>
      <tbody id="listBody"></tbody>
    </table>
  </div>
</section>

<!-- Modal detalle -->
<div id="modalBackdrop" class="modal-backdrop">
  <div class="modal">
    <header>
      <strong>Detalle de incidencia</strong>
      <button id="closeModal" class="btn icon">✕</button>
    </header>
    <div class="content">
      <div class="grid cols-2">
        <div><div class="map" style="height:260px">[Mini mapa]</div></div>
        <div>
          <div class="grid cols-2">
            <div class="input"><label>Título</label><input value="Accidente leve" readonly></div>
            <div class="input"><label>Tipo</label><input value="Accidente" readonly></div>
          </div>
          <div class="grid cols-2">
            <div class="input"><label>Muertos</label><input value="0" readonly></div>
            <div class="input"><label>Heridos</label><input value="1" readonly></div>
          </div>
          <div class="input"><label>Descripción</label><textarea rows="4" readonly>Colisión de motores. Daños menores.</textarea></div>
          <div class="grid cols-2">
            <div class="input"><label>Provincia</label><input value="Santiago" readonly></div>
            <div class="input"><label>Fecha</label><input value="2025-08-12 08:20" readonly></div>
          </div>
        </div>
      </div>
      <hr style="border:0; border-top:1px solid var(--border); margin:16px 0">
      <form id="correctionForm" class="form card">
        <h3 style="margin:0">Sugerir corrección</h3>
        <div class="grid cols-3">
          <div class="input"><label>Muertos</label><input type="number" min="0" value="0"></div>
          <div class="input"><label>Heridos</label><input type="number" min="0" value="1"></div>
          <div class="input"><label>Pérdida estimada RD$</label><input type="number" min="0" placeholder="0.00"></div>
        </div>
        <div class="grid cols-2">
          <div class="input"><label>Provincia</label><input placeholder="Santiago"></div>
          <div class="input"><label>Municipio</label><input placeholder="Santiago de los Caballeros"></div>
        </div>
        <div class="grid cols-2">
          <div class="input"><label>Latitud</label><input type="text" placeholder="19.45"></div>
          <div class="input"><label>Longitud</label><input type="text" placeholder="-70.69"></div>
        </div>
        <div class="input"><label>Motivo</label><textarea rows="3" required placeholder="¿Por qué debería cambiarse?"></textarea></div>
        <div class="actions">
          <button class="btn" type="button" onclick="closeModal()">Cerrar</button>
          <button class="btn primary" type="submit">Enviar corrección (demo)</button>
        </div>
      </form>
    </div>
  </div>
</div>
