<?php
// gerar_svg.php — gera assets/grafico.svg com o próprio projeto.
// Rode na raiz do projeto: php tools/gerar_svg.php
declare(strict_types=1);

$raiz = dirname(__DIR__);
require $raiz . '/src/ara336/conjuntos.php';
require $raiz . '/src/ara336/medida.php';
require $raiz . '/src/ara336/integral.php';
require $raiz . '/src/ara336/json.php';
require $raiz . '/src/ara336/demo.php';
require $raiz . '/src/ara336/web.php';

file_put_contents($raiz . '/assets/grafico.svg', grafico_svg_texto());
echo "assets/grafico.svg gerado\n";
