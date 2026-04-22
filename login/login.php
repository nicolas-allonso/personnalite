<?php
header('Content-Type: application/json');

session_start();

unset($_SESSION['id_usuario']);
unset($_SESSION['username']);
unset($_SESSION['email']);
unset($_SESSION['permissao']);

$conn = mysqli_connect('localhost:3307', 'root', '', 'personnalite');
if (!$conn) {
    echo json_encode(["status" => "erro", "mensagem" => "Erro na conexão com o banco de dados."]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';

    if (empty($email) || empty($password)) {
        echo json_encode(["status" => "erro", "mensagem" => "Preencha todos os campos."]);
        exit;
    }

    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = [];
    }

    if (isset($_SESSION['login_attempts'][$email])) {
        $attemptData = $_SESSION['login_attempts'][$email];
        if (isset($attemptData['blocked_until']) && time() < $attemptData['blocked_until']) {
            $wait = $attemptData['blocked_until'] - time();
            echo json_encode([
                "status" => "erro",
                "mensagem" => "Usuário bloqueado. Tente novamente em {$wait} segundos."
            ]);
            exit;
        }
    }

    $sql = "SELECT id_usuario, username, email, password, permissao FROM usuarios WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            session_regenerate_id(true);
            $_SESSION['id_usuario'] = $row['id_usuario'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['permissao'] = $row['permissao'] ?? 'usuario';

            unset($_SESSION['login_attempts'][$email]);

            if ($_SESSION['permissao'] === 'admin') {
                echo json_encode([
                    "status" => "sucesso",
                    "mensagem" => "Usuário logado com sucesso!",
                    "redirect" => "../admin/admin.php"
                ]);
            } else {
                echo json_encode([
                    "status" => "sucesso",
                    "mensagem" => "Usuário logado com sucesso!",
                    "redirect" => "../menu/menu.php"
                ]);
            }
        } else {
            if (!isset($_SESSION['login_attempts'][$email])) {
                $_SESSION['login_attempts'][$email] = ['count' => 0];
            }

            $_SESSION['login_attempts'][$email]['count']++;

            if ($_SESSION['login_attempts'][$email]['count'] >= 3) {
                $_SESSION['login_attempts'][$email]['blocked_until'] = time() + 600;
                echo json_encode([
                    "status" => "erro",
                    "mensagem" => "Usuário bloqueado por 10 minutos após 3 tentativas incorretas."
                ]);
            } else {
                $remaining = 3 - $_SESSION['login_attempts'][$email]['count'];
                echo json_encode([
                    "status" => "erro",
                    "mensagem" => "Senha incorreta. Restam {$remaining} tentativas."
                ]);
            }
        }
    } else {
        echo json_encode(["status" => "erro", "mensagem" => "Email não encontrado."]);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>
