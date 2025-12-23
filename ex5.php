<?php 
//property promotion

class Person{
    // public $fname;
    // public $lname;
    // public $age;

    // function __construct($firstName, $lastName, $age=0){
    //     $this->fname = $firstName;
    //     $this->lname = $lastName;
    //     $this->age = $age;
    // }

    public function __construct(public $fname, public $lname, public $age=0){}

    function fullName(){
        // $fullName = $this->fname . " " . $this->lname;
        $fullname = "{$this->fname} {$this->lname}";
        return $fullname;
    }

}

$john = new Person("John","Doe",30);
$hasin = new Person("hasin","hayder");
echo $john->fullName();
echo PHP_EOL; 
echo $hasin->fullName();
echo PHP_EOL; 
// echo $hasin->age;