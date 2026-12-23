<?php
  require "../../admin/login-logout/include_bd.php";
  
  if($_SERVER["REQUEST_METHOD"] !== "POST") {
  	exit("Acesso inválido.");
  }
  if(!isset($_POST["preco"]) || trim($_POST["preco"]) === "") {
  	echo "<script>
  	        alert('Informe um preço válido');
  	        window.location.href='../template/atualizaPreco.php';
  	        </script>";
  	        exit;
  	    }

  $novoPreco = trim($_POST["preco"]);

  if(!preg_match("/^\d{1,6}([,.]\d{1,2})?$/", $novoPreco)) {
  	echo "<script>
  	         alert('Formato de preço inválido!');
  	         window.location.href='../templates/atualizaPreco.php';
  	       </script>";
  	       exit;
  	   }

  	 $novoPreco = str_replace(",","." , $novoPreco);

  	 if((float)$novoPreco <= 0) {
  	 	echo "<script>
  	 	         alert('O preço deve ser maior que zero!');
  	 	         window.location.href='../templates/atualizaPreco.php';
  	 	         </script>";
  	 	         exit;
  	 	    }
     date_default_timezone_set("America/Sao_Paulo");
     $hora = date("Y-m-d H:i:s");
  
  $sql = "UPDATE adminpreco SET preco = ?, data = ? WHERE id_atualiza = 1";

  $stmt = $conexao->prepare($sql);
  if($stmt) {
  	$stmt->bind_param("ss", $novoPreco, $hora);
   if($stmt->execute()) {
   	echo "<script>
   	         alert('Operação realizada com sucesso');
   	         window.location.href='../templates/atualizaPreco.php';
   	       </script>";
   } else {
   	 error_log("Erro ao atualizar preço: " . $stmt->eror);
   	 echo "<script>
   	         alert('Ocorreu um erro ao atualizar o preço!');
   	         window.location.href='../templates/atualizaPreco.php';
   	        </script>";
   }
   $stmt->close();
  } else {
  	error_log("Erro ao preparar consulta: " . $conexao->error);
  	echo "<script>
  	        alert('Não foi possível preparar a atualização!');
  	        window.location.href='../templates/atualizaPreco.php';
  	      </script>";
  	  }
 ?>