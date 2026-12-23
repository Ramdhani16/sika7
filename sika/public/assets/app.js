// Pencarian dan filter (bantuan UX; validasi tetap di server)
const cari = document.getElementById('cari');
const filterProdi = document.getElementById('filterProdi');
function saring() {
  const q = cari.value.trim().toLowerCase();
  let tampil = 0;
  document.querySelectorAll('#daftar tr').forEach(tr => {
    const cocok = tr.dataset.cari.includes(q) && (!filterProdi.value || tr.dataset.prodi === filterProdi.value);
    tr.hidden = !cocok;
    if (cocok) tampil++;
  });
  document.getElementById('kosong').hidden = tampil > 0;
}
if (cari) {
  cari.addEventListener('input', saring);
  filterProdi.addEventListener('change', saring);
}
document.querySelectorAll('form[data-confirm]').forEach(form => {
  form.addEventListener('submit', ev => {
    if (!confirm(form.dataset.confirm)) ev.preventDefault();
  });
});
