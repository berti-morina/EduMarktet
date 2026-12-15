<?php

require_once __DIR__ . "/../../infrastructure/Models/index.php";

class CategoryService
{
    private $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function getAll()
    {
        return $this->categoryModel->findAll();
    }

    public function create($name, $description)
    {
        if (empty($name)) {
            throw new Exception("Emri i kategorisë është i detyrueshëm");
        }

        $category = new Category($name, $description);

        return $this->categoryModel->create($category);
    }

    public function update($id, $name, $description)
    {
        if (empty($name)) {
            throw new Exception("Emri i kategorisë është i detyrueshëm");
        }

        $category = new Category($name, $description);

        return $this->categoryModel->update($id, $category);
    }

    public function delete($id)
    {
        if (!$this->categoryModel->delete($id)) {
            throw new Exception("Kategoria nuk u gjet");
        }

        return true;
    }
}
