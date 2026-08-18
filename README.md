# MQA Advogados — site institucional (PHP + Twig)

Recriação em PHP puro (com o motor de templates Twig) do site institucional do
escritório Michel Queiroz de Assis Advogados Associados, a partir das
referências originais do Adobe XD.

## Stack

- PHP 8.1+ (sem framework)
- [Twig](https://twig.symfony.com/) para templates (herança de layout, `embed`/`include` para componentes reutilizáveis)
- CSS puro (`public/css`) e um pequeno JS vanilla para o menu mobile
- Composer apenas para instalar o Twig

Não há build step: basta um servidor com PHP para rodar o site.

## Requisitos

- PHP >= 8.1 com as extensões `mbstring` e `ctype` (padrão na maioria das instalações)
- Composer

## Instalação

```bash
composer install
```

## Rodando localmente

```bash
php -S localhost:8000 -t public public/router.php
```

Acesse http://localhost:8000

O `public/router.php` só é usado pelo servidor embutido do PHP em
desenvolvimento (para servir CSS/imagens como arquivos estáticos e rotear o
resto para `index.php`). Em produção isso é feito pelo `public/.htaccess`.

## Deploy (Apache)

1. Suba todo o conteúdo do projeto para o servidor (fora da pasta pública, se possível).
2. Aponte o `DocumentRoot` do Apache para `public/`.
3. Garanta que `mod_rewrite` está habilitado — o `public/.htaccess` cuida do roteamento de `/`, `/quem-somos`, `/areas-de-atuacao`, `/localizacao` e `/contato` para `public/index.php`.
4. Rode `composer install --no-dev` no servidor (ou suba a pasta `vendor/` já pronta).

## Estrutura

```
data/               dados em PHP (nav, áreas de atuação)
public/
  index.php         front controller: define rotas, título/descrição de cada página,
                     processa o POST do formulário de contato e renderiza o template Twig
  router.php        roteador só para "php -S" em desenvolvimento
  .htaccess         roteamento em produção (Apache)
  css/               estilos globais (styles.css) e específicos por página (pages.css)
  js/main.js        abre/fecha o menu mobile
  images/           imagens originais extraídas do pacote XD (webp)
src/
  bootstrap.php     configura o ambiente do Twig
templates/
  layout.twig       <head>/<body>, inclui header e footer
  partials/         header, footer, logo, hero, page-hero, split-section,
                     framed-image, practice-area-card, button, eyebrow
  pages/            uma página por rota (home, quem-somos, areas-de-atuacao,
                     localizacao, contato, 404)
```

## Formulário de contato

O formulário em `/contato` (e o mini-formulário da Home) faz um POST comum
para `/contato`, validado no `public/index.php` (campos obrigatórios,
formato de e-mail). Nenhum envio de e-mail/API foi configurado — a estrutura
está pronta para integração futura (ex.: `mail()`, uma API de terceiros, etc.)
no bloco `if (empty($formErrors)) { ... }` de `public/index.php`.
