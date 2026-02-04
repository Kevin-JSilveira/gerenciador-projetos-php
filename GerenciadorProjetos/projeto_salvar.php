<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'Admin') {
    header("Location: projetos.php");
    exit;
}
require_once 'src/ProjetoDAO.php';
if (empty($_POST['nome'])) {
    die("Nome do projeto é obrigatório.");
}
$p = new Projeto();
$p->setId($_POST['id']);
$p->setNome($_POST['nome']);
$p->setDescricao($_POST['descricao']);
$p->setStatus($_POST['status']);
$dao = new ProjetoDAO();
empty($_POST['id']) ? $dao->create($p) : $dao->update($p);
header('Location: projetos.php');
