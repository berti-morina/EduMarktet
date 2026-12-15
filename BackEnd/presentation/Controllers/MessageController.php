<?php

require_once __DIR__ . "/../../application/Services/MessageService.php";

class MessageController
{
    private $messageService;

    public function __construct()
    {
        $this->messageService = new MessageService();
    }

    public function send($userId, $data)
    {
        return $this->messageService->sendMessage($userId, $data["receiver_id"] ?? 0, $data["content"] ?? "");
    }

    public function contact($userId, $data)
    {
        return $this->messageService->contactAdmin($userId, $data["reason"] ?? "Tjetër", $data["content"] ?? "");
    }

    public function getContactMessages()
    {
        return $this->messageService->getContactMessages();
    }

    public function getMine($userId)
    {
        return $this->messageService->getMessages($userId);
    }

    public function getUser($id)
    {
        return $this->messageService->getUserName($id);
    }
}
