<?php
// src/Service/CalculatorService.php

namespace App\Service;

class CalculatorService {
    
    public function add(float $a, float $b): float {
        return $a + $b;
    }

    public function substract(float $a, float $b): float {
        return $a - $b;
    }

    public function multiply(float $a, float $b): float {
        return $a * $b;
    }
    
    public function getOperations(): array {
        return [
            'add' => 'Addition de deux nombres',
            'substract' => 'Soustraction de deux nombres',
            'multiply' => 'Multiplication de deux nombres'
        ];
    }
}
?>