<?php

use Animals\Animal;

require_once __DIR__ . 'Animals.php';

class Wolf extends Animal
{
    public function __construct(string $name = "Wolf", float $weight = 45, int $age = 4)
    {
        parent::__construct($name, $weight, $age);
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