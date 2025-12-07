<?php
class MapModel extends Model {
    public function all() {
        $stmt = $this->db->query("SELECT * FROM maps ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM maps WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO maps (title, description, slug, center_lat, center_lng, zoom) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['title'],
            $data['description'] ?? null,
            $data['slug'] ?? null,
            $data['center_lat'] ?? 0,
            $data['center_lng'] ?? 0,
            $data['zoom'] ?? 10
        ]);
        return $this->find($this->db->lastInsertId());
    }
}
