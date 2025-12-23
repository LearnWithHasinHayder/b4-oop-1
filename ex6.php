<?php 
class Person{
    public $fname;
    public $lname;
    private $age;

    function __construct($firstName, $lastName, $age=0){
        $this->fname = $firstName;
        $this->lname = $lastName;
        $this->age = $age;
    }

    function fullName(){
        // $fullName = $this->fname . " " . $this->lname;
        $fullname = "{$this->fname} {$this->lname}";
        return $fullname;
    }

    //getter
    function getAge(){
        return $this->age;
    }

}

$person = new person("jahir","uddin",35);
echo $person->getAge();

