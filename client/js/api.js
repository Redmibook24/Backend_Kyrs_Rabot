const API_BASE = window.location.origin.replace(/:80$/, ':80') + '/api';

async function apiGet(path){
  const res = await fetch(path, { headers: { 'Accept': 'application/json' }});
  return res.json();
}

async function getMaps(){
  return apiGet('/api/maps');
}

async function getMarkers(mapId){
  return apiGet(`/api/maps/${mapId}/markers`);
}

async function postJSON(path, data){
  const res = await fetch(path, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
  });
  return res.json();
}

async function createMarker(mapId, marker){
  return postJSON(`/api/maps/${mapId}/markers`, marker);
}

async function renameMarker(markerId, title){
  return postJSON(`/api/markers/${markerId}/rename`, { title });
}

async function deleteMarker(markerId){
  const res = await fetch(`/api/markers/${markerId}`, {
    method: 'DELETE',
    headers: { 'Accept': 'application/json' }
  });
  return res.json();
}