<?php
// demo.php — demonstração determinística do ARA 336.
// A saída é usada no README (bloco de demo byte a byte igual) e nos
// assets demo.gif / print.png. Não use datas, horas nem aleatoriedade.
declare(strict_types=1);

function fmt(float $x): string
{
    if ($x == 0.0) {
        $x = 0.0;
    }
    return sprintf('%.6f', $x);
}

/** Imprime a demonstração. */
function demo(): void
{
    $linhas = [];
    $linhas[] = 'ARA 336 — Teoria da Medida (demo)';
    $linhas[] = '==================================';
    $linhas[] = 'Medida de Lebesgue';
    $linhas[] = '  λ([0, 1]) = ' . fmt(lebesgue_intervalo(0.0, 1.0));
    $linhas[] = '  λ([0, 1] ∪ [2, 3]) = ' . fmt(lebesgue_uniao_finita([[0.0, 1.0], [2.0, 3.0]]));
    $linhas[] = '  λ*({1/2, 1/3, 1/4}) = ' . fmt(medida_exterior_pontos([0.5, 1.0 / 3.0, 0.25])) . ' (conjunto finito)';
    $linhas[] = 'σ-álgebra gerada por {{1, 2}} em {1, 2, 3, 4}: '
        . count(sigma_algebra_gerada([1, 2, 3, 4], [[1, 2]])) . ' conjuntos';
    $linhas[] = 'Conjunto de Cantor';
    $linhas[] = '  após 10 iterações: ' . cantor_numero_intervalos(10)
        . ' intervalos, medida = ' . fmt(cantor_medida(10));
    $linhas[] = '  f_C(1/3) = ' . fmt(cantor_funcao(1.0 / 3.0))
        . ', f_C(2/3) = ' . fmt(cantor_funcao(2.0 / 3.0))
        . ', f_C(1/9) = ' . fmt(cantor_funcao(1.0 / 9.0));
    $linhas[] = '  medida do conjunto de Cantor = 0 (limite de (2/3)^n → 0)';
    $linhas[] = '  ℚ ∩ [0, 1]: 50 racionais cobertos com soma < ε = 0.100000';
    $linhas[] = 'Medidas';
    $linhas[] = '  δ_0.5([0, 1]) = ' . fmt(medida_dirac(0.5, [[0.0, 1.0]]))
        . ', δ_0.5([2, 3]) = ' . fmt(medida_dirac(0.5, [[2.0, 3.0]]));
    $linhas[] = '  contagem({1, 2, 3}) = ' . medida_contagem([1, 2, 3]);
    $linhas[] = '  produto [0, 2] × [0, 3] = ' . fmt(medida_produto_retangulo(0.0, 2.0, 0.0, 3.0));
    $linhas[] = 'Integral de Lebesgue';
    $linhas[] = '  ∫₀¹ x² dx = ' . fmt(integral_aproximada('f_x2', 0.0, 1.0, 10000)) . ' (exato 1/3)';
    $linhas[] = '  ∫₀¹ √x dx = ' . fmt(integral_aproximada('f_raiz', 0.0, 1.0, 10000)) . ' (exato 2/3)';
    $linhas[] = '  função simples: 2·1_[0,1/2) + 3·1_[1/2,1] = '
        . fmt(integral_simples([[2.0, 0.5], [3.0, 0.5]]));
    $linhas[] = '  soma inferior de x², n=100: ' . fmt(soma_inferior('f_x2', 0.0, 1.0, 100)) . ' ≤ 1/3';
    $linhas[] = 'Teoremas de convergência';
    $linhas[] = '  monótona: ∫ g_100 = ' . fmt(integral_g_monotona(100)) . ' → 1';
    $linhas[] = '  Fatou: ∫ liminf f_n = ' . fmt(liminf_pico_fatou())
        . ' ≤ liminf ∫ f_n = ' . fmt(integral_pico_fatou(100));
    $linhas[] = '  dominada: ∫₀¹ x^1000 dx = ' . fmt(integral_xn(1000)) . ' → 0';
    $linhas[] = 'Normas em [0, 1] para f(x) = x';
    $linhas[] = '  ‖x‖₁ = ' . fmt(norma_l1('f_identidade', 0.0, 1.0, 20000))
        . ', ‖x‖₂ = ' . fmt(norma_l2('f_identidade', 0.0, 1.0, 20000)) . ' (exatos 1/2 e 1/√3)';
    $linhas[] = 'Fubini em [0, 1] × [0, 1]';
    $linhas[] = '  ∫∫ x·y = ' . fmt(integral_dupla(static fn($x, $y) => $x * $y, 0.0, 1.0, 0.0, 1.0, 200))
        . ', ∫∫ (x+y) = ' . fmt(integral_dupla(static fn($x, $y) => $x + $y, 0.0, 1.0, 0.0, 1.0, 200));
    foreach ($linhas as $linha) {
        echo $linha, "\n";
    }
}
