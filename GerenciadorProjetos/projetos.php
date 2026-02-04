<?php
session_start();
require_once 'src/ProjetoDAO.php';
if (!isset($_SESSION['user_id'])) header("Location: login.php");
$dao = new ProjetoDAO();
$lista = $dao->read();
$is_admin = ($_SESSION['user_tipo'] == 'Admin');
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <title>Projetos</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <nav class="navbar">
    <a href="projetos.php" class="active">Projetos</a> <a href="requisitos.php">Requisitos</a>
    <?php if ($is_admin): ?><a href="usuarios.php">Usuários</a><?php endif; ?>
    <a href="logout.php" style="float: right;">Sair</a>
  </nav>
  <div class="container">
    <h2>Gerenciar Projetos</h2>
    <?php if ($is_admin): ?>
      <a href="projeto_form.php" class="btn-new">+ Novo Projeto</a>
    <?php endif; ?>
    <table>
      <thead>
        <tr>
          <th>Nome</th>
          <th>Status</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($lista as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p->getNome()) ?></td>
            <td><?= $p->getStatus() ?></td>
            <td class="actions">
              <a href="relatorio.php?id=<?= $p->getId() ?>" target="_blank" style="color: purple;">📄 Relatório PDF</a>
              <?php if ($is_admin): ?>
                <a href="projeto_form.php?id=<?= $p->getId() ?>">Editar</a>
                <a href="projeto_excluir.php?id=<?= $p->getId() ?>" onclick="return confirm('Excluir?')">Excluir</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>

</html>