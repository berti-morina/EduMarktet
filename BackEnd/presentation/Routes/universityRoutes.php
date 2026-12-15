<?php

require_once __DIR__ . "/setup.php";
require_once __DIR__ . "/../Controllers/UniversityController.php";

$universityController = new UniversityController();

try {

    if ($action === "universities") {
        $result = $universityController->getAll();
    }

    elseif ($action === "mine") {
        $result = $universityController->getMine(requireLogin());
    }

    elseif ($action === "setMine") {
        $result = $universityController->setMine(requireLogin(), $data);
    }

    elseif ($action === "create") {
        requireAdmin();
        $result = $universityController->create($data);
    }

    elseif ($action === "update") {
        requireAdmin();
        $result = $universityController->update(requireId($id), $data);
    }

    elseif ($action === "delete") {
        requireAdmin();
        $result = $universityController->delete(requireId($id));
    }

    else {
        throw new Exception("Invalid action");
    }

    sendSuccess($result);

} catch (Throwable $e) {
    sendError($e);
}
