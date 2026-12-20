<?php 
 if(session_status() === PHP_SESSION_NONE) {
 	session_start();
 }
 if(!isset($_SESSION["user"]) || ($_SESSION["senha"] ?? false) !== true) {
 	header("Location:../index.php");
 	exit;
 	
   }
  ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Site clayton</title>
  <link href="../bootstrap/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/img.css">
  <link rel="stylesheet" href="../css/folha.css">
  <link rel="shortcut icon" href="../images/favicon/favicon.png"> 
</head>
<body>
  <nav class="navbar bg-dark navbar-dark navbar-expand-lg">
    <a class="navbar-brand" href="../templates/template.php">
  	<img src="../images/icones/logo_b.jpg" alt="logo">
   </a>
	   <!-- Menu sanduíche -->
	   <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#menu">
	   	 <span class="navbar-toggler-icon"></span>
	   	</button>
     <div id="menu" class="collapse navbar-collapse">
       <ul class="navbar-nav ">
	    <li class="nav-item">
		  <a class="nav-link active" href="../templates/template.php">Início</a>
		 </li>
		 <li class="nav-item"> 
		   <a class="nav-link" href="../templates/in_conteudo.php">Conteúdo</a>
		  </li>
		  <li class="nav-item">
		    <a class="nav-link" href="../templates/produtos.php">Enviar foto</a>
		  </li>
		   <li class="nav-item">
			<a class="nav-link" href="../templates/vendas.php">Vendas</a>
		   </li>
		</ul>
        
        <ul class="navbar-nav ml-auto">
	       <li class="nav-item ">
	        <form class="form-inline" method="get" action="buscar.php">
			  <div class="input-group">
			    <input type="text" name="buscar" placeholder="Buscar" class="form-control">
			     <input type="submit" class="btn btn-primary input-group-append">
			    </div>
			  </form>
		    </li>
		     <li class="nav-item">
			   <a class="nav-link" href="../logica/logout.php" 
				onclick="return confirm('Tem certeza que deseja sair do sistema?');">
				Sair
				</a>
			 </li>
		 </ul>     
     </div>
</nav>

<?php
    require_once __DIR__ . '/../logica/include_bd.php';
    $logado = $_SESSION['user'];
    date_default_timezone_set('America/Sao_Paulo');
	if(!isset($SESSION["inicio"])) {
	  $_SESSION["inicio"] = date("d/m/Y H:i");
    }
    $d = $_SESSION["inicio"];
    echo "<p style ='margin:10px; color:#0F0A0A;'>$d</p>";
	echo "<p style = 'margin:10px; color:blue;'>Olá, " . htmlspecialchars($logado, ENT_QUOTES, 'UTF-8') . "!</p>";
    echo "<script language='javascript' type='text/javascript'>
	   setTimeout(function(){
	    window.location.href='../logica/logout.php';},172800000);
	      </script>";
 
  ?>

      
    






