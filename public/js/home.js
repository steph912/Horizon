document.addEventListener('DOMContentLoaded', function () {
  const button = document.getElementById('discover-btn');
  const targetSection = document.getElementById('info-section');

  button.addEventListener('click', function (e) {
    e.preventDefault();
    targetSection.scrollIntoView({ behavior: 'smooth' });
  });
});