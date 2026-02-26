<?php

class Employee{
    protected $name;
    protected $salary;

    public function __construct($name, $salary)
    {
        $this->name = $name;
        $this->salary = $salary;
    }

    public function work()
    {
        echo "{$this->name} is working.<br>";
    }

    public function getSalary()
    {
        echo "{$this->name}'s Salary: {$this->salary}<br>";
    }
}

class Developer extends Employee{
    private $language;
    public function __construct($name, $salary, $language)
    {
        return parent::__construct($name, $salary);
        $this->language = $language;
    }

     public function coding()
    {
        echo "{$this->name} is coding in {$this->language}.<br>";
    }
}

class Manager extends Employee
{
    private $teamSize;

    public function __construct($name, $salary, $teamSize)
    {
        parent::__construct($name, $salary);
        $this->teamSize = $teamSize;
    }

    public function manageTeam()
    {
        echo "{$this->name} manages {$this->teamSize} people.<br>";
    }
}

$dev = new Developer("Mushfiq", 50000, "PHP");
$dev->work();
$dev->coding();
$dev->getSalary();

echo "<hr>";

$manager = new Manager("Rahim", 80000, 10);
$manager->work();
$manager->manageTeam();
$manager->getSalary();