<?php
session_start();
require_once 'src/RequisitoDAO.php';
if (!isset($_SESSION['user_id'])) header("Location: login.php");
$dao = new RequisitoDAO();
$lista = $dao->readAll();
$is_admin = ($_SESSION['user_tipo'] == 'Admin');
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <title>Requisitos</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <nav class="navbar">
    <a href="projetos.php">Projetos</a> <a href="requisitos.php" class="active">Requisitos</a>
    <?php if ($_SESSION['user_tipo'] == 'Admin'): ?><a href="usuarios.php">Usuários</a><?php endif; ?>
    <a href="logout.php" style="float: right;">Sair</a>
  </nav>
  <div class="container" style="max-width: 900px;">
    <h2>Cadastro de Requisitos</h2>
    <?php if ($is_admin): ?>
      <a href="requisito_form.php" class="btn-new">+ Cadastrar Requisito</a>
    <?php endif; ?>
    <table>
      <thead>
        <tr>
          <th>Projeto</th>
          <th>Tipo</th>
          <th>Título</th>
          <th>Prioridade</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($lista as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['nome_projeto']) ?></td>
            <td><?= $r['tipo'] ?></td>
            <td><?= htmlspecialchars($r['titulo']) ?></td>
            <td><?= $r['prioridade'] ?></td>
            <td class="actions">
              <?php if ($is_admin): ?>
                <a href="requisito_form.php?id=<?= $r['id'] ?>">Editar</a>
                <a href="requisito_excluir.php?id=<?= $r['id'] ?>" onclick="return confirm('Excluir?')">Excluir</a>
              <?php else: ?>
                Visualizar
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>

</html>