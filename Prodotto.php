<?
class Prodotto{
    private $nome;
    private $prezzo;
    private $categoria;

    public function __construct($nome, $prezzo, $categoria){
        $this->nome = $nome;
        $this->prezzo = $prezzo;
        $this->categoria = $categoria;
    }

    public function getNome($nome){
        $this->nome = $nome;
    }

    public function getPrezzo($prezzo){
        $this->prezzo = $prezzo;
    }

    public function getCategoria($categoria){
        $this->categoria = $categoria;
    }

    public function setNome(){
        return $this->nome;
    }

    public function setPrezzo(){
        return $this->prezzo;
    }

    public function setCategoria(){
        return $this->categoria;
    }
}