<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'Admin') {
    header("Location: projetos.php");
    exit;
}
require_once 'src/ProjetoDAO.php';
$dao = new ProjetoDAO();
$dao->delete($_GET['id']);
header('Location: projetos.php');
