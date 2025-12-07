<?php
class MapService {
    private $mapModel;
    private $markerModel;

    public function __construct() {
        $this->mapModel = new MapModel();
        $this->markerModel = new MarkerModel();
    }

    public function listMaps() {
        return $this->mapModel->all();
    }

    public function getMap($id) {
        return $this->mapModel->find($id);
    }

    public function createMap(array $data) {
        // можно добавить логику slug-генерации
        if (empty($data['slug']) && !empty($data['title'])) {
            $data['slug'] = $this->slugify($data['title']);
        }
        return $this->mapModel->create($data);
    }

    public function listMarkers($mapId) {
        return $this->markerModel->allByMap($mapId);
    }

    public function createMarker($mapId, array $marker) {
        return $this->markerModel->create($mapId, $marker);
    }

    private function slugify($text) {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);
        if (empty($text)) return 'n-a';
        return $text;
    }
}
