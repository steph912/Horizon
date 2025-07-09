document.addEventListener("DOMContentLoaded", () => {
  const icons = document.querySelectorAll('.icon');
  const cart = document.getElementById('cart');
  const form = document.querySelector('.form');

  // Lancer l'animation des icônes après le chargement
  setTimeout(() => {
    icons.forEach(icon => icon.classList.add('animate-in'));
  }, 200);

  // Animation panier + soumission formulaire
  form.addEventListener('submit', function (e) {
    e.preventDefault();

    cart.classList.add('cart-slide-out');

    setTimeout(() => {
      form.submit();
    }, 100);
  });
});
