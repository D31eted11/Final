<?php

require_once('Database.php');
require_once('locationData.php');

class locationDataSet {

    protected $_dbHandle, $_dbInstance;

    public function __construct(){
        $this->_dbInstance=Database::getInstance();
        $this->_dbHandle=$this->_dbInstance->getdbConnection();
    }

    public function fetchAllLocationData(){ //fetches all the location Data
        $sqlQuery='SELECT * FROM locations;';

        $statement=$this->_dbHandle->prepare($sqlQuery);
        $statement->execute();

        $dataSet=[];

        while($row=$statement->fetch()){
            $dataSet[]=new locationData($row);
        }
        return $dataSet;
    }
}