<!doctype html>
<html lang="en" data-bs-theme="dark">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Calculadora</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
<!-- body com centralização e tema escuro -->
  <body class="d-flex justify-content-center align-items-center vh-100">
    <!-- Form para calculadora.php (arquivo em php)-->
    <form method="post" action="calculadora.php" 
          class="text-center p-4 border rounded shadow bg-body">

      <h3 class="mb-3">Calculadora</h3>

      <div class="mb-3">
        <!-- div class mb-3 ( margin-bottom ( margem embaixo) e o tamanho da escala em bootstrap (3))-->
        <input type="text" name="n1" class="form-control text-center" placeholder="Valor 1">
      </div>
<!-- div class mb-3 ( margin-bottom ( margem embaixo) e o tamanho da escala em bootstrap (3))-->
      <div class="mb-3">
        <input type="text" name="n2" class="form-control text-center" placeholder="Valor 2">
      </div>

      <div class="mb-3">
        <label class="me-2">Operação:</label><br>

        + <input type="radio" class="form-check-input" name="calc" value="soma">
        - <input type="radio" class="form-check-input ms-2" name="calc" value="sub">
        ÷ <input type="radio" class="form-check-input ms-2" name="calc" value="div">
        * <input type="radio" class="form-check-input ms-2" name="calc" value="mul">
      </div>

      <input type="submit" class="btn btn-primary w-100">
<!-- div class mt-3 ( margin-top ( margem em cima) e o tamanho da escala em bootstrap (3))-->
      <div class="mt-3">

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") { // só executa o código se ele for enviado em (POST) 

    if (!isset($_POST["calc"])) { // Verifica se o usuário escolheu uma operação, caso nao tenha escolhido aparecerá "ESCOLHA UMA OPERAÇÃO!"
        echo "<div class='alert alert-danger mt-2'>Selecione uma operação!</div>";
        exit;
    }
 
    if ($_POST["n1"] === "" || $_POST["n2"] === "") { // Verifica se ambos espaços foram preenchidos
        echo "<div class='alert alert-danger mt-2'>Preencha os dois valores!</div>";
        exit;
    }

    if (!is_numeric($_POST["n1"]) || !is_numeric($_POST["n2"])) { // verifica se são numeros válidos, evita: texto, letras e símbolos inválidos.
        echo "<div class='alert alert-danger mt-2'>Digite apenas números!</div>";
        exit;
    }
 // converte as variáveis para números, transformando textos em numeros reais. "10" --> 10
    $num1 = (float) $_POST["n1"];
    $num2 = (float) $_POST["n2"];
    $op = $_POST["calc"]; // verifica qual operação foi escolhida, armazena: soma, subtração, multiplicação, divisão.
 // Faz as operações: soma, sub, mul, div dependendo da escolha do usuário
    if ($op == "soma") {
        $resultado = $num1 + $num2;
    } elseif ($op == "sub") {
        $resultado = $num1 - $num2;
    } elseif ($op == "mul") {
        $resultado = $num1 * $num2;
    } elseif ($op == "div") {

        if ($num2 == 0) { // caso o segundo numero seja 0, aparecerá a mensagem "Não pode dividir por zero!" 
            echo "<div class='alert alert-danger mt-2'>Não pode dividir por zero!</div>";
            exit;
        }

        $resultado = $num1 / $num2;  // imprime o resultado da conta para o usuário
    }

    echo "<div class='alert alert-success mt-2'>
            Resultado: <strong>$resultado</strong>
          </div>";    
}
?>

      </div>

    </form>

  </body>
</html>