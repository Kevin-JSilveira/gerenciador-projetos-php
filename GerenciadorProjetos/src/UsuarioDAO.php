<?php
require_once 'Conexao.php';
require_once 'Usuario.php';
class UsuarioDAO
{
    public function create(Usuario $u)
    {
        $sql = "INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindValue(1, $u->getNome());
        $stmt->bindValue(2, $u->getEmail());
        $stmt->bindValue(3, password_hash($u->getSenha(), PASSWORD_DEFAULT));
        $stmt->bindValue(4, $u->getTipo());
        $stmt->execute();
    }
    public function read()
    {
        $sql = "SELECT * FROM usuarios ORDER BY id";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'Usuario');
    }
    public function findById($id)
    {
        $sql = "SELECT * FROM usuarios WHERE id = ?";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
        return $stmt->fetchObject('Usuario');
    }
    public function update(Usuario $u)
    {
        if (!empty($u->getSenha())) {
            $sql = "UPDATE usuarios SET nome=?, email=?, tipo=?, senha=? WHERE id=?";
            $stmt = Conexao::getConn()->prepare($sql);
            $stmt->bindValue(4, password_hash($u->getSenha(), PASSWORD_DEFAULT));
            $stmt->bindValue(5, $u->getId());
        } else {
            $sql = "UPDATE usuarios SET nome=?, email=?, tipo=? WHERE id=?";
            $stmt = Conexao::getConn()->prepare($sql);
            $stmt->bindValue(4, $u->getId());
        }
        $stmt->bindValue(1, $u->getNome());
        $stmt->bindValue(2, $u->getEmail());
        $stmt->bindValue(3, $u->getTipo());
        $stmt->execute();
    }
    public function delete($id)
    {
        $sql = "DELETE FROM usuarios WHERE id = ?";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
    }
    public function login($email, $senha)
    {
        $sql = "SELECT * FROM usuarios WHERE email = ?";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindValue(1, $email);
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data && password_verify($senha, $data['senha'])) {
            $u = new Usuario();
            $u->setId($data['id']);
            $u->setNome($data['nome']);
            $u->setEmail($data['email']);
            $u->setTipo($data['tipo']);
            return $u;
        }
        return false;
    }
}
