<?php 
class Person{
    public $fname;
    public $lname;
    public $age;

    public function __construct($firstName, $lastName, $age=0){
        $this->fname = $firstName;
        $this->lname = $lastName;
        $this->age = $age;
    }

    public function fullName(){
        // $fullName = $this->fname . " " . $this->lname;
        $fullname = "{$this->fname} {$this->lname}";
        return $fullname;
    }

}

$john = new Person("John","Doe",30);
$hasin = new Person("hasin","hayder");
// echo $john->fullName();
// echo $hasin->fullName();
echo $hasin->age;