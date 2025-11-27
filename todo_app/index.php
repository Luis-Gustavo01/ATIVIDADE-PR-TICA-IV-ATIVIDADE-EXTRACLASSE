<?php
require 'includes/db.php';
verificarAuth();
$usuario_id = $_SESSION['usuario_id'];

$stmt = $pdo->prepare("SELECT COUNT(*) AS total_pendentes FROM tarefas WHERE usuario_id = ? AND concluida = 0");
$stmt->execute([$usuario_id]);
$pendentes = $stmt->fetch()['total_pendentes'];

$stmt = $pdo->prepare("SELECT COUNT(*) AS total_concluidas FROM tarefas WHERE usuario_id = ? AND concluida = 1");
$stmt->execute([$usuario_id]);
$concluidas = $stmt->fetch()['total_concluidas'];

$stmt = $pdo->prepare("SELECT id, titulo, descricao, data_criacao FROM tarefas WHERE usuario_id = ? AND concluida = 0 ORDER BY data_criacao ASC");
$stmt->execute([$usuario_id]);
$lista_pendentes = $stmt->fetchAll();

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card p-3 mb-3">
                <h5 class="text-center text-secondary">Estatísticas</h5>
                <canvas id="graficoTarefas"></canvas>
            </div>
            
            <div class="card p-3">
                <h5 class="text-primary mb-3"><i class="fas fa-plus-circle"></i> Nova Tarefa</h5>
                <form action="acoes.php?acao=adicionar" method="POST">
                    <div class="mb-2">
                        <input type="text" name="titulo" class="form-control" placeholder="Título" required>
                    </div>
                    <div class="mb-2">
                        <textarea name="descricao" class="form-control" placeholder="Descrição (opcional)" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Adicionar</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark fw-bold">
                    <i class="fas fa-clock"></i> Tarefas Pendentes
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Tarefa</th>
                                    <th>Detalhes</th>
                                    <th>Data</th>
                                    <th>Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($lista_pendentes as $t): ?>
                                <tr>
                                    <td class="fw-bold"><?= $t['titulo'] ?></td>
                                    <td class="text-muted small"><?= $t['descricao'] ?></td>
                                    <td><?= date('d/m/Y', strtotime($t['data_criacao'])) ?></td>
                                    <td>
                                        <a href="acoes.php?acao=concluir&id=<?= $t['id'] ?>" class="btn btn-success btn-sm">
                                            <i class="fas fa-check"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php if(empty($lista_pendentes)) echo "<div class='p-3 text-center text-muted'>Nenhuma tarefa pendente!</div>"; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('graficoTarefas');
    let dataValues = [<?= $pendentes ?>, <?= $concluidas ?>];
    let bgColors = ['#ffc107', '#198754'];
    
    if(dataValues[0] === 0 && dataValues[1] === 0) {
        dataValues = [1]; bgColors = ['#e9ecef']; 
    }

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Pendentes', 'Concluídas'],
            datasets: [{
                data: dataValues,
                backgroundColor: bgColors,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });
</script>

<?php include 'includes/footer.php'; ?>