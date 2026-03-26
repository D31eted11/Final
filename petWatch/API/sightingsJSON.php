<?php
header('content-type: application/json');

//gets appropriate php files for required functons
require_once('../Models/sightingsDataSet.php');
require_once('../Models/petsDataSet.php');


try {
    //attempts to initialise the required files
    $sightings = new sightingsDataSet();
    $pets = new petsDataSet();

    //fetches all sightings
    $allSightings = $sightings -> fetchAllSightings();

    //creates an array
    $sightingsData = [];

    //loops through each sighting and creates a JSON for each one
    foreach($allSightings as $sighting) {
        $petData = $pets -> selectPetFromID($sighting->getPetID());

        $sightingsData[] = [
            'petID' => $sighting->getPetID(),
            'userID' => $sighting->getUserID(),
            'comment' => $sighting->getComment(),
            'longitude' => $sighting->getLongitude(),
            'latitude' => $sighting->getLatitude(),
            'petName' => $petData -> getName(),
            'petStatus' => $petData -> getStatus(),
            'petPhoto' => $petData -> getPhotoUrl(),
            'timestamp' => $sighting->getTimestamp()
        ];
    }
    //sends the JSON
    echo json_encode($sightingsData);
}catch(Exception $e){
    //error catching for debugging
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}