<?php
    $host = "localhost";
    $bd = "salon";
    $user = "root";
    $password = "";
    $link = mysqli_connect($host, $user, $password, $bd );
    $query = "set names utf8";
    $link->query($query); 
?>