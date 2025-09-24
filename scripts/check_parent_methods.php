<?php
require_once __DIR__ . '/../app/controllers/Imputations_en_attenteController.php';

$controller = new Imputations_en_attenteController();
$parentClass = get_parent_class($controller);
$methods = get_class_methods($parentClass);

echo "Méthodes de la classe parente ($parentClass) :\n";
foreach ($methods as $method) {
    echo "- $method\n";
}
