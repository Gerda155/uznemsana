<?php
    require "header.php";
    require "../files/database.php";
    $page="specialitates";

    if(isset($_POST['pievienot'])){
        $nosaukums = $_POST['nosaukums'];
        $apraksts = $_POST['apraksts'];
        $attels = $_POST['attels'];

        $pievienot_sql = $savienojums->prepare("INSERT INTO `uznemsana_specialitates` (`Nosaukums`, `Apraksts`, `Attels_URL`) VALUES (?, ?, ?)");
        $pievienot_sql->bind_param("sss", $nosaukums, $apraksts, $attels);
        if($pievienot_sql->execute()){
            header("Location:specialitates.php");
        }
    }
?>

<section class="admin">
<div class="row">
    <div class="info">
        <div class="head-info head-color">
            Pievienot jaunu specialitāti
        </div>
        <form method="POST">
            <div class="lauks">
                <label for="nosaukums">Specialitāte:</label>
                <input type="text" name="nosaukums" placeholder="Ievadi specialitātes nosaukumu*" required>
            </div>
            <div class="lauks">
                <label for="apraksts">Apraksts:</label>
                <textarea type="text" name="apraksts" placeholder="Ievadi specialitātes aprakstu*" required></textarea>
            </div>
            <div class="lauks">
                <label for="attels">Attēls:</label>
                <input type="text" name="attels" placeholder="Ievadi specialitātes attēla saiti*" required>
            </div>
            <button type="submit" id="pievienot" name="pievienot" class="btn">Pievienot</button>
        </form>
        </div>
    </div>
</div>
</section>

<?php
    include "footer.php";
?>
