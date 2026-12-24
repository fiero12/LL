<?php
namespace Animals;

use Dom\Entity;

class Animal extends Entity
{
    public private(set) float $weight
    {
        set(float $value)
        {
            if($value<0.0)
            {
                throw new \InvalidArgumentException("Значение должно быть отлично от нул...");
            }
            $this->weight = $value;
        }
    }

    public float $age
    {
        set(float $value)
        {
            if($value<0.0)
            {
                throw new \InvalidArgumentException("Значение должно быть больше нуля.");
            }
        }
    }

    public float $rost
    {
        set(float $value3)
        {
            if($value3<=0.5)
            {
                throw new \InvalidArgumentException("Значение должно быть больше или равное нулю");
            }
            $this->rost = $value3;
        }
    }

    public function describe(): string
    {
        return sprintf('%s "%s": %.1f kg, %d y.o',
        static::class,
        $this->name,
        $this->weight,
        $this->age
        );         
    }

    public function __construct(float $weight, float $age, float $rost)
    {
        $this->weight = $weight;
        $this->age = $age;
        $this->rost = $rost;
    }

    public function Gender()
    {
        
    }
}