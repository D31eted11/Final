<?php
require_once('Models/usersData.php');
require_once('Models/usersDataSet.php');
$usersDataSet = new usersDataSet();

if (isset($_POST["loginbutton"])) //checks to see if the login button has been pressed
{
    $username = $_POST["username"]; //assigns the value of username
    $password = $_POST["password"]; //assigns the value of password

    $result = $usersDataSet-> authenticate($username, $password); // sends both to the authenticate function to be checked
    if($result != null) //checks to see if the result sent back is not null
    {
        $_SESSION["login"] = $username; //creates a session with the users username
        $_SESSION["role"] = $result["role"]; //creates a session with the role of the user
    }
    else
    {
        echo "Error in username and password"; //else the user is not logged in

    }
}

if (isset($_POST["logoutbutton"])) //checks to see if the log out button has been pressed
{
    echo "logout user";
    unset($_SESSION["login"]); //if it has then the sessions are ended
    unset($_SESSION["role"]);
    session_destroy();
}
