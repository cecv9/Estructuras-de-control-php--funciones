<?php

/* 
Problema de la serie Fibonacci:
Escribe una función llamada generar Fibonacci que reciba un número n como parámetro y genere los primeros n términos de la serie Fibonacci. La serie comienza con 0 y 1, y cada término subsiguiente es la suma de los dos anteriores.
Problema de números Primos:
Crea una función llamada esPrimo que determine si un número dado es primo o no. Un número primo es aquel que solo es divisible por 1 y por sí mismo.
Problema de Palíndromos:
Implementa una función llamada esPalindromo que determine si una cadena de texto dada es un palíndromo. Un palíndromo es una palabra, frase o secuencia que se lee igual en ambas direcciones

*/

// Genera los primeros n términos de la serie Fibonacci y devuelve un array
function generarFibonacci(int $n): array
{
	if ($n <= 0) {
		return [];
	}

	if ($n === 1) {
		return [0];
	}

	$fib = [0, 1];
	for ($i = 2; $i < $n; $i++) {
		$fib[] = $fib[$i - 1] + $fib[$i - 2];
	}

	return $fib;
}

// Determina si un número es primo
function esPrimo(int $num): bool
{
	if ($num < 2) {
		return false;
	}
	if ($num === 2) {
		return true;
	}
	if ($num % 2 === 0) {
		return false;
	}

	$limit = (int) floor(sqrt($num));
	for ($i = 3; $i <= $limit; $i += 2) {
		if ($num % $i === 0) {
			return false;
		}
	}

	return true;
}

// Determina si una cadena es palíndromo (ignora espacios, signos y mayúsculas/minúsculas)
function esPalindromo(string $text): bool
{
	// Normalizar: quitar todo lo que no sea letra o número, y pasar a minúsculas (soporte unicode)
	$normalized = preg_replace('/[^\p{L}\p{N}]/u', '', $text);
	if ($normalized === null) {
		$normalized = '';
	}
	$normalized = mb_strtolower($normalized, 'UTF-8');

	$len = mb_strlen($normalized, 'UTF-8');
	for ($i = 0; $i < $len / 2; $i++) {
		$left = mb_substr($normalized, $i, 1, 'UTF-8');
		$right = mb_substr($normalized, $len - $i - 1, 1, 'UTF-8');
		if ($left !== $right) {
			return false;
		}
	}

	return true;
}

// --- Ejemplos de uso y salida por consola ---
if (php_sapi_name() === 'cli') {
	echo "Fibonacci (n=10): \n" . implode(', ', generarFibonacci(10)) . PHP_EOL . PHP_EOL;

	$nums = [1, 2, 3, 4, 16, 17, 19, 20, 97];
	echo "Pruebas de esPrimo():\n";
	foreach ($nums as $n) {
		echo sprintf("%3d -> %s\n", $n, esPrimo($n) ? 'Primo' : 'No primo');
	}
	echo PHP_EOL;

	$palTests = [
		'Ana',
		'A man, a plan, a canal: Panama',
		'¿Será a ranas?',
		'Hola mundo'
	];
	echo "Pruebas de esPalindromo():\n";
	foreach ($palTests as $s) {
		echo sprintf("%s -> %s\n", $s, esPalindromo($s) ? 'Palíndromo' : 'No palíndromo');
	}
}


