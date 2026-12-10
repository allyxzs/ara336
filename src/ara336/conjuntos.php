<?php
// conjuntos.php — conjuntos, σ-álgebras, álgebra de intervalos e o conjunto de Cantor.
// Linguagem principal: PHP.
declare(strict_types=1);

/** Representa um intervalo fechado [a, b] como [a, b]. */
function intervalo(float $a, float $b): array
{
    if ($b < $a) {
        [$a, $b] = [$b, $a];
    }
    return [$a, $b];
}

/** Comprimento (medida de Lebesgue) de um intervalo. */
function comprimento(array $intervalo): float
{
    return $intervalo[1] - $intervalo[0];
}

/**
 * Normaliza uma lista de intervalos: ordena, funde os que se sobrepõem
 * ou se tocam e descarta os de comprimento zero.
 * Devolve uma lista de intervalos disjuntos, em ordem crescente.
 */
function normalizar_intervalos(array $intervalos): array
{
    $validos = [];
    foreach ($intervalos as $iv) {
        if ($iv[1] > $iv[0]) {
            $validos[] = [$iv[0], $iv[1]];
        }
    }
    usort($validos, static fn($a, $b) => $a[0] <=> $b[0] ?: $a[1] <=> $b[1]);
    $saida = [];
    foreach ($validos as $iv) {
        $n = count($saida);
        if ($n > 0 && $iv[0] <= $saida[$n - 1][1]) {
            if ($iv[1] > $saida[$n - 1][1]) {
                $saida[$n - 1][1] = $iv[1];
            }
        } else {
            $saida[] = $iv;
        }
    }
    return $saida;
}

/** União finita de intervalos (resultado normalizado). */
function uniao_intervalos(array $a, array $b): array
{
    return normalizar_intervalos(array_merge($a, $b));
}

/** Interseção de duas uniões finitas de intervalos. */
function interseccao_intervalos(array $a, array $b): array
{
    $a = normalizar_intervalos($a);
    $b = normalizar_intervalos($b);
    $saida = [];
    foreach ($a as $iv) {
        foreach ($b as $jv) {
            $lo = max($iv[0], $jv[0]);
            $hi = min($iv[1], $jv[1]);
            if ($hi > $lo) {
                $saida[] = [$lo, $hi];
            }
        }
    }
    return normalizar_intervalos($saida);
}

/** Complemento de uma união finita de intervalos dentro de [a, b]. */
function complemento_intervalos(array $conj, float $a, float $b): array
{
    $conj = normalizar_intervalos($conj);
    $saida = [];
    $cursor = $a;
    foreach ($conj as $iv) {
        $lo = max($iv[0], $a);
        $hi = min($iv[1], $b);
        if ($hi <= $lo) {
            continue;
        }
        if ($lo > $cursor) {
            $saida[] = [$cursor, $lo];
        }
        if ($hi > $cursor) {
            $cursor = $hi;
        }
    }
    if ($cursor < $b) {
        $saida[] = [$cursor, $b];
    }
    return $saida;
}

/** Diferença simétrica de duas uniões finitas de intervalos. */
function diferenca_simetrica_intervalos(array $a, array $b): array
{
    $ab = interseccao_intervalos($a, $b);
    $uniao = uniao_intervalos($a, $b);
    // A Δ B = (A ∪ B) \ (A ∩ B): remove cada intervalo da interseção.
    $saida = $uniao;
    foreach ($ab as $iv) {
        $novo = [];
        foreach ($saida as $jv) {
            if ($iv[1] <= $jv[0] || $iv[0] >= $jv[1]) {
                $novo[] = $jv;
                continue;
            }
            if ($iv[0] > $jv[0]) {
                $novo[] = [$jv[0], $iv[0]];
            }
            if ($iv[1] < $jv[1]) {
                $novo[] = [$iv[1], $jv[1]];
            }
        }
        $saida = $novo;
    }
    return normalizar_intervalos($saida);
}

/**
 * σ-álgebra gerada por uma família finita de subconjuntos de um universo finito.
 *
 * Os átomos são as classes de equivalência: dois pontos estão no mesmo átomo
 * quando pertencem exatamente aos mesmos conjuntos da família. A σ-álgebra
 * gerada é o conjunto de todas as uniões de átomos.
 * Devolve a lista de conjuntos (cada um é uma lista ordenada de elementos).
 */
function sigma_algebra_gerada(array $universo, array $familia): array
{
    $atomos = [];
    foreach ($universo as $x) {
        $assinatura = '';
        foreach ($familia as $conj) {
            $assinatura .= in_array($x, $conj, true) ? '1' : '0';
        }
        $atomos[$assinatura][] = $x;
    }
    $atomos = array_values($atomos);
    $n = count($atomos);
    $saida = [];
    for ($mascara = 0; $mascara < (1 << $n); $mascara++) {
        $conj = [];
        for ($i = 0; $i < $n; $i++) {
            if ($mascara & (1 << $i)) {
                $conj = array_merge($conj, $atomos[$i]);
            }
        }
        sort($conj);
        $saida[] = $conj;
    }
    return $saida;
}

/**
 * Conjunto de Cantor após $n iterações: começa com [0, 1] e remove o terço
 * médio aberto de cada intervalo, $n vezes.
 * Devolve a lista de intervalos restantes (2^n intervalos).
 */
function cantor_intervalos(int $n): array
{
    $intervalos = [[0.0, 1.0]];
    for ($k = 0; $k < $n; $k++) {
        $novos = [];
        foreach ($intervalos as [$a, $b]) {
            $terco = ($b - $a) / 3.0;
            $novos[] = [$a, $a + $terco];
            $novos[] = [$b - $terco, $b];
        }
        $intervalos = $novos;
    }
    return $intervalos;
}

/** Medida de Lebesgue do conjunto de Cantor após $n iterações: (2/3)^n. */
function cantor_medida(int $n): float
{
    return (2.0 / 3.0) ** $n;
}

/** Número de intervalos do conjunto de Cantor após $n iterações: 2^n. */
function cantor_numero_intervalos(int $n): int
{
    return 1 << $n;
}

/**
 * Função de Cantor (escada do diabo) em x ∈ [0, 1].
 * Lê a expansão ternária de x: no primeiro dígito 1, o resto vira 1
 * em binário; dígitos 0 e 2 viram 0 e 1 em binário.
 */
function cantor_funcao(float $x): float
{
    if ($x <= 0.0) {
        return 0.0;
    }
    if ($x >= 1.0) {
        return 1.0;
    }
    $valor = 0.0;
    $peso = 0.5;
    $r = $x;
    for ($i = 0; $i < 60; $i++) {
        $r *= 3.0;
        $d = (int) floor($r);
        $r -= $d;
        if ($d === 1) {
            $valor += $peso;
            break;
        }
        if ($d === 2) {
            $valor += $peso;
        }
        $peso *= 0.5;
    }
    return $valor;
}

/** Máximo divisor comum (para enumerar os racionais sem repetição). */
function mdc(int $a, int $b): int
{
    $a = abs($a);
    $b = abs($b);
    while ($b !== 0) {
        [$a, $b] = [$b, $a % $b];
    }
    return $a;
}

/**
 * Os primeiros $n racionais de [0, 1], enumerados por denominador crescente
 * (cada fração p/q em forma irredutível, p ≤ q).
 */
function racionais_primeiros(int $n): array
{
    $saida = [];
    for ($q = 1; count($saida) < $n; $q++) {
        for ($p = 0; $p <= $q && count($saida) < $n; $p++) {
            if ($p === 0 && $q > 1) {
                continue; // 0 já foi incluído com q = 1
            }
            if (mdc($p, $q) !== 1) {
                continue;
            }
            $saida[] = $p / $q;
        }
    }
    return $saida;
}

/**
 * Cobertura dos primeiros $n racionais de [0, 1] por intervalos de
 * comprimento ε/2, ε/4, ε/8, ...: a soma dos comprimentos é < ε.
 * Devolve [comprimento_total, lista_de_intervalos].
 * Isto mostra que ℚ ∩ [0, 1] tem medida exterior zero.
 */
function cobertura_racionais(float $epsilon, int $n): array
{
    $racionais = racionais_primeiros($n);
    $intervalos = [];
    $total = 0.0;
    foreach ($racionais as $k => $x) {
        $metade = $epsilon / (2.0 ** ($k + 2)); // comprimento total ε/2^(k+1)
        $intervalos[] = [$x - $metade, $x + $metade];
        $total += 2.0 * $metade;
    }
    return [$total, $intervalos];
}
