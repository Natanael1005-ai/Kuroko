<?php
session_start();
include('conexao.php');

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

// Verifica se o email já existe
$sql = $conexao->prepare("SELECT * FROM usuarios WHERE email = ?");
$sql->bind_param("s", $email);
$sql->execute();
$resultado = $sql->get_result();

if ($resultado->num_rows > 0) {
    echo "<script>alert('Email já cadastrado!'); window.location.href='login.html';</script>";
    exit;
}

// Insere novo usuário
$insert = $conexao->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
$insert->bind_param("sss", $nome, $email, $senha);

if ($insert->execute()) {
    echo "<script>alert('Cadastro realizado com sucesso! Agora faça login.'); window.location.href='login.html';</script>";
} else {
    echo "<script>alert('Erro ao cadastrar!'); window.location.href='cadatro.html';</script>";
}