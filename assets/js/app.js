// Navegación activa en navbar
(function(){
  const links = document.querySelectorAll('.navbar a.btn');
  const setActive = () => {
    const url = new URL(window.location.href);
    const p = url.searchParams.get('p') || 'home';
    links.forEach(a=>{
      const is = a.href.includes(`p=${p}`);
      a.classList.toggle('primary', is);
    });
  };
  setActive(); window.addEventListener('popstate', setActive);
})();

// Datos fake en lista
(function(){
  const tbody = document.getElementById('listBody');
  if(!tbody) return;
  const data = [
    {id:1, fecha:'2025-08-12 08:20', titulo:'Accidente leve', tipo:'Accidente', provincia:'Santiago', muertos:0, heridos:1},
    {id:2, fecha:'2025-08-12 09:10', titulo:'Robo en colmado', tipo:'Robo', provincia:'Distrito Nacional', muertos:0, heridos:0},
    {id:3, fecha:'2025-08-12 10:05', titulo:'Pelea en parque', tipo:'Pelea', provincia:'La Vega', muertos:0, heridos:2},
  ];
  for(const it of data){
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>#${it.id}</td>
      <td>${it.fecha}</td>
      <td>${it.titulo}</td>
      <td><span class="pill"><i class="icon"></i> ${it.tipo}</span></td>
      <td>${it.provincia}</td>
      <td>${it.muertos}/${it.heridos}</td>
      <td><button class="btn icon" title="Ver" onclick="openModal()">👁</button></td>
    `;
    tbody.appendChild(tr);
  }
})();

// Filtros (demo)
document.getElementById('applyFilters')?.addEventListener('click', ()=> alert('Filtros aplicados (demo).'));

// Validaciones simples
function setupForm(id, successRedirect){
  const form = document.getElementById(id);
  if(!form) return;
  form.addEventListener('submit', (e)=>{
    e.preventDefault();
    let ok = true;
    form.querySelectorAll('[required]').forEach(inp=>{
      const v = (inp.value||'').trim();
      if(!v){ ok=false; inp.style.borderColor='var(--primary)'; }
      else inp.style.borderColor='var(--border)';
    });
    if(ok){
      alert('✅ Enviado (demo).');
      if(successRedirect){ window.location.href = successRedirect; }
      form.reset();
    }else{
      alert('Completa los campos requeridos.');
    }
  });
}
setupForm('reportForm', 'index.php?p=list');
setupForm('loginForm', 'index.php?p=home');
setupForm('registerForm', 'index.php?p=home');
setupForm('correctionForm', 'index.php?p=list');

// Modal
const modalBackdrop = document.getElementById('modalBackdrop');
function openModal(){ modalBackdrop?.classList.add('show'); }
function closeModal(){ modalBackdrop?.classList.remove('show'); }
window.openModal = openModal; window.closeModal = closeModal;
document.getElementById('closeModal')?.addEventListener('click', closeModal);
modalBackdrop?.addEventListener('click', (e)=>{ if(e.target===modalBackdrop) closeModal(); });

// Tabs /super
document.querySelectorAll('.tab').forEach(t=>{
  t.addEventListener('click', ()=>{
    document.querySelectorAll('.tab').forEach(x=>x.classList.remove('active'));
    t.classList.add('active');
    const target = t.dataset.target;
    document.querySelectorAll('[data-tab-panel]').forEach(p=> p.style.display='none');
    document.querySelector(`[data-tab-panel="${target}"]`)?.style.display='block';
  });
});
