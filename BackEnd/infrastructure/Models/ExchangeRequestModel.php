<?php

require_once __DIR__ . "/../Database/database.php";
require_once __DIR__ . "/../../domain/Entity/ExchangeRequest.php";

class ExchangeRequestModel
{
    private $db;

    private $select = "SELECT er.*, l.title AS listing_title, l.user_id AS owner_id,
                              m.title AS offered_title, m.material_condition AS offered_condition,
                              u.name AS user_name, u.surname AS user_surname, u.email AS user_email,
                              o.name AS owner_name, o.surname AS owner_surname
                       FROM exchange_requests er
                       JOIN listings l ON l.listing_id = er.listing_id
                       JOIN materials m ON m.material_id = er.material_id
                       JOIN users u ON u.user_id = er.user_id
                       JOIN users o ON o.user_id = l.user_id";

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function create(ExchangeRequest $request)
    {
        $sql = "INSERT INTO exchange_requests (listing_id, user_id, material_id, request_date, description, status)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $request->getListingId(),
            $request->getUserId(),
            $request->getMaterialId(),
            $request->getRequestDate(),
            $request->getDescription(),
            $request->getStatus()
        ]);

        return $this->db->lastInsertId();
    }

    public function findById($id)
    {
        $stmt = $this->db->prepare($this->select . " WHERE er.request_id = ?");
        $stmt->execute([$id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    // Kerkesat qe i ka marre pronari i shpalljes
    public function findReceived($userId)
    {
        $stmt = $this->db->prepare($this->select . " WHERE l.user_id = ? ORDER BY er.request_id DESC");
        $stmt->execute([$userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Kerkesat qe i ka derguar useri
    public function findSent($userId)
    {
        $stmt = $this->db->prepare($this->select . " WHERE er.user_id = ? ORDER BY er.request_id DESC");
        $stmt->execute([$userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status)
    {
        $stmt = $this->db->prepare("UPDATE exchange_requests SET status = ? WHERE request_id = ?");
        $stmt->execute([$status, $id]);
    }
}
