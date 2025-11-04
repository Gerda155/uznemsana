<?php
    require "header.php";
    require "../files/database.php";
    $page="specialitates";

    #Dzēst
    if(isset($_POST['delete'])){
        $id = $_POST['delete'];
        $dzest_specialitati_sql = $savienojums->prepare("UPDATE uznemsana_specialitates SET Izdzests = 1 WHERE Specialitates_ID = ?");
        $dzest_specialitati_sql->bind_param("i", $id);
        if($dzest_specialitati_sql->execute()){
            header("Location:specialitates.php");
        }
    }
?>

<section class="admin">
<div class="row">
    <div class="info">
        <div class="head-info head-color">
                Specialitāšu pārvaldība
                <a href="new.php" class="btn">Pievienot specialitāti <i class="fa-solid fa-circle-plus"></i></a>
            </div>
            <table class="admninTabula">
                <thead>
                    <tr>
                        <th>Attēls</th>
                        <th>Specialitāte</th>
                        <th>Apraksts</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $specialitates_sql = $savienojums->prepare("SELECT * FROM uznemsana_specialitates");
                    $specialitates_sql->execute();
                    $specialitates = $specialitates_sql->get_result();

                    while($specialitate = $specialitates->fetch_assoc()){
                        $izdzests = $specialitate['Izdzests'];
                        if($izdzests == 0){
                        echo "
                            <tr>
                                <td><img src='{$specialitate['Attels_URL']}'></td>
                                <td>{$specialitate['Nosaukums']}</td>
                                <td>{$specialitate['Apraksts']}</td>
                                <td>    
                                    <form method='POST' action='edit.php'>
                                        <button type='submit' name='edit' class='btn' value="; echo $specialitate['Specialitates_ID']; echo">
                                            <i class='fas fa-edit'></i>
                                        </button>
                                    </form>
                                </td>
                                <td>       
                                    <form method='POST'>
                                        <button type='submit' name='delete' class='btn' value="; echo $specialitate['Specialitates_ID']; echo">
                                            <i class='fa-solid fa-trash'></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                          ";
                       }
                    }
                ?>
                </tbody>
            </table>
        </div>
</div>
</section>

<?php
    include "footer.php";
?>
