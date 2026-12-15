<?php

require_once __DIR__ . "/setup.php";
require_once __DIR__ . "/../Controllers/ExchangeRequestController.php";

$exchangeController = new ExchangeRequestController();

try {

    $userId = requireLogin();

    if ($action === "create") {
        $result = $exchangeController->create($userId, $data);
    }


    elseif ($action === "received") {
        $result = $exchangeController->getReceived($userId);
    }

    elseif ($action === "sent") {
        $result = $exchangeController->getSent($userId);
    }

    elseif ($action === "accept") {
        $result = $exchangeController->accept(requireId($id), $userId);
    }

    elseif ($action === "reject") {
        $result = $exchangeController->reject(requireId($id), $userId);
    }

    else {
        throw new Exception("Invalid action");
    }

    sendSuccess($result);

} catch (Throwable $e) {
    sendError($e);
}
