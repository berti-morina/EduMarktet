
<?php

require_once __DIR__ . "/../../infrastructure/Models/index.php";
require_once __DIR__ . "/../../domain/Entity/User.php";

class UserService
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function createUser($name, $surname, $email, $password, $telephone_number)
    {
        if (empty($name) || empty($surname) || empty($email) ||
            empty($password) || empty($telephone_number)) {
            throw new Exception("All fields are required");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email address");
        }

        if (strlen($password) < 8) {
            throw new Exception("Password must be at least 8 characters");
        }

        // VALIDIMI ME REGEX (njesoj si ne script.js)
        if (!preg_match('/^[A-Za-zËëÇç]{3,}$/u', $name)) {
            throw new Exception("Emri duhet të ketë të paktën 3 shkronja (vetëm shkronja).");
        }

        if (!preg_match('/^[A-Za-zËëÇç]{3,}$/u', $surname)) {
            throw new Exception("Mbiemri duhet të ketë të paktën 3 shkronja (vetëm shkronja).");
        }

        if (!preg_match('/^\+?\d{7,15}$/', str_replace(' ', '', $telephone_number))) {
            throw new Exception("Numri i telefonit duhet të ketë 7 deri në 15 shifra.");
        }

        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $password)) {
            throw new Exception("Fjalëkalimi duhet të ketë të paktën 8 karaktere, një shkronjë të vogël, një të madhe, një numër dhe një simbol.");
        }

        if ($this->userModel->findByEmail($email)) {
            throw new Exception("Email already exists");
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $user = new User(
            $name,
            $surname,
            $email,
            $hashedPassword,
            $telephone_number,
            "student"
        );

        return $this->userModel->create($user);
    }

    public function getAllUsers()
    {
        return $this->userModel->findAll();
    }

    public function getUserById($id)
    {
        $user = $this->userModel->findById($id);

        if (!$user) {
            throw new Exception("User not found");
        }

        return $user;
    }
    
public function loginUser($email, $password)
{
    if (empty($email) || empty($password)) {
        throw new Exception("Email and password are required");
    }

    // VALIDIMI I EMAIL-IT
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Ju lutem shkruani një email valid.");
    }

    $user = $this->userModel->findByEmail($email);

    if (!$user || !password_verify($password, $user->getPassword())) {
        throw new Exception("Invalid email or password");
    }

    return $user;
}

    public function updateUser($id, $name, $surname, $email, $telephone_number, $password = "")
    {
        $existingUser = $this->getUserById($id);

        if (empty($name) || empty($surname) || empty($email) ||
            empty($telephone_number)) {
            throw new Exception("All fields are required");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email address");
        }

        $emailUser = $this->userModel->findByEmail($email);

        if ($emailUser && $emailUser->getId() != $id) {
            throw new Exception("Email already exists");
        }

        if (!empty($password)) {
            if (strlen($password) < 8) {
                throw new Exception("Password must be at least 8 characters");
            }

            $password = password_hash($password, PASSWORD_DEFAULT);
        } else {
            $password = $existingUser->getPassword();
        }

        $user = new User(
            $name,
            $surname,
            $email,
            $password,
            $telephone_number,
            $existingUser->getRole(),
            $id
        );

        return $this->userModel->update($user);
    }

    public function deleteUser($id)
    {
        $this->getUserById($id);

        return $this->userModel->delete($id);
    }
}
