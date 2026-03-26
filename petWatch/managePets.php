<?php
session_start();
$view = new stdClass();
$view->pageTitle = 'Manage pets';
require_once('Models/petsDataSet.php'); //retrieves necessary models
require_once('models/usersData.php');
$petsDataSet = new PetsDataSet();
$view->petsDataSet = $petsDataSet->selectPet($_SESSION["login"]);
//if (isset($_GET['addPet'])) { controls the add pets button
//    $view = $petsDataSet->addPet($_GET['addPet']);
//}
//if (isset($_GET['changeButton'])) { controls the change status button
//    $view = $petsDataSet->changeStatus($_GET['pet-id'], $_GET['status']);
//}
require_once('Views/managePets.phtml');