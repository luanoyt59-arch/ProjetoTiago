<?php
      session_start();
	  include_once("conexao.php")/
	  $nome=filter_input(INPUT_POST 'campo_nome',FILTER_SANITIZE_STRING);
	  $email=filter_input(INPUT_POST,'campo_email',FILTER_SANITIZE_STRING);
	  $resultado="INSERT INTO INTO usuario(nome,email) values('$nome', '$email')";
	  ?>