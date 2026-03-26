<?php
session_start();
require_once('Models/petsDataSet.php');
require_once('Models/usersData.php');
$view = new stdClass();
$view->pageTitle = 'Browse';

$petsDataSet = new PetsDataSet();
$query = isset($_GET['search']) ? trim($_GET['search']) : ""; //retrieves the query from the search bar
if($query != "") { //if the query is not empty then it is sent to the search pets function
    $view->petsDataSet = $petsDataSet->searchPets($query);
}
else{ //else all pets are displayed
    $view->petsDataSet = $petsDataSet->fetchAllPets();
}
require_once('Views/browse.phtml');
