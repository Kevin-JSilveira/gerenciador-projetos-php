<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'Admin') {
  header("Location: projetos.php");
  exit;
}
require_once 'src/ProjetoDAO.php';
$proj = new Projeto();
$id = filter_input(INPUT_GET, 'id');
if ($id) {
  $dao = new ProjetoDAO();
  $proj = $dao->findById($id);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <title>Projeto</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <div class="container">
    <h2><?= $id ? 'Editar' : 'Novo' ?> Projeto</h2>
    <form action="projeto_salvar.php" method="POST">
      <input type="hidden" name="id" value="<?= $proj->getId() ?>">
      <label>Nome do Projeto:</label> <input type="text" name="nome" value="<?= $proj->getNome() ?>" required>
      <label>Descrição:</label> <textarea name="descricao" rows="4"><?= $proj->getDescricao() ?></textarea>
      <label>Status:</label>
      <select name="status">
        <option <?= $proj->getStatus() == 'Ativo' ? 'selected' : '' ?>>Ativo</option>
        <option <?= $proj->getStatus() == 'Concluído' ? 'selected' : '' ?>>Concluído</option>
      </select>
      <button type="submit">Salvar Projeto</button>
      <a href="projetos.php" style="display:block;text-align:center;margin-top:10px">Cancelar</a>
    </form>
  </div>
</body>

</html>