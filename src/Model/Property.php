<?php
declare(strict_types=1);

final class Property
{
    public string $id;
    public string $address;
    public string $title;
    public int $price;
    private float $areaM2;
    private string $city;
    private int $bedrooms;
    private array $amenities;
    private Agent $agent;


    public function __construct(string $id, string $address, string $city, string $title, int $price, float $areaM2, int $bedrooms, array $amenities, Agent $agent) // Constructor
    {
        if ($id === '') throw new InvalidArgumentException("ID requerido");
        if ($address === '') throw new InvalidArgumentException("Dirección requerida");
        if ($title === '') throw new InvalidArgumentException("Título inválido");
        if ($price <= 0) throw new InvalidArgumentException("Precio inválido");
        if ($areaM2 <= 0) throw new InvalidArgumentException("Área inválida");
        if ($bedrooms < 0) throw new InvalidArgumentException("Número de habitaciones inválido");
        if (empty($amenities)) throw new InvalidArgumentException("Amenidades requeridas");

        $this->id = $id;
        $this->address = $address;
        $this->city = trim($city);
        $this->title = trim($title);
        $this->price = $price;
        $this->areaM2 = $areaM2;
        $this->bedrooms = $bedrooms;
        $this->amenities = array_values(array_unique(array_map('mb_strtolower', $amenities)));
        $this->agent = $agent;
    }


    public function id(): string { return $this->id; } // Getter for id
    public function address(): string { return $this->address; } // Getter for address
    public function title(): string { return $this->title; } // Getter for title
    public function price(): int { return $this->price; } // Getter for price
    public function areaM2(): float { return $this->areaM2; } //
    public function city(): string { return $this->city; } //
    public function bedrooms(): int { return $this->bedrooms; } //
    public function amenities(): array { return $this->amenities; } //
    public function agent(): Agent { return $this->agent; } // Getter for agent

    public function setPrice(float $newPrice): void
    {
        if ($newPrice <= 0) {
            throw new InvalidArgumentException("Precio inválido");
        }
        $this->price = $newPrice;
    }

    public function pricePerM2(): float
    {
        return round($this->price / $this->areaM2, 2);
    }


}