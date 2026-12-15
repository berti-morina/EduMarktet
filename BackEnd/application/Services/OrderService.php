<?php

require_once __DIR__ . "/../../infrastructure/Models/index.php";

class OrderService
{
    private $orderModel;
    private $listingModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->listingModel = new ListingModel();
    }

    
    public function createOrders($userId, $listingIds)
    {
        if (empty($listingIds) || !is_array($listingIds)) {
            throw new Exception("Shporta është e zbrazët");
        }

        $groups = [];

        foreach (array_unique($listingIds) as $listingId) {
            $listing = $this->listingModel->findById($listingId);

            if (!$listing || $listing["listing_type"] !== "sale") {
                throw new Exception("Një nga materialet nuk është në shitje");
            }

            if ($listing["status"] !== "active") {
                throw new Exception("\"" . $listing["title"] . "\" nuk është më në dispozicion");
            }

            if ($listing["user_id"] == $userId) {
                throw new Exception("Nuk mund ta blini materialin tuaj");
            }

            $groups[$listing["user_id"]][] = $listing;
        }

        $orderIds = [];

        foreach ($groups as $listings) {
            $total = 0;
            $items = [];

            foreach ($listings as $listing) {
                $total += $listing["price"];
                $items[] = new OrderItem($listing["listing_id"], 1, $listing["price"]);
            }

            $order = new Order($userId, $total);
            $orderIds[] = $this->orderModel->create($order, $items);
        }

        return $orderIds;
    }

    public function getBuyerOrders($userId)
    {
        return $this->orderModel->findByBuyer($userId);
    }

    public function getSellerOrders($userId)
    {
        return $this->orderModel->findBySeller($userId);
    }

    public function cancelOrder($orderId, $userId)
    {
        $order = $this->getPendingOrder($orderId);

        if ($order["user_id"] != $userId && !$this->isSeller($orderId, $userId)) {
            throw new Exception("Nuk keni të drejtë për këtë porosi");
        }

        $this->orderModel->updateStatus($orderId, "cancelled");

        return true;
    }

    public function completeOrder($orderId, $userId)
    {
        $this->getPendingOrder($orderId);

        if (!$this->isSeller($orderId, $userId)) {
            throw new Exception("Vetëm shitësi mund ta përfundojë porosinë");
        }

        $this->orderModel->updateStatus($orderId, "completed");

        return true;
    }

    private function getPendingOrder($orderId)
    {
        $order = $this->orderModel->findById($orderId);

        if (!$order) {
            throw new Exception("Porosia nuk u gjet");
        }

        if ($order["status"] !== "pending") {
            throw new Exception("Porosia është mbyllur më parë");
        }

        return $order;
    }

    private function isSeller($orderId, $userId)
    {
        foreach ($this->orderModel->findItems($orderId) as $item) {
            if ($item["seller_id"] == $userId) {
                return true;
            }
        }

        return false;
    }
}
