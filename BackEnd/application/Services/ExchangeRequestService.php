<?php

require_once __DIR__ . "/../../infrastructure/Models/index.php";

class ExchangeRequestService
{
    private $requestModel;
    private $listingModel;
    private $materialModel;

    public function __construct()
    {
        $this->requestModel = new ExchangeRequestModel();
        $this->listingModel = new ListingModel();
        $this->materialModel = new MaterialModel();
    }

    public function createRequest($userId, $data)
    {
        $listing = $this->listingModel->findById($data["listing_id"] ?? 0);
        $offeredTitle = trim($data["offered_title"] ?? "");
        $description = trim($data["description"] ?? "");

        if (!$listing || $listing["listing_type"] !== "exchange" || $listing["status"] !== "active") {
            throw new Exception("Kjo shpallje nuk është për shkëmbim");
        }

        if ($listing["user_id"] == $userId) {
            throw new Exception("Nuk mund të dërgoni kërkesë për shpalljen tuaj");
        }

        if (empty($offeredTitle)) {
            throw new Exception("Shkruani materialin që ofroni");
        }

        $today = date("Y-m-d");

        // Materiali qe ofrohet ne kerkese (i zoteruar nga studenti)
        $material = new Material(
            $userId,
            null,
            null,
            $offeredTitle,
            $description,
            "Libër",
            $data["offered_condition"] ?? "E përdorur",
            "",
            null,
            $today
        );

        $materialId = $this->materialModel->create($material);

        $request = new ExchangeRequest($listing["listing_id"], $userId, $materialId, $today, $description);

        return $this->requestModel->create($request);
    }

    public function getReceived($userId)
    {
        return $this->requestModel->findReceived($userId);
    }

    public function getSent($userId)
    {
        return $this->requestModel->findSent($userId);
    }

    public function answerRequest($requestId, $userId, $accept)
    {
        $request = $this->requestModel->findById($requestId);

        if (!$request) {
            throw new Exception("Kërkesa nuk u gjet");
        }

        if ($request["owner_id"] != $userId) {
            throw new Exception("Vetëm pronari i shpalljes mund të përgjigjet");
        }

        if ($request["status"] !== "pending") {
            throw new Exception("Kësaj kërkese i jeni përgjigjur më parë");
        }

        if ($accept) {
            $this->requestModel->updateStatus($requestId, "accepted");
            $this->listingModel->updateStatus($request["listing_id"], "closed");
        } else {
            $this->requestModel->updateStatus($requestId, "rejected");
        }

        return true;
    }
}
