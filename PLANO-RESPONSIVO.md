# PLANO-RESPONSIVO — Cayamar Distribuidora (ajuste de responsividade)

Planejador: `agente` (Opus 5.5), 17/12/2026. Executor: `agente-executor` (Sonnet 5.5).
Arquivos: `/home/ramal421/sites claude/cayamar-embalagens/index.html` (principal, CSS/JS inline) e `vitrine.html` (só a seção V no fim).

**Não é redesign.** Paleta, fontes, textos, ordem das seções, galerias, carrossel, formulário do catálogo: tudo fica igual. Só se mexe em layout por faixa de tela, toque, alturas curtas e no fundo fixo (regra do Davi).

---

## 0. Regras de execução (ler antes de tocar no arquivo)

1. **Reler o arquivo do disco antes de começar.** A sessão principal pode ter mexido na seção `#parceiros` (imagem nova na seção de clientes) depois deste plano. Os números de linha abaixo são só referência (snapshot de 17/12 09:15). Ancore cada edição pelo **texto exato** do trecho, nunca pelo número da linha.
2. **Preservar tudo o que existe e não está no plano**, em especial:
   - o carrossel de parceiros, com as 11 logos (Ouro Safra incluída), e o JS dele (rolagem, arrasto, ResizeObserver). Não alterar o `<script>` do carrossel;
   - qualquer imagem ou bloco que a sessão principal tenha acabado de colocar em `#parceiros`. Se houver um elemento novo ali, só garantir `max-width:100%; height:auto` nele e não mudar mais nada;
   - a seção `#catalogo` (formulário, `catalogoForm`, JS do catálogo), `baixar-catalogo.php`, `config.php` e `phpmailer/`;
   - galerias reduzidas, lightbox e textos.
3. Fazer backup antes da primeira edição: `cp index.html vitrine.html` para o seu scratchpad. **Nunca** deixar a cópia dentro da pasta do site, porque ela iria junto no deploy.
4. Edições só por **substituição de bloco exato** (ferramenta Edit). Proibido regex por linha em CSS (ver `feedback_css_regex_removal`). Depois de tudo, contar `{` contra `}` dentro do `<style>` (ver §C).
5. Proibido: emoji, conteúdo novo inventado, recolorir logo, side-dots, screenshot/Playwright (o Davi testa o visual), commit, push, deploy, `pkill` de chrome.
6. Onde o plano diz "trocar A por B", A é o texto atual exato (indentação de 4 espaços dentro do `<style>`).

---

## A. Auditoria (problemas encontrados, por faixa)

| # | Faixa | Problema concreto | Seletor / linha (snapshot) |
|---|---|---|---|
| 1 | ≤560px | **Grid de produtos quebra.** O reset `.produtos-grid .produto-card{grid-column:auto}` (0,2,0) perde para `:nth-child(9/10/11)` (0,3,0). Os cards 9 e 10 ficam com `span 2` e o 11 com `2 / span 2`, o que cria colunas implícitas `auto` e espreme a coluna dos cards 1-8. | l.631-647 |
| 2 | 481-768 | Hero começa sob o header fixo: `padding-top:108px`, mas topbar + header = 38 + 88 = 126. O badge fica 18px escondido. | l.1275 |
| 3 | ≤480 | `padding-top:110px` = 38 + 72, sem folga nenhuma. Depois de rolar, `body.topbar-gone .mobile-nav{top:88px}` (l.184) vence o `top:110px` do media e o menu abre 16px abaixo do header de 72px, com o conteúdo aparecendo no vão. | l.184, l.1334, l.1336 |
| 4 | 901-~1000 | Topbar sem `nowrap`: tag (~390px) + e-mail (~275) + telefone (~120) + redes (~90) + gaps ≈ 925px, contra 853 úteis em 901. O texto quebra e a topbar passa de 38px, entrando por baixo do header (estimativa). | l.142-170 |
| 5 | <~430 | Topbar com e-mail (~275px, sem ponto de quebra) + redes (~90): estoura a 320-414. As redes ficam fora da tela, cortadas pelo `overflow-x:hidden` do html. | l.153-170 |
| 6 | 769-1150 | Hambúrguer até 1150px, mas o nav precisa de ~770px (logo 116 + nav ~640 + gap). Em 1024 sobram ~200px. O iPad deitado e o notebook de 1024-1150 perdem o nav sem necessidade (`feedback_nav_overflow_vitrine`, caso inverso). Os `nav a` não têm `flex-shrink:0`. | l.1264-1269, l.203-209 |
| 7 | toda faixa | Altura da logo do header em `style` inline (`height:65px`, l.1448). Nenhum media query consegue reduzir, e isso impede o header curto em celular deitado. | l.1448 |
| 8 | celular deitado (667-932 × 320-430) | O media `(max-width:768px) and (orientation:landscape)` não pega 844×390, 896×414, 915×412 nem 932×430. Topbar + header comem 126 de ~390px de altura. O `.mobile-nav` (10 links, ~560px) não tem `max-height` nem scroll, e os últimos itens ficam inalcançáveis. | l.250-256, l.1393-1397 |
| 9 | celular/tablet | Hero com `100vh/92vh/88vh` sem `svh`: no mobile o 100vh é maior que a área visível. | l.270, l.1275, l.1336 |
| 10 | tablet/celular deitado | Parallax do hero por JS (l.2830-2843): a única trava é `innerWidth<900`. Em celular deitado ≥900 e no iPad, o texto do hero chega a opacidade 0 quando ainda está na tela. | JS "Parallax hero" |
| 11 | todas | Typewriter do `h2` do hero esvazia o texto e redigita: o h2 cresce de 0 a 6-8 linhas no mobile e empurra botões e stats (CLS). | JS "Typewriter" |
| 12 | ≤~400 | `.section-tag{width:max-content}` sem `max-width`: "Confiança de quem já compra com a gente" em caixa alta com letter-spacing ≈ 340-370px estoura a 320-375. | l.374-379 |
| 13 | ≤360 | E-mail do contato (`.contato-item-text a`, ~300px) maior que a coluna (~232px a 320). O flex não tem `min-width:0` e a grid é `1fr` puro, então a seção inteira fica mais larga que a tela e o formulário é cortado à direita. | l.888, l.903-907 |
| 14 | ≤340 e 1025-1199 | E-mail do footer (~295px) não cabe a 320. A grid `2fr 1fr 1fr 1.4fr` já não cabe o e-mail nem a 1200: a coluna de contato tem ~267px e só não quebra porque `1fr` empurra as outras. | l.965-969, l.1004-1006 |
| 15 | todas | Grids com `1fr` puro (`feedback_grid_1fr_nowrap_clip`): sobre, mv, valores, diff, galeria, produtos, galeria-fotos, contato, form-row, footer, numbers ≤768. | l.420, 465, 480, 516, 570, 628, 794, 888, 919, 966, 1284-1318 |
| 16 | ≥1680 (Full HD, QHD, ultrawide) | **Carrossel de parceiros com buraco.** Um set mede ~1608px. Com 2 sets, quando `pos` chega a −setWidth só ~1608px ficam cobertos: sobra um vão vazio à direita de ~310px em 1920, ~950px em 2560 e ~1830px em 3440, a cada ciclo. | HTML l.1793-1820 |
| 17 | ≥1720 | **Ticker com buraco.** Meio track (9 itens + pontos) mede ~1,7k px; a `translateX(-50%)` deixa vazio o fim da faixa em 1920+. O `gap` no track também dá um salto de 7px no loop (−50% inclui meio gap). | l.1169-1181, HTML l.1545-1585 |
| 18 | ≤560 (e 700-820) | `.produto-thumb{height:220px}` + `cover`: numa coluna a caixa fica ~480×220 e corta metade dos recortes de fundo branco (fita adesiva, cantoneiras, cantoneiras plásticas, fivelas, fita gomada). | l.689-696 |
| 19 | todas | Lightbox: o `.produto-lightbox-counter` é irmão do `figure` num flex em linha e fica ao lado da foto, roubando largura no celular. Usa `vh`. Botão fechar com 36px, prev/next com 38px no mobile. | l.1041-1096 |
| 20 | iPhone | Inputs com `0.9rem` (14,4px) dão zoom automático no foco (contato e catálogo). | l.927 |
| 21 | ≤960 | Formulário do catálogo vira coluna única e estica até ~900px de largura. | l.769-772 |
| 22 | toque | Alvos < 44px: `.menu-toggle` (~36×27), redes da topbar (26), redes do footer (36/38), links do footer (~22 de altura), `.galeria-filtro` em ≤768 (~34 de altura), fechar do lightbox (36). | vários |
| 23 | todas | `.galeria-filtro` usa `var(--gray-700)`, que não existe, e não herda a fonte (o botão sai na fonte do sistema). | l.785-789 |
| 24 | ≥1024 | Se o menu mobile estiver aberto e a janela crescer, ele continua aberto junto do nav. | l.256 |
| 25 | mobile/iOS | Fundo das seções com foto só fica fixo em desktop com mouse (`background-attachment:fixed`, l.1400). A regra do Davi é fundo fixo (janela) **também no mobile**, pela técnica `position:fixed` + `clip-path:inset(0)`. `.hero` está na lista sem ter fundo próprio. | l.428-432, 451-455, 506-510, 612-616, 878-882, 1399-1404 |
| 26 | iPhone | Sem `viewport-fit=cover` nem `env(safe-area-inset-*)`. O WhatsApp flutuante e o voltar-ao-topo ficam sob a barra home. Sem `text-size-adjust` (o iOS deitado infla a fonte). | l.5, l.1015-1034 |
| 27 | seções escuras | `will-change:transform` em `.hero-aurora` e em `.produto-card, .diff-card` (cards dentro de `.produtos`, escura). Causa washout no render por software (§0 do guia) e quebraria o fundo fixo se fosse no ancestral. | l.296, l.1118 |
| 28 | ≤375 | "Nacional" em `.number-val` 1.7rem ≈ 141px contra coluna de ~140px. | l.1385 |
| — | ok | Containers com `max-width:1200px` (ultrawide ok); barra fixa de WhatsApp não existe, só o botão redondo (não cobre texto do hero: botões centralizados, stats à esquerda); `.galeria-foto` sem `display` próprio, então o `[hidden]` funciona; `.galeria-fotos-more[hidden]` ok. | — |

**vitrine.html** (detalhes na seção V):
- barra inferior estoura a 320 (~330px de conteúdo `nowrap` contra 288 úteis);
- `#navMenu` com `max-height:420px` e body `overflow:hidden`: itens inalcançáveis em celular deitado;
- barra inferior sem safe-area (a página já usa `viewport-fit=cover`);
- hambúrguer com ~40×28.

---

## B. Correções no `index.html`, em ordem de aplicação

### B1. Meta viewport (l.5)
Trocar
```html
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
```
por
```html
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
```

### B2. Variáveis de altura no `:root` (l.112-114)
Trocar
```css
      --text-light:  #56677C;
    }
```
por
```css
      --text-light:  #56677C;
      --topbar-h:    38px;
      --header-h:    88px;
    }
```
(Use sempre `0px` com unidade quando zerar essas variáveis, porque elas entram em `calc()`.)

### B3. `html` + toque (l.116 e depois de `ul { list-style: none; }`)
Trocar
```css
    html { scroll-behavior: smooth; overflow-x: hidden; scroll-padding-top: 132px; }
```
por
```css
    html {
      scroll-behavior: smooth; overflow-x: hidden;
      scroll-padding-top: calc(var(--header-h) + 44px);
      -webkit-text-size-adjust: 100%; text-size-adjust: 100%;
      -webkit-tap-highlight-color: transparent;
    }
```
E logo depois da linha `    ul { list-style: none; }` acrescentar:
```css
    a, button, [role="button"] { touch-action: manipulation; }
```

### B4. Topbar (l.149-170)
- Em `.topbar-inner`, trocar `min-height: 38px; gap: 12px;` por `min-height: var(--topbar-h); gap: 12px;`.
- Trocar
  ```css
    .topbar-item { display: inline-flex; align-items: center; gap: 7px; color: rgba(255,255,255,0.9); }
  ```
  por
  ```css
    .topbar-item { display: inline-flex; align-items: center; gap: 7px; color: rgba(255,255,255,0.9); white-space: nowrap; }
  ```
- Em `.topbar-social a`, trocar `width: 26px; height: 26px; border-radius: 50%;` por `width: 30px; height: 30px; border-radius: 50%;`.
- Trocar o bloco
  ```css
    @media (max-width: 900px) {
      .topbar-left span.topbar-tag { display: none; }
      .topbar-right .topbar-item.tel { display: none; }
    }
  ```
  por
  ```css
    @media (max-width: 1080px) {
      .topbar-left { display: none; }
      .topbar-inner { justify-content: flex-end; }
    }
    @media (max-width: 900px) {
      .topbar-right .topbar-item.tel { display: none; }
    }
  ```
  Em ≤600 a topbar some inteira (está no bloco novo da B16). Telefone, e-mail e redes continuam no contato, no footer e no botão de WhatsApp.

### B5. Header, logo e nav (l.172-266 e HTML l.1447-1448)
1. Em `header { ... }`, trocar `position: fixed; top: 38px; left: 0; right: 0; z-index: 1000;` por `position: fixed; top: var(--topbar-h); left: 0; right: 0; z-index: 1000;`.
2. Apagar a linha exata `    body.topbar-gone .mobile-nav { top: 88px; }`. Ela volta reescrita na B6.
3. Em `.header-inner`, trocar `height: 88px; gap: 16px;` por `height: var(--header-h); gap: 16px;`.
4. Trocar
   ```css
    .brand-logo { display: flex; align-items: center; gap: 12px; transition: transform 0.25s cubic-bezier(0.22,1,0.36,1); }
   ```
   por
   ```css
    .brand-logo { display: flex; align-items: center; gap: 12px; flex-shrink: 0; transition: transform 0.25s cubic-bezier(0.22,1,0.36,1); }
    .brand-logo-img { height: 65px; width: auto; object-fit: contain; }
   ```
5. HTML do header (l.1448). Trocar
   ```html
          <img src="assets/img/logo-cayamar.png" alt="Cayamar Distribuidora" style="height: 65px; width: auto; object-fit: contain;">
   ```
   por
   ```html
          <img class="brand-logo-img" src="assets/img/logo-cayamar.png" alt="Cayamar Distribuidora" width="1920" height="1080">
   ```
   (Só no header. A logo do footer e as das seções ficam como estão.)
6. Trocar `    nav { display: flex; align-items: center; gap: 2px; }` por `    nav { display: flex; align-items: center; gap: 2px; flex-shrink: 0; }`.
7. Em `nav a { ... }`, trocar `transition: color 0.2s, background 0.2s; white-space: nowrap;` por `transition: color 0.2s, background 0.2s; white-space: nowrap; flex-shrink: 0;`.
8. Trocar
   ```css
    .menu-toggle {
      display: none; flex-direction: column; gap: 5px;
      cursor: pointer; padding: 6px; border: none; background: none;
    }
   ```
   por
   ```css
    .menu-toggle {
      display: none; flex-direction: column; gap: 5px;
      align-items: center; justify-content: center;
      width: 44px; height: 44px; flex-shrink: 0;
      cursor: pointer; padding: 0; border: none; background: none;
    }
   ```

### B6. Menu mobile (l.250-266)
Trocar
```css
    .mobile-nav {
      display: none; position: fixed; top: 126px; left: 0; right: 0;
      background: var(--white); padding: 16px 24px 24px;
```
por
```css
    .mobile-nav {
      display: none; position: fixed; top: calc(var(--topbar-h) + var(--header-h)); left: 0; right: 0;
      max-height: calc(100vh - var(--topbar-h) - var(--header-h));
      max-height: calc(100dvh - var(--topbar-h) - var(--header-h));
      overflow-y: auto; overscroll-behavior: contain;
      background: var(--white); padding: 16px 24px 24px;
```
Logo depois da regra `.mobile-nav.open { ... }` acrescentar:
```css
    body.topbar-gone .mobile-nav {
      top: var(--header-h);
      max-height: calc(100vh - var(--header-h));
      max-height: calc(100dvh - var(--header-h));
    }
    .mobile-nav a { flex-shrink: 0; }
```

### B7. Hero (CSS l.269-273, l.294-297)
Trocar
```css
    .hero {
      position: relative; min-height: 100vh;
      display: flex; align-items: center; padding-top: 126px;
      overflow: hidden;
    }
```
por
```css
    .hero {
      position: relative; min-height: 100vh; min-height: 100svh;
      display: flex; align-items: center; padding-top: calc(var(--topbar-h) + var(--header-h));
      overflow: hidden;
    }
```
Em `.hero-aurora { ... }`, trocar `filter: blur(70px); opacity: 0.5; will-change: transform;` por `filter: blur(70px); opacity: 0.5;`.

### B8. `.section-tag` (l.374-379)
Trocar `display: block; width: max-content; font-size: 0.72rem; font-weight: 700;` por `display: block; width: max-content; max-width: 100%; font-size: 0.72rem; font-weight: 700;`.
Com `max-width:100%` o rótulo quebra em 2 linhas centralizadas, em vez de estourar.

### B9. Grids com `minmax(0, …)` (trocas exatas)
| Linha | De | Para |
|---|---|---|
| 420 | `.sobre-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 72px; align-items: center; }` | `.sobre-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 72px; align-items: center; }` |
| 465 | `.mv-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; margin-bottom: 48px; }` | `.mv-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 28px; margin-bottom: 48px; }` |
| 480 | `.valores-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }` | `.valores-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; }` |
| 516 | `.diff-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }` | `.diff-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; }` |
| 570 | dentro de `.galeria-grid`, a linha `grid-template-columns: repeat(3, 1fr);` logo acima de `grid-template-rows: 280px 220px;`. Esse texto aparece 3 vezes no arquivo; ancore incluindo a linha de baixo. | `grid-template-columns: repeat(3, minmax(0, 1fr));` |
| 628 | `display: grid; grid-template-columns: repeat(8, 1fr); gap: 22px;` | `display: grid; grid-template-columns: repeat(8, minmax(0, 1fr)); gap: 22px;` |
| 635 | `.produtos-grid { grid-template-columns: repeat(6, 1fr); }` | `.produtos-grid { grid-template-columns: repeat(6, minmax(0, 1fr)); }` |
| 641 | `.produtos-grid { grid-template-columns: repeat(4, 1fr); }` | `.produtos-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }` |
| 794 | `display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px;` | `display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px;` |
| 796 | `@media (max-width: 1024px) { .galeria-fotos-grid { grid-template-columns: repeat(3, 1fr); } }` | `@media (max-width: 1024px) { .galeria-fotos-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }` |
| 797 | `@media (max-width: 640px) { .galeria-fotos-grid { grid-template-columns: repeat(2, 1fr); } }` | `@media (max-width: 640px) { .galeria-fotos-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }` |
| 888 | `.contato-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: start; }` | `.contato-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 64px; align-items: start; }` |
| 919 | `.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }` | `.form-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }` |
| 966 | `display: grid; grid-template-columns: 2fr 1fr 1fr 1.4fr;` | `display: grid; grid-template-columns: minmax(0, 1.6fr) minmax(0, 0.9fr) minmax(0, 0.9fr) minmax(0, 1.6fr);` |

Conta do footer: a ≥1200 a coluna de contato fica com (1152 − 120) / 5 × 1,6 ≈ 330px, onde cabe o e-mail (~295). Abaixo de 1200, a B16 passa o footer para 2 colunas.
As grids da seção RESPONSIVIDADE são trocadas inteiras na B16. A do catálogo (`.catalogo-grid`) já usa `minmax` e não muda.

### B10. Produtos: grid ≤560 e miniaturas (l.645-648, l.689-697 e HTML dos cards)
1. Trocar
   ```css
    @media (max-width: 560px) {
      .produtos-grid { grid-template-columns: 1fr; }
      .produtos-grid .produto-card { grid-column: auto; }
    }
   ```
   por
   ```css
    @media (max-width: 560px) {
      .produtos-grid { grid-template-columns: minmax(0, 1fr); }
      .produtos-grid .produto-card:nth-child(n) { grid-column: auto; }
      .produto-thumb { height: auto; aspect-ratio: 4 / 3; }
    }
   ```
   O `:nth-child(n)` tem a mesma especificidade (0,3,0) das regras dos cards 9-11 e vem depois no código, então vence.
2. Logo depois da regra `.produto-card:hover .produto-thumb img { transform: scale(1.08); }` acrescentar:
   ```css
    .produto-thumb--recorte img { object-fit: contain; padding: 10px; }
   ```
3. No HTML, nos **6 cards** cuja `<img>` dentro de `.produto-thumb` aponta para estes arquivos, trocar `<div class="produto-thumb">` por `<div class="produto-thumb produto-thumb--recorte">`:
   - `assets/img/produtos/fita-adesiva.jpg`
   - `assets/img/produtos/cantoneiras.jpg`
   - `assets/img/produtos/cantoneiras-plasticas.png`
   - `assets/img/produtos/fivelas-plasticas.png`
   - `assets/img/produtos/fita-gomada.jpeg`
   - `assets/img/produtos/fita-gomada-correta.jpeg`

   Os 5 cards com foto de `produtos/galeria/` continuam com `cover`. Não mexer em `data-gallery`, `alt` nem textos.

### B11. Catálogo ≤960 (l.769-772)
Trocar
```css
    @media (max-width: 960px) {
      .catalogo-grid { grid-template-columns: 1fr; gap: 44px; }
      .catalogo-capa { display: none; }
    }
```
por
```css
    @media (max-width: 960px) {
      .catalogo-grid { grid-template-columns: minmax(0, 1fr); gap: 44px; }
      .catalogo-capa { display: none; }
      .catalogo-form { width: 100%; max-width: 640px; }
    }
```

### B12. Filtros da galeria (l.785-789)
Na regra `.galeria-filtro { ... }`, trocar `border: 1.5px solid var(--gray-200); background: var(--white); color: var(--gray-700);` por `border: 1.5px solid var(--gray-200); background: var(--white); color: var(--gray-800); font-family: inherit;`.
(O `min-height:44px` em ≤768 está na B16.)

### B13. Contato e footer: e-mail que não quebra (l.903-907, l.1004-1006)
- Trocar `    .contato-item-text span, .contato-item-text a { font-size: 0.95rem; color: var(--text); line-height: 1.5; }` por:
  ```css
    .contato-item-text { min-width: 0; }
    .contato-item-text span, .contato-item-text a { font-size: 0.95rem; color: var(--text); line-height: 1.5; overflow-wrap: anywhere; }
  ```
- Trocar `    .footer-contact-item span, .footer-contact-item a { font-size: 0.83rem; color: rgba(255,255,255,0.60); line-height: 1.55; }` por:
  ```css
    .footer-contact-item span, .footer-contact-item a { font-size: 0.83rem; color: rgba(255,255,255,0.60); line-height: 1.55; min-width: 0; overflow-wrap: anywhere; }
  ```

### B14. WhatsApp flutuante, voltar ao topo e lightbox (l.1015-1096)
1. Em `.wa-float { ... }`, trocar `position: fixed; bottom: 28px; right: 28px; z-index: 9000;` por `position: fixed; bottom: calc(28px + env(safe-area-inset-bottom, 0px)); right: calc(28px + env(safe-area-inset-right, 0px)); z-index: 9000;`.
2. Em `.back-to-top { ... }`, trocar `position: fixed; bottom: 28px; right: 96px; z-index: 8999;` por `position: fixed; bottom: calc(34px + env(safe-area-inset-bottom, 0px)); right: calc(96px + env(safe-area-inset-right, 0px)); z-index: 8999;` (34 deixa o centro do botão de 44px alinhado com o do WhatsApp de 56px).
3. Em `.produto-lightbox { ... }`, trocar `display: flex; align-items: center; justify-content: center; padding: 32px;` por `display: flex; flex-direction: column; gap: 12px; align-items: center; justify-content: center; padding: 32px;`.
4. Em `.produto-lightbox-figure { ... }`, trocar `position: relative; max-width: min(90vw, 560px); max-height: 85vh;` por `position: relative; max-width: min(90vw, 560px); max-height: 85vh; max-height: 85dvh;`.
5. Trocar `    .produto-lightbox-figure img { max-width: 100%; max-height: 65vh; object-fit: contain; border-radius: 10px; display: block; }` por `    .produto-lightbox-figure img { max-width: 100%; max-height: 65vh; max-height: 65dvh; object-fit: contain; border-radius: 10px; display: block; }`.
6. Em `.produto-lightbox-close { ... }`, trocar `position: absolute; top: 10px; right: 10px; z-index: 2;` por `position: absolute; top: calc(10px + env(safe-area-inset-top, 0px)); right: 10px; z-index: 2;` e trocar `width: 36px; height: 36px; border-radius: 50%; border: none; cursor: pointer;` por `width: 44px; height: 44px; border-radius: 50%; border: none; cursor: pointer;`. Esse segundo trecho aparece só nessa regra; confira antes de trocar.
7. Trocar o bloco
   ```css
    @media (max-width: 560px) {
      .produto-lightbox-prev { left: 8px; }
      .produto-lightbox-next { right: 8px; }
      .produto-lightbox-prev,
      .produto-lightbox-next { width: 38px; height: 38px; }
    }
   ```
   por
   ```css
    @media (max-width: 560px) {
      .produto-lightbox { padding: 16px; }
      .produto-lightbox-prev { left: 6px; }
      .produto-lightbox-next { right: 6px; }
      .produto-lightbox-prev,
      .produto-lightbox-next { width: 44px; height: 44px; }
    }
   ```

### B15. `will-change` em seção escura (l.1118)
Apagar a linha exata `    .produto-card, .diff-card { will-change: transform; }`. O tilt por JS continua funcionando sem ela.

### B16. Seção RESPONSIVIDADE inteira (l.1252-1397)
**Antes de trocar:** liste os seletores que existem hoje entre `/* ===== RESPONSIVIDADE ===== */` e o bloco `/* ===== PARALLAX`. Se aparecer algum seletor que não está no snapshot abaixo (por exemplo, algo que a sessão principal tenha colocado para a imagem nova de clientes), copie essa regra para o bloco equivalente do texto novo.

Snapshot dos seletores atuais:
- ≤1024: section, .sobre-grid, .contato-grid, .footer-grid, .footer-brand, .contato-form, cards will-change, .valores-grid
- ≤1150: nav, .menu-toggle, .hero-content, .hero-stats
- ≤768: section, .numbers-bar, .hero, .hero h2, .hero-actions, .hero-stats, .stat-num, .stat-label, .sobre-img-wrap img, .numbers-grid, .number-val, .diff-grid, .galeria-grid, .gal-item.wide, .mv-grid, .valores-grid, .form-row, .contato-form, .footer-grid, .footer-brand, .mapa-wrap iframe, .wa-float, .back-to-top
- ≤600: section, .section-header, .section-subtitle, .hero-stats, .stat-num, .diff-grid, .valores-grid, .numbers-grid, .footer-bottom, .footer-col ul, .mapa-cta
- ≤480: html, .container, .header-inner, .brand-mark, .brand-mark svg, .brand-text strong, .mobile-nav, .hero, .hero h1, .hero h2, .hero-actions, .btn-primary/.btn-outline, .hero-stats, .stat-num, .stat-label, .sobre-img-wrap img, .number-val, .number-label, .numbers-grid, .google-card, .diff-card, .diff-icon, .diff-text h4/p, .galeria-grid, .gal-item.wide, .contato-form, .contato-icon, .contato-item-text span, .footer-brand…, .footer-social a, .wa-float, .wa-float svg, .back-to-top
- ≤375: .container, .hero-badge, .hero h1, .hero h2, .btn-primary/.btn-outline, .hero-stats, .stat-num, .stat-label, .number-val, .numbers-grid, .section-title, .section-subtitle, .sobre-img-wrap img, .contato-form
- landscape ≤768: .hero, .hero h1, .hero-stats

Substituir **todo** o trecho que começa em `    /* ===== RESPONSIVIDADE ===== */` e termina no `}` que fecha `@media (max-width: 768px) and (orientation: landscape) { ... }` (antes de `    /* ===== PARALLAX (fundo fixo ao rolar) ===== */`) por:

```css
    /* ===== RESPONSIVIDADE ===== */
    @media (max-width: 1199px) {
      .footer-grid      { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 32px; }
      .footer-brand     { grid-column: 1 / -1; }
    }

    @media (max-width: 1150px) {
      .hero-content     { max-width: 100%; }
      .hero-stats       { gap: 20px; }
    }

    @media (max-width: 1024px) {
      section           { padding: 72px 0; }
      .sobre-grid       { grid-template-columns: minmax(0, 1fr); gap: 40px; }
      .contato-grid     { grid-template-columns: minmax(0, 1fr); gap: 40px; }
      .contato-form     { max-width: 680px; }
      .produto-card, .diff-card, .valor-card, .mv-card { will-change: auto; transform: none !important; }
      .valores-grid     { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .diff-grid        { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .form-group input,
      .form-group select,
      .form-group textarea { font-size: 16px; }
    }

    /* nav completo a partir de 1024 (precisa de ~770px; em 1024 sobram ~200px) */
    @media (max-width: 1023px) {
      nav               { display: none; }
      .menu-toggle      { display: flex; }
    }
    @media (min-width: 1024px) {
      .mobile-nav,
      .mobile-nav.open  { display: none; }
    }

    @media (max-width: 768px) {
      section           { padding: 56px 0; }
      .numbers-bar      { padding: 40px 0; }

      .hero             { min-height: 92vh; min-height: 92svh; padding: calc(var(--topbar-h) + var(--header-h) + 24px) 0 60px; align-items: flex-start; }
      .hero h2          { font-size: 1rem; margin-bottom: 28px; }
      .hero-actions     { gap: 12px; }
      .hero-stats       { display: grid; grid-template-columns: repeat(2, max-content); column-gap: 48px; row-gap: 16px; margin-top: 32px; }
      .stat-num         { font-size: 1.8rem; }
      .stat-label       { font-size: 0.74rem; }

      .sobre-img-wrap img { height: 300px; }

      .numbers-grid     { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; }
      .number-val       { font-size: 2.2rem; }

      .diff-grid        { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }

      .galeria-grid     { grid-template-columns: repeat(2, minmax(0, 1fr)); grid-template-rows: 200px 160px 160px; }
      .gal-item.wide    { grid-column: span 2; }

      .mv-grid          { grid-template-columns: minmax(0, 1fr); gap: 20px; }
      .valores-grid     { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }

      .form-row         { grid-template-columns: minmax(0, 1fr); }
      .contato-form     { padding: 32px 24px; max-width: 100%; }

      .galeria-filtro   { min-height: 44px; }

      .footer-grid      { grid-template-columns: minmax(0, 1fr); gap: 28px; }
      .footer-brand     { grid-column: auto; }
      .footer-col ul    { gap: 2px; }
      .footer-col ul li a { padding: 7px 0; }
      .footer-social a  { width: 44px; height: 44px; }

      .mapa-wrap iframe { height: 280px; }

      .wa-float         { bottom: calc(20px + env(safe-area-inset-bottom, 0px)); right: calc(20px + env(safe-area-inset-right, 0px)); width: 52px; height: 52px; }
      .back-to-top      { bottom: calc(24px + env(safe-area-inset-bottom, 0px)); right: calc(84px + env(safe-area-inset-right, 0px)); width: 44px; height: 44px; }
    }

    @media (max-width: 600px) {
      :root             { --topbar-h: 0px; }
      .topbar           { display: none; }

      section           { padding: 48px 0; }
      .section-header   { margin-bottom: 36px; }
      .section-subtitle { font-size: 0.95rem; }

      .hero-stats       { grid-template-columns: repeat(2, max-content); column-gap: 36px; row-gap: 14px; }
      .stat-num         { font-size: 1.6rem; }

      .diff-grid        { grid-template-columns: minmax(0, 1fr); }
      .valores-grid     { grid-template-columns: minmax(0, 1fr); }

      .numbers-grid     { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }

      .parceiros-set    { gap: 40px; padding-right: 40px; }
      .parceiro-logo    { height: 38px; }

      .footer-bottom    { flex-direction: column; text-align: center; gap: 8px; }

      .mapa-cta         { flex-direction: column; align-items: flex-start; }
    }

    @media (max-width: 480px) {
      :root             { --header-h: 72px; }
      .container        { padding: 0 16px; }

      .brand-logo-img   { height: 58px; }
      .brand-mark       { width: 38px; height: 38px; }
      .brand-mark svg   { width: 21px; height: 21px; }
      .brand-text strong { font-size: 1.05rem; }
      .mobile-nav       { padding: 12px 16px 20px; }

      .section-tag      { letter-spacing: 0.06em; }

      .hero             { padding-top: calc(var(--topbar-h) + var(--header-h) + 24px); min-height: 88vh; min-height: 88svh; }
      .hero h1          { font-size: clamp(1.6rem, 8.5vw, 2.2rem); }
      .hero h2          { font-size: 0.875rem; margin-bottom: 24px; }
      .hero-actions     { flex-direction: column; gap: 10px; }
      .btn-primary,
      .btn-outline      { justify-content: center; width: 100%; padding: 13px 24px; }
      .hero-stats       { gap: 12px; margin-top: 24px; }
      .stat-num         { font-size: 1.25rem; }
      .stat-label       { font-size: 0.68rem; max-width: 100px; }

      .sobre-img-wrap img  { height: 220px; }

      .number-val       { font-size: 1.9rem; }
      .number-label     { font-size: 0.78rem; }
      .numbers-grid     { gap: 16px; }

      .mv-card          { padding: 26px 22px; }
      .google-card      { padding: 32px 22px; }

      .diff-card        { padding: 16px; gap: 12px; }
      .diff-icon        { width: 40px; height: 40px; }
      .diff-text h4     { font-size: 0.85rem; }
      .diff-text p      { font-size: 0.78rem; }

      .galeria-grid     { grid-template-columns: minmax(0, 1fr); grid-template-rows: repeat(4, 190px); gap: 10px; }
      .gal-item.wide    { grid-column: span 1; }

      .contato-form     { padding: 24px 16px; border-radius: 16px; }
      .contato-icon     { width: 40px; height: 40px; }
      .contato-item-text span { font-size: 0.875rem; }

      .footer-brand .footer-logo .brand-text strong { font-size: 0.95rem; }
      .footer-brand p   { font-size: 0.82rem; }

      .wa-float         { bottom: calc(16px + env(safe-area-inset-bottom, 0px)); right: calc(16px + env(safe-area-inset-right, 0px)); width: 50px; height: 50px; }
      .wa-float svg     { width: 26px; height: 26px; }
      .back-to-top      { display: none; }
    }

    @media (max-width: 375px) {
      .container        { padding: 0 14px; }
      .hero-badge       { display: none; }
      .hero h1          { font-size: 1.5rem; }
      .hero h2          { font-size: 0.82rem; }
      .btn-primary,
      .btn-outline      { font-size: 0.875rem; padding: 12px 18px; }
      .hero-stats       { gap: 10px; }
      .stat-num         { font-size: 1.15rem; }
      .stat-label       { font-size: 0.63rem; max-width: 85px; }
      .number-val       { font-size: 1.55rem; }
      .numbers-grid     { gap: 12px; }
      .section-title    { font-size: 1.5rem; }
      .section-subtitle { font-size: 0.875rem; }
      .sobre-img-wrap img { height: 200px; }
      .contato-form     { padding: 20px 14px; }
    }

    /* celular deitado / qualquer tela baixa em paisagem (568x320 até 932x430) */
    @media (orientation: landscape) and (max-height: 500px) {
      :root             { --topbar-h: 0px; --header-h: 60px; }
      .topbar           { display: none; }
      .brand-logo-img   { height: 50px; }

      .hero             { min-height: 100vh; min-height: 100svh; padding: calc(var(--header-h) + 20px) 0 32px; align-items: flex-start; }
      .hero-badge       { margin-bottom: 12px; }
      .hero h1          { font-size: clamp(1.5rem, 4.2vw, 2.1rem); margin-bottom: 8px; }
      .hero-slogan      { margin-bottom: 10px; }
      .hero h2          { font-size: 0.9rem; margin-bottom: 20px; }
      .hero-actions     { flex-direction: row; flex-wrap: wrap; gap: 10px; }
      .btn-primary,
      .btn-outline      { width: auto; padding: 11px 20px; font-size: 0.9rem; }
      .hero-stats       { margin-top: 20px; }

      .produto-lightbox { padding: 12px; }
      .produto-lightbox-figure img { max-height: 58vh; max-height: 58dvh; }
    }
```

O que mudou em relação ao snapshot (para o executor conferir):
- o hambúrguer passou de ≤1150 para ≤1023;
- o footer fica em 2 colunas desde ≤1199;
- o diff-grid fica em 2 colunas desde ≤1024;
- inputs com 16px em ≤1024;
- todas as grids com `minmax`;
- hero com `svh` e padding calculado pelas variáveis;
- topbar some em ≤600;
- `--header-h:72px` em ≤480 substitui `.header-inner{height:72px}`, `html{scroll-padding-top:116px}` e `.mobile-nav{top:110px}`;
- o media de paisagem antigo foi trocado pelo de altura curta.

### B17. Fundo fixo (efeito janela) que funciona também no mobile
Regra do Davi, ver `feedback_fixed_bg_parallax`. Vale para as 5 seções que já têm foto: mercado, missão-visão, diferenciais, produtos e contato.

1. **CSS das seções.** Trocar os 5 blocos:
   ```css
    .mercado {
      position: relative; overflow: hidden;
      background-image: url('assets/img/mercado-bg.jpg');
      background-size: cover; background-position: center;
    }
   ```
   por
   ```css
    .mercado { position: relative; overflow: hidden; isolation: isolate; clip-path: inset(0); }
   ```
   - `.missao-visao` (missao-bg.jpg): igual, vira `.missao-visao { position: relative; overflow: hidden; isolation: isolate; clip-path: inset(0); }`
   - `.diferenciais` (diferenciais-bg.jpg): `.diferenciais { position: relative; overflow: hidden; isolation: isolate; clip-path: inset(0); }`
   - `.produtos` (produtos-bg.jpg, que hoje **não** tem overflow hidden): `.produtos { position: relative; isolation: isolate; clip-path: inset(0); }`
   - `.contato` (contato-bg.jpg): `.contato { position: relative; overflow: hidden; isolation: isolate; clip-path: inset(0); }`
2. **Camada fixa.** Logo antes de `    /* ===== MERCADO DE ATUAÇÃO ===== */` acrescentar:
   ```css
    /* ===== FUNDO FIXO (efeito janela, funciona no iOS) ===== */
    .bg-fixo {
      position: fixed; top: 0; left: 0; width: 100%;
      height: 100vh; height: 100lvh;
      z-index: -1; pointer-events: none;
      background-size: cover; background-position: center; background-repeat: no-repeat;
    }
    .mercado > .bg-fixo      { background-image: url('assets/img/mercado-bg.jpg'); }
    .missao-visao > .bg-fixo { background-image: url('assets/img/missao-bg.jpg'); }
    .diferenciais > .bg-fixo { background-image: url('assets/img/diferenciais-bg.jpg'); }
    .produtos > .bg-fixo     { background-image: url('assets/img/produtos-bg.jpg'); }
    .contato > .bg-fixo      { background-image: url('assets/img/contato-bg.jpg'); }
   ```
3. **HTML.** Inserir `<div class="bg-fixo" aria-hidden="true"></div>` como **primeiro filho** de cada uma das 5 seções, logo depois de:
   - `<section class="mercado" id="mercado" aria-labelledby="mercado-title">`
   - `<section class="missao-visao" id="missao-visao" aria-labelledby="mv-title">`
   - `<section class="diferenciais" id="diferenciais" aria-labelledby="diff-title">`
   - `<section class="produtos" id="produtos" aria-labelledby="produtos-title">`
   - `<section class="contato" id="contato" aria-labelledby="contato-title">`
4. **Apagar** o bloco final inteiro (antes de `</style>`):
   ```css
    /* ===== PARALLAX (fundo fixo ao rolar) ===== */
    @media (hover: hover) and (pointer: fine) and (min-width: 1025px) {
      .hero, .mercado, .missao-visao, .diferenciais, .produtos, .contato {
        background-attachment: fixed;
      }
    }
   ```
5. **Camadas:**
   - `isolation:isolate` cria o contexto de empilhamento. Dentro dele, a `.bg-fixo` (z −1) fica abaixo do overlay `::before` (z 0, que continua igual), dos blobs e do spotlight (z 0) e do `.container` (z 1).
   - **Nunca** pôr `transform`, `filter`, `will-change` ou `contain` nessas 5 seções, nem em `html`/`body`. Qualquer um deles faz o `fixed` virar relativo à seção. Transform nos filhos (cards, reveal) não tem problema.

### B18. JS: parallax do hero e typewriter (no primeiro `<script>`)
1. **Parallax do hero.** Trocar
   ```js
    const heroContent = document.querySelector('.hero-content');
    if (heroContent) {
      window.addEventListener('scroll', () => {
        if (window.innerWidth < 900) return;
   ```
   por
   ```js
    const heroContent = document.querySelector('.hero-content');
    const heroParallaxOk = () => window.innerWidth >= 900 && window.innerHeight >= 700 &&
      window.matchMedia('(hover: hover) and (pointer: fine)').matches &&
      !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (heroContent) {
      window.addEventListener('scroll', () => {
        if (!heroParallaxOk()) return;
   ```
   E no listener de resize logo abaixo, trocar `if (window.innerWidth < 900) { heroContent.style.transform = ''; heroContent.style.opacity = ''; }` por `if (!heroParallaxOk()) { heroContent.style.transform = ''; heroContent.style.opacity = ''; }`.
2. **Typewriter sem empurrar o layout.** Trocar
   ```js
      const text = h2.textContent.trim();
      h2.textContent = '';
   ```
   por
   ```js
      const text = h2.textContent.trim();
      h2.style.minHeight = h2.offsetHeight + 'px';
      h2.textContent = '';
   ```
   e trocar
   ```js
        if (i < text.length) { h2.textContent += text[i++]; setTimeout(type, 8); }
   ```
   por
   ```js
        if (i < text.length) { h2.textContent += text[i++]; setTimeout(type, 8); }
        else { h2.style.minHeight = ''; }
   ```
3. **Reduced motion.** No bloco `@media (prefers-reduced-motion: reduce) { ... }` (l.1246), acrescentar dentro dele a linha `      html { scroll-behavior: auto; }`.

### B19. Carrossel de parceiros: 4 sets e recorte na seção
O JS do carrossel não muda: o `wrap()` usa a largura do primeiro set e funciona com qualquer número de sets.
1. CSS: trocar `    .parceiros { background: var(--gray-50); }` por `    .parceiros { background: var(--gray-50); overflow: hidden; }`.
2. HTML: dentro de `#parceirosTrack`, **depois** do segundo `<div class="parceiros-set" aria-hidden="true"> ... </div>`, colar **mais 2 cópias idênticas desse segundo set**. Cópia literal do bloco atual: todas as `<img>` com `alt=""` e o wrapper com `aria-hidden="true"`. Se a sessão principal tiver mudado as logos, copie o set **como está no disco** na hora. Ficam 4 `.parceiros-set` no total; cobertura mínima = 3 × ~1608 ≈ 4,8k px, o que dá até 3440.
3. Não gerar os clones por JS: o `revealConfig` aplica `reveal-scale` às logos na carga, e um clone criado depois ficaria com opacidade 0.
4. Conferir que os 2 `</div>` extras de fechamento (`.parceiros-drag` e `.parceiros-carousel`) continuam no lugar.

### B20. Ticker: 4 sequências e loop sem salto (CSS l.1173-1181 e HTML l.1546-1584)
1. CSS. Trocar
   ```css
    .ticker-track {
      display: flex; align-items: center; gap: 14px; width: max-content;
      animation: tickerScroll 32s linear infinite;
    }
   ```
   por
   ```css
    .ticker-track {
      display: flex; align-items: center; width: max-content;
      animation: tickerScroll 32s linear infinite;
    }
   ```
   Na regra `.ticker-item`, trocar `font-weight: 700; color: var(--navy); white-space: nowrap; }` por `font-weight: 700; color: var(--navy); white-space: nowrap; margin-right: 14px; }`.
   Na `.ticker-dot`, trocar `margin: 0 18px 0 4px;` por `margin: 0 32px 0 4px;`. Os espaços ficam iguais aos de hoje (item → ponto 18px, ponto → item 32px), mas sem `gap`, então −25% cai exatamente numa sequência.
   Trocar `    @keyframes tickerScroll { from { transform: translateX(0); } to { transform: translateX(-50%); } }` por `    @keyframes tickerScroll { from { transform: translateX(0); } to { transform: translateX(-25%); } }`.
2. HTML. O `#tickerTrack` tem hoje 2 sequências (9 `.ticker-item` + 9 `.ticker-dot` cada, separadas pelo comentário `<!-- duplicado para loop contínuo -->`). Colar **mais 2 cópias** da sequência (os mesmos 18 elementos, na mesma ordem) no fim do track: ficam 36 `.ticker-item` e 36 `.ticker-dot`. Não mudar textos nem ícones.
   A velocidade fica igual: continua andando 1 sequência a cada 32s.

---

## V. `vitrine.html` (só estes ajustes; o header fica como está, porque o breakpoint ≤1023 já bate com o novo do index)

1. Hambúrguer de 44px. Trocar
   ```css
    .hamburger { display: none; flex-direction: column; gap: 5px; padding: 8px; background: none; border: none; cursor: pointer; }
   ```
   por
   ```css
    .hamburger { display: none; flex-direction: column; gap: 5px; align-items: center; justify-content: center; width: 44px; height: 44px; padding: 0; background: none; border: none; cursor: pointer; flex-shrink: 0; }
   ```
2. Menu com scroll em tela baixa. Trocar `    #navMenu.open { max-height: 420px; }` por:
   ```css
    #navMenu.open { max-height: calc(100vh - var(--header-h)); max-height: calc(100dvh - var(--header-h)); overflow-y: auto; overscroll-behavior: contain; }
    @media (min-width: 1024px) { #navMenu { display: none; } }
   ```
3. Safe-area na barra inferior.
   - Em `#vitrine-wrapper`, trocar `position: fixed; top: var(--header-h); left: 0; right: 0; bottom: var(--badge-h);` por `position: fixed; top: var(--header-h); left: 0; right: 0; bottom: calc(var(--badge-h) + env(safe-area-inset-bottom, 0px));`.
   - Em `#vitrine-badge`, trocar `height: var(--badge-h);` por `height: calc(var(--badge-h) + env(safe-area-inset-bottom, 0px));` e trocar `padding: 0 1.5rem; gap: 12px;` por `padding: 0 1.5rem env(safe-area-inset-bottom, 0px); gap: 12px;`.
   - No `@media (max-width: 599px)`, trocar `#vitrine-badge { padding: 0 1rem; }` por `#vitrine-badge { padding: 0 1rem env(safe-area-inset-bottom, 0px); }`.
   - O JS `resizeFrame()` já usa `offsetHeight` da barra e não muda.
4. Barra inferior a 320px. Acrescentar, depois do bloco `@media (max-width: 599px) { ... }`:
   ```css
    @media (max-width: 420px) {
      .badge-brand { display: none; }
      #vitrine-badge { justify-content: space-between; }
    }
   ```
5. Não mudar o `<title>` nem a logo branca da barra inferior (são perguntas ao Davi, ver o relatório).

---

## C. Checklist de verificação (por leitura de código, sem screenshot)

**Integridade**
- [ ] Contar `{` e `}` dentro do `<style>` de `index.html` e de `vitrine.html`. Os números precisam ser iguais:
  `python3 -c "import re,sys;s=open(sys.argv[1]).read();c=s[s.find('<style>'):s.find('</style>')];print(c.count('{'),c.count('}'))" index.html`
- [ ] Parsear o HTML com `html.parser` e confirmar que `section`, `div`, `nav` e `header` estão balanceados (contar aberturas e fechamentos de `<div` e `</div>` antes e depois: a diferença tem que bater com o que foi inserido). Nos parceiros entram +2 sets; cada set é 1 div + 11 divs de logo.
- [ ] `grep -c 'class="parceiros-set"' index.html` dá 4. `grep -c 'class="ticker-item"' index.html` dá 36. `grep -c 'class="bg-fixo"' index.html` dá 5.
- [ ] `grep -n 'background-attachment' index.html` não retorna nada. `grep -n 'style="height: 65px' index.html` não retorna nada.
- [ ] `grep -n 'grid-template-columns' index.html | grep -v minmax`: só podem sobrar `repeat(2, max-content)` (hero-stats) e `repeat(auto-fit, minmax(160px,1fr))` (numbers, que já tem minmax).
- [ ] Todo `100vh` tem logo depois o par `svh`/`dvh`/`lvh` (`grep -n '100vh\|9[28]vh\|8[58]vh\|6[5]vh\|58vh' index.html`).
- [ ] O carrossel continua com os 2 scripts intactos: `parceirosDrag`, `parceirosTrack`, ResizeObserver. O `<script>` do catálogo, o `#catalogoForm` e o `baixar-catalogo.php` não foram tocados (`git diff --stat` não mostra o `.php`).
- [ ] Nenhuma imagem ou bloco que a sessão principal colocou em `#parceiros` sumiu.

**Faixas, conferidas pela leitura das regras que valem em cada largura**
- [ ] **320 / 360 / 375 / 390 / 414 retrato:**
  - sem topbar; header de 72px (≤480) ou 88px (481-600);
  - hero começa em header + 24px;
  - `.section-tag` com `max-width:100%`;
  - grid de produtos com **uma** trilha (`minmax(0,1fr)`, `nth-child(n){grid-column:auto}`);
  - miniaturas 4:3, com os 6 recortes em `contain`;
  - e-mails com `overflow-wrap:anywhere`;
  - WhatsApp redondo no canto, sem barra fixa (não cobre texto do hero: os botões são de largura cheia com texto centralizado e os stats ficam à esquerda).
- [ ] **568×320, 667×375, 844×390, 932×430 deitado:**
  - bloco `(orientation: landscape) and (max-height: 500px)` ativo;
  - topbar escondida, header de 60px, logo de 50px;
  - menu mobile com `max-height: calc(100dvh - 60px)` e scroll;
  - lightbox com a imagem em 58dvh;
  - parallax do hero desligado (`innerHeight < 700`).
- [ ] **768 e 820 retrato (tablet):** topbar com e-mail e redes (tag escondida ≤1080, telefone escondido ≤900); hambúrguer; produtos em 4 colunas (2 por linha); diff em 2 colunas; footer em 1 coluna (≤768) ou 2 colunas (769-1199).
- [ ] **1024 e 1180 (iPad deitado, notebook pequeno):**
  - nav completo visível;
  - conferir a conta: logo 116 + gap 16 + nav ≈ 640 ≈ 772 ≤ 976 (útil a 1024);
  - todos os `nav a` com `nowrap` e `flex-shrink:0` (se faltar espaço, estoura na horizontal em vez de quebrar linha em silêncio);
  - topbar sem tag até 1080; footer em 2 colunas.
- [ ] **1280×720 e 1366×768:** hero (padding 126) + conteúdo ≈ 645px cabe; os 3 botões cabem numa linha dentro dos 700px do `.hero-content`; footer com 4 colunas a partir de 1200 e a coluna de contato com ~330px (e-mail inteiro).
- [ ] **1920 / 2560 / 3440:**
  - 4 sets de parceiros (cobertura ~4,8k);
  - ticker com 4 sequências em −25% (cobertura ≥ 3 × ~1,7k);
  - containers presos em 1200px;
  - `.bg-fixo` com `100lvh` cobrindo a janela.
- [ ] **Toque:** `.menu-toggle` 44×44, hambúrguer da vitrine 44×44, `.galeria-filtro` com min-height 44 em ≤768, `.footer-social a` 44 em ≤768, fechar e prev/next do lightbox 44, inputs com 16px em ≤1024.
- [ ] **Regras do guia:** nenhum emoji; logo não recolorida no index (o `filter` da `.brand-mark img` está numa classe sem uso no HTML do index; não mexer); `[hidden]` continua funcionando em `.galeria-foto` e `.galeria-fotos-more` (nenhuma regra nova deu `display` a eles); nenhum `transform`, `filter` ou `will-change` nas 5 seções com `.bg-fixo`.

**Teste visual:** quem faz é o Davi. Não rodar Playwright nem screenshot. Se o Davi pedir varredura automática depois, siga `feedback_responsive_audit_method`. Como `html`/`body` têm `overflow-x:hidden`, a checagem por `scrollWidth` dá falso negativo. Usar `getBoundingClientRect().right > innerWidth` por elemento, mais a altura de `nav` (uma linha só) de 1024 a 1300 em passos de 10px.

**Depois de terminar:** atualizar `/root/.claude/projects/-home-ramal421-sites-claude/memory/project_cayamar.md` com uma seção "Ajuste responsivo 17/12" (o que mudou: topbar some ≤600, nav ≥1024, fundo fixo via `.bg-fixo`, 4 sets de parceiros e de ticker, grid de produtos ≤560 corrigida) e com os próximos passos que continuam: PDF do catálogo, publicar, testar envio, commitar. Não commitar, não publicar.
