<!php
require 'Usuario.php';
require 'Produto.php';
require 'Carrinho.php';

$user = new Usuario();
$user->nome = "Maria";
$user->setSenha("123");

if ($user->login("123")) {
    echo "Logado!";
}

$p1 = new Produto("Mouse", 100);
$p2 = new Produto("Teclado", 200);

$carrinho = new Carrinho();
$carrinho->adicionarProduto($p1);
$carrinho->adicionarProduto($p2);

echo $carrinho->total();