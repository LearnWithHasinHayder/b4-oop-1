<?php
class Account {
    private $balance;

    function __construct($initialBalance) {
        $this->balance = $initialBalance;
    }

    function getBalance() {
        return $this->balance;
    }

    function deposit($amount) {
        $this->balance += $amount;
    }

    function withdraw($amount) {
        if ($amount <= $this->balance) {
            $this->balance -= $amount;
        }else{
            echo "Insufficient Balance\n";
        }
    }
}

$hasinsAccount = new Account(500);
$hasinsAccount->deposit(2000);
echo $hasinsAccount->getBalance();
echo PHP_EOL;

$hasinsAccount->withdraw(1500);
echo $hasinsAccount->getBalance();
echo PHP_EOL;

$hasinsAccount->withdraw(5500);
echo $hasinsAccount->getBalance();
echo PHP_EOL;

$hasinsAccount->withdraw(1000);
echo $hasinsAccount->getBalance();
echo PHP_EOL;
// echo $johnsAccount->getBalance();

