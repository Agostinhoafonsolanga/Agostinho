<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ==========================
    // 📥 DADOS DO FORMULÁRIO
    // ==========================
    $nome = htmlspecialchars(trim($_POST['nome'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $mensagem = htmlspecialchars(trim($_POST['mensagem'] ?? ''));

    // validação básica
    if (empty($nome) || empty($email) || empty($mensagem)) {
        exit("❌ Preencha todos os campos");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        exit("❌ Email inválido");
    }

    $mail = new PHPMailer(true);

    try {

        // ==========================
        // ⚙️ CONFIG GERAL
        // ==========================
        $mail->CharSet = 'UTF-8';
        $mail->SMTPDebug = 0;

        // ==========================
        // 📡 SMTP GMAIL
        // ==========================
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        // 🔥 TEUS DADOS REAIS
        $mail->Username = 'agostinhoafonsolanga114@gmail.com';
        $mail->Password = 'yparexugdyweobzh'; // ⚠️ App Password (NÃO é senha normal)

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // ==========================
        // 📤 REMETENTE / DESTINO
        // ==========================
        $mail->setFrom('agostinhoafonsolanga114@gmail.com', 'Meu Portfólio');
        $mail->addAddress('agostinhoafonsolanga114@gmail.com');

        // resposta para o cliente
        $mail->addReplyTo($email, $nome);

        // ==========================
        // 🧾 CONTEÚDO DO EMAIL
        // ==========================
        $mail->isHTML(true);
        $mail->Subject = "📩 Novo contacto do portfólio";

        $mail->Body = "
        <h2>📩 Nova mensagem recebida</h2>

        <p><b>Nome:</b> {$nome}</p>
        <p><b>Email:</b> {$email}</p>
        <p><b>Mensagem:</b><br>{$mensagem}</p>
        ";

        // ==========================
        // 🚀 ENVIAR
        // ==========================
        $mail->send();

        echo "ok";

    } catch (Exception $e) {
        echo "❌ Erro ao enviar: " . $mail->ErrorInfo;
    }
}
?>