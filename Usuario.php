?php
class Usuario {
    public $nome;
    public $email;
    public $senha;

    public function setSenha($senha) {
        $this->senha = $senha;
    }

    public function login($senha) {
        if ($this->senha == $senha) {
            return true;
        } else {
            return false;
        }
    }
}