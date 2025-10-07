<?php
declare(strict_types=1);

final class Agent
{

    public function __construct(private string $name, private string $email) // Constructor
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Invalid email address");
        }
        $this->name = $name;
        $this->email = $email;
        if ($this->name === '') throw new InvalidArgumentException("Nombre requerido");
    }

    public function name(): string { return $this->name; } // Getter for name
    public function email(): string { return $this->email; } // Getter for email    

    
    public function canSellTo(Buyer $buyer): bool
    {
        return $buyer->income() >= 10000;
    }


    public function assignCustomer (Buyer $buyer): string
    {
        if (!$this->canSellTo($buyer)) {
            throw new RuntimeException("Buyer does not meet the income requirement");
        }

        return "Buyer assigned successfully";
    }

}

?>