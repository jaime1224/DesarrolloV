document.addEventListener('DOMContentLoaded', function () {
  const openBtn = document.getElementById('openModalBtn');
  const modal = document.getElementById('myModal');
  const closeBtn = document.querySelector('.modal-close');

  // Abrir el modal
  openBtn.addEventListener('click', function () {
    modal.style.display = 'block';
  });

  // Cerrar al hacer clic en el botón de cerrar
  closeBtn.addEventListener('click', function () {
    modal.style.display = 'none';
  });

  // Cerrar al hacer clic fuera del contenido
  window.addEventListener('click', function (e) {
    if (e.target === modal) {
      modal.style.display = 'none';
    }
  });
});

