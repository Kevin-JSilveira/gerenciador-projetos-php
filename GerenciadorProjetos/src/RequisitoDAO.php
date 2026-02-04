<?php
require_once 'Conexao.php';
require_once 'Requisito.php';
class RequisitoDAO
{
    public function create(Requisito $r)
    {
        $sql = "INSERT INTO requisitos (projeto_id, tipo, titulo, descricao, prioridade, complexidade) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindValue(1, $r->getProjetoId());
        $stmt->bindValue(2, $r->getTipo());
        $stmt->bindValue(3, $r->getTitulo());
        $stmt->bindValue(4, $r->getDescricao());
        $stmt->bindValue(5, $r->getPrioridade());
        $stmt->bindValue(6, $r->getComplexidade());
        $stmt->execute();
    }
    public function readAll()
    {
        $sql = "SELECT r.*, p.nome as nome_projeto FROM requisitos r JOIN projetos p ON r.projeto_id = p.id ORDER BY r.id DESC";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function findById($id)
    {
        $sql = "SELECT * FROM requisitos WHERE id = ?";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
        return $stmt->fetchObject('Requisito');
    }
    public function findByProjeto($projeto_id)
    {
        $sql = "SELECT * FROM requisitos WHERE projeto_id = ? ORDER BY tipo, titulo";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindValue(1, $projeto_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'Requisito');
    }
    public function update(Requisito $r)
    {
        $sql = "UPDATE requisitos SET projeto_id=?, tipo=?, titulo=?, descricao=?, prioridade=?, complexidade=? WHERE id=?";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindValue(1, $r->getProjetoId());
        $stmt->bindValue(2, $r->getTipo());
        $stmt->bindValue(3, $r->getTitulo());
        $stmt->bindValue(4, $r->getDescricao());
        $stmt->bindValue(5, $r->getPrioridade());
        $stmt->bindValue(6, $r->getComplexidade());
        $stmt->bindValue(7, $r->getId());
        $stmt->execute();
    }
    public function delete($id)
    {
        $sql = "DELETE FROM requisitos WHERE id = ?";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
    }
}
