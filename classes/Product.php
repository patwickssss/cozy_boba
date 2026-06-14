<?php
// ── Base Product class ───────────────────────────────────────
abstract class Product
{
    protected string $name;
    protected float  $price;
    protected string $category;

    public function __construct(string $name, float $price, string $category)
    {
        $this->name     = $name;
        $this->price    = $price;
        $this->category = $category;
    }

    public function __destruct()
    {
        // Cleanup if needed
    }

    public function getName(): string
    {
        return $this->name;
    }
    public function getPrice(): float
    {
        return $this->price;
    }
    public function getCategory(): string
    {
        return $this->category;
    }

    abstract public function getDescription(): string;
}

// ── Beverage extends Product ─────────────────────────────────
class Beverage extends Product
{
    private array $sizes;

    public function __construct(string $name, array $sizes)
    {
        parent::__construct($name, min($sizes), 'Milk Tea');
        $this->sizes = $sizes;
    }

    public function getPriceForSize(string $size): float
    {
        return (float)($this->sizes[$size] ?? $this->price);
    }

    public function getSizes(): array
    {
        return $this->sizes;
    }

    public function getDescription(): string
    {
        return strtoupper($this->name) . ' — Milk Tea Beverage';
    }
}

// ── Food extends Product ──────────────────────────────────────
class Food extends Product
{
    private string $description;

    public function __construct(string $name, float $price, string $category, string $description = '')
    {
        parent::__construct($name, $price, $category);
        $this->description = $description;
    }

    public function getDescription(): string
    {
        return !empty($this->description) ? $this->description : strtoupper($this->name) . ' — ' . $this->category;
    }
}
