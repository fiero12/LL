<?php

namespace AgroManager\Physicals\Equipments;

use AgroManager\Physicals\Physical;
use AgroManager\Contracts\PoweredInterface;

abstract class Equipment extends Physical implements PoweredInterface
{
    public protected(set) float $fuelLevel = 0.0 {
        set(sloat $value) {
            $this->fuelLevel = max(0.0, min(100.0, $value));
        }
    }

    public function getPercentage(): float {
        return $this->fuelLevel;
    }

    public function refuel(float $amount): static {
        $this->fuelLevel += $amount;
        return $this;
    }
}