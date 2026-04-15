<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods:GET,POST,DELETE,OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Contet-Type,Access-Control-Headers,Athorization,X-Requested-With");

echo json_encode(["mensagem"=>"bem vindo a API juca Pizzaria"],JSON_PRETTY_PRINT);

?>