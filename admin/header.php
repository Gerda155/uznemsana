<?php
    session_start(); # Šī sesija paredzēta paziņojumiem
    if(!isset($_SESSION['lietotajvards'])){
        header("Refresh: 0; url=login.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uzņemšana LVT - Administrēšana</title>
    <link rel="stylesheet" href="../files/style.css">
    <link rel="shortcut icon" href="../images/lvt.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <script src="../files/script.js" defer></script>
</head>
<body>
    <header>
        <a href="./" class="logo">Liepājas Valsts tehnikums</a>
        <nav>
            <a href="./" class="<?php echo($page == 'sakums' ? 'current' : ''); ?>"><i class="fas fa-home"></i> Sākums</a>
            <a href="pieteikumi.php" class="<?php echo($page == 'pieteikumi' ? 'current' : ''); ?>"><i class="fas fa-users"></i> Pieteikumi</a>
            <a href="specialitates.php" class="<?php echo($page == 'specialitates' ? 'current' : ''); ?>"><i class="fas fa-tasks"></i> Specialitātes</a>
            <a href="../" target="_blank"><i class="fas fa-sign-out-alt"></i> Uz galveno lapu</a>
        </nav>

        <nav>
            <a href="logout.php"><b><?php echo ($_SESSION['lietotajvards']); ?></b> <i class="fas fa-power-off"></i></a> 
        </nav>
        <div id="menu-btn" class="fas fa-bars"></div>
    </header>