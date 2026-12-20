 <?php
  session_start();
  include "../../admin/login-logout/include_bd.php";
	
	  $adminUser = $_POST["email"] ?? "";
    $adminSenha = $_POST["senha"] ?? "";
    if(empty($adminSenha)){
	   die("Digite sua senha.");
	   }
	  if(!filter_var($adminUser, FILTER_VALIDATE_EMAIL)) {
         die("Digite um e-mail válido.");
		 }
	     
    $sql = "SELECT senha FROM admin WHERE usuario = ?";
     if(!$stmt = $conexao->prepare($sql)){
		  error_log("Erro ao preparar a consulta. " . $conexao->error);
      die("Erro interno. Tente novamente.");
       }
         $stmt->bind_param("s", $adminUser);
		     $stmt->execute();
		     $result = $stmt->get_result();
    
    if($result->num_rows > 0) {
		     $row = $result->fetch_assoc();
         if(password_verify($adminSenha, $row["senha"])) {
           session_regenerate_id(true);

           $_SESSION["email"] = $adminUser;
           $_SESSION["admin_autenticado"] = true;

           header("Location:../templates/admimTemplate.php");
           exit;
          }
        } 

        die("E-mail ou senha incorretos");

        ?>