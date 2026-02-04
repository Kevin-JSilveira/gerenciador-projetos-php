<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'Admin') {
    header("Location: requisitos.php");
    exit;
}
require_once 'src/RequisitoDAO.php';
require_once 'src/ProjetoDAO.php';

$req = new Requisito();
$id = filter_input(INPUT_GET, 'id');
if ($id) {
    $dao = new RequisitoDAO();
    $req = $dao->findById($id);
}
$projDAO = new ProjetoDAO();
$projetos = $projDAO->read();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Requisito</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <h2><?= $id ? 'Editar' : 'Novo' ?> Requisito</h2>
        <form action="requisito_salvar.php" method="POST">
            <input type="hidden" name="id" value="<?= $req->getId() ?>">
            <label>Projeto:</label>
            <select name="projeto_id" required>
                <option value="">Selecione um Projeto...</option>
                <?php foreach ($projetos as $p): ?>
                    <option value="<?= $p->getId() ?>" <?= $req->getProjetoId() == $p->getId() ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p->getNome()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label>Tipo:</label>
            <select name="tipo" required>
                <option value="Funcional" <?= $req->getTipo() == 'Funcional' ? 'selected' : '' ?>>Requisito Funcional</option>
                <option value="Não Funcional" <?= $req->getTipo() == 'Não Funcional' ? 'selected' : '' ?>>Requisito Não Funcional</option>
            </select>
            <label>Título:</label> <input type="text" name="titulo" value="<?= $req->getTitulo() ?>" required>
            <label>Descrição:</label> <textarea name="descricao" rows="4"><?= $req->getDescricao() ?></textarea>
            <label>Prioridade:</label>
            <select name="prioridade">
                <option <?= $req->getPrioridade() == 'Baixa' ? 'selected' : '' ?>>Baixa</option>
                <option <?= $req->getPrioridade() == 'Média' ? 'selected' : '' ?>>Média</option>
                <option <?= $req->getPrioridade() == 'Alta' ? 'selected' : '' ?>>Alta</option>
            </select>
            <label>Complexidade:</label>
            <select name="complexidade">
                <option <?= $req->getComplexidade() == 'Baixa' ? 'selected' : '' ?>>Baixa</option>
                <option <?= $req->getComplexidade() == 'Média' ? 'selected' : '' ?>>Média</option>
                <option <?= $req->getComplexidade() == 'Alta' ? 'selected' : '' ?>>Alta</option>
            </select>
            <button type="submit">Salvar Requisito</button>
            <a href="requisitos.php" style="display:block;text-align:center;margin-top:10px">Cancelar</a>
        </form>
    </div>
</body>

</html>