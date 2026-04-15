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

try {
        // Buscar todas as bebidas
        $stmt = $bebida->read();
        $num = $stmt->rowCount();

        if ($num > 0) {

            $bebidas_arr = array();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);

                $bebida_item = array(
                    "id" => $idbebida,
                    "nome" => $nome,
                    "litragem" => $litragem,
                    "valor" => $valor
                );

                array_push($bebidas_arr, $bebida_item);
            }

            http_response_code(200);
            echo json_encode($bebidas_arr);

        } else {
            http_response_code(404);
            echo json_encode(
                array("message" => "Nenhuma bebida encontrada.")
            );
        }

    } catch (Exception $e) {
        echo json_encode(array("erro" => $e->getMessage()));
    }