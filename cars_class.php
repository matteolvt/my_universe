<?php

abstract class Engine
{
    protected $horsepower;

    public function __construct($horsepower)
    {
        $this->horsepower = $horsepower;
    }

    abstract public function consume();

    abstract public function getSpecificSpecs();

    public function getPower()
    {
        return $this->horsepower . " HP";
    }
}

class ElectricEngine extends Engine
{
    private $batteryCapacity;

    public function __construct($horsepower, $batteryCapacity)
    {
        parent::__construct($horsepower);
        $this->batteryCapacity = $batteryCapacity;
    }

    public function consume()
    {
        return "Consuming electricity from the battery... ⚡";
    }

    public function getSpecificSpecs()
    {
        return "Type: Electric | Battery: " . $this->batteryCapacity . " kWh";
    }
}

class CombustionEngine extends Engine
{
    private $fuelType;

    public function __construct($horsepower, $fuelType)
    {
        parent::__construct($horsepower);
        $this->fuelType = $fuelType;
    }

    public function consume()
    {
        return "Burning fuel in the cylinders... 🔥";
    }

    public function getSpecificSpecs()
    {
        return "Type: Combustion | Fuel: " . $this->fuelType;
    }
}

class Car
{
    public $brand;
    public $model;
    public $year;
    public $color;
    private $license_plate;
    private $engine;

    public function __construct($brand, $model, $year, $color, $license_plate, Engine $engine)
    {
        $this->brand = $brand;
        $this->model = $model;
        $this->year = $year;
        $this->color = $color;
        $this->license_plate = $license_plate;
        $this->engine = $engine;
    }

    public function getLicensePlate()
    {
        return $this->license_plate;
    }

    public function drive()
    {
        return "The " . $this->brand . " " . $this->model . " is moving: " . $this->engine->consume();
    }

    public function getAllSpecs()
    {
        $output = "--- VEHICLE SPECIFICATIONS ---\n";
        $output .= "Model: " . $this->brand . " " . $this->model . " (" . $this->year . ")\n";
        $output .= "Color: " . $this->color . "\n";
        $output .= "License Plate: " . $this->license_plate . "\n";
        $output .= "Power: " . $this->engine->getPower() . "\n";

        $output .= "Engine Details: " . $this->engine->getSpecificSpecs() . "\n";
        $output .= "------------------------------\n";

        return $output;
    }

    public function getEngine()
    {
        return $this->engine;
    }
}
