class Log {

    public function salvar($mensagem) {
        file_put_contents("log.csv", $mensagem);
    }

}