<section class="view">
  <div class="card">
    <h2 style="margin:0 0 12px">Reportar incidencia</h2>
    <form id="reportForm" class="form">
      <div class="grid cols-3">
        <div class="input"><label>Fecha de ocurrencia</label><input required type="datetime-local"></div>
        <div class="input"><label>Título</label><input required placeholder="Ej. Accidente en la 27"></div>
        <div class="input"><label>Tipo</label>
          <select required>
            <option value="">Seleccione...</option>
            <option>Accidente</option><option>Robo</option><option>Pelea</option><option>Desastre</option>
          </select>
        </div>
      </div>
      <div class="input"><label>Descripción</label><textarea required rows="4" placeholder="Cuenta breve lo ocurrido..."></textarea></div>
      <div class="grid cols-3">
        <div class="input"><label>Provincia</label><input required></div>
        <div class="input"><label>Municipio</label><input required></div>
        <div class="input"><label>Barrio</label><input></div>
      </div>
      <div class="grid cols-3">
        <div class="input"><label>Latitud</label><input required type="text" placeholder="19.45"></div>
        <div class="input"><label>Longitud</label><input required type="text" placeholder="-70.69"></div>
        <div class="input"><label>Foto</label><input type="file" accept="image/*"></div>
      </div>
      <div class="grid cols-3">
        <div class="input"><label>Muertos</label><input type="number" min="0" value="0"></div>
        <div class="input"><label>Heridos</label><input type="number" min="0" value="0"></div>
        <div class="input"><label>Pérdida estimada RD$</label><input type="number" min="0" placeholder="0.00"></div>
      </div>
      <div class="grid cols-2">
        <div class="input"><label>Link a redes</label><input type="url" placeholder="https://..."></div>
        <div class="input"><label>Coordenadas desde mapa</label><input placeholder="(demo) click en mapa"></div>
      </div>
      <div class="actions">
        <a class="btn" href="index.php?p=list">Cancelar</a>
        <button class="btn primary" type="submit">Enviar (demo)</button>
      </div>
    </form>
  </div>
</section>
