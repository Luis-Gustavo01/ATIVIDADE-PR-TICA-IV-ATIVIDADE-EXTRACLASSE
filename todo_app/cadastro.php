<?php
require 'includes/db.php';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome_completo = limpar($_POST['nome_completo']);
    $nome_usuario = limpar($_POST['nome_usuario']);
    $email = limpar($_POST['email']);
    $data_nascimento = $_POST['data_nascimento'];
    $genero = $_POST['genero'];
    $senha = $_POST['senha'];
    $confirma_senha = $_POST['confirma_senha'];

    if ($senha !== $confirma_senha) {
        $erro = "As senhas não coincidem!";
    } else {
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome_completo, nome_usuario, email, senha, data_nascimento, genero) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nome_completo, $nome_usuario, $email, $senha_hash, $data_nascimento, $genero]);
            header("Location: login.php?msg=criado");
            exit;
        } catch (PDOException $e) {
            if ($e->errorInfo[1] == 1062) {
                $erro = "Email ou Nome de Usuário já existem.";
            } else {
                $erro = "Erro ao cadastrar.";
            }
        }
    }
}
include 'includes/header.php';
?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 auth-container">
                <h3 class="text-center mb-4 text-primary">Criar Conta</h3>
                <?php if($erro) echo "<div class='alert alert-danger'>$erro</div>"; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label>Nome Completo</label>
                        <input type="text" name="nome_completo" class="form-control" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Nome de Usuário</label>
                            <input type="text" name="nome_usuario" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Data de Nascimento</label>
                            <input type="date" name="data_nascimento" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Gênero</label>
                        <select name="genero" class="form-select" required>
                            <option value="">Selecione...</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Feminino">Feminino</option>
                            <option value="Outros">Outros</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Senha</label>
                            <input type="password" name="senha" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Confirmar Senha</label>
                            <input type="password" name="confirma_senha" class="form-control" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-lg">Cadastrar</button>
                    <div class="text-center mt-3">
                        <a href="login.php">Já tem conta? Faça login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>