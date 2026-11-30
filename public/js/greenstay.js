// GreenStay – interaksi sidebar & konfirmasi hapus
document.addEventListener('DOMContentLoaded', function () {
  var sidebar = document.getElementById('gsSidebar');
  var overlay = document.getElementById('gsOverlay');
  var toggle = document.getElementById('gsToggle');

  function setOpen(open) {
    if (!sidebar) return;
    sidebar.classList.toggle('show', open);
    overlay.classList.toggle('show', open);
  }
  if (toggle) toggle.addEventListener('click', function () { setOpen(!sidebar.classList.contains('show')); });
  if (overlay) overlay.addEventListener('click', function () { setOpen(false); });

  // <form data-confirm="Pesan"> meminta konfirmasi sebelum dikirim
  document.addEventListener('submit', function (e) {
    var msg = e.target.getAttribute('data-confirm');
    if (msg && !window.confirm(msg)) e.preventDefault();
  });

  // Pratinjau gambar: <input type="file" data-preview="#idImg">
  document.addEventListener('change', function (e) {
    var sel = e.target.getAttribute && e.target.getAttribute('data-preview');
    if (!sel || !e.target.files[0]) return;
    var img = document.querySelector(sel);
    if (img && e.target.files[0].type.indexOf('image/') === 0) {
      img.src = URL.createObjectURL(e.target.files[0]);
      img.classList.remove('d-none');
    }
  });
});
