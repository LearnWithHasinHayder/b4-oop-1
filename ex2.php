<?php 
class Person{
    public $fname;
    public $lname;
    public $age;

    public function __construct($firstName, $lastName, $age){
        $this->fname = $firstName;
        $this->lname = $lastName;
        $this->age = $age;
    }

    public function fullName(){
        // $fullName = $this->fname . " " . $this->lname;
        $fullname = "{$this->fname} {$this->lname}";
        return $fullname;
    }

    // public function getAge(){
    //     return $this->age;
    // }

    // public function setAge($age){
    //     $this->age = $age;
    // }
}

$john = new Person("John","Doe",30);
$hasin = new Person("hasin","hayder",40);
echo $john->fullName();
echo $hasin->fullName();
// echo $hasin->getAge();;