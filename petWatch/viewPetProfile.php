<?php
session_start();
var_dump($_GET['petID']);
require_once ('Models/petsData.php'); //retrieves necessary models
require_once('Models/petsDataSet.php');
require_once('Models/sightingsDataSet.php');
require_once('Models/usersDataSet.php');
$view = new stdClass();
$petsDataSet = new petsDataSet(); //creates instances of the model
$sightingsDataSet = new sightingsDataSet();
$usersDataSet = new usersDataSet();
$petID = isset($_GET['petID']) ? $_GET['petID'] : 0;
//retrieves the pet ID from the url to display the correct information and if there is no pet ID in the ur then pwt ID is given the value of 0


if(!$petID){ // if there isn't a pet ID teh user is redirected back to the browse page
    header('Location: browse.php');
    exit();
}

try {
    $pet = $petsDataSet -> selectPetFromID($petID);  //attempts to select the pet based upon the pet ID

    if(!$pet){ //if no pet the user is redirected
        header('Location: browse.php');
        exit();
    }

    $sightings = $sightingsDataSet->fetchSightingById($petID); //fetches all the sighitngs for a pet
    $view->pet = $pet;
    $view->sightings = $sightings;
} catch(Exception $e) { // if anything fails then the user is redirected
    header('Location: browse.php');
    exit();
}

if (isset($_POST["submit"])){ //attempts to create a new sighting for a pet
    $petID = $_POST["petID"];
    $userID = $usersDataSet -> getUser($_SESSION["login"]);
    $comment = $_POST["comment"];
    $latitude = $_POST["latitude"];
    $longitude = $_POST["longitude"];
    $time = time();
    $sightingsDataSet->addSighting($petID, $userID, $comment, $latitude, $longitude, $time);
}
$view->pageTitle = $pet->getName(); //changes the page title to the pet name
require_once('Views/viewPetProfile.phtml');