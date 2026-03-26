<?php
session_start();
$view = new stdClass();
$view->pageTitle = 'Login';
require_once('Models/usersDataSet.php');
require_once('logincontroller.php'); //gets the necessary models
require_once('Views/login.phtml');

