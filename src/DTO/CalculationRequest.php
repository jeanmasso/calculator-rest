<?php
// src/DTO/CalculationRequest.php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class CalculationRequest {

    #[Assert\NotBlank(message: "L'opération est obligatoire")]
    #[Assert\Choice(choices: ["add", "substract", "multiply"], message: "Opération non supportée")]
    public string $operation;
    
    #[Assert\NotBlank(message: "Le premier nombre est obligatoire")]
    #[Assert\Type(type: "numeric", message: "Le premier nombre doit être numérique")]
    public float $a;

    #[Assert\NotBlank(message: "Le deuxième nombre est obligatoire")]
    #[Assert\Type(type: "numeric", message: "Le deuxième nombre doit être numérique")]
    public float $b;
}
?>