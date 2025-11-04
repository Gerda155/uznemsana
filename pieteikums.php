<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uzņemšana LVT - pieteikšanās specialitātē</title>
    <link rel="stylesheet" href="files/style.css">
    <link rel="shortcut icon" href="images/lvt.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <script src="files/script.js" defer></script>
</head>
<body>
    <header>
        <a href="./" class="logo">Liepājas Valsts tehnikums</a>
        <nav>
            <a href="./#">Sākums</a>
            <a href="./#specialitates">Uzņemšana</a>
            <a href="./#informacija">Par mums</a>
            <a href="./#iepazisti">Iepazīsti tehnikumu</a>
            <a href="./#kontakti">Kontakti</a>
        </nav>
        <div id="menu-btn" class="fas fa-bars"></div>
    </header>

    <div id="pieteiksanas">
        <?php
            session_start(); # Šī sesija paredzēta paziņojumiem

            if(isset($_GET['id']) && is_numeric($_GET['id'])){
                require "files/database.php";
                $id = intval($_GET['id']);
                $specialitates_sql = $savienojums->prepare("SELECT * FROM uznemsana_specialitates WHERE Specialitates_ID = ?");
                $specialitates_sql->bind_param("i", $id);
                $specialitates_sql->execute();
                $atlasa_specialitati = $specialitates_sql->get_result();
                $specialitate = $atlasa_specialitati->fetch_assoc();

                $spec_nosaukums = $specialitate['Nosaukums'];

                if(!$specialitate){
                    $_SESSION['pazinojums'] = "Kļūda! Specialitāte neeksistē!";
                    header("Location: ./");
                }

                if(isset($_POST['pieteikties'])){
                    $spec_id = $specialitate['Specialitates_ID'];
                    $vards = $_POST['vards'];
                    $uzvards = $_POST['uzvards'];
                    $dzim_dati = $_POST['dzimDati'];
                    $talrunis = $_POST['talrunis'];
                    $epasts = $_POST['epasts'];
                    $adrese = $_POST['adrese'];
                    $izglitiba = $_POST['izglitiba'];
                    $vid_vert = $_POST['vidVertejums'];
                    $komentars = $_POST['komentars'];

                    $parbaude_sql = $savienojums->prepare("SELECT * FROM uznemsana_audziekni WHERE Talrunis = ? OR Epasts = ?");
                    $parbaude_sql->bind_param("ss", $talrunis, $epasts);
                    $parbaude_sql->execute();
                    $parbaude = $parbaude_sql->get_result();

                    if($parbaude->num_rows>=2){
                        $_SESSION['pazinojums'] = "Kļūda! Sasniegts pieteikumu limits. Sazinieties ar uzņemšanas komisiju pa tālruni!</p>";
                        header("Location: ./");
                    }else{
                        
                        $obligatie_ievadlauki = [$vards, $uzvards, $dzim_dati, $talrunis, $epasts, $adrese, $izglitiba, $vid_vert];

                        if(!in_array("", $obligatie_ievadlauki, true)){
                            $pieteikties_sql = $savienojums->prepare("INSERT INTO `uznemsana_audziekni`(`Vards`, `Uzvards`, `Dzim_Dati`, `Talrunis`, `Epasts`, `Adrese`, `Specialitate`, `Izglitiba`, `Vid_Vertejums`, `Komentars`) VALUES (?,?,?,?,?,?,?,?,?,?)");
                            $pieteikties_sql->bind_param("sssississs", $vards, $uzvards, $dzim_dati, $talrunis, $epasts, $adrese, $spec_id, $izglitiba, $vid_vert, $komentars);

                            if($pieteikties_sql->execute()){
                                $_SESSION['pazinojums'] = "Pieteikšanās ir noritējusi veiksmīgi! Drīz ar jums sazināsimies!";
                            }else{
                                $_SESSION['pazinojums'] = "Kļūda sistēmā. Pieteikšanās nav noritējusi veiksmīgi! Lūdzam sazināties ar mums pa tālruni.";
                            }
                        }else{
                            $_SESSION['pazinojums'] = "Pieteikšanās nav noritējusi veiksmīgi. Kāds no ievades laukiem aizpildīts nekorekti!"; # šis parādīsies tikai, ja kāds plēsīs mājaslapu
                        }
                        header("Location: ./");
                    }
                }    
        ?>
        <h1>
            Pieteikšanās specialitātē <br>
            <span>
                <?php echo $spec_nosaukums; ?>
            </span>
        </h1>
        <form method="POST">
            <div class="inputs">
                <label>Vārds:</label>
                <input type="text" name="vards" title="Vārds" required>
                <label>Uzvārds:</label>
                <input type="text" name="uzvards" title="Uzvārds" required>
                <label>Dzimšanas datums:</label>
                <input type="date" min="2005-01-01" max="2010-12-31" name="dzimDati" title="Dzimšanas dati" required>
                <label>Tālrunis:</label>
                <input type="tel" pattern="[0-9]{8}" placeholder="2xxxxxxx" name="talrunis" title="Tālrunis" required>
                <label>E-pasts:</label>
                <input type="email" name="epasts" title="E-pasts" required>
                <label>Deklarētās dzīvesvietas adrese:</label>
                <input type="text" name="adrese" title="Deklarētās dzīvesvietas adrese" required>
                <label>Absolvētā mācību iestāde:</label>
                <input type="text" name="izglitiba" title="Absolvētā mācību iestāde" required>
                <label>Vidējais vērtējums diplomā:</label>
                <input type="number" min=4 max=10 step="any" name="vidVertejums" title="Vidējais vērtējums diplomā" required>
                <label>Jūsu komentārs:</label>
                <input type="text" name="komentars" title="Jūsu komentārs">
            </div>
            <button type="submit" name="pieteikties" class="btn">Pieteikties</button>
        </form>
        <?php
            }else{
                $_SESSION['pazinojums'] = "Kļūda! Specialitāte neeksistē!";
                header("Location: ./");
            }
        ?>
    </div>

    <footer>
        Liepājas Valsts tehnikums &copy; 2025
    </footer>
</body>
</html>