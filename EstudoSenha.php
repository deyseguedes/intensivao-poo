<?php
class Usuario {
  private $senha;

  public function setSenha($senha) {

    $this->senha = password_hash($senha, PASSWORD_DEFAULT);
  }


  public function verificarSenha($senhaPura) {
    return password_verify($senhaPura, $this->senha);
  }

  public function getHash() {
    return $this->senha;
  }
}

$user1 = new Usuario();
$user1->setSenha("BomDia123@"); 
echo "Hash da senha: " . $user1->getHash() . "<br>";


// if ($user1->verificarSenha("1234")) {
//   echo "Senha válida!";
// } else {
//   echo "Senha inválida!";
// }