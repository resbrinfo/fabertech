<?php
include('conexao.php'); // Certifique-se que o caminho da conexão está correto

// Dados do primeiro acesso
$nome  = "Administrador FaberTech";
$email = "admin@fabertech.com.br";
$senha_pura = "admin123"; // Mude esta senha após o primeiro login!

// Gerando a criptografia segura
$senha_hash = password_hash($senha_pura, PASSWORD_DEFAULT);

try {
    $sql = "INSERT INTO usuarios (nome, email, senha, nivel, data_cadastro) 
            VALUES (?, ?, ?, 'admin', NOW())";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome, $email, $senha_hash]);

    echo "<h2 style='color: green; font-family: sans-serif;'>Usuário Criado com Sucesso!</h2>";
    echo "<p><strong>E-mail:</strong> $email</p>";
    echo "<p><strong>Senha:</strong> $senha_pura</p>";
    echo "<hr>";
    echo "<p style='color: red;'><strong>IMPORTANTE:</strong> Delete este arquivo (criar_primeiro_usuario.php) do seu servidor agora!</p>";

} catch (PDOException $e) {
    if ($e->errorInfo[1] == 1062) {
        echo "<h2 style='color: orange;'>Este usuário já existe no banco de dados.</h2>";
    } else {
        echo "Erro ao criar usuário: " . $e->getMessage();
    }
}
?>