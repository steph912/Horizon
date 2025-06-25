document.addEventListener('DOMContentLoaded', function () {
  const discoverBtn = document.getElementById('discover-btn');
  const featuresBtn = document.getElementById('features-btn');
  const infoSection = document.getElementById('info-section');
  const featuresSection = document.getElementById('features-section');

  // Scroll vers la section info
  discoverBtn.addEventListener('click', function (e) {
    e.preventDefault();
    infoSection.scrollIntoView({ behavior: 'smooth' });
  });

  // Scroll vers la section fonctionnalités
  featuresBtn.addEventListener('click', function (e) {
    e.preventDefault();
    featuresSection.scrollIntoView({ behavior: 'smooth' });
  });
});
