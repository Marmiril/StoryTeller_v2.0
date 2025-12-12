<?php

function validateUsername($username) {
    $errors = [];

    if ($username === "") { $errors[] = "Username is required"; } 
    elseif (strlen($username) < 3) { $errors[] = "Username mustbe at least 3 characters"; }
    elseif (ctype_digit($username)) { $errors[] = "Username cannot be only numbres"; }
    return $errors;
}

function validateEmail($email) {
    $errors = [];

    if ($email === "") { $errors[] = "Email is required."; }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = "Invalid email format."; }
    return $errors;
}

function validatePassword($password) {
    $errors = [];

    if ($password === "") { $errors[] = "Password is required."; }
    elseif (strlen($password) < 4 || strlen($password) > 12) { $errors[] = "Passqoerd must be between 4 and 12 characters long."; }
    return $errors; 
}

?>