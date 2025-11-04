<?php
    $page = "pieteikumi";
    require "header.php";
?>

<section class="admin">
    <div class="row">
        <div class="info">
            <div class="head-info head-color">Pieteikums</div>

            <?php
                if(isset($_GET['id']) && is_numeric($_GET['id'])){
                    require "../files/database.php";
                    $pieteikums_id = intval($_GET['id']);
                    $pieteikums_sql = $savienojums->prepare("SELECT * FROM uznemsana_audziekni a JOIN uznemsana_specialitates sp ON a.Specialitate = sp.Specialitates_ID JOIN uznemsana_statuss st ON a.Statuss = st.Statuss_ID WHERE Audzeknis_ID = ?");
                    $pieteikums_sql->bind_param("i", $pieteikums_id);
                    $pieteikums_sql->execute();
                    $atlasa_pieteikums = $pieteikums_sql->get_result();
                    $pieteikums = $atlasa_pieteikums->fetch_assoc();

                    # Ielasa statusus:
                    $statusi_sql = $savienojums->prepare("SELECT * FROM uznemsana_statuss");
                    $statusi_sql->execute();
                    $atlasa_statusus = $statusi_sql->get_result();
                    $statusi = "";

                    while($statuss = $atlasa_statusus->fetch_assoc()){
                        $statusi = $statusi. "<option value='{$statuss['Statuss_ID']}'>{$statuss['Stat_Nosaukums']}</option>";
                    }

                    # Saglabā statusu:
                    if(isset($_POST['atjaunot'])){
                        $statusa_id = $_POST['Statuss'];
                        $atjaunot_statusu_sql = $savienojums->prepare("UPDATE uznemsana_audziekni SET Statuss = ? WHERE Audzeknis_ID = ?");
                        $atjaunot_statusu_sql->bind_param("ii", $statusa_id, $pieteikums_id);
                        if($atjaunot_statusu_sql->execute()){
                            header("Location:pieteikumi.php");
                        }
                    }
            ?>

            <table>
                <tr>
                    <td>Vārds, uzvārds:</td>
                    <td class="value"><?php echo $pieteikums['Vards']." ".$pieteikums['Uzvards']; ?></td>
                </tr>
                <tr>
                    <td>Dzimšanas datums:</td>
                    <td class="value"><?php echo date("d.m.Y.", strtotime($pieteikums['Dzim_Dati'])); ?></td>
                </tr>
                <tr>
                    <td>Tālrunis:</td>
                    <td class="value"><?php echo $pieteikums['Talrunis']; ?></td>
                </tr>
                <tr>
                    <td>E-pasta adrese:</td>
                    <td class="value"><?php echo $pieteikums['Epasts']; ?></td>
                </tr>
                <tr>
                    <td>Dzīvesvietas adrese:</td>
                    <td class="value"><?php echo $pieteikums['Adrese']; ?></td>
                </tr>
                <tr>
                    <td>Specialitāte:</td>
                    <td class="value"><?php echo $pieteikums['Nosaukums']; ?></td>
                </tr>
                <tr>
                    <td>Izglītības iestāde:</td>
                    <td class="value"><?php echo $pieteikums['Izglitiba']; ?></td>
                </tr>
                <tr>
                    <td>Vidējais vērtējums diplomā:</td>
                    <td class="value"><?php echo $pieteikums['Vid_Vertejums']; ?></td>
                </tr>
                <tr>
                    <td>Pieteikšanās datums:</td>
                    <td class="value"><?php echo date("d.m.Y. H:i", strtotime($pieteikums['Reg_Datums'])); ?></td>
                </tr>
                <tr>
                    <td>Komentārs:</td>
                    <td class="value"><?php echo $pieteikums['Komentars']; ?></td>
                </tr>
                <tr>
                    <td>Uzņemšanas statuss:</td>
                    <td class="value">
                        <form method="POST">
                            <select name="Statuss">
                                <option value="<?php echo $pieteikums['Statuss'] ?>" selected hidden>
                                    <?php echo $pieteikums['Stat_Nosaukums'] ?>
                                </option>
                                <?php
                                    echo $statusi;
                                ?>
                            </select>
                            <button type="submit" class="btn" name="atjaunot" value="<?php echo $pieteikums['Audzeknis_ID']; ?>">Saglabāt</button>
                        </form>
                    </td>
                </tr>
            </table>

            <?php
                }else{
                    header("Location:pieteikumi.php");
                }
            ?>

        </div>
    </div>
</section>

<?php
    require "footer.php";
?>