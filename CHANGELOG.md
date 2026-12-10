# Changelog — ARA 336

## 1.0.0 — 2026-12-10

- Lançamento inicial do ARA 336 — Teoria da Medida em PHP.
- Conjuntos: σ-álgebra gerada por uma família finita, álgebra de
  intervalos (união, interseção, complemento, diferença simétrica).
- Medida de Lebesgue em intervalos e uniões finitas; medida exterior;
  conjunto de Cantor (medida 0, função de Cantor) e racionais em [0, 1]
  com medida nula por cobertura.
- Integral de Lebesgue: funções simples, aproximação monótona por somas
  inferiores, fórmula das camadas; ∫₀¹ x² dx = 1/3 e ∫₀¹ √x dx = 2/3.
- Teoremas de convergência verificados numericamente: convergência
  monótona, lema de Fatou e convergência dominada.
- Medidas de Dirac e de contagem; medida produto em retângulos e
  Fubini didático; normas L¹ e L².
- CLI (`demo`, `medida`, `integral`, `cantor`, `serve`) e servidor web
  local com API JSON na porta 3360 (somente 127.0.0.1).
- Testes próprios em PHP puro, sem framework externo.
