<?php
declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;
use PDOException;

abstract class baseModel{
    protected PDO $pdo;
    protected string $tabela;

    public function __construct()
    {
        $this->pdo = Database::getConexao();
    }
       public function buscarPorId(int $id): ? array{
        $sql = "SELECT * FROM chamados WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id',$id,PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }
       public function excluir(int $id){
        $sql = "DELETE FROM chamados WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id',$id,PDO::PARAM_INT);

        return $stmt->execute();
    }
}

?>