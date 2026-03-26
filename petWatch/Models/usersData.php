<?php

class UsersData{

    //private fields
    private $_id, $_username, $_email, $_password_hash, $_role;

    //constructor
    public function __construct($dbRow){
        $this->_id = $dbRow['id'];
        $this->_username = $dbRow['username'];
        $this->_email = $dbRow['email'];
        $this->_password_hash = $dbRow['password_hash'];
        $this->_role = $dbRow['role'];
    }

    //accessors
    public function getId(){
        return $this->_id;
    }
    public function getUsername(){
        return $this->_username;
    }
    public function getEmail(){
        return $this->_email;
    }
    public function getPasswordHash(){
        return $this->_password_hash;
    }
    public function getRole(){
        return $this->_role;
    }
}