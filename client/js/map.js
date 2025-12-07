let map;
let currentMapId = null;
let renameTitleInput;
let selectedMarkerId = null;

function initMap() {
  map = L.map('map').setView([55.751244, 37.618423], 10);
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19
  }).addTo(map);

  // Правый клик на карте для добавления метки
  map.on('contextmenu', async (e) => {
    if (!currentMapId) {
      alert('Выберите карту');
      return;
    }
    const title = prompt('Введите название метки:', 'Новый объект');
    if (!title || title.trim() === '') {
      return; // Не создаём, если отмена или пустое название
    }
    const marker = { lat: e.latlng.lat, lng: e.latlng.lng, title: title.trim() };
    await createMarker(currentMapId, marker);
    loadMarkers(currentMapId);
  });
}

async function loadMapsToSelect() {
  const data = await getMaps();
  const select = document.getElementById('mapsSelect');
  select.innerHTML = '';
  (data.maps || []).forEach(m => {
    const opt = document.createElement('option');
    opt.value = m.id;
    opt.text = m.title;
    select.appendChild(opt);
  });
  if (select.options.length > 0) {
    select.selectedIndex = 0;
    currentMapId = select.value;
    loadMarkers(currentMapId);
  }
}

async function loadMarkers(mapId) {
  const data = await getMarkers(mapId);
  map.eachLayer(layer => {
    if (layer instanceof L.Marker) map.removeLayer(layer);
  });
  (data.markers || []).forEach(m => {
    const marker = L.marker([m.lat, m.lng]).addTo(map);
    marker.bindPopup(m.title || '');

    // Клик по маркеру — показать название и выбрать для переименования
    marker.on('click', () => {
      selectedMarkerId = m.id;
      marker.openPopup();
      if (renameTitleInput) {
        renameTitleInput.disabled = false;
        renameTitleInput.value = m.title || '';
      }
      const renameBtn = document.getElementById('renameMarkerBtn');
      if (renameBtn) renameBtn.disabled = false;
      const deleteBtn = document.getElementById('deleteMarkerBtn');
      if (deleteBtn) deleteBtn.disabled = false;
    });
  });
}

document.addEventListener('DOMContentLoaded', () => {
  initMap();
  renameTitleInput = document.getElementById('renameTitle');
  document.getElementById('loadMaps').addEventListener('click', loadMapsToSelect);
  document.getElementById('mapsSelect').addEventListener('change', (e) => {
    currentMapId = e.target.value;
    loadMarkers(currentMapId);
  });

  const renameBtn = document.getElementById('renameMarkerBtn');
  if (renameBtn) {
    renameBtn.addEventListener('click', async () => {
      if (!selectedMarkerId) {
        alert('Сначала кликните по метке на карте, чтобы выбрать её.');
        return;
      }
      const newTitle = (renameTitleInput?.value || '').trim();
      if (!newTitle) {
        alert('Введите новое название метки.');
        return;
      }
      const resp = await renameMarker(selectedMarkerId, newTitle);
      if (resp && !resp.error) {
        await loadMarkers(currentMapId);
      } else {
        alert('Не удалось сохранить новое название метки');
      }
    });
  }

  const deleteBtn = document.getElementById('deleteMarkerBtn');
  if (deleteBtn) {
    deleteBtn.addEventListener('click', async () => {
      if (!selectedMarkerId) {
        alert('Сначала кликните по метке на карте, чтобы выбрать её.');
        return;
      }
      if (!confirm('Удалить эту метку?')) {
        return;
      }
      const resp = await deleteMarker(selectedMarkerId);
      if (resp && !resp.error) {
        selectedMarkerId = null;
        renameTitleInput.disabled = true;
        renameTitleInput.value = '';
        renameBtn.disabled = true;
        deleteBtn.disabled = true;
        await loadMarkers(currentMapId);
      } else {
        alert('Не удалось удалить метку');
      }
    });
  }
});
