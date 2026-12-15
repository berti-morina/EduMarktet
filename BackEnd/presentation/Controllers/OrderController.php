<?php

require_once __DIR__ . "/../../application/Services/OrderService.php";

class OrderController
{
    private $orderService;

    public function __construct()
    {
        $this->orderService = new OrderService();
    }

    public function create($userId, $data)
    {
        return $this->orderService->createOrders($userId, $data["listing_ids"] ?? []);
    }

    public function getMine($userId)
    {
        return $this->orderService->getBuyerOrders($userId);
    }

    public function getSales($userId)
    {
        return $this->orderService->getSellerOrders($userId);
    }

    public function cancel($orderId, $userId)
    {
        return $this->orderService->cancelOrder($orderId, $userId);
    }

    public function complete($orderId, $userId)
    {
        return $this->orderService->completeOrder($orderId, $userId);
    }
}
