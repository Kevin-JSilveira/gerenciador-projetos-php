<?php
session_start();
require_once 'src/UsuarioDAO.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'Admin') header("Location: login.php");
$usuario = new Usuario();
$id = filter_input(INPUT_GET, 'id');
if ($id) {
  $dao = new UsuarioDAO();
  $usuario = $dao->findById($id);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <title>Salvar Usuário</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <div class="container">
    <h2><?= $id ? 'Editar' : 'Novo' ?> Usuário</h2>
    <form action="usuario_salvar.php" method="POST">
      <input type="hidden" name="id" value="<?= $usuario->getId() ?>">
      <label>Nome:</label> <input type="text" name="nome" value="<?= $usuario->getNome() ?>" required>
      <label>Email:</label> <input type="email" name="email" value="<?= $usuario->getEmail() ?>" required>
      <label>Senha:</label> <input type="password" name="senha" placeholder="<?= $id ? 'Vazio para manter' : 'Obrigatória' ?>" <?= $id ? '' : 'required' ?>>
      <label>Tipo:</label>
      <select name="tipo">
        <option value="User" <?= $usuario->getTipo() == 'User' ? 'selected' : '' ?>>User</option>
        <option value="Admin" <?= $usuario->getTipo() == 'Admin' ? 'selected' : '' ?>>Admin</option>
      </select>
      <button type="submit">Salvar</button>
      <a href="usuarios.php" style="display:block;text-align:center;margin-top:10px">Cancelar</a>
    </form>
  </div>
</body>

</html>