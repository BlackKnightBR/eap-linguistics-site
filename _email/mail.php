<?php
require("/home1/black584/public_html/PHPMailer-master/src/PHPMailer.php");
require("/home1/black584/public_html/PHPMailer-master/src/SMTP.php");
 $mail = new PHPMailer\PHPMailer\PHPMailer();
 $mail->IsSMTP(); // enable SMTP
 $mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
 $mail->SMTPAuth = true; // authentication enabled
 $mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for Gmail
 $mail->Host = "ns222.hostgator.com.br ";
 $mail->Port = 465; // or 587
 $mail->IsHTML(true);
 $mail->Username = "blackknight@blackknightstudio.com.br";
 $mail->Password = "14d78i26go";
 $mail->SetFrom("blackknight@blackknightstudio.com.br");
 $mail->Subject = "Teste";
 $mail->Body = "Escreva o texto do email aqui";
 $mail->AddAddress("digosbrito@yahoo.com.br");
    if(!$mail->Send()) {
       echo "Mailer Error: " . $mail->ErrorInfo;
    } else {
       echo "Mensagem enviada com sucesso";
    }
?>