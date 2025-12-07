<?php
class MapController extends Controller {
    private $mapModel;
    private $markerModel;

    public function __construct() {
        $this->mapModel = new MapModel();
        $this->markerModel = new MarkerModel();
    }

    public function list() {
        $maps = $this->mapModel->all();
        $this->json(['maps' => $maps]);
    }

    public function get($id) {
        $map = $this->mapModel->find($id);
        if (!$map) {
            $this->json(['error' => 'Map not found'], 404);
            return;
        }
        $this->json(['map' => $map]);
    }

    public function create() {
        $input = $this->inputJson();
        if (!isset($input['title'])) {
            $this->json(['error' => 'title required'], 422);
            return;
        }
        $map = $this->mapModel->create($input);
        $this->json(['map' => $map], 201);
    }

    public function markers($mapId) {
        $markers = $this->markerModel->allByMap($mapId);
        $this->json(['markers' => $markers]);
    }

    public function createMarker($mapId) {
        $input = $this->inputJson();
        if (!isset($input['lat']) || !isset($input['lng'])) {
            $this->json(['error' => 'lat and lng required'], 422);
            return;
        }
        $id = $this->markerModel->create($mapId, $input);
        $this->json(['marker_id' => $id], 201);
    }

    // POST /api/markers/{id}/rename { title }
    public function renameMarker(int $markerId): void {
        $input = $this->inputJson();
        $title = isset($input['title']) ? trim((string)$input['title']) : '';
        if ($title === '') {
            $this->json(['error' => 'title required'], 422);
            return;
        }

        $this->markerModel->updateTitle($markerId, $title);
        $updated = $this->markerModel->find($markerId);
        $this->json(['marker' => $updated ?? ['id' => $markerId, 'title' => $title]]);
    }

    // DELETE /api/markers/{id}
    public function deleteMarker(int $markerId): void {
        $marker = $this->markerModel->find($markerId);
        if (!$marker) {
            $this->json(['error' => 'Marker not found'], 404);
            return;
        }

        $this->markerModel->delete($markerId);
        $this->json(['message' => 'Marker deleted']);
    }
}
