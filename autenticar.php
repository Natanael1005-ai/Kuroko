<?php
session_start();
include("conexao.php");

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = $conexao->prepare("SELECT * FROM usuarios WHERE email = ?");
$sql->bind_param("s", $email);
$sql->execute();
$result = $sql->get_result();

if ($result->num_rows > 0) {
    $usuario = $result->fetch_assoc();

    if (password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario'] = $usuario['nome'];
        echo "<script>alert('Bem-vindo(a), {$usuario['nome']}!'); window.location.href='index2.html';</script>";
    } else {
        echo "<script>alert('Senha incorreta!'); window.location.href='login.html';</script>";
    }
} else {
    echo "<script>alert('Email não encontrado!'); window.location.href='login.html';</script>";
}
?>
