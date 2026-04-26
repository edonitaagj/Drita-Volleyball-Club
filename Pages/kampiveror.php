<?php

if (session_status() === PHP_SESSION_NONE) session_start();

$pageTitle = 'Kampi veror';
require_once '../includes/header.php';
$success_msg = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Pastrimi i të dhënave (Sanitization) për siguri
    $emri        = htmlspecialchars(trim($_POST['emri']));
    $mosha       = intval($_POST['mosha']);
    $dob         = $_POST['dob'];
    $gjinia      = $_POST['gjinia'];
    $parent_name = htmlspecialchars(trim($_POST['parent_name']));
    $email       = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $phone       = htmlspecialchars(trim($_POST['phone']));
    $emergency   = htmlspecialchars(trim($_POST['emergency_contact']));
    $skill       = $_POST['skill_level'];
    $medical     = htmlspecialchars(trim($_POST['medical']));

    // Validimi i thjeshtë
    if (empty($emri) || strlen($emri) < 3) {
        $errors[] = "Emri i plotë duhet të jetë mbi 2 shkronja.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Adresa e email-it nuk është e saktë.";
    }
    if ($mosha < 15 || $mosha > 18) {
        $errors[] = "Mosha e lejuar është vetëm 15-18 vjeç.";
    }
    if (!isset($_POST['terms'])) {
        $errors[] = "Duhet të pranoni kushtet e pjesëmarrjes.";
    }

    // Nëse nuk ka gabime
    if (empty($errors)) {
        // Këtu mund të shtohet lidhja me Database në të ardhmen
        $success_msg = "Urime $emri! Regjistrimi juaj për kampin 2025 u pranua. Do t'ju dërgojmë detajet në $email.";
    }
}
?>