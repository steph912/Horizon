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
