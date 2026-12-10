<?php
// test_ara336.php — suíte de testes do ARA 336 (sem framework externo).
// Rode na raiz do projeto: php tests/test_ara336.php
// Sai com status 1 se algum teste falhar.
declare(strict_types=1);

chdir(dirname(__DIR__));
require 'src/ara336/conjuntos.php';
require 'src/ara336/medida.php';
require 'src/ara336/integral.php';
require 'src/ara336/json.php';
require 'src/ara336/demo.php';
require 'src/ara336/web.php';

$total = 0;
$passou = 0;
$falhas = [];

function teste(string $nome, bool $ok): void
{
    global $total, $passou, $falhas;
    $total++;
    if ($ok) {
        $passou++;
    } else {
        $falhas[] = $nome;
        echo "FALHOU: {$nome}\n";
    }
}

/** Igualdade aproximada para reais. */
function perto(float $a, float $b, float $tol): bool
{
    return abs($a - $b) <= $tol;
}

// ---------- Conjuntos e intervalos ----------

teste('comprimento de [0, 1] é 1', comprimento([0.0, 1.0]) === 1.0);
teste('normalizar funde intervalos sobrepostos',
    normalizar_intervalos([[0.0, 2.0], [1.0, 3.0]]) === [[0.0, 3.0]]);
teste('normalizar funde intervalos que se tocam',
    normalizar_intervalos([[0.0, 1.0], [1.0, 2.0]]) === [[0.0, 2.0]]);
teste('normalizar ordena intervalos disjuntos',
    normalizar_intervalos([[2.0, 3.0], [0.0, 1.0]]) === [[0.0, 1.0], [2.0, 3.0]]);
teste('normalizar descarta intervalo de comprimento zero',
    normalizar_intervalos([[1.0, 1.0], [0.0, 2.0]]) === [[0.0, 2.0]]);
teste('união de [0, 1] e [2, 3] tem medida 2',
    perto(lebesgue_uniao_finita([[0.0, 1.0], [2.0, 3.0]]), 2.0, 1e-12));
teste('união com sobreposição [0, 2] ∪ [1, 3] tem medida 3',
    perto(lebesgue_uniao_finita([[0.0, 2.0], [1.0, 3.0]]), 3.0, 1e-12));
teste('interseção [0, 2] ∩ [1, 3] = [1, 2]',
    interseccao_intervalos([[0.0, 2.0]], [[1.0, 3.0]]) === [[1.0, 2.0]]);
teste('complemento de [0.25, 0.75] em [0, 1]',
    complemento_intervalos([[0.25, 0.75]], 0.0, 1.0) === [[0.0, 0.25], [0.75, 1.0]]);
teste('diferença simétrica [0, 2] Δ [1, 3] = [0, 1] ∪ [2, 3]',
    diferenca_simetrica_intervalos([[0.0, 2.0]], [[1.0, 3.0]]) === [[0.0, 1.0], [2.0, 3.0]]);

// ---------- σ-álgebra gerada ----------

teste('σ-álgebra gerada por {{1, 2}} em {1, 2, 3, 4} tem 4 conjuntos',
    count(sigma_algebra_gerada([1, 2, 3, 4], [[1, 2]])) === 4);
teste('σ-álgebra gerada por {{1}, {2}} em {1, 2, 3} tem 8 conjuntos',
    count(sigma_algebra_gerada([1, 2, 3], [[1], [2]])) === 8);
teste('σ-álgebra gerada por {{1, 2}, {2, 3}} em {1, 2, 3, 4} tem 16 conjuntos',
    count(sigma_algebra_gerada([1, 2, 3, 4], [[1, 2], [2, 3]])) === 16);
teste('σ-álgebra contém o vazio e o universo',
    in_array([], sigma_algebra_gerada([1, 2], [[1]]), true)
    && in_array([1, 2], sigma_algebra_gerada([1, 2], [[1]]), true));

// ---------- Conjunto de Cantor ----------

teste('Cantor n=0: 1 intervalo, medida 1',
    cantor_numero_intervalos(0) === 1 && perto(cantor_medida(0), 1.0, 1e-12));
teste('Cantor n=3: 8 intervalos',
    cantor_numero_intervalos(3) === 8);
teste('Cantor n=10: 1024 intervalos, medida (2/3)^10',
    cantor_numero_intervalos(10) === 1024
    && perto(cantor_medida(10), (2.0 / 3.0) ** 10, 1e-12));
teste('Cantor: medida por intervalos confere com (2/3)^n',
    perto(medida_cantor_por_intervalos(5), cantor_medida(5), 1e-12));
teste('Cantor: medida tende a 0 (n=30 < 1e-5)',
    cantor_medida(30) < 1e-5);
teste('função de Cantor: f(0)=0 e f(1)=1',
    cantor_funcao(0.0) === 0.0 && cantor_funcao(1.0) === 1.0);
teste('função de Cantor: f(1/3)=f(2/3)=1/2',
    perto(cantor_funcao(1.0 / 3.0), 0.5, 1e-12)
    && perto(cantor_funcao(2.0 / 3.0), 0.5, 1e-12));
teste('função de Cantor: f(1/9)=1/4 e f(8/9)=3/4',
    perto(cantor_funcao(1.0 / 9.0), 0.25, 1e-12)
    && perto(cantor_funcao(8.0 / 9.0), 0.75, 1e-12));
teste('função de Cantor: f(1/27)=1/8',
    perto(cantor_funcao(1.0 / 27.0), 0.125, 1e-12));
teste('função de Cantor é não-decrescente',
    cantor_funcao(0.2) <= cantor_funcao(0.5) && cantor_funcao(0.5) <= cantor_funcao(0.8));

// ---------- Racionais têm medida nula ----------

teste('primeiros 5 racionais de [0, 1] são 0, 1, 1/2, 1/3, 2/3',
    racionais_primeiros(5) == [0, 1, 0.5, 1.0 / 3.0, 2.0 / 3.0]);
teste('cobertura de 50 racionais com ε=0.1 soma menos que 0.1',
    cobertura_racionais(0.1, 50)[0] < 0.1);
teste('cobertura de 20 racionais com ε=0.01 soma menos que 0.01',
    cobertura_racionais(0.01, 20)[0] < 0.01);

// ---------- Medidas ----------

teste('Lebesgue: λ([0, 1])=1, λ([2, 5])=3, λ([5, 2])=0',
    lebesgue_intervalo(0.0, 1.0) === 1.0
    && lebesgue_intervalo(2.0, 5.0) === 3.0
    && lebesgue_intervalo(5.0, 2.0) === 0.0);
teste('medida exterior de um conjunto finito de pontos é 0',
    medida_exterior_pontos([0.5, 1.0 / 3.0, 0.25]) === 0.0);
teste('Dirac: δ_0.5([0, 1])=1, δ_2([0, 1])=0, δ_1([0, 1])=1',
    medida_dirac(0.5, [[0.0, 1.0]]) === 1.0
    && medida_dirac(2.0, [[0.0, 1.0]]) === 0.0
    && medida_dirac(1.0, [[0.0, 1.0]]) === 1.0);
teste('contagem: |{1, 2, 3}|=3 e |{1, 1, 2}|=2',
    medida_contagem([1, 2, 3]) === 3 && medida_contagem([1, 1, 2]) === 2);
teste('produto: [0, 2]×[0, 3] tem medida 6; [1, 1]×[0, 5] tem medida 0',
    perto(medida_produto_retangulo(0.0, 2.0, 0.0, 3.0), 6.0, 1e-12)
    && medida_produto_retangulo(1.0, 1.0, 0.0, 5.0) === 0.0);

// ---------- Integral de Lebesgue ----------

teste('integral de função simples: 2·1_[0,1/2) + 3·1_[1/2,1] = 2.5',
    perto(integral_simples([[2.0, 0.5], [3.0, 0.5]]), 2.5, 1e-12));
teste('integral de função simples vazia é 0',
    integral_simples([]) === 0.0);
teste('∫₀¹ x² dx = 1/3',
    perto(integral_aproximada('f_x2', 0.0, 1.0, 10000), 1.0 / 3.0, 1e-5));
teste('∫₀¹ √x dx = 2/3',
    perto(integral_aproximada('f_raiz', 0.0, 1.0, 10000), 2.0 / 3.0, 1e-4));
teste('∫₀¹ x dx = 1/2',
    perto(integral_aproximada('f_identidade', 0.0, 1.0, 1000), 0.5, 1e-9));
teste('soma inferior de x² com n=100 é 0.32835',
    perto(soma_inferior('f_x2', 0.0, 1.0, 100), 0.32835, 1e-12));
teste('soma inferior cresce com o refinamento e fica abaixo de 1/3',
    soma_inferior('f_x2', 0.0, 1.0, 100) < soma_inferior('f_x2', 0.0, 1.0, 1000)
    && soma_inferior('f_x2', 0.0, 1.0, 1000) < 1.0 / 3.0);
teste('convergência monótona: ∫ g_100 = 1 − 1/101',
    perto(integral_g_monotona(100), 1.0 - 1.0 / 101.0, 1e-12));
teste('convergência monótona: ∫ g_10000 > 0.9999',
    integral_g_monotona(10000) > 0.9999);
teste('g_n cresce com n',
    g_monotona(10, 0.5) < g_monotona(100, 0.5));
teste('Fatou: ∫ liminf f_n = 0 ≤ liminf ∫ f_n = 1',
    liminf_pico_fatou() <= integral_pico_fatou(100));
teste('convergência dominada: ∫₀¹ x^1000 dx = 1/1001',
    perto(integral_xn(1000), 1.0 / 1001.0, 1e-12));
teste('convergência dominada: ∫₀¹ x^n dx → 0',
    integral_xn(100000) < 1e-4);
teste('norma L¹ de x em [0, 1] é 1/2',
    perto(norma_l1('f_identidade', 0.0, 1.0, 20000), 0.5, 1e-6));
teste('norma L² de x em [0, 1] é 1/√3',
    perto(norma_l2('f_identidade', 0.0, 1.0, 20000), 1.0 / sqrt(3.0), 1e-6));
teste('norma L¹ da constante 1 é 1',
    perto(norma_l1(static fn($x) => 1.0, 0.0, 1.0, 1000), 1.0, 1e-9));
teste('norma L² da constante 1 é 1',
    perto(norma_l2(static fn($x) => 1.0, 0.0, 1.0, 1000), 1.0, 1e-9));
teste('Fubini: ∫∫ x·y = 1/4',
    perto(integral_dupla(static fn($x, $y) => $x * $y, 0.0, 1.0, 0.0, 1.0, 200), 0.25, 1e-9));
teste('Fubini: ∫∫ (x+y) = 1',
    perto(integral_dupla(static fn($x, $y) => $x + $y, 0.0, 1.0, 0.0, 1.0, 200), 1.0, 1e-9));
teste('fórmula das camadas: ∫₀¹ x² dx = 1/3',
    perto(integral_por_camadas('f_x2', 0.0, 1.0, 1.0, 200, 2000), 1.0 / 3.0, 0.01));
teste('indicadora: 1 dentro, 0 fora, 1 nas pontas',
    indicadora(0.0, 1.0, 0.5) === 1.0
    && indicadora(0.0, 1.0, 2.0) === 0.0
    && indicadora(0.0, 1.0, 0.0) === 1.0
    && indicadora(0.0, 1.0, 1.0) === 1.0);

// ---------- JSON ----------

teste('json_escape escapa aspas, barra e quebra de linha',
    json_escape('a"b\\c' . "\n") === 'a\\"b\\\\c\\n');
teste('json_num formata 1/3 com 6 casas e evita -0.000000',
    json_num(1.0 / 3.0) === '0.333333' && json_num(-0.0) === '0.000000');
teste('json_objeto monta {"a":1.000000,"b":true}',
    json_objeto([['a', 1.0], ['b', true]]) === '{"a":1.000000,"b":true}');
teste('json_lista monta [1,2,3]',
    json_lista([1, 2, 3]) === '[1,2,3]');
teste('json_erro inclui a mensagem',
    json_erro('falta x') === '{"erro":"falta x"}');

// ---------- Web (roteador, sem socket) ----------

teste('web: GET / retorna 200 com ARA 336',
    responder('GET', '/', [])['status'] === 200
    && str_contains(responder('GET', '/', [])['corpo'], 'ARA 336'));
teste('web: GET /api/medida intervalo retorna 200',
    responder('GET', '/api/medida', ['tipo' => 'intervalo', 'a' => '0', 'b' => '1'])['status'] === 200
    && str_contains(responder('GET', '/api/medida', ['tipo' => 'intervalo', 'a' => '0', 'b' => '1'])['corpo'], '"medida":1.000000'));
teste('web: GET /api/medida cantor n=10 retorna 1024 intervalos',
    str_contains(responder('GET', '/api/medida', ['tipo' => 'cantor', 'n' => '10'])['corpo'], '"intervalos":1024'));
teste('web: GET /api/medida dirac retorna 1',
    str_contains(responder('GET', '/api/medida', ['tipo' => 'dirac', 'a' => '0.5', 'c' => '0', 'd' => '1'])['corpo'], '"medida":1.000000'));
teste('web: GET /api/medida contagem retorna 3',
    str_contains(responder('GET', '/api/medida', ['tipo' => 'contagem', 'valores' => '1,2,3'])['corpo'], '"medida":3.000000'));
teste('web: GET /api/medida produto retorna 6',
    str_contains(responder('GET', '/api/medida', ['tipo' => 'produto', 'a' => '0', 'b' => '2', 'c' => '0', 'd' => '3'])['corpo'], '"medida":6.000000'));
teste('web: GET /api/medida sem tipo retorna 400',
    responder('GET', '/api/medida', [])['status'] === 400);
teste('web: GET /api/medida intervalo sem b retorna 400',
    responder('GET', '/api/medida', ['tipo' => 'intervalo', 'a' => '0'])['status'] === 400);
teste('web: GET /api/medida cantor com n=-1 retorna 400',
    responder('GET', '/api/medida', ['tipo' => 'cantor', 'n' => '-1'])['status'] === 400);
teste('web: GET /api/medida cantor com n=abc retorna 400',
    responder('GET', '/api/medida', ['tipo' => 'cantor', 'n' => 'abc'])['status'] === 400);
teste('web: GET /api/integral x2 retorna 0.333333',
    str_contains(responder('GET', '/api/integral', ['f' => 'x2', 'a' => '0', 'b' => '1'])['corpo'], '"integral":0.333333'));
teste('web: GET /api/integral com f inválida retorna 400',
    responder('GET', '/api/integral', ['f' => 'seno', 'a' => '0', 'b' => '1'])['status'] === 400);
teste('web: GET /api/cantor n=10 retorna f(1/3)=0.5',
    str_contains(responder('GET', '/api/cantor', ['n' => '10'])['corpo'], '"f_1_3":0.500000'));
teste('web: GET /api/cantor sem n retorna 400',
    responder('GET', '/api/cantor', [])['status'] === 400);
teste('web: GET /api/grafico.svg retorna 200 com <svg>',
    responder('GET', '/api/grafico.svg', [])['status'] === 200
    && str_contains(responder('GET', '/api/grafico.svg', [])['corpo'], '<svg'));
teste('web: rota desconhecida retorna 404',
    responder('GET', '/inexistente', [])['status'] === 404);
teste('web: POST retorna 405',
    responder('POST', '/', [])['status'] === 405);

// ---------- SVG ----------

teste('grafico_svg_texto é determinístico',
    grafico_svg_texto() === grafico_svg_texto());
teste('grafico_svg_texto contém título e polyline',
    str_contains(grafico_svg_texto(), 'Função de Cantor')
    && str_contains(grafico_svg_texto(), '<polyline'));
teste('assets/grafico.svg é igual à saída do gerador',
    file_get_contents('assets/grafico.svg') === grafico_svg_texto());

// ---------- CLI ----------

teste('CLI: bin/ara336 é executável',
    is_executable('./bin/ara336'));
teste('CLI: --version imprime ARA 336 1.0.0',
    trim((string) shell_exec('./bin/ara336 --version')) === 'ARA 336 1.0.0');
teste('CLI: demo é determinístico',
    shell_exec('./bin/ara336 demo') === shell_exec('./bin/ara336 demo'));
teste('CLI: medida intervalo 0 1 imprime 1.000000',
    str_contains((string) shell_exec('./bin/ara336 medida intervalo 0 1'), '1.000000'));
teste('CLI: medida cantor 10 imprime 1024 intervalos',
    str_contains((string) shell_exec('./bin/ara336 medida cantor 10'), '1024'));
teste('CLI: integral x2 0 1 imprime 0.333333',
    str_contains((string) shell_exec('./bin/ara336 integral x2 0 1'), '0.333333'));
teste('CLI: cantor 3 imprime 8 intervalos',
    str_contains((string) shell_exec('./bin/ara336 cantor 3'), '8 intervalos'));
teste('CLI: comando inválido sai com status diferente de zero',
    system('./bin/ara336 xyz > /dev/null 2>&1') !== 0);
teste('CLI: sem comando sai com status diferente de zero',
    system('./bin/ara336 > /dev/null 2>&1') !== 0);
teste('CLI: integral com função inválida sai com status diferente de zero',
    system('./bin/ara336 integral seno 0 1 > /dev/null 2>&1') !== 0);

// ---------- Resumo ----------

echo "\n{$passou}/{$total} testes passaram\n";
if (count($falhas) > 0) {
    echo "Falhas:\n";
    foreach ($falhas as $f) {
        echo "  - {$f}\n";
    }
    exit(1);
}
