<?php

require_once 'cars_class.php';

$teslaEngine = new ElectricEngine(450, 75);
$myTesla = new Car("Tesla", "Model S", 2023, "Red", "EL-123-BC", $teslaEngine);

$v8Engine = new CombustionEngine(500, "Essence");
$myMustang = new Car("Ford", "Mustang", 1967, "Black", "GT-500-US", $v8Engine);

echo $myTesla->drive() . "\n";
echo $myMustang->drive() . "\n";

echo "\n--- FICHE TECHNIQUE DÉTAILLÉE ---\n\n";

echo $myTesla->getAllSpecs();
echo $myMustang->getAllSpecs();