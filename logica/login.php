<?php
    session_start();
    include 'include_bd.php';
    
   $usuario = $_POST["user"] ?? '';
   $senha = $_POST["senha"] ?? '';
   
   if(empty($senha )) {
     die("Digite sua senha.");
   }
   if(!filter_var($usuario, FILTER_VALIDATE_EMAIL)) {
        die("Digite um e-mail válido.");
         }
  
  $sql = "SELECT senha FROM user WHERE email = ?";
  
  if(!$stmt = $conexao->prepare($sql)){
   die("Erro ao preparar a consulta:" . $conexao->error);}
    $stmt->bind_param("s",$usuario);
    $stmt->execute();
    $result = $stmt->get_result();
 
   if($result->num_rows > 0) {
    $row = $result-> fetch_assoc();
    
    if(password_verify($senha, $row["senha"])) {
      session_regenerate_id(true);
      $_SESSION['user'] = $usuario;
      $_SESSION["senha"] = true;
      header("Location:../templates/template.php");
       exit;
     } else {
         echo "<script>alert('Senha incorreta!');window.location.href='../templates/login_h.php';</script>";
        exit;
       }
     } else {
         echo "<script language='javascript' type='text/javascript'>alert('E-mail não cadastrado. Faça seu cadastro!');window.location.href='../templates/cadastro.php';</script>";
           exit;
       }
      
  ?>