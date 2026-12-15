<?php

require_once __DIR__ . "/../../application/Services/ExchangeRequestService.php";

class ExchangeRequestController
{
    private $requestService;

    public function __construct()
    {
        $this->requestService = new ExchangeRequestService();
    }

    public function create($userId, $data)
    {
        return $this->requestService->createRequest($userId, $data);
    }

    public function getReceived($userId)
    {
        return $this->requestService->getReceived($userId);
    }

    public function getSent($userId)
    {
        return $this->requestService->getSent($userId);
    }

    public function accept($id, $userId)
    {
        return $this->requestService->answerRequest($id, $userId, true);
    }

    public function reject($id, $userId)
    {
        return $this->requestService->answerRequest($id, $userId, false);
    }
}
