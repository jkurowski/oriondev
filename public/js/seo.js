document.querySelectorAll('.seo-container details.seo-text').forEach(details => {
  const summary = details.querySelector('summary');

  details.addEventListener('toggle', () => {
    summary.textContent = details.open ? 'Ukryj' : 'Czytaj dalej';
  });
});