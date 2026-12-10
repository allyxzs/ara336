<?php
// web.php — roteador HTTP, gerador do gráfico SVG e servidor local.
// O servidor usa stream_socket_server do núcleo do PHP e escuta
// SOMENTE em 127.0.0.1 (loopback): nada é exposto à rede local.
declare(strict_types=1);

/** Lê um parâmetro float da query; devolve null se ausente ou inválido. */
function param_float(array $q, string $nome): ?float
{
    if (!isset($q[$nome]) || !is_numeric($q[$nome])) {
        return null;
    }
    return (float) $q[$nome];
}

/** Lê um parâmetro inteiro da query; devolve null se ausente ou inválido. */
function param_int(array $q, string $nome): ?int
{
    if (!isset($q[$nome]) || !preg_match('/^-?\d+$/', (string) $q[$nome])) {
        return null;
    }
    return (int) $q[$nome];
}

/** Página inicial (HTML). */
function pagina_inicial(): string
{
    return '<!DOCTYPE html>' . "\n"
        . '<html lang="pt-BR"><head><meta charset="utf-8">'
        . '<title>ARA 336 — Teoria da Medida</title></head><body>'
        . '<h1>ARA 336 — Teoria da Medida</h1>'
        . '<p><em>“Medir o que não se pode contar.”</em></p>'
        . '<p>Agente de teoria da medida em PHP, por allyxzs.</p>'
        . '<ul>'
        . '<li><a href="/api/medida?tipo=intervalo&amp;a=0&amp;b=1">/api/medida</a> — medida de Lebesgue, Cantor, Dirac, contagem, produto</li>'
        . '<li><a href="/api/integral?f=x2&amp;a=0&amp;b=1">/api/integral</a> — integral de Lebesgue por aproximação</li>'
        . '<li><a href="/api/cantor?n=10">/api/cantor</a> — conjunto de Cantor</li>'
        . '<li><a href="/api/grafico.svg">/api/grafico.svg</a> — função de Cantor em SVG</li>'
        . '</ul></body></html>' . "\n";
}

/**
 * Texto do gráfico SVG da função de Cantor, gerado pelo próprio projeto.
 * Determinístico: só aritmética exata sobre pontos amostrados.
 */
function grafico_svg_texto(): string
{
    $largura = 640;
    $altura = 400;
    $margem_esq = 60;
    $margem_dir = 20;
    $margem_topo = 40;
    $margem_base = 40;
    $px0 = $margem_esq;
    $px1 = $largura - $margem_dir;
    $py0 = $altura - $margem_base; // y = 0
    $py1 = $margem_topo;           // y = 1

    $pontos = [];
    $n = 200;
    for ($i = 0; $i <= $n; $i++) {
        $x = $i / $n;
        $y = cantor_funcao($x);
        $px = $px0 + $x * ($px1 - $px0);
        $py = $py0 - $y * ($py0 - $py1);
        $pontos[] = sprintf('%.2f,%.2f', $px, $py);
    }

    $linhas = [];
    $linhas[] = '<svg xmlns="http://www.w3.org/2000/svg" width="640" height="400" viewBox="0 0 640 400">';
    $linhas[] = '<rect width="640" height="400" fill="#ffffff"/>';
    $linhas[] = '<text x="320" y="24" text-anchor="middle" font-family="sans-serif" font-size="16" font-weight="bold" fill="#1a5276">Função de Cantor</text>';
    $linhas[] = sprintf('<line x1="%d" y1="%d" x2="%d" y2="%d" stroke="#333333" stroke-width="1"/>', $px0, $py0, $px1, $py0);
    $linhas[] = sprintf('<line x1="%d" y1="%d" x2="%d" y2="%d" stroke="#333333" stroke-width="1"/>', $px0, $py0, $px0, $py1);
    foreach ([0.0, 0.5, 1.0] as $t) {
        $px = $px0 + $t * ($px1 - $px0);
        $py = $py0 - $t * ($py0 - $py1);
        $linhas[] = sprintf('<text x="%.2f" y="%d" text-anchor="middle" font-family="sans-serif" font-size="11" fill="#555555">%.1f</text>', $px, $py0 + 16, $t);
        $linhas[] = sprintf('<text x="%d" y="%.2f" text-anchor="end" font-family="sans-serif" font-size="11" fill="#555555">%.1f</text>', $px0 - 6, $py + 4, $t);
    }
    $linhas[] = sprintf('<line x1="%d" y1="%.2f" x2="%d" y2="%.2f" stroke="#27ae60" stroke-width="1" stroke-dasharray="5,4"/>', $px0, $py0 - 0.5 * ($py0 - $py1), $px1, $py0 - 0.5 * ($py0 - $py1));
    $linhas[] = '<polyline points="' . implode(' ', $pontos) . '" fill="none" stroke="#1a5276" stroke-width="2"/>';
    $linhas[] = '<text x="320" y="388" text-anchor="middle" font-family="sans-serif" font-size="12" fill="#555555">x</text>';
    $linhas[] = '<text x="14" y="200" text-anchor="middle" font-family="sans-serif" font-size="12" fill="#555555">f_C(x)</text>';
    $linhas[] = '</svg>';
    // O arquivo termina com quebra de linha (convenção POSIX): o editor
    // web do GitHub sempre salva assim, então o gerador emite igual.
    return implode("\n", $linhas) . "\n";
}

/**
 * Roteador: recebe método, caminho e query já separados.
 * Devolve ['status' => int, 'tipo' => string, 'corpo' => string].
 */
function responder(string $metodo, string $caminho, array $query): array
{
    if ($metodo !== 'GET') {
        return ['status' => 405, 'tipo' => 'application/json', 'corpo' => json_erro('método não permitido; use GET')];
    }
    if ($caminho === '/') {
        return ['status' => 200, 'tipo' => 'text/html; charset=utf-8', 'corpo' => pagina_inicial()];
    }
    if ($caminho === '/api/grafico.svg') {
        return ['status' => 200, 'tipo' => 'image/svg+xml; charset=utf-8', 'corpo' => grafico_svg_texto()];
    }
    if ($caminho === '/api/medida') {
        $tipo = $query['tipo'] ?? null;
        if ($tipo === 'intervalo') {
            $a = param_float($query, 'a');
            $b = param_float($query, 'b');
            if ($a === null || $b === null) {
                return ['status' => 400, 'tipo' => 'application/json', 'corpo' => json_erro('parâmetros a e b são obrigatórios')];
            }
            return ['status' => 200, 'tipo' => 'application/json', 'corpo' => json_objeto([
                ['tipo', 'intervalo'], ['a', $a], ['b', $b], ['medida', lebesgue_intervalo($a, $b)],
            ])];
        }
        if ($tipo === 'cantor') {
            $n = param_int($query, 'n');
            if ($n === null || $n < 0 || $n > 20) {
                return ['status' => 400, 'tipo' => 'application/json', 'corpo' => json_erro('parâmetro n deve ser um inteiro entre 0 e 20')];
            }
            return ['status' => 200, 'tipo' => 'application/json', 'corpo' => json_objeto([
                ['tipo', 'cantor'], ['n', $n], ['intervalos', cantor_numero_intervalos($n)], ['medida', cantor_medida($n)],
            ])];
        }
        if ($tipo === 'dirac') {
            $a = param_float($query, 'a');
            $c = param_float($query, 'c');
            $d = param_float($query, 'd');
            if ($a === null || $c === null || $d === null) {
                return ['status' => 400, 'tipo' => 'application/json', 'corpo' => json_erro('parâmetros a, c e d são obrigatórios')];
            }
            return ['status' => 200, 'tipo' => 'application/json', 'corpo' => json_objeto([
                ['tipo', 'dirac'], ['a', $a], ['c', $c], ['d', $d], ['medida', medida_dirac($a, [[$c, $d]])],
            ])];
        }
        if ($tipo === 'contagem') {
            if (!isset($query['valores']) || $query['valores'] === '') {
                return ['status' => 400, 'tipo' => 'application/json', 'corpo' => json_erro('parâmetro valores é obrigatório (ex.: valores=1,2,3)')];
            }
            $valores = explode(',', (string) $query['valores']);
            return ['status' => 200, 'tipo' => 'application/json', 'corpo' => json_objeto([
                ['tipo', 'contagem'], ['valores', $query['valores']], ['medida', (float) medida_contagem($valores)],
            ])];
        }
        if ($tipo === 'produto') {
            $a = param_float($query, 'a');
            $b = param_float($query, 'b');
            $c = param_float($query, 'c');
            $d = param_float($query, 'd');
            if ($a === null || $b === null || $c === null || $d === null) {
                return ['status' => 400, 'tipo' => 'application/json', 'corpo' => json_erro('parâmetros a, b, c e d são obrigatórios')];
            }
            return ['status' => 200, 'tipo' => 'application/json', 'corpo' => json_objeto([
                ['tipo', 'produto'], ['a', $a], ['b', $b], ['c', $c], ['d', $d],
                ['medida', medida_produto_retangulo($a, $b, $c, $d)],
            ])];
        }
        return ['status' => 400, 'tipo' => 'application/json', 'corpo' => json_erro('parâmetro tipo inválido (intervalo, cantor, dirac, contagem, produto)')];
    }
    if ($caminho === '/api/integral') {
        $f = $query['f'] ?? null;
        $a = param_float($query, 'a');
        $b = param_float($query, 'b');
        if (!in_array($f, ['x2', 'raiz', 'x'], true) || $a === null || $b === null) {
            return ['status' => 400, 'tipo' => 'application/json', 'corpo' => json_erro('parâmetros f (x2, raiz, x), a e b são obrigatórios')];
        }
        $fn = $f === 'x2' ? 'f_x2' : ($f === 'raiz' ? 'f_raiz' : 'f_identidade');
        $n = param_int($query, 'n') ?? 10000;
        if ($n < 1 || $n > 1000000) {
            return ['status' => 400, 'tipo' => 'application/json', 'corpo' => json_erro('parâmetro n deve estar entre 1 e 1000000')];
        }
        return ['status' => 200, 'tipo' => 'application/json', 'corpo' => json_objeto([
            ['f', $f], ['a', $a], ['b', $b], ['n', $n], ['integral', integral_aproximada($fn, $a, $b, $n)],
        ])];
    }
    if ($caminho === '/api/cantor') {
        $n = param_int($query, 'n');
        if ($n === null || $n < 0 || $n > 20) {
            return ['status' => 400, 'tipo' => 'application/json', 'corpo' => json_erro('parâmetro n deve ser um inteiro entre 0 e 20')];
        }
        return ['status' => 200, 'tipo' => 'application/json', 'corpo' => json_objeto([
            ['n', $n], ['intervalos', cantor_numero_intervalos($n)], ['medida', cantor_medida($n)],
            ['f_1_3', cantor_funcao(1.0 / 3.0)], ['f_2_3', cantor_funcao(2.0 / 3.0)],
        ])];
    }
    return ['status' => 404, 'tipo' => 'application/json', 'corpo' => json_erro('rota desconhecida')];
}

/** Nome do status HTTP. */
function status_nome(int $codigo): string
{
    return match ($codigo) {
        200 => 'OK',
        400 => 'Bad Request',
        404 => 'Not Found',
        405 => 'Method Not Allowed',
        default => 'OK',
    };
}

/**
 * Servidor HTTP local: escuta SOMENTE em 127.0.0.1.
 * Um pedido por conexão; responde e fecha (Connection: close).
 */
function servir(int $porta): void
{
    $servidor = stream_socket_server('tcp://127.0.0.1:' . $porta, $errno, $errstr);
    if ($servidor === false) {
        fwrite(STDERR, 'Não foi possível escutar na porta ' . $porta . ': ' . $errstr . "\n");
        exit(1);
    }
    echo 'ARA 336 servindo em http://127.0.0.1:' . $porta . " (Ctrl+C para parar)\n";
    while (true) {
        $conexao = @stream_socket_accept($servidor, -1);
        if ($conexao === false) {
            continue;
        }
        $pedido = '';
        while (!feof($conexao)) {
            $trecho = fread($conexao, 4096);
            if ($trecho === false || $trecho === '') {
                break;
            }
            $pedido .= $trecho;
            if (str_contains($pedido, "\r\n\r\n")) {
                break;
            }
        }
        $primeira_linha = strtok($pedido, "\r\n");
        $partes = explode(' ', (string) $primeira_linha);
        $metodo = $partes[0] ?? 'GET';
        $alvo = $partes[1] ?? '/';
        $url = parse_url($alvo);
        $caminho = $url['path'] ?? '/';
        $query = [];
        if (isset($url['query'])) {
            parse_str($url['query'], $query);
        }
        $resp = responder($metodo, $caminho, $query);
        $corpo = $resp['corpo'];
        $cabecalho = 'HTTP/1.1 ' . $resp['status'] . ' ' . status_nome($resp['status']) . "\r\n"
            . 'Content-Type: ' . $resp['tipo'] . "\r\n"
            . 'Content-Length: ' . strlen($corpo) . "\r\n"
            . "Connection: close\r\n\r\n";
        fwrite($conexao, $cabecalho . $corpo);
        fclose($conexao);
    }
}
