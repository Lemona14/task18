<?php
require_once 'Validator.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $v = new Validator();


    $rules = [
        'name'     => ['required' => true, 'min' => 3],
        'email'    => ['required' => true, 'email' => true],
        'phone'    => ['required' => true, 'numeric' => true, 'min' => 10],
        'password' => ['required' => true, 'min' => 8]
    ];

    if ($v->validate($_POST, $rules)) {
        echo "<h1>Registration Successful!</h1>";
        echo "Welcome, " . htmlspecialchars($_POST['name']);
    } else {
        echo "<h3>Validation Errors:</h3><ul>";
        foreach ($v->getErrors() as $error) {
            echo "<li style='color:red;'>$error</li>";
        }
    }
} else {
    header("Location: register.php");
}
