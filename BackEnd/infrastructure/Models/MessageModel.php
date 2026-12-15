<?php

require_once __DIR__ . "/../Database/database.php";
require_once __DIR__ . "/../../domain/Entity/Message.php";

class MessageModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function create(Message $message)
    {
        $sql = "INSERT INTO messages (sender_id, receiver_id, content, sent_date, sent_time)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $message->getSenderId(),
            $message->getReceiverId(),
            $message->getContent(),
            $message->getSentDate(),
            $message->getSentTime()
        ]);

        return $this->db->lastInsertId();
    }

    public function findByUser($userId)
    {
        $sql = "SELECT msg.*,
                       s.name AS sender_name, s.surname AS sender_surname, s.role AS sender_role,
                       r.name AS receiver_name, r.surname AS receiver_surname, r.role AS receiver_role
                FROM messages msg
                JOIN users s ON s.user_id = msg.sender_id
                JOIN users r ON r.user_id = msg.receiver_id
                WHERE msg.sender_id = ? OR msg.receiver_id = ?
                ORDER BY msg.sent_date, msg.sent_time, msg.message_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public function findContactMessages()
    {
        $sql = "SELECT msg.*,
                       s.name AS sender_name, s.surname AS sender_surname, s.email AS sender_email
                FROM messages msg
                JOIN users s ON s.user_id = msg.sender_id
                JOIN users r ON r.user_id = msg.receiver_id
                WHERE r.role = 'admin' AND s.role <> 'admin' AND msg.content LIKE '[%'
                ORDER BY msg.sent_date DESC, msg.sent_time DESC, msg.message_id DESC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAdminId()
    {
        return $this->db->query("SELECT user_id FROM users WHERE role = 'admin' ORDER BY user_id LIMIT 1")->fetchColumn();
    }
}
