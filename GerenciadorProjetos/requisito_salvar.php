<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'Admin') {
    header("Location: requisitos.php");
    exit;
} // BLOQUEIO
require_once 'src/RequisitoDAO.php';

if (empty($_POST['projeto_id']) || empty($_POST['titulo'])) {
    die("Erro: Projeto e Título são obrigatórios.");
}

$r = new Requisito();
$r->setId($_POST['id']);
$r->setProjetoId($_POST['projeto_id']);
$r->setTipo($_POST['tipo']);
$r->setTitulo($_POST['titulo']);
$r->setDescricao($_POST['descricao']);
$r->setPrioridade($_POST['prioridade']);
$r->setComplexidade($_POST['complexidade']);

$dao = new RequisitoDAO();
empty($_POST['id']) ? $dao->create($r) : $dao->update($r);
header('Location: requisitos.php');
