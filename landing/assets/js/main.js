(() => {
  const year = document.getElementById('year');
  if (year) year.textContent = new Date().getFullYear();
  const interest = document.getElementById('interes');
  document.querySelectorAll('.js-interest-link').forEach((link) => {
    link.addEventListener('click', () => {
      if (interest) interest.value = link.dataset.interest || '';
    });
  });
  const status = document.getElementById('form-status');
  const result = new URLSearchParams(window.location.search).get('envio');
  if (status && result === 'ok') status.textContent = 'Gracias. Hemos recibido tu solicitud.';
  if (status && result === 'error') status.textContent = 'No se pudo enviar la solicitud. Revisa los campos o escríbenos a info@diverluz.com.';
})();
