<?php

declare(strict_types=1);
final class Buyer
{

    public function __construct(private string $name, private string $email, private int $income) // Constructor
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Invalid email address");
        }
        $this->name = $name;
        $this->email = $email;
        $this->income = $income;
        if ($this->name === '') throw new InvalidArgumentException("Nombre requerido");
    }

    public function name(): string { return $this->name; } // Getter for name
    public function email(): string { return $this->email; } // Getter for email
    public function income(): int { return $this->income; } // Getter for income
}
?>