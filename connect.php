<?php

$con = new mysqli('127.0.0.1:8000', 'root', '', 'crud');

if(!$con){
 
  die(mysqli_error($con));
}

?>