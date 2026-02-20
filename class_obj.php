<?php

class BankAccount
{
    private $name;
    private $accountNumber;
    private $balance;
    private $transactions = [];

    public function __construct($name, $number, $balance = 0)
    {
        $this->name = $name;
        $this->accountNumber = $number;
        $this->balance = $balance;

        $this->transactions[] = "Account Initial Balance: {$this->balance}";
    }

    public function deposit($amount)
    {
        if ($amount <= 0) {
            echo "Invalid Amount. Must be greater than 0..<br>";
        }

        $this->balance += $amount;
        $this->transactions[] = "Deposited: {$amount}";
    }

    public function withdraw($amount)
    {
        if ($amount <= 0) {
            echo "Invalid withdraw amount<br>";
            return;
        }

        if ($amount > $this->balance) {
            echo "Insufficient Balance<br>";
            return;
        }

        $this->balance -= $amount;
        $this->transactions[] = "Withdrawn: {$amount}";
    }

    public function checkBalance()
    {
        echo "Account Holder: {$this->name}<br>";
        echo "Account Number: {$this->accountNumber}<br>";
        echo "Current Balance: {$this->balance}<br>";
    }

    public function transactionHistory()
    {
         echo "----- Transaction History ({$this->name}) -----<br>";
         foreach($this->transactions as $transaction){
            echo "{$transaction} <br>";
         }
        echo "<br>";
    }
}

$account = new BankAccount("Mushfiq", "Ac-101", 10000);
$account->deposit(5000);
$account->withdraw(2000);
$account->checkBalance();
$account->transactionHistory();
