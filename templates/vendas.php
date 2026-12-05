 
 <?php  include '../logica/autentica_login.php'; ?>
   <h2 class='text-center text-info'> Produtos ilustrativos enviados por  Internautas</h2>
   <div class="table-responsive">
   <table class="table table-bordered">
   	<thead>
     <tr class="bg-info text-center">
                <th scope="col">Código</th>
                <th scope="col">Imagem</th>
                <th scope="col">Preços</th>
                <th scope="col">Descrição</th>
                <th scope="col">Nome</th>
            </tr>
        </thead>
    <tbody>
   
   <?php
    
    $sqlPreco = "SELECT preco FROM adminpreco LIMIT 1";
	$resultPreco = mysqli_query($conexao, $sqlPreco);
	if(!$resultPreco) {
		  die("Erro na consulta: " . mysqli_error($conexao));
	   }

	  $rowPreco = mysqli_fetch_assoc($resultPreco);
	  $preco = !empty($rowPreco['preco']) ? $rowPreco['preco'] : 'consulte';
	  $_SESSION['preco'] = $preco;

    $sqlVerifica = 'SELECT codigo FROM imagens';
	$resultVerifica = mysqli_query($conexao, $sqlVerifica);
	if (!$resultVerifica) {
		  die("Erro na consulta: " . mysqli_error($conexao));
	    }

	    if(mysqli_num_rows($resultVerifica) == 0) {
	    	echo "
	    	 <tr>
	    	  <td colspan='5'>
	    	   <h1 class='text-center text-primary'>Não temos nenhum produto aqui ainda...</h1>
	    	    </td>
	    	  </tr>";
	    }

	$sql = 'SELECT codigo, imagem, descricao, nome_imagem FROM imagens LIMIT 14';
    $resultado = mysqli_query($conexao, $sql);

    if(!$resultado) {
    	die("Erro na consulta: " . mysqli_error($conexao));
    }  

    while($row = mysqli_fetch_assoc($resultado)) {
    	$codigo = htmlspecialchars($row['codigo'], ENT_QUOTES, 'UTF-8');
    	$descricao = htmlspecialchars($row['descricao'], ENT_QUOTES, 'UTF-8');
    	$nomeImg = htmlspecialchars($row['nome_imagem'], ENT_QUOTES, 'UTF-8');
    ?>
   
    <tr>
	<td class="text-center">
	<?php echo $row['codigo']; ?>
	</td>
	<td class="text-center">
	 <img src="data:image/jpg;base64,<?php echo base64_encode($row['imagem']);?>"
	  alt="produto" width="600" height="200">
     </td>

	<td class="text-center">
      <div class="card text-center container" style="width: 38rem;">
       <div class="card-body">
         <h5 class="card-title text-info">
           Produto à venda, preço único
          </h5>
            <p class="text-success">
              R$: <?php echo $preco; ?>
             </p>
             
             <p class="card-text text-danger">
               Todos os produtos enviados por nossos internautas são ilustrativos.
             </p>

              <p class="text-success">
                Seu produto é garantido!
              </p>

              <a href="pedidos.php?id=<?php echo $codigo; ?>"
               class="btn btn-primary">
                Comprar
               </a>

           </div>
        </div>
     </td>

         <td class="text-center">
           <?php echo $descricao; ?>
         </td>
         <td class="text-center">
           <?php echo $nomeImg; ?>
         </td>
     </tr>
   <?php
        }

        mysqli_free_result($resultado);
        mysqli_free_result($resultPreco);
        mysqli_close($conexao);
        ?>

        </tbody>

    </table>
</div>
    
    <br><br><br><br>
    <?php  include "../templates/footer_b.php"; ?>
    <script src="../jQuery/jquery.js"></script>
	<script src="../jQuery/bootstrap.bundle.min.js"></script>

	</body>
</html>

