<!DOCTYPE html>
 <html lang="pt-BR">
 <head>
 	<meta charset="UTF-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1.0">
 	<title>Cadastro</title>
 	<link rel="stylesheet" type="text/css" href="../../bootstrap/bootstrap.min.css">
 	<link rel="stylesheet" type="text/css" href="../../css/img.css">
 	<link rel="shortcut icon" type="image/png" href="../../images/icones/engrenagem.png">
 </head>
 <body>
   <div class="container">
   	<h1 class="text-info">Cadastro</h1>
    <form action="adminCadastro.php" method="post">
	  <div class="form-group">
	    <label for="email">E-mail</label>
	    <input type="email" class="form-control" id="email" name="email" aria-describedby="emailAjuda" placeholder="Digite seu e-mail" required>
	    <small id="emailAjuda" class="form-text text-muted">Nunca compartilhe seu email</small>
	  </div>
	  <div class="form-group">
	    <label for="senha">Senha</label>
	    <input type="password" class="form-control" id="senha" name="senha" placeholder="Digite sua senha" autocomplete="new-password" required>
	  </div>
	  <div class="form-group">
	    <label for="confirmar">Confirme sua senha</label>
	    <input type="password" class="form-control" id="confirmar" name="confirmar" placeholder="Digite sua senha novamente" autocomplete="new-password" required>
	  </div>
	  <div class="form-group form-check">
	    <input type="checkbox" class="form-check-input" name="confirmaçao" id="check"
	    value="1" required>
	    <label class="form-check-label" for="check">Confirmo os dados informados.</label>
	  </div>
	  <button type="submit" class="btn btn-primary">Cadastrar</button>
   </form>
 </div>
 	<script src="../../jQuery/jquery.js"></script>
 	<script src="../../bootstrap/bootstrap.bundle.min.js"></script>
 </body>
 </html> 
