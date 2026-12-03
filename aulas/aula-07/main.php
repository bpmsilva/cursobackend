<?php

require('./Produto.php');

$produto = new Produto("Notebook", 10, 4999);

// echo $produto->getName();
echo $produto->printDescription();
echo "<br>";
echo Produto::goOnSale();
