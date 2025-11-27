<?php
require 'includes/db.php';
if (isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; }

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = limpar($_POST['email']);
    $senha = $_POST['senha'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nome_usuario'] = $usuario['nome_usuario'];
        header("Location: index.php");
        exit;
    } else {
        $erro = "Email ou senha incorretos.";
    }
}
include 'includes/header.php';
?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card p-4 auth-container">
                <h3 class="text-center mb-4 text-primary">Login</h3>
                
                <?php 
                if($erro) echo "<div class='alert alert-danger'>$erro</div>"; 
                if(isset($_GET['msg']) && $_GET['msg'] == 'criado') echo "<div class='alert alert-success'>Conta criada! Entre agora.</div>";
                ?>

                <form method="POST">
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Senha</label>
                        <input type="password" name="senha" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 btn-lg">Entrar</button>
                    
                    <div class="text-center mt-3">
                        <a href="cadastro.php">Não tem conta? Cadastre-se</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>