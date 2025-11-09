<?php 
// skrypt połącznia z bazą danych

//zmienna ktora trzyma połączenie
$conn = new mysqli('localhost', 'root', '', 'dvd1ck');
$conn->set_charset("utf8");
//ten if wyswietla co jest nie tak jak nie udaje sie polaczyc
if ($conn->connect_error){
    die("connection with db failed: " . $conn->connect_error);
}


?>