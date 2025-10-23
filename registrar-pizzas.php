<?php

    $numero_pizza = $_POST["numero_cardapio"];
    $nome_pizza = $_POST["nome_pizza"];
    $ingredientes = $_POST["ingredientes"];
    $preco = $_POST["preco"];


    $query = "INSERT INTO pizzas(numero, nome, ingredientes,preco) VALUES('`$numero_pizza`', '`$nome_pizza`', '`$ingredientes`','`$preco`' )";

    $conexao = new mysqli("localhost","root","","pizzas");

    mysqli_query($conexao, $query);

?>