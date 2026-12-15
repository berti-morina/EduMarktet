<?php

require_once __DIR__ . "/setup.php";
require_once __DIR__ . "/../Controllers/CategoryController.php";

$categoryController = new CategoryController();

try {

    if ($action === "categories") {
        $result = $categoryController->getAll();
    }

    elseif ($action === "create") {
        requireAdmin();
        $result = $categoryController->create($data);
    }

    elseif ($action === "update") {
        requireAdmin();
        $result = $categoryController->update(requireId($id), $data);
    }

    elseif ($action === "delete") {
        requireAdmin();
        $result = $categoryController->delete(requireId($id));
    }

    else {
        throw new Exception("Invalid action");
    }

    sendSuccess($result);

} catch (Throwable $e) {
    sendError($e);
}
