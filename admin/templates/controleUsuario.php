<?php
   include "../inicio_footer_validacao/autentication_admin.php"; 
  ?>
 
 <div class="container">
   <h1 class="text-info">Lista de usuários cadastrados</h1>
 </div>

 <div class="container">
 	<table class="table table-bordered border-primary text-light">
 	  <tr class="bg-success">
 	  	<td class="text-center">ID</td>
 	  	<td class="text-center">E-mail</td>
 	  	<td class="text-center">Cidade</td>
 	  	<td class="text-center">Excluir usuário</td>
 	  </tr>
 <?php 
   $sql = "SELECT id_usuario, email, cidade FROM user";
   $resultado = mysqli_query($conexao, $sql);

   if(!$resultado) {
      die("Erro ao consultar usuários: " . mysqli_error($conexao));
   }
   
   while($row = mysqli_fetch_array($resultado)) {?>
     <tr class="text-info">
   	 <td class="text-center">
   	  <?php echo (int) $row["id_usuario"]; ?>
   	 </td> 

   	 <td class="text-center">
   	  <?php echo htmlspecialchars($row["email"], ENT_QUOTES, 'UTF-8'); ?>
   	 </td>

   	 <td class="text-center">
   	  <?php echo htmlspecialchars($row["cidade"], ENT_QUOTES, 'UTF-8'); ?>
   	 </td> 

   	 <td class="text-center">
   	 	<?php 
           echo "<form action='../usuario/excluirUsuario.php' method='post'> 
   	 	            <input type='hidden' name='excluiruser' value='{$row['id_usuario']}'>
   	 	            <button type='submit' class='btn btn-outline-danger'>Excluir</button>
   	 	            </form>";
   	 	  ?>
   	 </td>
      </tr>
    <?php } ?>
 	</table>
 </div>
   
   <?php
     include "../inicio_footer_validacao/admin_footer.php";
    ?>
   </body>
 </html>