<?php 
//currency conversion
class CurrencyConverter{
    private $apiUrl = "https://api.exchangerate-api.com/v4/latest/";
    function getRate($currencyFrom="usd", $currencyTo="bdt"){
        $todaysExchangeRate = json_decode( file_get_contents($this->apiUrl.$currencyFrom), true);
        $rates = $todaysExchangeRate['rates'];
        $todaysRate = $rates[strtoupper($currencyTo)];
        return $todaysRate;
    }
}

$amount = 1200;
$c1 = "euro";
$c2 = "usd";
$cc = new CurrencyConverter();
$rate = $cc->getRate($c1, $c2);

$total = $amount*$rate;
echo "For $amount $c1 you will get $total $c2";