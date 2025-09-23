<?php

$host="localhost";
$user="root";
$pass="";
$db="bakery_management";

$conn = mysqli_connect($host,$user,$pass,$db);

if($conn->connect_error){
    die("Connection failed: ".mysqli_connect_error());
}else{
    //  echo "Connected successfully";
}

// $SQL="SELECT * FROM `products`";

// $result=$conn->query($SQL);

// while($row=$result->fetch_assoc()){
//     print_r($row);
//     echo "<br>";
// }


?>