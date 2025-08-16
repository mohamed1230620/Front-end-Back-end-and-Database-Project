<?php


$FirstName = '';
$LastName = '';
$email = '' ;

$errors =[
    'FirstNameError' => '' ,
    'LastNameError' => '' ,
    'emailError' => '' ,
] ;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {

    $FirstName = $_POST['FirstName'] ?? '';
    $LastName = $_POST['LastName'] ?? '';
    $email = $_POST['email'] ?? '';

    if (empty($FirstName)) {
        $errors['FirstNameError'] = 'يرجى إدخال الاسم الأول';
    }

    if (empty($LastName)) {
        $errors['LastNameError'] = 'يرجى إدخال الاسم الأخير';
    }

    if (empty($email)) {
        $errors['emailError'] = 'يرجى إدخال الايميل';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['emailError'] = 'يرجى إدخال الايميل الصحيح';
    } ;
}

