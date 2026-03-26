<?php
require_once('petsDataSet.php');
$q = $_GET['q'] ?? '';
$hint = "";

if ($q !== "") {
    $q = strtolower($q);
    $petsDataSet = new PetsDataSet();
    $petData = $petsDataSet -> fetchAllPets();

    $len = strlen($q);

    foreach ($petData as $pet) {
        $petName = strtolower($pet -> getName());

        if (stripos($petName, $q) !== false) {
            if ($hint === "") {
                $hint = $pet -> getName();
            } else {
                $hint .= ", " . $pet -> getName();
            }
        }
    }
}

echo $hint;