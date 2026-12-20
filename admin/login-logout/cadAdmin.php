<?php 
	include "../login-logout/include_bd.php";
	$numero = filter_var($_POST["numero"] ?? null, FILTER_VALIDATE_INT);

	if($numero === false || $numero === null) {
		header("Location:../index.php");
		exit;
	}
	
	$sql = "SELECT numero FROM numero WHERE numero = ?";
   if(!$stmt = $conexao->prepare($sql)) {
	error_log("Erro ao preparar a consulta." . $conexao->error);
	die("Erro interno. Tente novamente.");
 }
   $stmt->bind_param("i", $numero);
   $stmt->execute();
   $resultado = $stmt->get_result();

 if($resultado->num_rows > 0) {
	include "../login-logout/formularioCadastro.php";
	exit;
  } else {
	header("Location:../index.php");
	exit;
}

