<?php
require 'includes/db.php';
verificarAuth();
$usuario_id = $_SESSION['usuario_id'];

$busca = $_GET['busca'] ?? '';
$status = $_GET['status'] ?? 'todos';

if (!empty($busca)) {
    $sql = "SELECT id, titulo, descricao, concluida, data_criacao FROM tarefas WHERE usuario_id = ? AND descricao LIKE CONCAT('%', ?, '%') ORDER BY data_criacao DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$usuario_id, $busca]);
} elseif ($status !== 'todos') {
    $s_val = ($status === 'concluida') ? 1 : 0;
    $sql = "SELECT id, titulo, descricao, concluida, data_criacao FROM tarefas WHERE usuario_id = ? AND concluida = ? ORDER BY data_criacao DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$usuario_id, $s_val]);
} else {
    $sql = "SELECT id, titulo, descricao, concluida, data_criacao FROM tarefas WHERE usuario_id = ? ORDER BY data_criacao DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$usuario_id]);
}
$tarefas = $stmt->fetchAll();

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container">
    <h2 class="mb-4 text-primary">Gerenciar Tarefas</h2>

    <div class="card p-3 mb-4 bg-white">
        <form method="GET" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="busca" class="form-control" placeholder="Buscar na descrição..." value="<?= htmlspecialchars($busca) ?>">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="todos" <?= $status=='todos'?'selected':'' ?>>Todos</option>
                    <option value="pendente" <?= $status=='pendente'?'selected':'' ?>>Pendentes</option>
                    <option value="concluida" <?= $status=='concluida'?'selected':'' ?>>Concluídas</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filtrar</button>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <thead class="table-light">
                <tr>
                    <th>Status</th>
                    <th>Título</th>
                    <th>Descrição</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($tarefas as $t): ?>
                <tr>
                    <td class="text-center">
                        <?php if($t['concluida']): ?>
                            <span class="badge bg-success">Concluída</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">Pendente</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($t['titulo']) ?></td>
                    <td><?= htmlspecialchars($t['descricao']) ?></td>
                    <td style="width: 120px;">
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditar<?= $t['id'] ?>"><i class="fas fa-edit"></i></button>
                        <a href="acoes.php?acao=excluir&id=<?= $t['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Excluir?')"><i class="fas fa-trash"></i></a>
                        
                        <div class="modal fade" id="modalEditar<?= $t['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="acoes.php?acao=editar" method="POST">
                                        <div class="modal-header"><h5 class="modal-title">Editar</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                        <div class="modal-body">
                                            <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                            <div class="mb-3"><label>Título</label><input type="text" name="titulo" class="form-control" value="<?= htmlspecialchars($t['titulo']) ?>" required></div>
                                            <div class="mb-3"><label>Descrição</label><textarea name="descricao" class="form-control"><?= htmlspecialchars($t['descricao']) ?></textarea></div>
                                        </div>
                                        <div class="modal-footer"><button type="submit" class="btn btn-primary">Salvar</button></div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/footer.php'; ?>