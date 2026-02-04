<?php
session_start();
require_once 'src/UsuarioDAO.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'Admin') die("Acesso negado.");
$dao = new UsuarioDAO();
$lista = $dao->read();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <title>Usuários</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <nav class="navbar">
    <a href="projetos.php">Projetos</a> <a href="requisitos.php">Requisitos</a> <a href="usuarios.php" class="active">Usuários</a> <a href="logout.php" style="float: right;">Sair</a>
  </nav>
  <div class="container">
    <h2>Gerenciar Usuários</h2>
    <a href="usuario_form.php" class="btn-new">+ Novo Usuário</a>
    <table>
      <thead>
        <tr>
          <th>Nome</th>
          <th>Email</th>
          <th>Tipo</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($lista as $u): ?>
          <tr>
            <td><?= $u->getNome() ?></td>
            <td><?= $u->getEmail() ?></td>
            <td><?= $u->getTipo() ?></td>
            <td class="actions"><a href="usuario_form.php?id=<?= $u->getId() ?>">Editar</a> <a href="usuario_excluir.php?id=<?= $u->getId() ?>" onclick="return confirm('Excluir?')">Excluir</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>

</html>