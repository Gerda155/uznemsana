<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ielogošanās sistēmā</title>
    <link rel="stylesheet" href="../files/style.css">
</head>
<body>
	<div class="login-container">
		<div class="login-box">
			<form action="" method="POST">
				<img src="../images/lvt.png">
				<h1>Ielogoties sistēmā</h1>
                <p>
				<?php
                    if(isset($_POST["autorizacija"])){
                        require "../files/database.php";
                        session_start();

                        $lietotajvards = $_POST["lietotajs"];
                        $parole = $_POST["parole"];

                        $lietotaja_atrasana_sql = $savienojums->prepare("SELECT * FROM uznemsanas_lietotaji WHERE Lietotajvards = ?");
                        $lietotaja_atrasana_sql->bind_param("s", $lietotajvards);
                        $lietotaja_atrasana_sql->execute();
                        $lietotaja_atrasana = $lietotaja_atrasana_sql->get_result();

                        if($lietotaja_atrasana->num_rows == 1){
                            while($lietotajs = $lietotaja_atrasana->fetch_assoc()){
                                if(password_verify($parole, $lietotajs["Parole"])){
                                    $_SESSION["lietotajvards"] = $lietotajs["Lietotajvards"];
                                    header("location: ./");
                                }else{
                                    echo "Nepareizs lietotājvārds vai parole!";
                                }
                            }
                            
                        }else{
                            echo "Nepareizs lietotājvārds vai parole!";
                        }
                    }
                ?>
                </p>
				<input type="text" name="lietotajs" placeholder="Lietotājvārds" />
				<input type="password" name="parole" placeholder="Parole" />
				<button class="btn" name="autorizacija">Ielogoties</button>
			</form>
		</div>
	</div>
</body>
</html>