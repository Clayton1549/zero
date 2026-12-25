<?php 
 include "../inicio_footer_validacao/autentication_admin.php"; 
 include "../login-logout/include_bd.php";
 ?>
<div class="container">
<table class="table table-bordered border-primary text-light">
   <tr class="bg-primary">
     <td class="text-center">ID</td>
     <td class="text-center">Produto</td>
     <td class="text-center">Número do pedido</td>
     <td class="text-center">Nome</td>
     <td class="text-center">E-mail</td>
     <td class="text-center">CPF</td>
     <td class="text-center">Valor da compra</td>
     <td class="text-center">CEP</td>
     <td class="text-center">Pendências</td>
     <td class="text-center">Confirmar</td>
</tr>
<?php
   $sql = "SELECT id_pedido, produto, numero_pedido, nome, email, cpf, valor, cep, status FROM pedido";
     $resultado = mysqli_query($conexao,$sql);

  while($row = mysqli_fetch_array($resultado)) {?>   
    <tr class="text-info">
      <td class="text-center">
      <?php echo (int) $row['id_pedido']; ?>
    </td>
 
      <td class="text-center">
      <?php echo htmlspecialchars($row['produto'], ENT_QUOTES, 'UTF-8'); ?>
    </td>
   
      <td align="center">
      <?php echo htmlspecialchars($row['numero_pedido'], ENT_QUOTES, 'UTF-8'); ?>
    </td>
  
      <td class="text-center">
      <?php echo htmlspecialchars($row['nome'], ENT_QUOTES, 'UTF-8'); ?>
    </td>
   
      <td align="center">
      <?php echo htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8'); ?>
    </td>
    
      <td class="text-center">
      <?php echo htmlspecialchars($row['cpf'], ENT_QUOTES, 'UTF-8'); ?>
    </td>
    
      <td class="text-center">
      <?php echo number_format((float) $row['valor'], 2, ',', '.'); ?>
    </td>
     
    <td class="text-center">
      <?php echo htmlspecialchars($row['cep'], ENT_QUOTES, 'UTF-8'); ?>
    </td>
    
    <td class="text-primary" align="center">
    
    <?php echo htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8'); ?>
    </td>
     <td class="text-primary" align="center">
      
      <?php 
        if($row['status'] != 'Status compra ok' ) {
        
         echo "<form action='../login-logout/status.php' method='post'>
                <input type='hidden' name='idmg' value ='{$row['id_pedido']}'>
                <button type='submit' class='btn btn-outline-primary text-danger'>Confirmar compra</button> 
                </form>"; 
            } else if($row['status'] == 'Status compra ok') {
              echo "<form action='../estoque/excluirstatus.php' method='post'>
                    <input type='hidden' name='idmg' value ='{$row['id_pedido']}'>
                   <button type='submit' class='btn btn-outline-primary text-danger'>Excluir registro</button> 
                   </form>"; 
            } 
       ?>
      </td>
   </tr>
 <?php } ?>

 </table>
</div>

<?php include "../inicio_footer_validacao/admin_footer.php"; ?>


		
  