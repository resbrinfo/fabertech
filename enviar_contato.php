<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = strip_tags($_POST['nome']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $assunto_msg = $_POST['assunto'];
    $mensagem = strip_tags($_POST['mensagem']);

    $para = "contato@fabertech.srv.br";
    $titulo = "Novo Contato via Site: $assunto_msg";
    
    $corpo = "Nome: $nome\n";
    $corpo .= "E-mail: $email\n\n";
    $corpo .= "Mensagem:\n$mensagem";

    $headers = "From: $email" . "\r\n" .
               "Reply-To: $email" . "\r\n" .
               "X-Mailer: PHP/" . phpversion();

    if (mail($para, $titulo, $corpo, $headers)) {
        echo "<script>alert('Sua mensagem foi enviada com sucesso!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Erro ao enviar mensagem. Tente novamente.'); window.location='index.php';</script>";
    }
}
?>