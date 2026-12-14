<?php

require_once __DIR__ . "/../Database/database.php";
require_once __DIR__ . "/../../domain/Entity/User.php";

class UserModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function create(User $user)
    {
        $sql = "INSERT INTO users
                (name, surname, email, password, telephone_number, role)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $user->getName(),
            $user->getSurname(),
            $user->getEmail(),
            $user->getPassword(),
            $user->getTelephoneNumber(),
            $user->getRole()
        ]);

        return $this->findById($this->db->lastInsertId());
    }

    public function findAll()
    {
        $sql = "SELECT * FROM users";

        $stmt = $this->db->query($sql);

        $users = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $users[] = $this->mapUser($row);
        }

        return $users;
    }

    public function findById($id)
    {
        $sql = "SELECT * FROM users WHERE user_id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return $this->mapUser($row);
    }

    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return $this->mapUser($row);
    }

    public function update(User $user)
    {
        $sql = "UPDATE users SET
                name = ?,
                surname = ?,
                email = ?,
                password = ?,
                telephone_number = ?,
                role = ?
                WHERE user_id = ?";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $user->getName(),
            $user->getSurname(),
            $user->getEmail(),
            $user->getPassword(),
            $user->getTelephoneNumber(),
            $user->getRole(),
            $user->getId()
        ]);

        return $this->findById($user->getId());
    }

    public function delete($id)
    {
        $sql = "DELETE FROM users WHERE user_id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }

    private function mapUser($row)
    {
        return new User(
            $row["name"],
            $row["surname"],
            $row["email"],
            $row["password"],
            $row["telephone_number"],
            $row["role"],
            $row["user_id"]
        );
    }
}