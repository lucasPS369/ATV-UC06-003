<?php
// api/pizza/read.php
 
// Headers obrigatórios
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
 
// Incluir arquivos de banco de dados e modelo
include_once '../../config/Database.php';
include_once '../../model/Pizza.php';
include_once '../../model/bebida.php';
 
// Instanciar o objeto Database e obter a conexão
$database = new Database();
$db = $database->getConnection();
 
// Instanciar o objeto Pizza
$pizza = new Pizza($db);

$pizza->id = isset($_GET['id']) ? $_GET['id'] : null;

if ($pizza->id) 
    {
        // Busca a pizza
        $pizza->read_single();
    
        // Cria o array de resposta
        $pizza_arr = array(
        "id" => $pizza->id,
        "nome" => $pizza->nome,
        "ingredientes" => $pizza->ingredientes,
        "valor" => $pizza->valor
        );
        if (in_array(null,$pizza_arr,true)) 
            {
                echo json_encode(
                array("message" => "Nenhuma pizza encontrada.")
                );
            }
        else 
            {
                // Converte para JSON e envia a resposta
                // `JSON_PRETTY_PRINT` é opcional, mas deixa o JSON mais legível
                echo json_encode($pizza_arr, JSON_PRETTY_PRINT);
            }
    }