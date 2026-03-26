<?php

require_once ('Database.php');
require_once ('sightingsData.php');
require_once ('petsData.php');
class SightingsDataSet
{
    protected $_dbHandle, $_dbInstance;

    public function __construct()
    {
        $this->_dbInstance = Database::getInstance();
        $this->_dbHandle = $this->_dbInstance->getdbConnection();
    }

    public function fetchAllSightings() //fetches all the sightings from the database
    {
        $sqlQuery = 'SELECT * FROM sightings;';
        $statement = $this->_dbHandle->prepare($sqlQuery); // prepare a PDO statement
        $statement->execute(); // execute the PDO statement

        $dataSet = [];
        // loop through and read the results of the query and cast them into a matching object
        while ($row = $statement->fetch()) {
            $dataSet[] = new SightingsData($row);
        }
        return $dataSet;
    }

    public function fetchSightingById($id){ //fetches a sighting from the database based upon a pet ID
        $sqlQuery = 'SELECT * FROM sightings WHERE pet_id = :id';
        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->bindParam(':id', $id);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_OBJ);

    }

    public function addSighting($petId, $userid, $comment, $longitude, $latitude, $timestamp) { //adds a sighting into the sightings database
        $sqlQuery = 'INSERT INTO sightings (pet_id, user_id, comment, longitude, latitude, timestamp) VALUES (:petId, :userid, :comment, :longitude, :latitude, :timestamp)';
        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->bindParam(':petId', $petId);
        $statement->bindParam(':userid', $userid);
        $statement->bindParam(':comment', $comment);
        $statement->bindParam(':longitude', $longitude);
        $statement->bindParam(':latitude', $latitude);
        $statement->bindParam(':timestamp', $timestamp);
        $statement->execute();
    }


}