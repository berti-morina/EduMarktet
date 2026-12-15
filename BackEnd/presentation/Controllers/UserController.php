
<?php

require_once __DIR__ . "/../../application/Services/UserService.php";

class UserController
{
    private $userService;

    public function __construct()
    {
        $this->userService = new UserService();
    }

    private function formatUser($user)
    {
        return [
            "user_id" => $user->getId(),
            "name" => $user->getName(),
            "surname" => $user->getSurname(),
            "email" => $user->getEmail(),
            "telephone_number" => $user->getTelephoneNumber(),
            "role" => $user->getRole()
        ];
    }

    
    public function create($data)
    {
        $user = $this->userService->createUser(
            $data["name"] ?? "",
            $data["surname"] ?? "",
            $data["email"] ?? "",
            $data["password"] ?? "",
            $data["telephone_number"] ?? ""
        );

        return $this->formatUser($user);
    }

    
    public function getAll()
    {
        $users = $this->userService->getAllUsers();

        $result = [];

        foreach ($users as $user) {
            $result[] = $this->formatUser($user);
        }

        return $result;
    }

    
    public function getById($id)
    {
        $user = $this->userService->getUserById($id);

        return $this->formatUser($user);
    }

    
    public function update($id, $data)
    {
        $user = $this->userService->updateUser(
            $id,
            $data["name"] ?? "",
            $data["surname"] ?? "",
            $data["email"] ?? "",
            $data["telephone_number"] ?? "",
            $data["password"] ?? ""
        );

        return $this->formatUser($user);
    }

    
    public function delete($id)
    {
        return $this->userService->deleteUser($id);
    }
}
