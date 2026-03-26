<?php

require_once ('Database.php');
require_once ('usersData.php');
class usersDataSet
{
    protected $_dbHandle, $_dbInstance;

    public function __construct()
    {
        $this->_dbInstance = Database::getInstance();
        $this->_dbHandle = $this->_dbInstance->getdbConnection();
    }

    public function fetchAllUsers() //fetches all users in the database
    {
        $sqlQuery = 'SELECT * FROM users;';
        $statement = $this->_dbHandle->prepare($sqlQuery); // prepare a PDO statement

        $statement->execute(); // execute the PDO statement
        $dataSet = [];
        // loop through and read the results of the query and cast them into a matching object
        while ($row = $statement->fetch()) {
            $dataSet[] = new usersData($row);
        }
        return $dataSet;
    }



    public function authenticate($username, $password) //authenticates a usr
    {

        $sqlQuery = 'SELECT * FROM users WHERE username = :username';
        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->bindParam(':username', $username);
        $statement->execute();
        $user = $statement->fetch();
        if ($user && password_verify($password, $user['password_hash'])) { //verifyes a users password by hashing it and comparing it to the one in the databse
            return $user;
        }
        return null;
    }

    public function getUser($username){ //retrieves a user based upon their username
        $sqlQuery = 'SELECT * FROM users WHERE username = :username';
        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->bindParam(':username', $username);
        $statement->execute();
        $user = $statement->fetch();
        return $user;

    }

}