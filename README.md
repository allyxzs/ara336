# ARA 336 — Teoria da Medida

![ARA 336](assets/logo.svg)

> **“Medir o que não se pode contar.”**

Agente de **teoria da medida** em **PHP**, por [allyxzs](https://github.com/allyxzs).
σ-álgebras, medida de Lebesgue, conjunto de Cantor, integral de Lebesgue
e os teoremas de convergência — tudo em PHP puro, sem Composer e sem
nenhuma extensão além do que já vem no `php-cli`.

![Demo](assets/demo.gif)

![Print](assets/print.png)

## O que é teoria da medida?

Medir parece simples — o comprimento de um intervalo, a área de um
retângulo — até tentarmos medir **qualquer** conjunto. A teoria da medida
responde a três perguntas:

1. **O que pode ser medido?** Nem todo subconjunto de ℝ admite uma medida
   bem comportada. Os conjuntos "bons" formam uma **σ-álgebra**: uma
   família fechada por complementos e uniões enumeráveis. A σ-álgebra
   gerada por uma família finita pode ser calculada a partir dos seus
   **átomos** — e este agente faz isso.
2. **Como se mede?** A **medida de Lebesgue** λ generaliza o comprimento:
   λ([a, b]) = b − a, e a medida de uma união finita de intervalos é a
   soma dos comprimentos. A **medida exterior** λ* cobre qualquer conjunto
   por intervalos; um conjunto finito de pontos tem medida zero, e até
   mesmo ℚ ∩ [0, 1] — infinito e denso — tem medida zero.
3. **Como se integra?** A **integral de Lebesgue** ∫ f dλ é construída a
   partir de **funções simples** (constantes por pedaços): primeiro se
   integra o simples, depois se aproxima a função por baixo com funções
   simples cada vez mais finas. É assim que ∫₀¹ x² dx = 1/3 e
   ∫₀¹ √x dx = 2/3 são calculados aqui.

Dois conjuntos mostram por que a teoria importa:

- O **conjunto de Cantor**: começa com [0, 1] e remove o terço médio de
  cada intervalo, para sempre. Depois de n iterações restam 2ⁿ intervalos
  com medida total (2/3)ⁿ → 0 — mas o conjunto final **não é enumerável**:
  tem tantos pontos quantos os reais. Medida zero não significa "pouco".
- A **função de Cantor** (a "escada do diabo"): contínua, não-decrescente,
  constante em cada intervalo removido, e ainda assim sobe de 0 a 1.
  É o gráfico gerado por este projeto (veja abaixo).

E os três grandes teoremas de convergência, verificados numericamente:

- **Convergência monótona**: se 0 ≤ g₁ ≤ g₂ ≤ ... ↑ g, então
  ∫ gₙ ↑ ∫ g. Aqui, gₙ(x) = 1 − (1 − x)ⁿ ↑ 1 em [0, 1], com
  ∫ gₙ = 1 − 1/(n+1) → 1.
- **Lema de Fatou**: ∫ liminf fₙ ≤ liminf ∫ fₙ. O pico
  fₙ = n·1₍₀,₁/ₙ₎ tem integral 1 para todo n, mas liminf fₙ = 0
  quase sempre: 0 ≤ 1, com desigualdade estrita.
- **Convergência dominada**: se fₙ → f e |fₙ| ≤ g ∈ L¹, então
  ∫ fₙ → ∫ f. Aqui, xⁿ → 0 dominada por g ≡ 1, com ∫₀¹ xⁿ dx = 1/(n+1).

## Instalação

Pré-requisitos: **PHP 8** (`php-cli`) e **Python 3 com PIL**
(só para regenerar os GIFs).

```bash
sudo apt install php-cli
git clone https://github.com/allyxzs/ara336.git
cd ara336
make build
```

## Uso

```bash
./bin/ara336 --version
./bin/ara336 demo
./bin/ara336 serve
```

### CLI

| Comando | O que faz |
|---|---|
| `demo` | Mostra a demonstração |
| `--version` | Mostra `ARA 336 1.0.0` |
| `medida intervalo a b` | λ([a, b]) |
| `medida cantor n` | Medida do Cantor após n iterações |
| `medida dirac a c d` | δ_a([c, d]) |
| `medida contagem v1,v2,...` | Medida de contagem |
| `medida produto a b c d` | Medida do retângulo [a, b] × [c, d] |
| `integral f a b [n]` | ∫ f dx (f = `x2`, `raiz`, `x`) |
| `cantor [n]` | Tabela do conjunto de Cantor |
| `serve [--port 3360]` | Servidor web local |

### Exemplos

```bash
$ ./bin/ara336 medida intervalo 0 1
λ([0, 1]) = 1.000000

$ ./bin/ara336 medida cantor 10
Cantor após 10 iterações: 1024 intervalos, medida = 0.017342

$ ./bin/ara336 integral x2 0 1
∫_0^1 x2 dx ≈ 0.333333 (n = 10000)

$ ./bin/ara336 cantor 3
Conjunto de Cantor — iteração, intervalos, medida
  0: 1 intervalos, medida = 1.000000
  1: 2 intervalos, medida = 0.666667
  2: 4 intervalos, medida = 0.444444
  3: 8 intervalos, medida = 0.296296
```

## Demo

```
ARA 336 — Teoria da Medida (demo)
==================================
Medida de Lebesgue
  λ([0, 1]) = 1.000000
  λ([0, 1] ∪ [2, 3]) = 2.000000
  λ*({1/2, 1/3, 1/4}) = 0.000000 (conjunto finito)
σ-álgebra gerada por {{1, 2}} em {1, 2, 3, 4}: 4 conjuntos
Conjunto de Cantor
  após 10 iterações: 1024 intervalos, medida = 0.017342
  f_C(1/3) = 0.500000, f_C(2/3) = 0.500000, f_C(1/9) = 0.250000
  medida do conjunto de Cantor = 0 (limite de (2/3)^n → 0)
  ℚ ∩ [0, 1]: 50 racionais cobertos com soma < ε = 0.100000
Medidas
  δ_0.5([0, 1]) = 1.000000, δ_0.5([2, 3]) = 0.000000
  contagem({1, 2, 3}) = 3
  produto [0, 2] × [0, 3] = 6.000000
Integral de Lebesgue
  ∫₀¹ x² dx = 0.333333 (exato 1/3)
  ∫₀¹ √x dx = 0.666667 (exato 2/3)
  função simples: 2·1_[0,1/2) + 3·1_[1/2,1] = 2.500000
  soma inferior de x², n=100: 0.328350 ≤ 1/3
Teoremas de convergência
  monótona: ∫ g_100 = 0.990099 → 1
  Fatou: ∫ liminf f_n = 0.000000 ≤ liminf ∫ f_n = 1.000000
  dominada: ∫₀¹ x^1000 dx = 0.000999 → 0
Normas em [0, 1] para f(x) = x
  ‖x‖₁ = 0.500000, ‖x‖₂ = 0.577350 (exatos 1/2 e 1/√3)
Fubini em [0, 1] × [0, 1]
  ∫∫ x·y = 0.250000, ∫∫ (x+y) = 1.000000
```

## Passo a passo: como a integral é construída aqui

A integral de Lebesgue é construída em três passos, e o código segue
a mesma ordem:

1. **Função simples.** Uma função que assume poucos valores, cada um
   num conjunto mensurável. A integral é direta:
   ∫ φ dλ = Σ valor_k · λ(E_k). Exemplo do demo:
   φ = 2·1_[0,1/2) + 3·1_[1/2,1] tem integral 2·(1/2) + 3·(1/2) = 2,5.
2. **Aproximação por baixo.** Para f ≥ 0, tome partições cada vez mais
   finas de [0, 1] e, em cada subintervalo, o valor de f no ponto
   médio — uma função simples. A **soma inferior** de x² com n = 100
   vale 0,328350; com n = 1000, 0,333283; o limite é 1/3.
3. **O limite é a integral.** Pelo teorema da convergência monótona,
   a sequência crescente de integrais das funções simples converge
   para ∫ f dλ. É assim que o programa calcula ∫₀¹ x² dx e ∫₀¹ √x dx.

A **fórmula das camadas** dá a mesma integral por outro caminho:
∫ f dλ = ∫₀^∞ λ({f > t}) dt — a integral é a área sob a curva
t ↦ medida do conjunto onde f passa de t. Para f(x) = x² em [0, 1],
λ({x² > t}) = 1 − √t, e ∫₀¹ (1 − √t) dt = 1 − 2/3 = 1/3.

## Outras medidas

Nem toda medida é comprimento. O projeto inclui três outras:

- **Dirac** δ_a: toda a massa concentrada num ponto — δ_a(E) = 1 se
  a ∈ E, 0 caso contrário. É a medida de "certeza": um dado viciado
  que sempre cai no mesmo número.
- **Contagem**: a medida de um conjunto finito é o número de elementos.
  Integrar contra a medida de contagem é somar: ∫ f d(contagem) = Σ f(x).
- **Produto** λ × λ: a medida de um retângulo é o produto das medidas
  dos lados — e o teorema de **Fubini** diz que integrar sobre o
  retângulo é integrar duas vezes, uma variável de cada vez:
  ∫∫ x·y = (∫ x)(∫ y) = 1/4 em [0, 1] × [0, 1].

## Servidor web

O servidor escuta **somente em 127.0.0.1** (loopback), na porta 3360
por padrão. Nada é exposto à rede local.

```bash
./bin/ara336 serve
./bin/ara336 serve --port 3360
```

### API

| Rota | O que devolve |
|---|---|
| `GET /` | Página inicial (HTML) |
| `GET /api/medida?tipo=intervalo&a=0&b=1` | Medida de Lebesgue de [a, b] |
| `GET /api/medida?tipo=cantor&n=10` | Cantor após n iterações |
| `GET /api/medida?tipo=dirac&a=0.5&c=0&d=1` | Medida de Dirac |
| `GET /api/medida?tipo=contagem&valores=1,2,3` | Medida de contagem |
| `GET /api/medida?tipo=produto&a=0&b=2&c=0&d=3` | Medida do retângulo |
| `GET /api/integral?f=x2&a=0&b=1` | Integral por aproximação |
| `GET /api/cantor?n=10` | Cantor + função de Cantor |
| `GET /api/grafico.svg` | Função de Cantor em SVG |

Contrato de erros: **400** sem parâmetro ou com parâmetro inválido,
**404** rota desconhecida, **405** método diferente de GET.

### Exemplos com curl

```bash
$ curl "http://127.0.0.1:3360/api/medida?tipo=intervalo&a=0&b=1"
{"tipo":"intervalo","a":0.000000,"b":1.000000,"medida":1.000000}

$ curl "http://127.0.0.1:3360/api/medida?tipo=cantor&n=10"
{"tipo":"cantor","n":10,"intervalos":1024,"medida":0.017342}

$ curl "http://127.0.0.1:3360/api/integral?f=x2&a=0&b=1"
{"f":"x2","a":0.000000,"b":1.000000,"n":10000,"integral":0.333333}

$ curl "http://127.0.0.1:3360/api/cantor?n=10"
{"n":10,"intervalos":1024,"medida":0.017342,"f_1_3":0.500000,"f_2_3":0.500000}
```

## Gráfico

A função de Cantor, gerada pelo próprio projeto
(`tools/gerar_svg.php`, com o código de `src/ara336/web.php`):

![Função de Cantor](assets/grafico.svg)

## Estrutura do projeto

```
ara336/
├── README.md
├── LICENSE
├── CHANGELOG.md
├── Makefile
├── .gitignore
├── .gitattributes
├── .github/workflows/ci.yml
├── bin/
│   └── ara336                  # lançador (php src/main.php)
├── src/
│   ├── main.php                # CLI + despacho
│   └── ara336/
│       ├── conjuntos.php       # intervalos, σ-álgebra, Cantor, racionais
│       ├── medida.php          # Lebesgue, exterior, Dirac, contagem, produto
│       ├── integral.php        # funções simples, teoremas, normas L¹/L², Fubini
│       ├── demo.php            # demonstração
│       ├── json.php            # JSON montado à mão
│       └── web.php             # roteador, SVG e servidor (127.0.0.1)
├── tests/
│   └── test_ara336.php         # 88 testes em PHP puro
├── tools/
│   ├── make_gifs.py            # gera demo.gif e print.png (PIL)
│   └── gerar_svg.php           # gera assets/grafico.svg
└── assets/
    ├── logo.svg
    ├── grafico.svg
    ├── demo.gif
    └── print.png
```

## Testes

```bash
make test    # 88 testes em PHP puro, sem framework externo
make build   # php -l em todos os arquivos .php
```

Os testes conferem valores exatos: medida do Cantor (2/3)ⁿ, função de
Cantor em 1/3, 2/3, 1/9 e 8/9, ∫₀¹ x² dx = 1/3, ∫₀¹ √x dx = 2/3,
‖x‖₁ = 1/2, ‖x‖₂ = 1/√3, Fubini, os três teoremas de convergência,
o roteador web (200/400/404/405) e que o `assets/grafico.svg`
commitado é byte a byte igual à saída do gerador.

## Notas e limitações

- **Só PHP do núcleo**: nenhum pacote Composer, nenhuma extensão além
  do que vem no `php-cli`. O servidor usa `stream_socket_server`.
- O servidor escuta somente em **127.0.0.1**; o comando `serve`
  bloqueia o terminal (Ctrl+C para parar).
- As integrais são **aproximações numéricas** por funções simples
  (ponto médio, n = 10000 por padrão); os valores exatos citados no
  README são os limites teóricos.
- A cobertura dos racionais usa os primeiros 50 racionais de [0, 1];
  a soma é menor que ε para qualquer ε > 0 — a demonstração completa
  usa a enumeração infinita.
- `bin/ara336` pode perder o bit executável ao ser publicado pelo
  editor web do GitHub; o CI já roda `chmod +x bin/ara336` antes
  dos testes.

## Licença

MIT — veja [LICENSE](LICENSE).
