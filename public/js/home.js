document.addEventListener('DOMContentLoaded', function () {
  const button = document.getElementById('discover-btn');
  const targetSection = document.getElementById('info-section');
  const testimonialSection = document.querySelector('.testimonials-section');

  button.addEventListener('click', function (e) {
    e.preventDefault();

    // Flouter la section testimonials temporairement
    testimonialSection.style.filter = 'blur(4px)';
    testimonialSection.style.transition = 'filter 0.3s ease';

    // Scroll vers la section info
    targetSection.scrollIntoView({ behavior: 'smooth' });

    // Enlever le flou après 1.5 seconde
    setTimeout(() => {
      testimonialSection.style.filter = 'none';
    }, 1500);
  });
});
