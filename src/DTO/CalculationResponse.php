<?php
// src/DTO/CalculationResponse.php

namespace App\DTO;

class CalculationResponse {
    public string $operation;
    public float $a;
    public float $b;
    public float $result;
    public function __construct(
        string $operation,
        float $a,
        float $b,
        float $result
    ) {
        $this->operation = $operation;
        $this->a = $a;
        $this->b = $b;
        $this->result = $result;
    }
}
?>