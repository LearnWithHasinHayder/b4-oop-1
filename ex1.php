<?php 
class Person{
    public $fname;
    public $lname;
    public $age;

    public function fullName(){
        // $fullName = $this->fname . " " . $this->lname;
        $fullname = "{$this->fname} {$this->lname}";
        return $fullname;
    }
}

$hasin = new Person();
$john = new Person();

//set
$hasin->fname = "Hasin";
$hasin->lname = "Hayder";
$hasin->age = 40;

$john->fname = "John";
$john->lname = "Doe";

//get
echo $hasin->fname;
echo PHP_EOL;
//fullname 
// echo $hasin->fname . " " .$hasin->lname;

echo PHP_EOL;
//fullname 
echo $hasin->fullName();

echo PHP_EOL;
echo $john->fullName();