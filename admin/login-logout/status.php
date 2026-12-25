<?php
 include "../../admin/login-logout/include_bd.php"; 
 
 if(empty($_POST["idmg"]) || !is_numeric($_POST["idmg"])) {
      header("Location: ../templates/pedidos.php");
      exit; 
    } 
    	
    $idImg = $_POST["idmg"];
    

 $atualizarStatus = "UPDATE pedido SET status = 'Status compra ok' WHERE id_pedido = ?";
 
 if(!$stmt = $conexao->prepare($atualizarStatus)) {
 	die("Error ao preparar a consulta " . $conexao->error);
 }

 $stmt->bind_param("i", $idImg);
 

if (!$stmt->execute()) {
    die("Erro ao atualizar o status: " . $stmt->error);
}
 
 $lns = $stmt->affected_rows;
 
 $stmt->close();
 
 header("Location:../templates/pedidos.php");
 exit;
  
?>