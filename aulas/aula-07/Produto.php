<?php

class Produto {
    protected string $name = "";
    protected int $amount = 0;
    protected int $price = 0;


    public function __construct(string $name, int $amount, int $price) {
        $this->name = $name;
        $this->amount = $amount;
        $this->price = $price;
    }

    public function getName(): string {
        return $this->name;
    }

    public function printDescription(): void {
        echo "Produto: {$this->name} | Quantidade: {$this->amount} | Preço: R$ {$this->price} | Subtotal: R$ {$this->computeSubtotal()}";
    }

    public function computeSubtotal(): int {
        return $this->amount * $this->price;
    }

    static public function goOnSale(): string {
        return "Produtos em promoção!";
    }
}
