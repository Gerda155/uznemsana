<?php
    $page = "sakums";
    require "header.php";
    require "kopsavilkums.php";
?>

<section class="admin">
    <div class="kopsavilkums">
        <div class="info-box">
            <span><?php echo $jauni_piet; ?></span>
            <div>
                <h3>Jauni pieteikumi</h3>
                <p>pēdējo 24h laikā</p>
            </div>
        </div>
        <div class="info-box">
            <span><?php echo $parbauditi_piet; ?></span>
            <div>
                <h3>Pārbaudīti dokumenti</h3>
                <p>kopš uzņemšanas sākuma</p>
            </div>
        </div>
        <div class="info-box">
            <span><?php echo $visi_piet; ?></span>
            <div>
                <h3>Pieteikumi kopā</h3>
                <p>kopš uzņemšanas sākuma</p>
            </div>
        </div>
        <div class="info-box">
            <span><?php echo $visas_spec; ?></span>
            <div>
                <h3>Aktīvās speicalitātes</h3>
                <p>kurām var pieteikties</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="info">
            <div class="head-info">Jaunākie pieteikumi:</div>
            <table>
                <tr>
                    <th>Skolēns</th>
                    <th>Specialitāte</th>
                    <th>Datums</th>
                </tr>

                <?php
                    while($pieteikums = $jaunakie_piet->fetch_assoc()){
                        echo "
                            <tr>
                                <td>{$pieteikums['Vards']} {$pieteikums['Uzvards']}</td>
                                <td>{$pieteikums['Nosaukums']}</td>
                                <td>".date("d.m.Y. H:i", strtotime($pieteikums['Reg_Datums']))."</td>
                            </tr>
                        ";
                    }
                ?>
            </table>
        </div>

        <div class="info info-sm">
            <div class="head-info">Pieprasītākās specialitātes:</div>
            <table>
                <tr>
                    <th>Specialitāte</th>
                    <th>Pieteikumi kopā</th>
                </tr>

                <?php
                    while($specialitate = $piepr_spec->fetch_assoc()){
                        echo "
                            <tr>
                                <td>{$specialitate['Nosaukums']}</td>
                                <td>{$specialitate['Skaits']}</td>
                            </tr>
                        ";
                    }
                ?>
            </table>
        </div>
    </div>
</section>

<?php
    require "footer.php";
?>