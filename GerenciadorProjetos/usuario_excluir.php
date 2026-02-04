<?php
require_once 'src/UsuarioDAO.php';
$dao = new UsuarioDAO();
$dao->delete($_GET['id']);
header('Location: usuarios.php');
