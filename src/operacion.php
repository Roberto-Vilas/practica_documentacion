<?php
/**
 * Biblioteca de funciones matemáticas básicas.
 *
 * @package    Matematicas
 * @subpackage Aritmetica
 * @author     Roberto
 * @version    1.0.0
 */

/**
 * Realiza la suma de dos números.
 *
 * Esta función recibe dos valores numéricos y devuelve
 * el resultado de su suma. 
 * @param int|float $a El primer número a sumar.
 * @param int|float $b El segundo número a sumar.
 *
 * @return int|float El resultado de la suma de $a y $b.
 */
function sumar($a, $b) {
    return $a + $b;
}
echo "La suma de 5 + 3 es: " . sumar(5, 3) . "\n";
?>
