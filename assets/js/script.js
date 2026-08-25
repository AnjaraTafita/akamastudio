document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('contactForm');
  const formMessage = document.getElementById('formMessage');

  if (!form || !formMessage) {
    return;
  }

  form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const submitButton = form.querySelector('button[type="submit"]');
    const originalText = submitButton.textContent;

    submitButton.disabled = true;
    submitButton.textContent = 'Envoi en cours...';
    formMessage.className = 'mt-3';
    formMessage.textContent = '';

    try {
      const formData = new FormData(form);
      const response = await fetch(form.action, {
        method: 'POST',
        body: formData,
      });

      const data = await response.json();

      if (!response.ok || !data.success) {
        const errors = Array.isArray(data.errors) ? data.errors.join(' ') : (data.message || 'Une erreur est survenue.');
        throw new Error(errors);
      }

      form.reset();
      formMessage.classList.add('success');
      formMessage.textContent = data.message;
    } catch (error) {
      formMessage.classList.add('error');
      formMessage.textContent = error instanceof TypeError
        ? 'Impossible de contacter le serveur. Ouvrez le site avec http://localhost/akama/ et vérifiez que Apache est démarré.'
        : error.message;
    } finally {
      submitButton.disabled = false;
      submitButton.textContent = originalText;
    }
  });
});
