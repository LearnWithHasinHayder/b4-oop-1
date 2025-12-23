<?php 
$person = [
    "fname"=>"Hasin",
    "lname"=>"Hayder",
    "age"=>40
];

$jsonData = json_encode($person);

echo $jsonData;

$newPerson = json_decode($jsonData, true);
print_r($newPerson);