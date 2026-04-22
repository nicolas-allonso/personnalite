<?php
session_start();
header('Content-Type: application/json');

$conn = mysqli_connect('localhost:3307', 'root', '', 'personnalite');
if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Erro de conexão com o banco.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['sign_username'] ?? '';
    $email = $_POST['sign_email'] ?? '';
    $password = $_POST['sign_password'] ?? '';
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $birthday = $_POST['sign_birthday'] ?? '';

    $sql = "SELECT username, email FROM usuarios WHERE username = ? OR email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ss', $username, $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        echo json_encode(['success' => false, 'message' => 'Usuário ou email já cadastrados.']);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        exit;
    }

    mysqli_stmt_close($stmt);

    $insert = "INSERT INTO usuarios (username, email, password, birthday) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insert);
    mysqli_stmt_bind_param($stmt, 'ssss', $username, $email, $hashed, $birthday);

    if (mysqli_stmt_execute($stmt)) {
        $novo_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);

        $sqlCarteira = "INSERT INTO carteira (id_usuario) VALUES (?)";
        $stmtCarteira = mysqli_prepare($conn, $sqlCarteira);
        mysqli_stmt_bind_param($stmtCarteira, 'i', $novo_id);
        mysqli_stmt_execute($stmtCarteira);
        mysqli_stmt_close($stmtCarteira);

        session_regenerate_id(true);
        $_SESSION['id_usuario'] = $novo_id;
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;

        mysqli_close($conn);
        echo json_encode(['success' => true, 'redirect' => '../menu/menu.php']);
        exit;
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao criar usuário.']);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>
