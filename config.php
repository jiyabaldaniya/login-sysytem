<?php
    $servername = "localhost";
    $username = "root";
    $pass = "";
    $dbname = "db1";

  $conn   = mysqli_connect($servername,$username,$pass,$dbname);
    if(!$conn)
    {
        echo "Connection Failed";
    }
?>