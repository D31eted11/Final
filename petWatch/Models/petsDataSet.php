<?php

require_once('Database.php');
require_once("petsData.php");

class petsDataSet {

    protected $_dbHandle, $_dbInstance;

    public function __construct() {
        $this->_dbInstance = Database::getInstance();
        $this->_dbHandle = $this->_dbInstance->getdbConnection();
    }

    public function fetchAllPets(){ //fetches all the pets in the database
        $sqlQuery = 'SELECT * FROM pets;';

        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->execute();

        $dataSet = [];
        while($row = $statement->fetch()){
            $dataSet[] = new petsData($row);
        }
        return $dataSet;
    }

    public function selectPet($username){ //selects a pet based on a username
        $sqlQuery = '
        SELECT 
        u.id AS user_id,
        u.username AS user_name,
        p.id AS pet_id,
        p.name AS pet_name,
        p.species,
        p.breed,
        p.color,
        p.status
        FROM users u
        LEFT JOIN pets p ON u.id = p.user_id
        WHERE u.username = :username';
        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->bindParam(':username', $username);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function changeStatus($petId, $status){ //code that changes the pets status from lost to fond and vise versa
        if ($status == "lost")
        {
            $sqlQuery = 'UPDATE pets SET status = "found" WHERE id = :id';

        }
        else
        {
            $sqlQuery = 'UPDATE pets SET status = "lost" WHERE id = :id';
        }
        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->bindParam(':id', $petId);
        $statement->execute();
    }

    public function addPet($petName, $species, $breed, $color, $photo, $status, $description, $userID){ //adds a pet
        $sqlQuery = '';
        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->bindParam(':name', $petName);
        $statement->bindParam(':species', $species);
        $statement->bindParam(':breed', $breed);
        $statement->bindParam(':color', $color);
        $statement->bindParam(':status', $status);
        $statement->bindParam(':description', $description);
        $statement->bindParam(':userID', $userID);
        $statement->bindParam(':photo', $photo);
        $statement->execute();
    }

    public function removePet($petId){ //removes a pet
        $sqlQuery = 'DELETE FROM pets WHERE id = :id';
        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->bindParam(':id', $petId);
        $statement->execute();

    }

    public function selectPetFromID($petId){ //selects a pet based on a users ID
        $sqlQuery = 'SELECT * FROM pets WHERE id = :id';
        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->bindParam(':id', $petId);
        $statement->execute();
        $row = $statement->fetch();
        if ($row){
            return new petsData($row);
        }
        else {
            return false;
        }
    }

    public function searchPets($query){ //searches the database for pets based on a users query
        $SQL = "SELECT * FROM pets WHERE name LIKE :input OR species LIKE :input OR breed LIKE :input OR color LIKE :input OR description LIKE :input";
        $inputs = ['input' => '%'.$query.'%'];
        $statement = $this->_dbHandle->prepare($SQL);
        $statement->execute($inputs);
        $data = [];
        while ($row = $statement->fetch()){
            $data[] = new petsData($row);
        }
        return $data;
    }

}