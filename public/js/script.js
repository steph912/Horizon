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