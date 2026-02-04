<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <nav class="navbar"><a href="login.php" class="active">Login</a></nav>
  <div class="container">
    <h2>Login</h2>
    <?php if (isset($_GET['erro'])): ?> <p style="color: red; text-align: center;">Email ou senha inválidos!</p> <?php endif; ?>
    <form action="auth.php" method="POST">
      <label>Email:</label> <input type="email" name="email" required>
      <label>Senha:</label> <input type="password" name="senha" required>
      <button type="submit">Entrar</button>
    </form>
  </div>
</body>

</html>