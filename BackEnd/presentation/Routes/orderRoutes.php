<?php

require_once __DIR__ . "/setup.php";
require_once __DIR__ . "/../Controllers/OrderController.php";

$orderController = new OrderController();

try {

    $userId = requireLogin();

  
    if ($action === "create") {
        $result = $orderController->create($userId, $data);
    }

   
    elseif ($action === "myOrders") {
        $result = $orderController->getMine($userId);
    }

 
    elseif ($action === "sales") {
        $result = $orderController->getSales($userId);
    }

    
    elseif ($action === "cancel") {
        $result = $orderController->cancel(requireId($id), $userId);
    }

  
    elseif ($action === "complete") {
        $result = $orderController->complete(requireId($id), $userId);
    }

    else {
        throw new Exception("Invalid action");
    }

    sendSuccess($result);

} catch (Throwable $e) {
    sendError($e);
}
