<?php
    require "header.php";
    require "../files/database.php";
    $page="specialitates";

    $id = $_POST['edit'];
    
    $apskatit_sql = $savienojums->prepare("SELECT * FROM `uznemsana_specialitates` WHERE Specialitates_ID = ?");
    $apskatit_sql->bind_param("i", $id);
    $apskatit_sql->execute();
    $specialitates = $apskatit_sql->get_result();
    $specialitate = $specialitates->fetch_assoc();

    if(isset($_POST['rediget'])){
        $id = $_POST['rediget'];
        $nosaukums = $_POST['nosaukums'];
        $apraksts = $_POST['apraksts'];
        $attels = $_POST['attels'];

        $pievienot_sql = $savienojums->prepare("UPDATE uznemsana_specialitates SET Nosaukums = ?, Apraksts = ?, Attels_URL = ? WHERE Specialitates_ID = ?");
        $pievienot_sql->bind_param("sssi", $nosaukums, $apraksts, $attels, $id);
        if($pievienot_sql->execute()){
            header("Location:specialitates.php");
        }
    }

if(isset($_POST["edit"])){?>
<section class="admin">
<div class="row">
    <div class="info">
        <div class="head-info head-color">
            Pievienot jaunu specialitāti
        </div>
        <form method="POST">
            <div class="lauks">
                <label for="nosaukums">Specialitāte:</label>
                <input type="text" name="nosaukums" placeholder="Ievadi specialitātes nosaukumu*" required value="<?php echo $specialitate['Nosaukums']; ?>">
            </div>
            <div class="lauks">
                <label for="apraksts">Apraksts:</label>
                <textarea type="text" name="apraksts" placeholder="Ievadi specialitātes aprakstu*" required><?php echo $specialitate['Apraksts']; ?></textarea>
            </div>
            <div class="lauks">
                <label for="attels">Attēls:</label>
                <input type="text" name="attels" placeholder="Ievadi specialitātes attēla saiti*" required value="<?php echo $specialitate['Attels_URL']; ?>">
            </div>
            <button type="submit" id="pievienot" name="rediget" class="btn" value= <?php echo $specialitate['Specialitates_ID'];?>>Rediģet</button>
        </form>
        </div>
    </div>
</div>
</section>
<?php 
    }
    include "footer.php";
?>
