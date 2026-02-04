<?php
require_once 'Conexao.php';
require_once 'Projeto.php';
class ProjetoDAO
{
    public function create(Projeto $p)
    {
        $sql = "INSERT INTO projetos (nome, descricao, status) VALUES (?, ?, ?)";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindValue(1, $p->getNome());
        $stmt->bindValue(2, $p->getDescricao());
        $stmt->bindValue(3, $p->getStatus());
        $stmt->execute();
    }
    public function read()
    {
        $sql = "SELECT * FROM projetos ORDER BY id DESC";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'Projeto');
    }
    public function findById($id)
    {
        $sql = "SELECT * FROM projetos WHERE id = ?";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
        return $stmt->fetchObject('Projeto');
    }
    public function update(Projeto $p)
    {
        $sql = "UPDATE projetos SET nome=?, descricao=?, status=? WHERE id=?";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindValue(1, $p->getNome());
        $stmt->bindValue(2, $p->getDescricao());
        $stmt->bindValue(3, $p->getStatus());
        $stmt->bindValue(4, $p->getId());
        $stmt->execute();
    }
    public function delete($id)
    {
        $sql = "DELETE FROM projetos WHERE id = ?";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
    }
}
