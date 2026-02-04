<?php
require_once 'src/UsuarioDAO.php';
if (empty($_POST['email'])) die("Email é obrigatório");
$u = new Usuario();
$u->setId($_POST['id']);
$u->setNome($_POST['nome']);
$u->setEmail($_POST['email']);
$u->setSenha($_POST['senha']);
$u->setTipo($_POST['tipo']);
$dao = new UsuarioDAO();
empty($_POST['id']) ? $dao->create($u) : $dao->update($u);
header('Location: usuarios.php');
