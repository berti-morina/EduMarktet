<?php

require_once __DIR__ . "/../Database/database.php";
require_once __DIR__ . "/../../domain/Entity/University.php";

class UniversityModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function findAll()
    {
        $stmt = $this->db->query("SELECT * FROM universities ORDER BY name");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(University $university)
    {
        $sql = "INSERT INTO universities (name, city, country, address) VALUES (?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $university->getName(),
            $university->getCity(),
            $university->getCountry(),
            $university->getAddress()
        ]);

        return $this->db->lastInsertId();
    }

    public function update($id, University $university)
    {
        $sql = "UPDATE universities SET name = ?, city = ?, country = ?, address = ? WHERE university_id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $university->getName(),
            $university->getCity(),
            $university->getCountry(),
            $university->getAddress(),
            $id
        ]);

        return true;
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM universities WHERE university_id = ?");
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }

    public function findByUser($userId)
    {
        $sql = "SELECT un.* FROM universities un
                JOIN user_universities uu ON uu.university_id = un.university_id
                WHERE uu.user_id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function setForUser($userId, $universityIds)
    {
        $stmt = $this->db->prepare("DELETE FROM user_universities WHERE user_id = ?");
        $stmt->execute([$userId]);

        $stmt = $this->db->prepare("INSERT INTO user_universities (user_id, university_id) VALUES (?, ?)");

        foreach ($universityIds as $universityId) {
            $stmt->execute([$userId, $universityId]);
        }
    }
}
