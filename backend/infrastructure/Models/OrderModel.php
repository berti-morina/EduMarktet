<?php

require_once __DIR__ . "/../Database/database.php";
require_once __DIR__ . "/../../domain/Entity/Order.php";
require_once __DIR__ . "/../../domain/Entity/OrderItem.php";

class OrderModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Porosia ruhet bashke me artikujt e saj
    public function create(Order $order, $items)
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare("INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, ?)");
            $stmt->execute([$order->getUserId(), $order->getTotalPrice(), $order->getStatus()]);

            $orderId = $this->db->lastInsertId();

            $stmt = $this->db->prepare("INSERT INTO order_items (order_id, listing_id, quantity, price_at_moment)
                                        VALUES (?, ?, ?, ?)");
            $reserve = $this->db->prepare("UPDATE listings SET status = 'reserved' WHERE listing_id = ?");

            foreach ($items as $item) {
                $stmt->execute([$orderId, $item->getListingId(), $item->getQuantity(), $item->getPriceAtMoment()]);
                $reserve->execute([$item->getListingId()]);
            }

            $this->db->commit();

            return $orderId;

        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function findById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE order_id = ?");
        $stmt->execute([$id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function findItems($orderId)
    {
        $sql = "SELECT oi.*, l.title, l.user_id AS seller_id, u.name AS seller_name, u.surname AS seller_surname
                FROM order_items oi
                JOIN listings l ON l.listing_id = oi.listing_id
                JOIN users u ON u.user_id = l.user_id
                WHERE oi.order_id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Porosite qe i ka bere bleresi
    public function findByBuyer($userId)
    {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_id DESC");
        $stmt->execute([$userId]);

        return $this->withItems($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    // Porosite qe permbajne shpalljet e ketij shitesi
    public function findBySeller($userId)
    {
        $sql = "SELECT DISTINCT o.*, u.name AS buyer_name, u.surname AS buyer_surname,
                       u.email AS buyer_email, u.telephone_number AS buyer_phone
                FROM orders o
                JOIN order_items oi ON oi.order_id = o.order_id
                JOIN listings l ON l.listing_id = oi.listing_id
                JOIN users u ON u.user_id = o.user_id
                WHERE l.user_id = ?
                ORDER BY o.order_id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);

        return $this->withItems($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public function updateStatus($orderId, $status)
    {
        $stmt = $this->db->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
        $stmt->execute([$status, $orderId]);

        // shpalljet: e perfunduar -> closed, e anuluar -> active perseri
        $listingStatus = $status === "completed" ? "closed" : "active";

        $stmt = $this->db->prepare("UPDATE listings SET status = ?
                                    WHERE listing_id IN (SELECT listing_id FROM order_items WHERE order_id = ?)");
        $stmt->execute([$listingStatus, $orderId]);
    }

    private function withItems($orders)
    {
        foreach ($orders as &$order) {
            $order["items"] = $this->findItems($order["order_id"]);
        }

        return $orders;
    }
}
