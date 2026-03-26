<?php

namespace losthost\RobokassaPayment;

class ReceiptItem {

    public string $name;
    public float $price;
    public int $quantity;
    public string $tax;

    public function __construct(
        string $name,
        float $price,
        int $quantity = 1,
        string $tax = 'none'
    ) {
        $this->name = $name;
        $this->price = $price;
        $this->quantity = $quantity;
        $this->tax = $tax;
    }

    public function toArray(): array {
        return [
            'name' => $this->name,
            'quantity' => $this->quantity,
            'sum' => $this->price * $this->quantity,
            'tax' => $this->tax
        ];
    }
}

