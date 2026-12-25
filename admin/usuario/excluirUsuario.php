<?php
  include "../../admin/login-logout/include_bd.php";
  
  if(empty($_POST['excluiruser']) || !is_numeric($_POST["excluiruser"])) {
      header("Location:../templates/controleUsuario.php");
      exit;
    }

  $id = $_POST['excluiruser'];
  
  $excluirUsuario = "Delete FROM user WHERE id_usuario = ?";
  $stmt = $conexao->prepare($excluirUsuario);

  if(!$stmt) {
  	die("Erro ao preparar a consulta: " . $conexao->error);
  }

  $stmt->bind_param("i", $id);

  if(!$stmt->execute()) {
  	die("Erro ao executar a exclusão: " . $stmt->error);
  }

  $resultado = $stmt->affected_rows;

  $stmt->close();

  if($resultado > 0) {
  	header("Location:../templates/controleUsuario.php");
  	exit;
  } else {
  	  echo "<h2>Nenhum registro encontrado para excluir!</h2>";
  }
?>