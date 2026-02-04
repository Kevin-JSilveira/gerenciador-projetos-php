<?php
session_start();
require_once 'src/UsuarioDAO.php';
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$senha = $_POST['senha'];
if (!$email || empty($senha)) {
    header('Location: login.php?erro=1');
    exit;
}
$dao = new UsuarioDAO();
$usuario = $dao->login($email, $senha);
if ($usuario) {
    $_SESSION['user_id'] = $usuario->getId();
    $_SESSION['user_nome'] = $usuario->getNome();
    $_SESSION['user_tipo'] = $usuario->getTipo();
    header('Location: projetos.php');
} else {
    header('Location: login.php?erro=true');
}
