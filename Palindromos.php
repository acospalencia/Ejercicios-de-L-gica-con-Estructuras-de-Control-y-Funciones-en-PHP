<?php
function esPalindromo($texto) {
    $texto = strtolower(str_replace(' ', '', $texto));
    return $texto === strrev($texto);
}
echo esPalindromo("la ruta natural") ? "Es palindromo" : "No es palindromo";
?>
