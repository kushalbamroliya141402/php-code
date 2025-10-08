<?php

function getUserInput() {
    $username = readline("Enter username: ");
    $password = readline("Enter password: ");
    return [$username, $password];
}


function validateCredentials($username,  $users) {
    if (array_key_exists($username, $users)) {
        return true;
    } else {
        return false;
    }
}

function login($users) {
    list($username, $password) = getUserInput();
    
    if (validateCredentials($username,  $users)) {
        echo "Login successful! Welcome, $username\n";
        return true;
    } else {
        echo "Invalid username or password. Try again.\n";
        return false;
    }
}

?>
