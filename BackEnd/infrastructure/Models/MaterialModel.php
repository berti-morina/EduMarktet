<?php

require_once __DIR__ . "/../Database/database.php";
require_once __DIR__ . "/../../domain/Entity/Material.php";

class MaterialModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function create(Material $material)
    {
        $sql = "INSERT INTO materials
                (user_id, category_id, university_id, title, description, type,
                 material_condition, faculty, image, published_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $material->getUserId(),
            $material->getCategoryId(),
            $material->getUniversityId(),
            $material->getTitle(),
            $material->getDescription(),
            $material->getType(),
            $material->getMaterialCondition(),
            $material->getFaculty(),
            $material->getImage(),
            $material->getPublishedAt()
        ]);

        return $this->db->lastInsertId();
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM materials WHERE material_id = ?");
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }
}
