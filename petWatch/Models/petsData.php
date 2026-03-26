<?php

class PetsData{

    //private fields
    protected $_id, $_name, $_species, $_breed, $_color, $_photo_url, $_status, $_description, $_date_reported, $_user_id;

    //constructors
    public function __construct($dbrow)
    {
        $this->_id = $dbrow['id'];
        $this->_name = $dbrow['name'];
        $this->_species = $dbrow['species'];
        $this->_breed = $dbrow['breed'];
        $this->_color = $dbrow['color'];
        $this->_photo_url = $dbrow['photo_url'];
        $this->_status = $dbrow['status'];
        $this->_description = $dbrow['description'];
        $this->_date_reported = $dbrow['date_reported'];
        $this->_user_id = $dbrow['user_id'];
    }

    //accessors
    public function getId(){
        return $this->_id;
    }
    public function getName(){
        return $this->_name;
    }
    public function getSpecies(){
        return $this->_species;
    }
    public function getBreed(){
        return $this->_breed;
    }
    public function getColor(){
        return $this->_color;
    }
    public function getPhotoUrl(){
        return $this->_photo_url;
    }
    public function getStatus(){
        return $this->_status;
    }
    public function getDescription(){
        return $this->_description;
    }
    public function getDateReported(){
        return $this->_date_reported;
    }
    public function getUserId(){
        return $this->_user_id;
    }

}