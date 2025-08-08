<?php
// src/DTO/OperationsResponse.php

namespace App\DTO;

class OperationsResponse {
    public bool $success;
    public array $operations;
    public ?string $message;
    public function __construct(
        array $operations, 
        bool $success = true, ?string $message = null
    ) {
        $this->operations = $operations;
        $this->success = $success;
        $this->message = $message;
    }
}
?>