class Usuario {

    public $email;
    private $senha;

    public function __construct($email, $senha) {
        $this->email = $email;
        $this->senha = $senha; // ERRO: não está criptografando
    }

    public function login($senha) {
        if($senha == $this->senha) { // ERRO GRAVE
            return true;
        }
        return false;
    }
}