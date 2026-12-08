<?php
declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;

class Tecnico{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConexao();
    }
    public function listarTodos(): array{
        $sql = "SELECT * FROM tecnicos ORDER BY id DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }
       public function listarPorStatus(string $status): array{
        $sql = "SELECT * FROM tecnicos WHERE status = :status ORDER BY id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(":status",$status,PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function buscarPorId(string $id): ? array{
        $sql = "SELECT * FROM tecnicos WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id',$id,PDO::PARAM_STR);
        $stmt->execute();
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }
     //Criar chamado
    public function atualizar(string $id, string $titulo, string $descricao, string $prioridade, string $status): bool{
    $sql = "UPDATE tecnicos SET titulo = :titulo, descricao = :descricao, prioridade = :prioridade, status = :status WHERE id = :id";

    $stmt = $this->pdo->prepare($sql);
    $stmt->bindParam(':titulo', $titulo, PDO::PARAM_STR);
    $stmt->bindParam(':descricao', $descricao, PDO::PARAM_STR);
    $stmt->bindParam(':prioridade', $prioridade, PDO::PARAM_STR);
    $stmt->bindParam(':status', $status, PDO::PARAM_STR);
    $stmt->bindParam(':id', $id, PDO::PARAM_STR);

    return $stmt->execute();
   }

}

?>