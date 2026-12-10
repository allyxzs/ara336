<?php
// json.php — JSON montado à mão (sem extensões, só o núcleo do PHP).
declare(strict_types=1);

/** Escapa uma string para uso dentro de aspas em JSON. */
function json_escape(string $s): string
{
    $saida = '';
    $n = strlen($s);
    for ($i = 0; $i < $n; $i++) {
        $c = $s[$i];
        switch ($c) {
            case '"':
                $saida .= '\\"';
                break;
            case '\\':
                $saida .= '\\\\';
                break;
            case "\n":
                $saida .= '\\n';
                break;
            case "\r":
                $saida .= '\\r';
                break;
            case "\t":
                $saida .= '\\t';
                break;
            default:
                $ord = ord($c);
                if ($ord < 0x20) {
                    $saida .= sprintf('\\u%04x', $ord);
                } else {
                    $saida .= $c;
                }
        }
    }
    return $saida;
}

/** Formata um número real com 6 casas decimais (saída determinística). */
function json_num(float $x): string
{
    if ($x == 0.0) {
        $x = 0.0; // evita "-0.000000"
    }
    return sprintf('%.6f', $x);
}

/** Formata um valor (string, número, booleano ou null) como JSON. */
function json_valor(mixed $v): string
{
    if (is_string($v)) {
        return '"' . json_escape($v) . '"';
    }
    if (is_bool($v)) {
        return $v ? 'true' : 'false';
    }
    if ($v === null) {
        return 'null';
    }
    if (is_int($v)) {
        return (string) $v;
    }
    return json_num((float) $v);
}

/** Monta um objeto JSON a partir de uma lista ordenada de pares [chave, valor]. */
function json_objeto(array $pares): string
{
    $partes = [];
    foreach ($pares as [$chave, $valor]) {
        $partes[] = '"' . json_escape((string) $chave) . '":' . json_valor($valor);
    }
    return '{' . implode(',', $partes) . '}';
}

/** Monta um array JSON a partir de uma lista de valores. */
function json_lista(array $valores): string
{
    $partes = [];
    foreach ($valores as $v) {
        $partes[] = json_valor($v);
    }
    return '[' . implode(',', $partes) . ']';
}

/** Corpo de erro da API: {"erro":"..."} */
function json_erro(string $mensagem): string
{
    return json_objeto([['erro', $mensagem]]);
}
