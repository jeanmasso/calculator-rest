<?php
// src/DTO/ErrorResponse.php

namespace App\DTO;

class ErrorResponse
{
    public bool $success = false;
    public string $error;
    public ?array $supportedOperations;
    public ?array $details;
    public function __construct(
        string $error,
        ?array $supportedOperations = null,
        ?array $details = null
    ) {
        $this->error = $error;
        $this->supportedOperations = $supportedOperations;
        $this->details = $details;
    }
}
?>