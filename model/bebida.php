<?php
class bebida {
    private $conn;
    public $tabela = "bebida";

    public $id;
    public $nome;
    public $valor;
    public $litragem;

    public function __construct($db){
        $this->conn = $db;
    }

    public function read(){
        $query = 'SELECT idbebida, nome, litragem, valor FROM ' . $this->tabela;

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    public function read_single(){
        $query = 'SELECT
                    b.idbebida,
                    b.nome,
                    b.litragem,
                    b.valor
                FROM ' . $this->tabela . ' b
                WHERE b.idbebida = ?
                LIMIT 1';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row){
            $this->nome = $row['nome'];
            $this->litragem = $row['litragem'];
            $this->valor = $row['valor'];
        }
    }
    public function create()
    {
        // Query de inserção
        $query = 'INSERT INTO ' . $this->tabela . ' SET nome = :nome, litragem = :litragem, valor = :valor';
 
        // Preparar a query
        $stmt = $this->conn->prepare($query);
 
        // Limpar os dados
        $this->nome = htmlspecialchars(strip_tags($this->nome));
        $this->ingredientes = htmlspecialchars(strip_tags($this->litragem));
        $this->valor = htmlspecialchars(strip_tags($this->valor));
       
        // Vincular os parâmetros
        $stmt->bindParam(':nome', $this->nome);
        $stmt->bindParam(':litragem', $this->litragem);
        $stmt->bindParam(':valor', $this->valor);
 
        // Executar a query
        if ($stmt->execute()) {
            return true;
        }    
        return false;
    }
    public function update() {
        // Query de atualização
        $query = 'UPDATE ' . $this->tabela . ' SET nome=:nome, litragem=:litragem, valor=:valor WHERE idbebida=:id';
 
        // Preparar a query
        $stmt = $this->conn->prepare($query);
 
        // Limpar os dados
        $this->nome = htmlspecialchars(strip_tags($this->nome));
        $this->litragem = htmlspecialchars(strip_tags($this->litragem));
        $this->valor = htmlspecialchars(strip_tags($this->valor));
        $this->idbebida = htmlspecialchars(strip_tags($this->idbebida));
 
        // Vincular os parâmetros
        $stmt->bindParam(':nome', $this->nome);
        $stmt->bindParam(':litragem', $this->litragem);
        $stmt->bindParam(':valor', $this->valor);
        $stmt->bindParam(':id', $this->idbebida);
 
        // Executar a query
        if($stmt->execute()) {
            return true;
        }
     
        return false;
    }
    public function delete() {

        $query = 'DELETE FROM ' . $this->tabela . ' WHERE idbebida=:id';
 
        $stmt = $this->conn->prepare($query);
 
        $this->idbebida= htmlspecialchars(strip_tags($this->idbebida));
 
        $stmt->bindParam(':id', $this->idbebida);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>