<?php

require_once 'Produto.php';

$tenis = new Produto(
    "Tênis de Corrida UltraLeve",
    "Perfeito para atletas que buscam performance e conforto."
);

$imagem1 = new Imagem("tenis-vista-frontal.jpg");
$imagem2 = new Imagem("tenis-vista-lateral.png");
$imagem3 = new Imagem("tenis-detalhe-sola.webp");

$tenis->adicionarImagem($imagem1);
$tenis->adicionarImagem($imagem2);
$tenis->adicionarImagem($imagem3);

echo "<h1>" . htmlspecialchars($tenis->getNome()) . "</h1>";
echo "<p>" . htmlspecialchars($tenis->getDescricao()) . "</p>";
echo "<h3>Imagens do Produto:</h3>";

if (count($tenis->getImagens()) > 0) {
    echo "<ul>";
    foreach ($tenis->getImagens() as $imagem) {
        echo "<li>" . htmlspecialchars($imagem->getNome()) . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p>Este produto não possui imagens.</p>";
}