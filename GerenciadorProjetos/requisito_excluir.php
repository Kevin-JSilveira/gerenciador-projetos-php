<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'Admin') {
    header("Location: requisitos.php");
    exit;
} 
require_once 'src/RequisitoDAO.php';
$dao = new RequisitoDAO();
$dao->delete($_GET['id']);
header('Location: requisitos.php');
