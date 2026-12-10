<?php
// integral.php — integral de Lebesgue: funções simples, aproximação
// monótona, teoremas de convergência, normas L¹ e L², Fubini.
declare(strict_types=1);

/** Funções de exemplo (não-negativas em [0, 1], salvo indicação). */
function f_x2(float $x): float
{
    return $x * $x;
}

function f_raiz(float $x): float
{
    return sqrt(max(0.0, $x));
}

function f_identidade(float $x): float
{
    return $x;
}

/**
 * Integral de Lebesgue de uma função simples:
 * φ = Σ valor_k · 1_{E_k}, com os pares [valor, medida(E_k)].
 */
function integral_simples(array $pares): float
{
    $total = 0.0;
    foreach ($pares as [$valor, $medida]) {
        $total += $valor * $medida;
    }
    return $total;
}

/**
 * Aproximação por funções simples (regra do ponto médio): divide [a, b]
 * em $n subintervalos e toma φ constante e igual a f no ponto médio de
 * cada um. A integral de φ é a soma dos retângulos.
 */
function integral_aproximada(callable $f, float $a, float $b, int $n): float
{
    $h = ($b - $a) / $n;
    $total = 0.0;
    for ($i = 0; $i < $n; $i++) {
        $total += $f($a + ($i + 0.5) * $h);
    }
    return $total * $h;
}

/**
 * Soma inferior por funções simples para f crescente em [a, b]:
 * φ(x) = f(x_i) em [x_i, x_{i+1}). É uma sequência crescente de
 * funções simples quando a partição refina — convergência monótona.
 */
function soma_inferior(callable $f, float $a, float $b, int $n): float
{
    $h = ($b - $a) / $n;
    $total = 0.0;
    for ($i = 0; $i < $n; $i++) {
        $total += $f($a + $i * $h);
    }
    return $total * $h;
}

/** g_n(x) = 1 − (1 − x)^n em [0, 1]: crescente em n, g_n ↑ 1. */
function g_monotona(int $n, float $x): float
{
    return 1.0 - (1.0 - $x) ** $n;
}

/** ∫₀¹ g_n dx, exato: 1 − 1/(n+1). */
function integral_g_monotona(int $n): float
{
    return 1.0 - 1.0 / ($n + 1);
}

/** Pico de Fatou: f_n = n em (0, 1/n) e 0 fora. ∫ f_n = 1 para todo n. */
function integral_pico_fatou(int $n): float
{
    return 1.0; // n · (1/n)
}

/** liminf de f_n(x) é 0 para quase todo x (só em x = 0 o limite é ∞). */
function liminf_pico_fatou(): float
{
    return 0.0;
}

/** f_n(x) = x^n em [0, 1], dominada por g ≡ 1. ∫₀¹ x^n dx = 1/(n+1). */
function integral_xn(int $n): float
{
    return 1.0 / ($n + 1);
}

/** Norma L¹ de f em [a, b], por ponto médio. */
function norma_l1(callable $f, float $a, float $b, int $n): float
{
    return integral_aproximada(static fn($x) => abs($f($x)), $a, $b, $n);
}

/** Norma L² de f em [a, b], por ponto médio. */
function norma_l2(callable $f, float $a, float $b, int $n): float
{
    $integral = integral_aproximada(static fn($x) => $f($x) * $f($x), $a, $b, $n);
    return sqrt($integral);
}

/** Norma L^p de f em [a, b], por ponto médio (p ≥ 1). */
function norma_lp(callable $f, float $a, float $b, float $p, int $n): float
{
    $integral = integral_aproximada(static fn($x) => abs($f($x)) ** $p, $a, $b, $n);
    return $integral ** (1.0 / $p);
}

/**
 * Integral dupla por somas iteradas de ponto médio (Fubini didático):
 * ∫∫ f(x, y) dx dy sobre [a, b] × [c, d].
 */
function integral_dupla(callable $f, float $a, float $b, float $c, float $d, int $n): float
{
    $hx = ($b - $a) / $n;
    $hy = ($d - $c) / $n;
    $total = 0.0;
    for ($i = 0; $i < $n; $i++) {
        $x = $a + ($i + 0.5) * $hx;
        for ($j = 0; $j < $n; $j++) {
            $y = $c + ($j + 0.5) * $hy;
            $total += $f($x, $y);
        }
    }
    return $total * $hx * $hy;
}

/**
 * Integral pela fórmula das camadas (layer cake) para f ≥ 0:
 * ∫ f dλ = ∫₀^∞ λ({f > t}) dt, aproximada por ponto médio em t.
 * A medida de {f > t} é estimada por amostragem fina em [a, b].
 */
function integral_por_camadas(callable $f, float $a, float $b, float $tmax, int $nt, int $nx): float
{
    $ht = $tmax / $nt;
    $hx = ($b - $a) / $nx;
    $total = 0.0;
    for ($k = 0; $k < $nt; $k++) {
        $t = ($k + 0.5) * $ht;
        $conta = 0;
        for ($i = 0; $i < $nx; $i++) {
            if ($f($a + ($i + 0.5) * $hx) > $t) {
                $conta++;
            }
        }
        $total += ($conta * $hx) * $ht;
    }
    return $total;
}

/** Função indicadora do intervalo [a, b] (mensurável: pré-imagem de {1} é [a, b]). */
function indicadora(float $a, float $b, float $x): float
{
    return ($x >= $a && $x <= $b) ? 1.0 : 0.0;
}
