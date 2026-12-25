<?php
  include "../../admin/login-logout/include_bd.php";
  if(empty($_POST["idmg"]) || !is_numeric($_POST["idmg"])) {
      header("Location:../templates/pedidos.php");
      exit;
     } 
   
   $id = $_POST["idmg"];
      

   $excluirStatus = "DELETE FROM pedido WHERE id_pedido = ?";
   $stmt = $conexao->prepare($excluirStatus); 

 if(!$stmt) {
    die("Erro ao preparar a consulta: " . $conexao->error);
 }

   $stmt->bind_param("i",  $id);

  if(!$stmt->execute()){
    die("Erro ao executar: " . $stmt->error);
}

   $lns = $stmt->affected_rows;

   $stmt->close();

  if($lns > 0) {
     header("Location: ../templates/pedidos.php");
    exit;
} else {
    echo "<h3>Nenhum registro encontrado para excluir!</h3>";
}

?>