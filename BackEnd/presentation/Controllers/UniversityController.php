<?php

require_once __DIR__ . "/../../application/Services/UniversityService.php";

class UniversityController
{
    private $universityService;

    public function __construct()
    {
        $this->universityService = new UniversityService();
    }

    public function getAll()
    {
        return $this->universityService->getAll();
    }

    public function create($data)
    {
        return $this->universityService->create(
            $data["name"] ?? "",
            $data["city"] ?? "",
            $data["country"] ?? "",
            $data["address"] ?? ""
        );
    }

    public function update($id, $data)
    {
        return $this->universityService->update(
            $id,
            $data["name"] ?? "",
            $data["city"] ?? "",
            $data["country"] ?? "",
            $data["address"] ?? ""
        );
    }

    public function delete($id)
    {
        return $this->universityService->delete($id);
    }

    public function getMine($userId)
    {
        return $this->universityService->getUserUniversities($userId);
    }

    public function setMine($userId, $data)
    {
        return $this->universityService->setUserUniversities($userId, $data["university_ids"] ?? []);
    }
}
