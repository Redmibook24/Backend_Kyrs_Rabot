<?php
class GeoJsonService {
    // Преобразует маркеры в GeoJSON FeatureCollection
    public static function markersToGeoJson(array $markers) {
        $features = [];
        foreach ($markers as $m) {
            $props = isset($m['properties']) && $m['properties'] ? json_decode($m['properties'], true) : [];
            $features[] = [
                'type' => 'Feature',
                'properties' => array_merge([
                    'id' => (int)$m['id'],
                    'title' => $m['title'],
                    'description' => $m['description']
                ], $props),
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => [(float)$m['lng'], (float)$m['lat']]
                ]
            ];
        }
        return [
            'type' => 'FeatureCollection',
            'features' => $features
        ];
    }
}
