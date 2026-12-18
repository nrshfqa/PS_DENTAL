<?php

    $database= new mysqli("localhost","root","waq1aH2002@s","dental_db4");
    if ($database->connect_error){
        die("Connection failed:  ".$database->connect_error);
    }

?>