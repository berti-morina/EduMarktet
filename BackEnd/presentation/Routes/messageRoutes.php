<?php

require_once __DIR__ . "/setup.php";
require_once __DIR__ . "/../Controllers/MessageController.php";

$messageController = new MessageController();

try {

    $userId = requireLogin();

    if ($action === "messages") {
        $result = $messageController->getMine($userId);
    }

    elseif ($action === "send") {
        $result = $messageController->send($userId, $data);
    }

    elseif ($action === "contact") {
        $result = $messageController->contact($userId, $data);
    }

    elseif ($action === "contactMessages") {
        requireAdmin();
        $result = $messageController->getContactMessages();
    }

    elseif ($action === "user") {
        $result = $messageController->getUser(requireId($id));
    }

    else {
        throw new Exception("Invalid action");
    }

    sendSuccess($result);

} catch (Throwable $e) {
    sendError($e);
}
