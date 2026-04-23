<?php

namespace App\Services;

class Service
{
    public function __construct(
        protected SecondService $secondService,
    ) {
    }

    public function getMessage(): string
    {
        return 'Hello from First Service!';
    }

    public function getSecondMessage(): string
    {
        return $this->secondService->getMessage();
    }
}