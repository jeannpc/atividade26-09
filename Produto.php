<?php

require_once 'Imagem.php';

class Produto
{
    private string $nome;
    private string $descricao;
    private array $imagens = [];

    public function __construct(string $nome, string $descricao)
    {
        $this->nome = $nome;
        $this->descricao = $descricao;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): void
    {
        $this->nome = $nome;
    }

    public function getDescricao(): string
    {
        return $this->descricao;
    }

    public function setDescricao(string $descricao): void
    {
        $this->descricao = $descricao;
    }

    public function adicionarImagem(Imagem $imagem): void
    {
        $this->imagens[] = $imagem;
    }

    public function getImagens(): array
    {
        return $this->imagens;
    }
}