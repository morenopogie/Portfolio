<?php
// includes/header.php
// Usage: include at top of every page
// $pageTitle — set before including this file
// $activePage — set to match nav link (e.g. 'home', 'act1', ...)
if (!isset($pageTitle))  $pageTitle  = 'Portfolio';
if (!isset($activePage)) $activePage = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle) ?> — Portfolio</title>
  <!-- Google Fonts: Poppins (headings) + Inter (body/UI) -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700;800&display=swap" />
  <link rel="stylesheet" href="<?= $rootPath ?? '' ?>assets/css/style.css" />
  <link rel="icon" href="<?= $rootPath ?? '' ?>assets/images/favicon.ico" type="image/x-icon" />
</head>
<body>
