function showTab(tabId) {
  document.querySelectorAll('.form-section').forEach(el => el.classList.remove('active'));
  document.querySelectorAll('.tab').forEach(el => el.classList.remove('active'));
  document.getElementById(tabId).classList.add('active');
  document.getElementById('tab-' + tabId).classList.add('active');
  localStorage.setItem('activeTab', tabId);
}

function showPopup(type, message) {
  const popup = document.getElementById('popup-message');
  popup.className = type;
  popup.textContent = message;
  popup.style.display = 'block';

  const timeout = setTimeout(() => {
    popup.style.display = 'none';
  }, 4000);

  popup.onclick = () => {
    popup.style.display = 'none';
    clearTimeout(timeout);
  };
}

window.onload = function () {
  const savedTab = localStorage.getItem('activeTab') || 'vol';
  showTab(savedTab);

  if (typeof popupMessage !== 'undefined' && popupMessage) {
    showPopup(popupType, popupMessage);
  }
};

let roomIndex = 1;
function addRoomBlock() {
  const container = document.getElementById('rooms-container');
  const div = document.createElement('div');
  div.className = 'room-block';
  div.innerHTML = `
    <hr>
    <label>Nombre total de chambres : <input type="number" name="rooms[${roomIndex}][total_room]" min="1" required></label><br>
    <label>Occupation max : <input type="number" name="rooms[${roomIndex}][room_occupancy]" min="1" required></label><br>
    <label>Nom de la chambre : <input type="text" name="rooms[${roomIndex}][room_name]" required></label><br>
    <label>Description : <input type="text" name="rooms[${roomIndex}][room_description]"></label><br>
    <label>Prix : <input type="number" name="rooms[${roomIndex}][room_price]" min="0" required></label><br>
    <button type="button" class="remove-room-btn" onclick="removeRoomBlock(this)">Supprimer ce type de chambre</button>
  `;
  container.appendChild(div);
  roomIndex++;
}

function removeRoomBlock(btn) {
  btn.parentNode.remove();
}


document.addEventListener('DOMContentLoaded', function() {
  // Départ
  const cityDepartSelect = document.getElementById('city_depart_id');
  const airportDepartSelect = document.getElementById('airport_depart_id');
  // Arrivée
  const cityArriveSelect = document.getElementById('city_arrive_id');
  const airportArriveSelect = document.getElementById('airport_arrive_id');

  function updateAirports(citySelect, airportSelect) {
    const cityId = citySelect.value;
    airportSelect.innerHTML = '';
    if (airportsByCity[cityId]) {
      airportsByCity[cityId].forEach(function(airport) {
        const opt = document.createElement('option');
        opt.value = airport.airport_id;
        opt.textContent = airport.airport_name;
        airportSelect.appendChild(opt);
      });
    } else {
      const opt = document.createElement('option');
      opt.value = '';
      opt.textContent = '-- Aucun aéroport --';
      airportSelect.appendChild(opt);
    }
  }

  cityDepartSelect.addEventListener('change', function() {
    updateAirports(cityDepartSelect, airportDepartSelect);
  });
  cityArriveSelect.addEventListener('change', function() {
    updateAirports(cityArriveSelect, airportArriveSelect);
  });

  // Initialisation si une ville est déjà sélectionnée
  updateAirports(cityDepartSelect, airportDepartSelect);
  updateAirports(cityArriveSelect, airportArriveSelect);
});

let timeslotIndex = 1; // Commence à 1 car 0 est déjà dans le HTML

function addTimeslotBlock() {
  const container = document.getElementById('timeslots-container');
  const index = timeslotIndex++;
  const block = document.createElement('div');
  block.className = 'timeslot-block';
  block.style.border = "1px solid #ccc";
  block.style.padding = "10px";
  block.style.margin = "10px 0";
  block.innerHTML = `
    <label>Jour de la semaine (0=Dim, 6=Sam) : <input type="number" name="timeslots[${index}][day_of_week]" min="0" max="6" required></label><br>
    <label>Heure de début : <input type="time" name="timeslots[${index}][start_time]" required></label><br>
    <label>Heure de fin : <input type="time" name="timeslots[${index}][end_time]"></label><br>
    <label>Durée (minutes) : <input type="number" name="timeslots[${index}][duration_minutes]"></label><br>
    <label>Capacité : <input type="number" name="timeslots[${index}][capacity]"></label><br>
    <label>Note : <input type="text" name="timeslots[${index}][note]"></label><br>
    <div style="clear:both"></div>
    <button type="button" class="remove-timeslot-btn" style="margin-top:10px;" onclick="removeTimeslotBlock(this)">Supprimer ce créneau</button>
  `;
  container.appendChild(block);
}

function removeTimeslotBlock(btn) {
  btn.parentNode.remove();
}