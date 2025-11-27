<?php
require 'includes/db.php';
verificarAuth();

$usuario_id = $_SESSION['usuario_id'];
$acao = $_REQUEST['acao'] ?? '';

if ($acao == 'adicionar' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = limpar($_POST['titulo']);
    $descricao = limpar($_POST['descricao']);
    if($titulo) {
        $stmt = $pdo->prepare("INSERT INTO tarefas (usuario_id, titulo, descricao) VALUES (?, ?, ?)");
        $stmt->execute([$usuario_id, $titulo, $descricao]);
    }
    header("Location: index.php");

} elseif ($acao == 'concluir') {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if($id) {
        $stmt = $pdo->prepare("UPDATE tarefas SET concluida = 1 WHERE id = ? AND usuario_id = ?");
        $stmt->execute([$id, $usuario_id]);
    }
    header("Location: " . $_SERVER['HTTP_REFERER']);

} elseif ($acao == 'excluir') {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if($id) {
        $stmt = $pdo->prepare("DELETE FROM tarefas WHERE id = ? AND usuario_id = ?");
        $stmt->execute([$id, $usuario_id]);
    }
    header("Location: " . $_SERVER['HTTP_REFERER']);

} elseif ($acao == 'editar' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $titulo = limpar($_POST['titulo']);
    $descricao = limpar($_POST['descricao']);
    if($id && $titulo) {
        $stmt = $pdo->prepare("UPDATE tarefas SET titulo = ?, descricao = ? WHERE id = ? AND usuario_id = ?");
        $stmt->execute([$titulo, $descricao, $id, $usuario_id]);
    }
    header("Location: tarefas.php");
}
?>