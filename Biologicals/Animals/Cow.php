<?php

use Animals\Animal;

class Cow extends Animal
{
    public function __construct(string $name = "Cow", float $weight = 50, int $age = 10)
    {
        return parent::__construct($name, $weight, $age);
    }

    public function move(): string
    {
        return "{$this->name} runs fast in a pack";
    }
    public function sound(): string
    {
        return "{$this->name} howls at the moon";
    }
}