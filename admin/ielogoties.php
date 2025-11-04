<?php
require "../files/database.php";
session_start();

$kļūda = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lietotajvards = $_POST["lietotajvards"];
    $parole = $_POST["parole"];

    $stmt = $savienojums->prepare("SELECT * FROM uznemsanas_lietotaji WHERE Lietotajvards = ?");
    if (!$stmt) {
        $kļūda = "SQL kļūda: " . $savienojums->error;
    } else {
        $stmt->bind_param("s", $lietotajvards);
        $stmt->execute();
        $rezultats = $stmt->get_result();
        $user = $rezultats->fetch_assoc();

        if ($user && password_verify($parole, $user['Parole'])) {
            $_SESSION['Lietotajs'] = $user['Lietotajvards'];
            header("Location: index.php");
            exit();
        } else {
            $kļūda = "Nepareizs lietotājvārds vai parole!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="lv" class="ielog">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ielogoties Adminiem</title>
    <link rel="stylesheet" href="../files/style.css">
    <link rel="shortcut icon" href="../images/lvt.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="../files/script.js" defer></script>
</head>

<body>
    <div class="pietAdmin">
        <div class="balts">
            <img src="../images/lvt.png">
            <h1>Ielogoties sistēmā</h1>
            <?php if (!empty($kļūda)): ?>
                <div class="kluda"><?php echo htmlspecialchars($kļūda); ?></div>
            <?php endif; ?>
            <form action="" method="POST">
                <input type="text" name="lietotajvards" id="lietotajvards" placeholder="Lietotājvārds">
                <input type="password" name="parole" id="parole" placeholder="Parole">
                <button id="ielogot">IELOGOTIES</button>
            </form>
        </div>
        <div class="zils">
            <h1>Esi sveicināts!</h1>
            <p>Audzēkņu uzņemšanas sistēmas administrēšanas vietne paredzēta tikai skolas vadībai!</p>
            <button>DOTIES UZ GALVENO LAPU</button>
        </div>
    </div>
</body>

</html>