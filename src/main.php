<?php
// main.php — ponto de entrada do ARA 336 (CLI + servidor web).
// Linguagem principal: PHP.
declare(strict_types=1);

$dir = __DIR__;
require $dir . '/ara336/conjuntos.php';
require $dir . '/ara336/medida.php';
require $dir . '/ara336/integral.php';
require $dir . '/ara336/json.php';
require $dir . '/ara336/demo.php';
require $dir . '/ara336/web.php';

const VERSAO = 'ARA 336 1.0.0';

function uso(): void
{
    fwrite(STDERR, "Uso: ara336 <comando> [argumentos]\n");
    fwrite(STDERR, "Comandos:\n");
    fwrite(STDERR, "  demo                        mostra a demonstração\n");
    fwrite(STDERR, "  --version                   mostra a versão\n");
    fwrite(STDERR, "  medida intervalo a b        λ([a, b])\n");
    fwrite(STDERR, "  medida cantor n             medida do Cantor após n iterações\n");
    fwrite(STDERR, "  medida dirac a c d          δ_a([c, d])\n");
    fwrite(STDERR, "  medida contagem v1,v2,...   medida de contagem\n");
    fwrite(STDERR, "  medida produto a b c d      medida do retângulo [a,b]×[c,d]\n");
    fwrite(STDERR, "  integral f a b [n]          ∫ f dx (f = x2, raiz, x)\n");
    fwrite(STDERR, "  cantor [n]                  tabela do conjunto de Cantor\n");
    fwrite(STDERR, "  serve [--port 3360]         servidor web local\n");
}

/** Lê um número da linha de comando; sai com erro se inválido. */
function cli_numero(string $texto, string $nome): float
{
    if (!is_numeric($texto)) {
        fwrite(STDERR, "Erro: {$nome} deve ser um número (recebido: {$texto}).\n");
        exit(1);
    }
    return (float) $texto;
}

function cli_inteiro(string $texto, string $nome): int
{
    if (!preg_match('/^-?\d+$/', $texto)) {
        fwrite(STDERR, "Erro: {$nome} deve ser um número inteiro (recebido: {$texto}).\n");
        exit(1);
    }
    return (int) $texto;
}

function funcao_por_nome(string $nome): ?string
{
    return match ($nome) {
        'x2' => 'f_x2',
        'raiz' => 'f_raiz',
        'x' => 'f_identidade',
        default => null,
    };
}

$args = array_slice($argv, 1);
if (count($args) === 0) {
    fwrite(STDERR, "Erro: nenhum comando informado.\n");
    uso();
    exit(1);
}

$comando = $args[0];
if ($comando === '--version') {
    echo VERSAO, "\n";
    exit(0);
}
if ($comando === 'demo') {
    demo();
    exit(0);
}
if ($comando === 'medida') {
    $tipo = $args[1] ?? '';
    if ($tipo === 'intervalo' && count($args) === 4) {
        $a = cli_numero($args[2], 'a');
        $b = cli_numero($args[3], 'b');
        echo 'λ([' . $args[2] . ', ' . $args[3] . ']) = ' . fmt(lebesgue_intervalo($a, $b)) . "\n";
        exit(0);
    }
    if ($tipo === 'cantor' && count($args) === 3) {
        $n = cli_inteiro($args[2], 'n');
        if ($n < 0 || $n > 20) {
            fwrite(STDERR, "Erro: n deve estar entre 0 e 20.\n");
            exit(1);
        }
        echo 'Cantor após ' . $n . ' iterações: ' . cantor_numero_intervalos($n)
            . ' intervalos, medida = ' . fmt(cantor_medida($n)) . "\n";
        exit(0);
    }
    if ($tipo === 'dirac' && count($args) === 5) {
        $a = cli_numero($args[2], 'a');
        $c = cli_numero($args[3], 'c');
        $d = cli_numero($args[4], 'd');
        echo 'δ_' . $args[2] . '([' . $args[3] . ', ' . $args[4] . ']) = '
            . fmt(medida_dirac($a, [[$c, $d]])) . "\n";
        exit(0);
    }
    if ($tipo === 'contagem' && count($args) === 3) {
        $valores = explode(',', $args[2]);
        echo 'contagem({' . $args[2] . '}) = ' . medida_contagem($valores) . "\n";
        exit(0);
    }
    if ($tipo === 'produto' && count($args) === 6) {
        $a = cli_numero($args[2], 'a');
        $b = cli_numero($args[3], 'b');
        $c = cli_numero($args[4], 'c');
        $d = cli_numero($args[5], 'd');
        echo 'λ×λ([' . $args[2] . ', ' . $args[3] . '] × [' . $args[4] . ', ' . $args[5] . ']) = '
            . fmt(medida_produto_retangulo($a, $b, $c, $d)) . "\n";
        exit(0);
    }
    fwrite(STDERR, "Erro: uso de 'medida' inválido.\n");
    uso();
    exit(1);
}
if ($comando === 'integral') {
    if (count($args) < 4 || count($args) > 5) {
        fwrite(STDERR, "Erro: uso: integral f a b [n] (f = x2, raiz, x).\n");
        exit(1);
    }
    $fn = funcao_por_nome($args[1]);
    if ($fn === null) {
        fwrite(STDERR, "Erro: função desconhecida '{$args[1]}' (use x2, raiz ou x).\n");
        exit(1);
    }
    $a = cli_numero($args[2], 'a');
    $b = cli_numero($args[3], 'b');
    $n = isset($args[4]) ? cli_inteiro($args[4], 'n') : 10000;
    if ($n < 1 || $n > 1000000) {
        fwrite(STDERR, "Erro: n deve estar entre 1 e 1000000.\n");
        exit(1);
    }
    echo '∫_' . $args[2] . '^' . $args[3] . ' ' . $args[1] . ' dx ≈ '
        . fmt(integral_aproximada($fn, $a, $b, $n)) . " (n = {$n})\n";
    exit(0);
}
if ($comando === 'cantor') {
    $n = isset($args[1]) ? cli_inteiro($args[1], 'n') : 10;
    if ($n < 0 || $n > 20) {
        fwrite(STDERR, "Erro: n deve estar entre 0 e 20.\n");
        exit(1);
    }
    echo "Conjunto de Cantor — iteração, intervalos, medida\n";
    for ($k = 0; $k <= $n; $k++) {
        echo '  ' . $k . ': ' . cantor_numero_intervalos($k)
            . ' intervalos, medida = ' . fmt(cantor_medida($k)) . "\n";
    }
    exit(0);
}
if ($comando === 'serve') {
    $porta = 3360;
    for ($i = 1; $i < count($args); $i++) {
        if ($args[$i] === '--port' && isset($args[$i + 1])) {
            $porta = cli_inteiro($args[$i + 1], '--port');
            $i++;
        } else {
            fwrite(STDERR, "Erro: opção desconhecida '{$args[$i]}' (use --port N).\n");
            exit(1);
        }
    }
    servir($porta);
    exit(0);
}

fwrite(STDERR, "Erro: comando desconhecido '{$comando}'.\n");
uso();
exit(1);
