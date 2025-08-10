<?php
// Superclass (Parent Class)
class Animal {
    public $name;

    // Constructor to initialize object
    public function __construct($name) {
        $this->name = $name;
    }

    // Method to display animal sound
    public function makeSound() {
        echo "$this->name makes a sound.<br>";
    }
}

// Subclass (Child Class) inheriting from Animal
class Dog extends Animal {
    public $breed;

    // Constructor for Dog class
    public function __construct($name, $breed) {
        parent::__construct($name); // Calling parent constructor
        $this->breed = $breed;
    }

    // Overriding makeSound method
    public function makeSound() {
        echo "$this->name (Breed: $this->breed) barks: Woof! Woof!<br>";
    }
}

// Creating objects of classes
$animal = new Animal("Generic Animal");
$animal->makeSound();

$dog = new Dog("Buddy", "Labrador");
$dog->makeSound();
?>
