<?php

class Database {
    /**
     * @var Database
     */
    protected static $_dbInstance = null;

    /**
     * @var PDO
     */
    protected $_dbHandle;

    /**
     * @return Database
     */
    public static function getInstance() {

        if(self::$_dbInstance === null) { //checks if the PDO exists
            // creates new instance if not, sending in connection info
            self::$_dbInstance = new self();
        }
        return self::$_dbInstance;
    }

    private function __construct() {
        try {
////            $this->_dbHandle = new PDO("sqlite:Databases/petwatch.sqlite");
//            $dbPath = __DIR__ . '/../Databases/petwatch.sqlite';
//            $this->_dbHandle = new PDO("sqlite:" . $dbPath);
            //Code to connect to mariadb
            $host = 'localhost';
            $dbname = 'sge687';
            $username = 'sge687';
            $password = '8WSFsgzjXIWC1bK';
            $port = 3306;

            $dsn = "mysql:host=$host;dbname=$dbname;port=$port;charset=utf8mb4";
            $this->_dbHandle = new PDO($dsn, $username, $password, [
                pdo::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }
        catch (PDOException $e) { // catch any failure to connect to the database
            echo $e->getMessage();
        }
    }

    /**
     * @return PDO
     */
    public function getdbConnection() {
        return $this->_dbHandle; // returns the PDO handle to be used elsewhere
    }

    public function __destruct() {
        $this->_dbHandle = null; // destroys the PDO handle when no longer needed
    }
}