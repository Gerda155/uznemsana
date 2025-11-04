<?php
# Bibliotēkas dokumenti un faili: https://github.com/PHPMailer/PHPMailer

session_start(); # Šī sesija paredzēta paziņojumiem

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

if(isset($_POST['nosutitEpastu'])){
    try {
        //Server settings
        $mail->CharSet = "UTF-8";
        $mail->SMTPDebug = 0; # 1 - rādīt errorus; 0 - slēpt errorus
        $mail->isSMTP(); //Send using SMTP
        $mail->Host       = 'smtp.gmail.com'; //Set the SMTP server to send through
        $mail->SMTPAuth   = true; //Enable SMTP authentication
        $mail->Username   = 'lvt.4pt@gmail.com'; //SMTP username
        $mail->Password   = 'npdw kusw hump ooct'; //SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; //Enable implicit TLS encryption
        $mail->Port       = 465;   //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

        //Recipients
        $mail->setFrom('lvt.4pt@gmail.com', 'LVT uzņemšana');
        $mail->addAddress('lvt.4pt@gmail.com', 'LVT uzņemšana'); //Add a recipient

        //Content
        $mail->isHTML(true); //Set email format to HTML
        $mail->Subject = 'KRISTOVSKIS - Jauna ziņa no LVT uzņemšanas sistēmas kontaktu formas';
        $mail->Body    = '
                            <p>Ziņas sūtītāja vārds: '.$_POST['vards'].'</p>
                            <p>Ziņas sūtītāja e-pasts: '.$_POST['epasts'].'</p>
                            <p>Ziņas sūtītāja tālrunis: '.$_POST['talrunis'].'</p>
                            <p>Ziņojums: '.$_POST['zinojums'].'</p>
        ';

        $mail->send();
        $_SESSION['pazinojums'] = 'Jūsu ziņa ir nosūtīta! Sazināsimies ar Jums pavisam drīz!';
    } catch (Exception $e) {
        $_SESSION['pazinojums'] = "Sazinies ar mums pa tālruni. Ziņu šobrīd nevar nosūtīt. Kļūda sistēmā: {$mail->ErrorInfo}";
    }
}

header("location: .././");

?>