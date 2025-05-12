<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Circuit</title>
</head>
<body>
<h1>Créez votre circuit</h1>
<div id="destinations"></div>

<form id="travelForm">
  <div class="step active" id="step-location">
    <label>Où voulez-vous aller ?</label>
    <input type="text" id="city" placeholder="Choisissez une ville ou un lieu" required>
    <button type="button" onclick="nextStep('step-dates')">Suivant</button>
  </div>

  <div class="step" id="step-dates">
    <label>Quand y allez-vous ?</label>
    <input type="date" id="startDate" required>
    <input type="date" id="endDate" required>
    <button type="button" onclick="prevStep('step-location')">Retour</button>
    <button type="button" onclick="nextStep('step-hotel')">Suivant</button>
  </div>

  <div class="step" id="step-hotel">
    <label>Quel type d'hôtel préférez-vous ?</label>
    <select id="hotel">
      <option>Hôtel économique</option>
      <option>Hôtel 3 étoiles</option>
      <option>Hôtel 5 étoiles</option>
      <option>Airbnb / Location</option>
    </select>
    <button type="button" onclick="prevStep('step-dates')">Retour</button>
    <button type="button" onclick="nextStep('step-activities')">Suivant</button>
  </div>

  <div class="step" id="step-activities">
    <label>Quelles activités vous intéressent ?</label>
    <select id="activities" multiple size="4">
      <option>Culture (musées, monuments)</option>
      <option>Nature (randonnée, parcs)</option>
      <option>Gastronomie</option>
      <option>Plage / Farniente</option>
    </select>
    <button type="button" onclick="prevStep('step-hotel')">Retour</button>
    <button type="button" onclick="saveDestination()">Ajouter cette destination</button>
  </div>
</form>

<button onclick="finishCircuit()" style="display:none" id="finishBtn">Terminer le circuit</button>

<script>
let destinations = [];

function nextStep(nextId) {
  document.querySelector('.step.active').classList.remove('active');
  document.getElementById(nextId).classList.add('active');
}

function prevStep(prevId) {
  document.querySelector('.step.active').classList.remove('active');
  document.getElementById(prevId).classList.add('active');
}

function saveDestination() {
  const city = document.getElementById('city').value;
  const startDate = document.getElementById('startDate').value;
  const endDate = document.getElementById('endDate').value;
  const hotel = document.getElementById('hotel').value;
  const activities = Array.from(document.getElementById('activities').selectedOptions).map(opt => opt.text);

  const dest = { city, startDate, endDate, hotel, activities };
  destinations.push(dest);

  updateDestinationSummary();
  document.getElementById('travelForm').reset();
  document.querySelectorAll('.step').forEach(step => step.classList.remove('active'));
  document.getElementById('step-location').classList.add('active');
  document.getElementById('finishBtn').style.display = 'block';
}

function updateDestinationSummary() {
  const container = document.getElementById('destinations');
  container.innerHTML = '';
  destinations.forEach((dest, index) => {
    container.innerHTML += `<div class='destination-summary'>
      <strong>Destination ${index + 1} :</strong><br>
      ${dest.city} du ${dest.startDate} au ${dest.endDate}<br>
      Hôtel : ${dest.hotel}<br>
      Activités : ${dest.activities.join(', ')}
    </div>`;
  });
}

function finishCircuit() {
  alert("Votre circuit a été sauvegardé :\n" + JSON.stringify(destinations, null, 2));
  // Ici tu peux envoyer 'destinations' en PHP avec un fetch/ajax ou POST
}
</script>

</body>
</html>