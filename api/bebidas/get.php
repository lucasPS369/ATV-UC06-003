<?php
// Headers obrigatórios
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Incluir arquivos
include_once '../../config/Database.php';
include_once '../../model/bebida.php';

// Conexão com o banco
$database = new Database();
$db = $database->getConnection();

// Instanciar bebida
$bebida = new bebida($db);

// Pegar ID (se existir)
$bebida->id = isset($_GET['id']) ? $_GET['id'] : null;

if ($bebida->id) {

    // Buscar bebida específica
    $bebida->read_single();

    $bebida_arr = array(
        "id" => $bebida->id,
        "nome" => $bebida->nome,
        "tipo" => $bebida->litragem,
        "valor" => $bebida->valor
    );

    if (in_array(null, $bebida_arr, true)) {
        echo json_encode(
            array("message" => "Nenhuma bebida encontrada.")
        );
    } else {
        echo json_encode($bebida_arr, JSON_PRETTY_PRINT);
    }

}