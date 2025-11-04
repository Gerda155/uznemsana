<?php
    require "../files/database.php";

    function iegutSkaitu($savienojums, $sql){
        $statistikas_sql = $savienojums->prepare($sql);
        $statistikas_sql->execute();
        $rezultats = $statistikas_sql->get_result();
        $dati = $rezultats->fetch_assoc();
        return $dati ? current($dati) : "-";
    }

    # 1.statistika:
    $jauni_piet_sql = "SELECT COUNT(Audzeknis_ID) FROM `uznemsana_audziekni` WHERE Reg_Datums BETWEEN NOW() - INTERVAL 1 DAY AND NOW()";
    $jauni_piet = iegutSkaitu($savienojums, $jauni_piet_sql);

    # 2.statistika:
    $parbauditi_piet_sql = "SELECT COUNT(Audzeknis_ID) FROM `uznemsana_audziekni` WHERE Statuss = 3";
    $parbauditi_piet = iegutSkaitu($savienojums, $parbauditi_piet_sql);

    # 3.statistika:
    $visi_piet_sql = "SELECT COUNT(Audzeknis_ID) FROM `uznemsana_audziekni`";
    $visi_piet = iegutSkaitu($savienojums, $visi_piet_sql);

    # 4.statistika:
    $visas_spec_sql = "SELECT COUNT(Specialitates_ID) FROM `uznemsana_specialitates`";
    $visas_spec = iegutSkaitu($savienojums, $visas_spec_sql);

    # Jaunākie pieteikumi:
    $jaunakie_piet_sql = $savienojums->prepare("SELECT Vards, Uzvards, Specialitate, Nosaukums, Reg_Datums FROM uznemsana_audziekni a JOIN uznemsana_specialitates sp ON a.Specialitate = sp.Specialitates_ID ORDER BY Reg_Datums DESC LIMIT 8");
    $jaunakie_piet_sql->execute();
    $jaunakie_piet = $jaunakie_piet_sql->get_result();

    # Pieprasītākās specialitātes:
    $piepr_spec_sql = $savienojums->prepare("SELECT Specialitate, Nosaukums, COUNT(Specialitate) AS Skaits FROM uznemsana_audziekni a JOIN uznemsana_specialitates sp ON a.Specialitate = sp.Specialitates_ID GROUP BY Specialitate ORDER BY COUNT(Specialitate) DESC LIMIT 8");
    $piepr_spec_sql->execute();
    $piepr_spec = $piepr_spec_sql->get_result();
?>