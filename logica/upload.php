<?php

    include "include_bd.php";

    $nomeEvento = $_POST['nome_produto'] ?? '';
    $descricaoEvento = $_POST['descricao_produto'] ?? '';

    $permitidos = ['image/jpeg', 'image/png', 'image/gif'];
    if(!in_array($_FILES['imagem']['type'], $permitidos, true)) {
    die("Formato de arquivo não permitido.");
    }
    if($_FILES['imagem']['size'] > 5 * 1024 * 1024) { 
    die("Arquivo muito grande.");
     }

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {

        $nome = $_FILES['imagem']['name'];
        $tamanho = $_FILES['imagem']['size'];
        $tipo = $_FILES['imagem']['type'];
        $conteudo = file_get_contents($_FILES['imagem']['tmp_name']);

    } else {

        echo "<script>
                alert('Falha no upload da imagem.');
                history.back();
              </script>";
        exit;
    }

    $stmt = $conexao->prepare(
        "INSERT INTO imagens
        (evento, descricao, nome_imagem, tamanho_imagem, tipo_imagem, imagem)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    if (!$stmt) {
        die("Erro prepare: " . $conexao->error);
    }

    $stmt->bind_param(
        "sssiss", $nomeEvento, $descricaoEvento, $nome, $tamanho, $tipo, $conteudo
    );

    if (!$stmt->execute()) {
        die("Erro execute: " . $stmt->error);
    }

    $stmt->close();

    echo "<script>
            alert('Registro inserido com sucesso!');
            window.location.href='../templates/produtos.php';
          </script>";

?>