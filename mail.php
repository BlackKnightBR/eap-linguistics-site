<!DOCTYPE HTML>
<html lang="en-GB" dir="ltr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>English and Portuguese - Linguistics</title>
        <link type="text/css" rel="stylesheet" href="_css/estilo.css">
		<link type="text/css" rel="stylesheet" href="_css/caixas.css">
		<link type="text/css" rel="stylesheet" href="_css/index.css">
		<link type="text/css" rel="stylesheet" href="_css/paginasInternas.css">
		<link type="text/css" rel="stylesheet" href="_css/conosco.css">
		<link type="text/css" rel="stylesheet" href="_css/animacoes.css">
    </head>
	<body>
		<header id='enteteEAP' class='container'><span>info@eaplinguistics.com</span>  |  <span>+44 (0) 7506-042458 (UK)</span> </header>
		<nav id='menuEAP' class='container'>
			<figure>
				<a href='index.html'><img src='_imagens/logo/EAPLogo(black).png'></a>
			</figure>
			 
			<ul>
				<li><a href='sobre.html'>About Us<img src='_imagens/icones/arrow.png'></a></li>
				<li><a id='lesIndustries'>Industries Served<img src='_imagens/icones/arrow.png'></a>
					<ul class='dropdown drop1'>
						<li><a href='trabalhos.html'>Market Research</a></li>
						<li><a href='ciencias.html'>Life Sciences</a></li>
						<li><a href='media.html'>Media</a></li>
					</ul>
				</li>
					
				<li><a id='services'>Services<img src='_imagens/icones/arrow.png'></a>
					<ul class='dropdown drop2'>
						<li><a href='serviços.html'>Translation</a></li>
						<li><a href='editar.html'>Editing/Proofreading</a></li>
						<li><a href='correção.html'>Post-editing of machine translation</a></li>
						<li><a href='legendas.html'>Subtitling</a></li>
						<li><a href='revisão.html'>Subject-matter expert review</a></li>
						<li><a href='transcrição.html'>Transcription</a></li>
						<li><a href='analise.html'>Content analysis</a></li>
						<li><a href='moderação.html'>Online community moderation</a></li>
						<li><a href='localização.html'>Localization</a></li>
					</ul>
				</li>
				<li><a href='linguas.html'>Languages<img src='_imagens/icones/arrow.png'></a></li>
				<li><a id='quisommesnous' href='conosco.html' style='color: #fffef1'>Contact US</a></li>
			</ul>
			<img id='menuEAPalt' src='_imagens/icones/barMenu.png'>
			<ol class='dropdown drop3'>
				<li><a href='sobre.html'>About Us</a></li>
				<li><a>Industries Served</a>
					<ol>
						<li><a href='trabalhos.html'>Market Research</a></li>
						<li><a href='ciencias.html'>Life Sciences</a></li>
						<li><a href='media.html'>Media</a></li>
					</ol>
				</li>
				<li><a>Services</a>
					<ol>
						<li><a href='serviços.html'>Translation</a></li>
						<li><a href='editar.html'>Editing/Proofreading</a></li>
						<li><a href='correção.html'>Post-editing of machine translation</a></li>
						<li><a href='legendas.html'>Subtitling</a></li>
						<li><a href='revisão.html'>Subject-matter expert review</a></li>
						<li><a href='transcrição.html'>Transcription</a></li>
						<li><a href='analise.html'>Content analysis</a></li>
						<li><a href='moderação.html'>Online community moderation</a></li>
						<li><a href='localização.html'>Localization</a></li>
					</ol>
				</li>
				<li><a href='linguas.html'>Languages</a></li>
				<li><a href='conosco.html'>Contact US</a></li>	
			</ol>
		</nav>
		<!-- Final do cabeçalho -->
		
		<div id='banniereEAP' class='container'>
			<div>
				<span>Contact us</span>
			</div>
		</div>
		
		<div class='checkOutHolder box100 lists' style='height:300px; display:flex; text-align:center;'>
				<?php
				require("/home1/black584/public_html/PHPMailer-master/src/PHPMailer.php");
				require("/home1/black584/public_html/PHPMailer-master/src/SMTP.php");

				$mail = new PHPMailer\PHPMailer\PHPMailer();
				$host = "ns1010.hostgator.com.br";
				$sender = 'envio@blackknightstudio.com.br';
				$senderMail = $_POST['deEmail'];
				$name = $_POST['nome'];
				$pass = '3M7;Ih1%wVov';
				$receiver = 'karen@eapmedicaltranslations.com';
				$message = $_POST['mensagem'];
				$pagina =  $_POST['formulário'];
				$privacy = $_POST['privacy'];

				$body1 = 'Name: '.$name.'<br>';
				$body2 = 'Email: '.$senderMail.'<br>';
				$filter = true;
				
				
				if($pagina == 'contato') {
					$company = $_POST['company'];
					$phone = $_POST['tel'];
					$subject = $_POST['assunto'];
					$body3 = 'Subject: '.$subject.'<br>';
					$body4 = 'Phone: '.$phone.'<br>';
					$body5 = 'Company: '.$company.'<br>';
					$body6 = 'Message: '.$message.'<br>';
					$body7 = 'Privacy acceptance: '.$privacy;
					$messageFinal = $body1.$body2.$body3.$body4.$body5.$body6.$body7;
					$mail->Body = $messageFinal;
				} elseif ($pagina == 'linguista') {
					$agnfree = $_POST['agnFree'];
					$fromTo1 = $_POST['fromTo1'];
					$fromTo2 = $_POST['fromTo2'];
					$yearsEx = $_POST['vol'];
					$takeTheT = $_POST['fav_language'];
					$reference = $_POST['reference'];
					$curency = $_POST['currency'];
					$unit= $_POST['unit'];
					$cost = $_POST['cost'];
					$subject = 'Linguists application.';
					$body3 = 'Subject: '.$subject.'<br>';
					$body4 = 'Language combination:<br> From: '.$fromTo1.' to '.$fromTo2.'<br>';
					$body5 = 'Agency or Linguist: '.$agnfree.'<br>';
					$body6 = 'Years of experience: '.$yearsEx.'<br>';
					$body7 = 'Willingness to take the test: '.$takeTheT.'<br>';
					$body8 = 'Willingness to provide reference: '.$takeTheT.'<br>';
					$body9 = 'Currency '.$curency.' Unit '.$unit.' Cost '.$cost.'<br>';
					$body10 = 'Privacy acceptance: '.$privacy.'<br>';
					$body11 = 'Message: '.$message;
					$messageFinal = $body1.$body2.$body3.$body4.$body5.$body6.$body7.$body8.$body9.$body10;
					$mail->Body = $messageFinal;
					if( $agnfree == 'Agency' || intval($yearsEx) < 3 || $takeTheT =='No' || $reference == 'No' || $privacy == 'No' ){
						$filter = false;
					}
				}
				
				if($filter){
					$mail->IsSMTP(); // enable SMTP
					//$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
					$mail->SMTPAuth = true; // authentication enabled
					$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for Gmail
					$mail->Host = $host;
					$mail->Port = 465; // or 587
					$mail->IsHTML(true);
					$mail->Username = $sender;
					$mail->Password = $pass;
					$mail->SetFrom($senderMail); 
					$mail->Subject = $subject;
					$mail->AddAddress($receiver); //Email de destino

					if(!$mail->Send()) {
						echo '<h1 style="margin-top:125px" >Sorry something went wrong try again later.</h1>';
					} elseif($pagina == 'contato') {
						echo '<h1 style="margin-top:125px" >Thank you for your message!</h1>';
					} elseif($pagina == 'linguista') {
						echo '<h1 style="margin-top:100px" >Thank you for your  and interest in working with EAP.</h1><br>';
						echo '<h1> Our vendor management department will be in touch with you ASAP.</h1><br>';
						echo '<h3>Kind regards,</h3><br>';
						echo '<h3>EAP Team.</h3>';
					}
				} else {
					echo '<h1 style="margin-top:80px" >Thank you for your  and interest in working with EAP.</h1><br>';
					echo '<h2>Unfortunately, you do not meet our requirements at this time</h2><br>';
					echo '<h3>If you want us to keep you posted on future openings and projects, please sign up to our <a href="http://eepurl.com/dl4qMH">mailing list</a></h3><br>';
					echo '<h3>We post all of our opportunities to our list first, and we also share information about the translation industry and other matters we find relevant to life sciences/media linguists.</h3><br>';
					echo '<h3>We do not share your details with anyone.</h3><br>';
					echo '<h3>Thank you in advance and all the best in your career!</h3><br>';
					echo '<h3>Kind regards!</h3><br>';
					echo '<h4>EAP Team.<h4>';
				}
				
				?>
		</div>
		
		
		<!-- Início do rodapé -->
		<footer id='piedepageEAP' class='container'>
			<figure>
				<img src='_imagens/logo/EAPlogo(noir).png'>
			</figure>
			<div class='box20'>
				<span>Find us</span>
				<ul>
					<li>+44 (0)7506-042458</li>
					<li>info@eaplinguistics.com</li>
				</ul>
			</div>
			<div class='box20'>
				<span>Follow us</span>
				<ul>
					<li><img src='_imagens/icones/LinkedIn.png'><a href=' https://www.linkedin.com/company/eaplinguistics'>EAP professional</a></li>
					<li><img src='_imagens/icones/Facebook.png'><a href='https://www.facebook.com/EAPLinguistics/'>EAP social</a></li>
					<li><img src='_imagens/icones/Twitter.png'><a href='https://twitter.com/EAPLinguistics'>EAP ideas</a></li>
				</ul>
			</div>
			<div class='box20'>
				<span>Documentation</span>
				<ul>
					<li><a target='_blank' href='_documents/QUALITY POLICY 05_2022 signed.pdf'>Quality Policy</a></li>
					<li><a target='_blank' href='_documents/T&Cs for supply of services to business customers.pdf'>T&amp;Cs</a></li>
					<li><a target='_blank' href='_documents/Website privacy policy.pdf' >Website Privacy Policy</a></li>
				</ul>
			</div>
		</footer>
		<div id='validationEAP' class='container'>
			<span> EAP Linguistics ltd. is a privately held company limited by shares incorporated in England and Wales. Company Registration no. 10466076 VAT no. GB 263442413. © 2022. All Rights Reserved.</span>
		</div>
	<script type="text/javascript" src="_js/styleFunctions.js"></script>
	</body>
</html>

