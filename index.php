<?php
    session_start(); # Šī sesija paredzēta paziņojumiem
?>
<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uzņemšana LVT</title>
    <link rel="stylesheet" href="files/style.css">
    <link rel="shortcut icon" href="images/lvt.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <script src="files/script.js" defer></script>
</head>
<body>
    <header>
        <a href="./" class="logo">Liepājas Valsts tehnikums</a>
        <nav>
            <a href="#">Sākums</a>
            <a href="#specialitates">Uzņemšana</a>
            <a href="#informacija">Par mums</a>
            <a href="#iepazisti">Iepazīsti tehnikumu</a>
            <a href="#kontakti">Kontakti</a>
        </nav>
        <div id="menu-btn" class="fas fa-bars"></div>
    </header>

    <section id="sakums" class="flex-row">
        <div class="content">
            <h1>LVT uzsāk jauno audzēkņu uzņemšanu</h1>
            <p>Sākot no jūnija jaunieši var iesniegt dokumentus mācībām Liepājas Valsts tehnikumā, lai jau nākamajā mācību gadā apgūtu kādu no darba tirgū pieprasītām profesijām.</p>
            <a href="#specialitates" class="btn">Apskatīt specialitātes</a>
        </div>
        <div class="image">
            <img src="images/main.png" alt="">
        </div>
    </section>

    <section id="specialitates">
        <h1>Piesakies kādā no <span>specialitātēm</span></h1>
        <div class="box-container">
            <?php
                require "files/database.php";
                $specialitates_sql = $savienojums->prepare("SELECT * FROM uznemsana_specialitates");
                $specialitates_sql->execute();
                $atlasa_specialitates = $specialitates_sql->get_result();

                while($specialitate = $atlasa_specialitates->fetch_assoc()){
                    $izdzests = $specialitate['Izdzests'];
                    if($izdzests == 0){
                    echo "
                        <div class='box'>
                            <img src='{$specialitate['Attels_URL']}'>
                            <h3>{$specialitate['Nosaukums']}</h3>
                            <p>{$specialitate['Apraksts']}</p>
                            <a href='pieteikums.php?id={$specialitate['Specialitates_ID']}' class='btn'>Pieteikties</a>
                        </div>
                    ";
                    }
                }
            ?>
        </div>
    </section>

    <section id="informacija">
        <h1>Par <span>Liepājas Valsts tehnikums</span></h1>
        <div class="flex-row">
            <div class="image">
                <img src="images/about.png">
            </div>
            <div class="content">
                <h2>Kurzemes reģiona lielākais tehnikums</h2>
                <p>Liepājas Valsts tehnikums ir Kurzemes reģiona lielākā profesionālās izglītības iestāde ar plašāko piedāvāto izglītības programmu klāstu. Tas nodrošina kompetentu un kvalitatīvu speciālistu sagatavošanu gan pēc pamatskolas, gan pēc vidusskolas beigšanas un arī mūžizglītības kontekstā, atbilstoši reģiona attīstības vajadzībām un dinamikai. Tehnikums ir elastīgs un atvērts moderno tehnoloģiju un jaunu programmu ieviešanai.</p>
                <div class="icons-container">
                    <div class="icon">
                        <i class="fas fa-award"></i>
                        <h4>25+ specialitātes</h4>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user"></i>
                        <h4>1200+ audzēkņu</h4>
                    </div>
                    <div class="icon">
                        <i class="fas fa-project-diagram"></i>
                        <h4>Neskaitāmi sadarbības partneri</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="iepazisti">
        <h1>Iepazīsti <span>tehnikumu</span></h1>
        <div class="box-container">
            <div class="box">
                <img src="images/lvt1.jpg">
                <div class="content">
                    <h3>LVT Ventspils ielā</h3>
                    <p>2025. gada marts</p>
                </div>
            </div>
            <div class="box">
                <img src="images/lvt2.jpg">
                <div class="content">
                    <h3>LVT Vānes ielā</h3>
                    <p>2025. gada marts</p>
                </div>
            </div>
            <div class="box">
                <img src="images/lvt3.jpg">
                <div class="content">
                    <h3>LVT telpas Ventspils ielā</h3>
                    <p>2025. gada marts</p>
                </div>
            </div>
            <div class="box">
                <img src="images/lvt4.jpg">
                <div class="content">
                    <h3>LVT telpas Vānes ielā</h3>
                    <p>2025. gada marts</p>
                </div>
            </div>
            <div class="box">
                <img src="images/lvt5.jpg">
                <div class="content">
                    <h3>LVT aktu zāle Ventspils ielā</h3>
                    <p>2025. gada marts</p>
                </div>
            </div>
            <div class="box">
                <img src="images/lvt6.jpg">
                <div class="content">
                    <h3>LVT bibliotēka</h3>
                    <p>2025. gada marts</p>
                </div>
            </div>
        </div>
    </section>

    <section id="kontakti">
        <h1>Kontakti</h1>
        <div class="box-container">
            <div class="contact-box">
                <i class="fas fa-phone"></i>
                <div class="contact">
                    <p>+371 69 999 999</p>
                    <p>+371 69 999 998</p>
                </div>
                
            </div>
            <div class="contact-box">
                <i class="fas fa-envelope"></i>
                <div class="contact">
                    <p>lvt@lvt.lv</p>
                    <p>uznemsana@lvt.lv</p>
                </div>
            </div>
            <div class="contact-box">
                <i class="fas fa-map-marker-alt"></i>
                <div class="contact">
                    <p>Ventspils iela 51, <br> Liepāja, LV-3405, Latvija</p>
                </div>
            </div>
        </div>
        <div class="row">
            <iframe class="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d24538.296252292257!2d21.01105825042034!3d56.528952523790004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x46faa7ccb271be93%3A0xf9d1bf3406ae7d9d!2sLiep%C4%81jas%20Valsts%20tehnikums!5e0!3m2!1slv!2slv!4v1635667959583!5m2!1slv!2slv" width="600" height="460" allowfullscreen="" loading="lazy"></iframe>
            <form action="files/mail.php" method="post">
                <input type="text" name="vards" placeholder="Vārds" required>
                <input type="text" name="epasts" placeholder="E-pasts" required>
                <input type="text" name="talrunis" placeholder="Tālrunis" required>
                <textarea name="zinojums" placeholder="Tavs ziņojums" required></textarea>
                <button type="submit" name="nosutitEpastu" class="btn">Sazināties</button>
            </form>
        </div>
    </section>
    
    <footer>
        Liepājas Valsts tehnikums &copy; 2025
    </footer>

    <?php
        if(isset($_SESSION['pazinojums'])){
    ?>
    <div class="notification">
        <div class="box">
            <div><?php echo $_SESSION['pazinojums']; ?></div>
            <button id="notif-close" class="btn btn-sm">Aizvērt</button>
        </div>
    </div>
    <?php
            unset($_SESSION['pazinojums']); # uzreiz pēc paziņojuma parādīšanās, paziņojuma sesijas mainīgais tiek deaktivizēts
        }
    ?>
    
</body>
</html>