<?php

require_once __DIR__ . "/../../infrastructure/Models/index.php";

class MessageService
{
    private $messageModel;
    private $userModel;

    public function __construct()
    {
        $this->messageModel = new MessageModel();
        $this->userModel = new UserModel();
    }

    public function sendMessage($senderId, $receiverId, $content)
    {
        $content = trim($content);

        if (empty($content)) {
            throw new Exception("Mesazhi nuk mund të jetë i zbrazët");
        }

        if (!$this->userModel->findById($receiverId)) {
            throw new Exception("Marrësi nuk u gjet");
        }

        if ($receiverId == $senderId) {
            throw new Exception("Nuk mund t'i dërgoni mesazh vetes");
        }

        $message = new Message($senderId, $receiverId, $content, date("Y-m-d"), date("H:i:s"));

        return $this->messageModel->create($message);
    }

    public function contactAdmin($senderId, $reason, $content)
    {
        $adminId = $this->messageModel->findAdminId();

        if (!$adminId) {
            throw new Exception("Nuk ka administrator për momentin");
        }

        if (empty(trim($content))) {
            throw new Exception("Shkruani mesazhin");
        }

        $allowedReasons = [
            "Raportim problemi / Ndihmë teknike",
            "Sugjerim për platformën",
            "Pyetje rreth llogarisë",
            "Raporto shpallje",
            "Tjetër"
        ];

        if (!in_array($reason, $allowedReasons)) {
            throw new Exception("Zgjidhni një arsye nga lista.");
        }

        if (mb_strlen(trim($content)) < 10) {
            throw new Exception("Mesazhi duhet të ketë të paktën 10 karaktere.");
        }

        if (mb_strlen(trim($content)) > 1000) {
            throw new Exception("Mesazhi mund të ketë më së shumti 1000 karaktere.");
        }

        if (!preg_match('/[A-Za-zËëÇç]/u', $content)) {
            throw new Exception("Mesazhi duhet të përmbajë tekst, jo vetëm numra ose simbole.");
        }

        return $this->sendMessage($senderId, $adminId, "[" . $reason . "] " . $content);
    }

    public function getContactMessages()
    {
        return $this->messageModel->findContactMessages();
    }

    public function getMessages($userId)
    {
        return $this->messageModel->findByUser($userId);
    }

    public function getUserName($userId)
    {
        $user = $this->userModel->findById($userId);

        if (!$user) {
            throw new Exception("Përdoruesi nuk u gjet");
        }

        return [
            "user_id" => $user->getId(),
            "name" => $user->getName(),
            "surname" => $user->getSurname()
        ];
    }
}
