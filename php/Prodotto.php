<?php
class Prodotto{
    private $nome;
    private $prezzo;
    private $categoria;

    public function __construct($nome, $prezzo, $categoria){
        $this->nome = $nome;
        $this->prezzo = $prezzo;
        $this->categoria = $categoria;
    }

    public function setNome($nome){
        $this->nome = $nome;
    }

    public function setPrezzo($prezzo){
        $this->prezzo = $prezzo;
    }

    public function setCategoria($categoria){
        $this->categoria = $categoria;
    }

    public function getNome(){
        return $this->nome;
    }

    public function getPrezzo(){
        return $this->prezzo;
    }

    public function getCategoria(){
        return $this->categoria;
    }
}