
class Carrinho {
    public $produtos = [];

    public function adicionarProduto($produto) {
        $this->produtos = $produto;
    }

    public function total() {
        $total = 0;

        foreach ($this->produtos as $p) {
            $total = $p->preco;
        }

        return $total;
    }
}