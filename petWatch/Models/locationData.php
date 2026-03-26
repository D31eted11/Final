<?php

class LocationData{
    //private fields
    protected $_id, $_pet_id, $_latitude, $_longitude, $_timestamp;

    //constructor
    public function __construct($dbrow){
        $this->_id = $dbrow['_id'];
        $this->_pet_id = $dbrow['pet_id'];
        $this->_latitude = $dbrow['latitude'];
        $this->_longitude = $dbrow['longitude'];
        $this->_timestamp = $dbrow['timestamp'];
    }

    //accessors
    public function getId(){
        return $this->_id;
    }
    public function getPetId(){
        return $this->_pet_id;
    }
    public function getLatitude(){
        return $this->_latitude;
    }
    public function getLongitude(){
        return $this->_longitude;
    }
    public function getTimestamp(){
        return $this->_timestamp;
    }
}