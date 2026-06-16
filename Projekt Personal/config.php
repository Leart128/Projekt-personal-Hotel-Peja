<?php

$user="root";
$pass="";
$server="localhost";
$dbname="hotel";

try {
	
	$conn =new PDO("mysql:host=$server;dbname=$dbname",$user,$pass);
   
	//echo "Lidhja u krye me sukses";


} catch (PDOException $e) {
	echo "error: " . $e->getMessage();
}




 ?>