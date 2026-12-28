//LUKEISHIA OSEI AGYEIWAA,22463858,Q3

<?php
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}