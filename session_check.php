<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function isDoctor() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'doctor';
}

function isPatient() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'patient';
}

function getUserRole() {
    return $_SESSION['user_role'] ?? null;
}

function getUserName() {
    return $_SESSION['user_name'] ?? null;
}
?>