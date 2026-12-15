<?php

require_once __DIR__ . "/../../application/Services/CategoryService.php";

class CategoryController
{
    private $categoryService;

    public function __construct()
    {
        $this->categoryService = new CategoryService();
    }

    public function getAll()
    {
        return $this->categoryService->getAll();
    }

    public function create($data)
    {
        return $this->categoryService->create($data["name"] ?? "", $data["description"] ?? "");
    }

    public function update($id, $data)
    {
        return $this->categoryService->update($id, $data["name"] ?? "", $data["description"] ?? "");
    }

    public function delete($id)
    {
        return $this->categoryService->delete($id);
    }
}
