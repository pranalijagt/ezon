<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title><?= $pageTitle ?? 'Home' ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<?php if (!empty($extraCSS)) echo $extraCSS; ?>
</head>
<body>

<?php 
include 'navbar.php';
 ?>
