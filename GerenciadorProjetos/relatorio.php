<?php
session_start();
require_once 'src/ProjetoDAO.php';
require_once 'src/RequisitoDAO.php';
if (!isset($_SESSION['user_id'])) header("Location: login.php");
$projeto_id = $_GET['id'];
$projDAO = new ProjetoDAO();
$projeto = $projDAO->findById($projeto_id);
$reqDAO = new RequisitoDAO();
$requisitos = $reqDAO->findByProjeto($projeto_id);
$funcionais = [];
$naoFuncionais = [];
foreach ($requisitos as $r) {
    if ($r->getTipo() == 'Funcional') {
        $funcionais[] = $r;
    } else {
        $naoFuncionais[] = $r;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Relatório - <?= htmlspecialchars($projeto->getNome()) ?></title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .section-title {
            background: #f0f0f0;
            padding: 10px;
            border-left: 5px solid #1db954;
            margin-top: 30px;
            font-weight: bold;
        }

        .req-item {
            border-bottom: 1px solid #eee;
            padding: 10px 0;
        }

        .badge {
            background: #eee;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.8em;
            margin-left: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <button onclick="window.print()" class="btn-print">🖨️ Imprimir / Salvar como PDF</button>
        <h1 style="text-align: center; border-bottom: 2px solid #333; padding-bottom: 20px;">Documento de Requisitos</h1>
        <h2>Projeto: <?= htmlspecialchars($projeto->getNome()) ?></h2>
        <p><strong>Status:</strong> <?= $projeto->getStatus() ?></p>
        <p><strong>Descrição:</strong><br><?= nl2br(htmlspecialchars($projeto->getDescricao())) ?></p>
        <div class="req-section">
            <div class="section-title">1. Requisitos Funcionais</div>
            <?php if (count($funcionais) == 0): ?><p>Nenhum requisito funcional cadastrado.</p><?php endif; ?>
            <?php foreach ($funcionais as $idx => $r): ?>
                <div class="req-item">
                    <strong>RF<?= str_pad($idx + 1, 3, '0', STR_PAD_LEFT) ?> - <?= htmlspecialchars($r->getTitulo()) ?></strong>
                    <span class="badge">Prioridade: <?= $r->getPrioridade() ?></span>
                    <span class="badge">Complexidade: <?= $r->getComplexidade() ?></span>
                    <p><?= nl2br(htmlspecialchars($r->getDescricao())) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="req-section">
            <div class="section-title">2. Requisitos Não Funcionais</div>
            <?php if (count($naoFuncionais) == 0): ?><p>Nenhum requisito não funcional cadastrado.</p><?php endif; ?>
            <?php foreach ($naoFuncionais as $idx => $r): ?>
                <div class="req-item">
                    <strong>RNF<?= str_pad($idx + 1, 3, '0', STR_PAD_LEFT) ?> - <?= htmlspecialchars($r->getTitulo()) ?></strong>
                    <span class="badge">Prioridade: <?= $r->getPrioridade() ?></span>
                    <p><?= nl2br(htmlspecialchars($r->getDescricao())) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <div style="margin-top: 50px; text-align: center; font-size: 0.8em; color: #666;">
            Gerado automaticamente pelo Sistema Gerenciador de Projetos em <?= date('d/m/Y H:i') ?>
        </div>
    </div>
</body>

</html>