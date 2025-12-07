<?php
class MarkerModel extends Model {
    public function allByMap($mapId) {
        $stmt = $this->db->prepare("SELECT * FROM markers WHERE map_id = ?");
        $stmt->execute([$mapId]);
        return $stmt->fetchAll();
    }

    public function create($mapId, $data) {
        $stmt = $this->db->prepare("INSERT INTO markers (map_id, title, description, lat, lng, properties) VALUES (?, ?, ?, ?, ?, ?)");
        $props = isset($data['properties']) ? json_encode($data['properties'], JSON_UNESCAPED_UNICODE) : null;
        $stmt->execute([
            $mapId,
            $data['title'] ?? null,
            $data['description'] ?? null,
            $data['lat'],
            $data['lng'],
            $props
        ]);
        return $this->db->lastInsertId();
    }

    public function updateTitle(int $id, string $title): void {
        $stmt = $this->db->prepare("UPDATE markers SET title = ? WHERE id = ?");
        $stmt->execute([$title, $id]);
    }

    public function find(int $id) {
        $stmt = $this->db->prepare("SELECT * FROM markers WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM markers WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
