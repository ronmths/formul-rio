<?php
   $dbHost = 'Localhost';
   $dbUsername = 'root';
   $dbPassowrd = '';
   $dbName = 'formulario-gus'

   $conexa = new mysqli( $dbHost, $dbUsername, $dbPassowrd, $dbName)

   if($conexao->connect_error)
   {
    echo "Erro";

   }
   else
   {
    echo "Conexão efetuada com sucesso";
   }
   ?>