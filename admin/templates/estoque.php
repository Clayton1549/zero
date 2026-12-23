<?php  
    include "../inicio_footer_validacao/autentication_admin.php";
  ?>
 <br><br><br>
    <div class="container display-4 text-secondary">
       <h1>Cadastre um produto.</h1>
     </div>
    <div class="container border border-primary bg-light ">
	  <h1>Selecione uma imagem do produto.</h1>
	 <form enctype="multipart/form-data" action="../estoque/upload.php" method="post"  class="was-validated">
	    <input type="hidden" name="MAX_FILE_SIZE" value="99999999"/>
	
		<div class="form-group">
		  <label for="nome_produto">Nome do produto</label>
		  <input type="text" class="form-control" id="nome_produto" placeholder="Nome do produto..." name="nome_produto" required>
		  <div class="valid-feedback">Ok.</div>
		  <div class="invalid-feedback">Por favor, preencha este campo.</div>
		</div>
		<div class="form-group">
		  <label for="descricao_produto">Descrição</label>
		  <textarea class="form-control" id="descricao_produto" placeholder="Descricão..." name="descricao_produto" required></textarea>
		  <div class="valid-feedback">Ok.</div>
		  <div class="invalid-feedback">Por favor preëncha esse campo.</div>
		</div>
		   <label for="imagem">Selecione um arquivo</label>
		   <input type="file" class="form-control" id="imagem" name="imagem" required>
		  <div class="valid-feedback">OK.</div>
		  <div class="invalid-feedback">Selecione uma imagem.</div>
		  <div class="form-group form-check">
		   <input class="form-check-input" type="checkbox" id="confirmar" name="remember" required> 
		  <label class="form-check-label" for="confirmar"> Confirme o envio.</label>
		  <div class="valid-feedback">OK.</div>
		  <div class="invalid-feedback">Marque esta opção para continuar.</div>
		</div>
		<button type="submit" class="btn btn-primary">Enviar</button>
		<br><br>
	  </form>
	</div>
<br>
  <h1 style='color:red;text-align: center;'>Produtos cadastrados no banco de dados</h1> 
  <?php 
     $sql= "SELECT codigo, evento, descricao, nome_imagem, tamanho_imagem, imagem FROM imagens";
  $resultado = mysqli_query($conexao, $sql);

  function formatTamanho($bytes) {
  	if($bytes >= 1024 * 1024) {
  		return round($bytes / (1024 * 1024), 2) . " MB";
  	} elseif($bytes >= 1024) {
  		return round($bytes / 1024, 2) . " KB";
  	} else {
  		return $bytes . " bytes";
  	}
  }
 ?>
  <table class="table table-bordered border-primary container">
  <thead>
   <tr class="bg-primary">
	 <td class="text-center">
			Código
	 </td>
	 <td class="text-center">
			Evento
	 </td>
	 <td class="text-center">
		    Descrição
	  </td>
	  <td class="text-center">
		    Nome da imagem
	  </td>
	  <td class="text-center">
			Tamanho
	  </td>
      <td class="text-center">
            Excluir imagem
	  </td>
	</tr>
</thead>
 <tbody>
 <?php if($resultado): ?>

   <?php while($arquivos = mysqli_fetch_assoc($resultado)): ?>

   	<tr>
   	   <td class="text-center">
   	   	 <?php echo (int)$arquivos["codigo"]; ?>
   	   	</td>
   	   	<td class="text-center">
   	   		<?php echo htmlspecialchars($arquivos["evento"], ENT_QUOTES, 'UTF-8'); ?>
   	   	</td>
   	   	<td class="text-center">
   	   		<?php echo htmlspecialchars($arquivos["descricao"], ENT_QUOTES, 'UTF-8'); ?>
   	   	</td>
   	   	<td class="text-center">
   	   		<?php echo htmlspecialchars($arquivos["nome_imagem"], ENT_QUOTES, 'UTF-8'); ?>
   	    </td>
   	    <td class="text-center">
   	    	<?php echo formatTamanho((int)$arquivos["tamanho_imagem"]); ?>
   	    </td>
   	    <td class="center">
                <a href="../estoque/excluir_imagem.php?id=<?php echo (int)$arquivos['codigo']; ?>"
                       onclick="return confirm('Tem certeza de que deseja excluir esta imagem?');">
                        Excluir
               </a>
         </td>
      </tr>

  <?php endwhile; ?>

  <?php else: ?>
    <tr>
    	<td colspan="6" class="text-center">
    		Não foi possível consultar os produtos.
        </td>

    </tr>

    <?php endif; ?>
   </tbody>
</table>

<br>

  <div class="container text-center">
  	<h1 class="text-info">Quantidade em estoque</h1>
   </div>

   <?php 

     $sql = "SELECT MIN(codigo) AS codigo, nome_imagem, COUNT(*) AS quan 
           FROM imagens GROUP BY nome_imagem";

     $resultado = mysqli_query($conexao, $sql);

    ?>
    <table class="table table-bordered border-primary container">
    	 <thead>
        <tr class="bg-danger text-white">

            <th class="text-center">Código/ID</th>

            <th class="text-center">Produto</th>

            <th class="text-center">Quantidade em estoque</th>

        </tr>
    </thead>

    <?php if($resultado): ?>
    	<?php while ($arquivo = mysqli_fetch_assoc($resultado)): ?>
         <tr>
           <td class="text-center">
              <?php echo (int)$arquivo['codigo']; ?>
            </td>
          
          <td class="text-center">
               <?php echo htmlspecialchars($arquivo['nome_imagem'], ENT_QUOTES, 'UTF-8'); ?>
           </td>

           <td class="text-center">
               <strong>
                  <?php echo (int)$arquivo['quan']; ?>
                </strong>
            </td>
         </tr>

        <?php endwhile; ?>

    <?php else: ?>
         <tr>
            <td colspan="3" class="text-center">
            Não foi possível consultar o estoque.
            </td>
        </tr>

    <?php endif; ?>
      
      </tbody>
   </table>

<br><br><br>

<script src="../../jQuery/jquery.js"></script>
<script src="../../jQuery/bootstrap.bundle.min.js"></script>

<?php
   include "../inicio_footer_validacao/admin_footer.php";
?>

  </body>
</html>