<?php

require_once __DIR__ . "/../Database/database.php";
require_once __DIR__ . "/../../domain/Entity/Category.php";

class CategoryModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function findAll()
    {
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY name");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(Category $category)
    {
        $stmt = $this->db->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $stmt->execute([$category->getName(), $category->getDescription()]);

        return $this->db->lastInsertId();
    }

    public function update($id, Category $category)
    {
        $stmt = $this->db->prepare("UPDATE categories SET name = ?, description = ? WHERE category_id = ?");
        $stmt->execute([$category->getName(), $category->getDescription(), $id]);

        return true;
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE category_id = ?");
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }
}
