<?php
declare(strict_types=1);

final class Listing 
{
    public const DRAFT = 'DRAFT';
    public const PUBLISHED = 'PUBLISHED';
    public const ARCHIVED = 'ARCHIVED';
    public const RESERVED = 'RESERVED';
    public const SOLD = 'SOLD';

    private string $status;

    public function __construct(private string $id, private Property $property, private Agent $agent) // Constructor
    {
        if ($id === '') throw new InvalidArgumentException("ID requerido");
        $this->id = $id;
        $this->property = $property;
        $this->agent = $agent;
        $this->status = self::DRAFT; // Default status
    }

    public function id(): string { return $this->id; } // Getter for id
    public function property(): Property { return $this->property; } // Getter for property
    public function agent(): Agent { return $this->agent; } // Getter for agent
    public function status(): string { return $this->status; } // Getter for status

    public function publish(): void
    {
        if ($this->status !== self::DRAFT) {
            throw new RuntimeException("solo las draft pueden publicarse");
        }
        $this->status = self::PUBLISHED;
    }

    public function archive(): void
    {
        if ($this->status !== self::PUBLISHED) {
            throw new RuntimeException("solo las published pueden archivarse");
        }
        $this->status = self::ARCHIVED;
    }

    public function reserve(): void
    {
        if ($this->status !== self::PUBLISHED) {
            throw new RuntimeException("solo las published pueden reservarse");
        }
        $this->status = self::RESERVED;
    }

    public function sell(): void
    {
        if (!in_array($this->status, [self::PUBLISHED, self::RESERVED], true)) {
            throw new RuntimeException("solo las published o reserved pueden venderse");
        }
        $this->status = self::SOLD;
    }

}