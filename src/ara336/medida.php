<?php
// medida.php — medidas: Lebesgue, exterior, Dirac, contagem e produto.
declare(strict_types=1);

/** Medida de Lebesgue de um intervalo [a, b]. */
function lebesgue_intervalo(float $a, float $b): float
{
    return max(0.0, $b - $a);
}

/** Medida de Lebesgue de uma união finita de intervalos. */
function lebesgue_uniao_finita(array $intervalos): float
{
    $total = 0.0;
    foreach (normalizar_intervalos($intervalos) as $iv) {
        $total += $iv[1] - $iv[0];
    }
    return $total;
}

/**
 * Medida exterior de um conjunto finito de pontos: 0.
 * (Um ponto pode ser coberto por um intervalo de comprimento ε,
 * para todo ε > 0.)
 */
function medida_exterior_pontos(array $pontos): float
{
    return 0.0;
}

/**
 * Medida de Dirac δ_a: 1 se a pertence ao conjunto, 0 caso contrário.
 * O conjunto é dado como uma união finita de intervalos.
 */
function medida_dirac(float $a, array $intervalos): float
{
    foreach (normalizar_intervalos($intervalos) as [$lo, $hi]) {
        if ($a >= $lo && $a <= $hi) {
            return 1.0;
        }
    }
    return 0.0;
}

/** Medida de contagem de um conjunto finito: o número de elementos. */
function medida_contagem(array $conjunto): int
{
    return count(array_unique($conjunto, SORT_REGULAR));
}

/**
 * Medida produto em um retângulo [a, b] × [c, d]:
 * (λ × λ)(retângulo) = (b − a) · (d − c).
 */
function medida_produto_retangulo(float $a, float $b, float $c, float $d): float
{
    return max(0.0, $b - $a) * max(0.0, $d - $c);
}

/**
 * Medida de um conjunto de Cantor após $n iterações, calculada somando
 * os comprimentos dos intervalos (confere com (2/3)^n).
 */
function medida_cantor_por_intervalos(int $n): float
{
    return lebesgue_uniao_finita(cantor_intervalos($n));
}
