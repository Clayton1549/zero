<?php
   include "../../admin/login-logout/include_bd.php";
   
   $codigo = $_GET['id'] ?? '';

   if(!is_numeric($codigo)) {
   	  echo "<script>
   	           alert('Código do produto inválido.');
   	           window.location.href='../templates/estoque.php';
   	        </script>";
   	        exit;
   	    }
   
   $sql = "DELETE FROM imagens WHERE codigo = ?";
   $stmt = mysqli_prepare($conexao, $sql);
   mysqli_stmt_bind_param($stmt, "i", $codigo);

    if(!mysqli_stmt_execute($stmt)) {
	   echo "<script>
				alert('Algo deu errado ao excluir a imagem. Tente novamente.');
                window.location.href='../templates/estoque.php';
			 </script>";
		} else {
			echo "<script>
				alert('Produto excluído com sucesso!');
                window.location.href='../templates/estoque.php';
		        </script>";
	    }
	  mysqli_stmt_close($stmt);
	?>



