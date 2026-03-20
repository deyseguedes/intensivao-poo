session_start();
require 'Usuario.php';

$email = $_POST['email'];
$senha = $_POST['senha'];

$usuario = new Usuario($email, "123456");

if($usuario->login($senha)) {
    $_SESSION['logado'] = true;
    header("Location: dashboard.php");
} else {
    echo "Erro ao logar";
}