<?php 
       session_start();
         if(isset($_SESSION["user"]) && isset($_SESSION["senha"])) {
	          include "../templates/conteudo.php";
			} else {
			 echo "<script> var res = alert('Faça login para acessar esse conteúdo!')
                  document.location.href = '../templates/login_h.php';</script>"; 
			 
		 }

  ?>