<?php

require_once __DIR__ . "/setup.php";
require_once __DIR__ . "/../Controllers/ListingController.php";

$listingController = new ListingController();

try {

    if ($action === "listings") {
        $result = $listingController->getAll($_GET);
    }

    elseif ($action === "listing") {
        $result = $listingController->getById(requireId($id));
    }

    elseif ($action === "stats") {
        $result = $listingController->stats();
    }

    elseif ($action === "myListings") {
        $result = $listingController->getMine(requireLogin());
    }

    elseif ($action === "create") {
        $result = $listingController->create(requireLogin(), $data);
    }

    elseif ($action === "close") {
        $result = $listingController->close(requireId($id), requireLogin(), $_SESSION["role"]);
    }

    elseif ($action === "delete") {
        requireAdmin();
        $result = $listingController->delete(requireId($id));
    }

    else {
        throw new Exception("Invalid action");
    }

    sendSuccess($result);

} catch (Throwable $e) {
    sendError($e);
}
