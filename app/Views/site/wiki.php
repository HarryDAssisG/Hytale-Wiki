<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Mini Wikipedia - Modelo Frontend</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .sidebar {
      height: 100vh;
      position: sticky;
      top: 0;
      overflow-y: auto;
      border-right: 1px solid #ddd;
      background: #fff;
    }
    .content img {
      max-width: 100%;
    }
    .infobox {
      border: 1px solid #aaa;
      background: #f9f9f9;
      padding: 10px;
      font-size: 14px;
    }
    .wiki-title {
      font-family: "Linux Libertine", serif;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">Hytale Wiki</a>
    <form class="d-flex ms-auto" role="search">
      <input class="form-control me-2" type="search" placeholder="Pesquisar">
      <button class="btn btn-outline-primary" type="submit">Buscar</button>
    </form>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">

    <!-- Sidebar -->
    <aside class="col-md-2 sidebar p-3">
      <h6 class="text-uppercase">Navegação</h6>
      <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link" href="#">Página principal</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Artigos destacados</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Eventos atuais</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Sobre</a></li>
      </ul>

      <hr>

      <h6 class="text-uppercase">Outros</h6>
      <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link" href="#">Galeria</a></li>
        <li class="nav-item"><a class="nav-link" href="#"></a></li>
        <li class="nav-item"><a class="nav-link" href="#"></a></li>
        <li class="nav-item"><a class="nav-link" href="#"></a></li>
      </ul>
    </aside>

    <!-- Conteúdo Principal -->
    <main class="col-md-10 p-4 content">
      <div class="row">
        <div class="col-md-8">
          <h1 class="wiki-title">Título do Artigo</h1>
          <p class="text-muted">De MiniWikipedia, a enciclopédia livre.</p>

          <p>
            Este é um modelo frontend inspirado na Wikipedia, feito com HTML e Bootstrap.
            Aqui você pode colocar o conteúdo do seu artigo, explicações, textos longos,
            imagens, listas, etc.
          </p>

          <h2>História</h2>
          <p>
            A história deste tema começa com uma breve introdução. Você pode organizar
            os textos em seções, assim como na Wikipedia real.
          </p>

          <h2>Características</h2>
          <ul>
            <li>Layout simples</li>
            <li>Barra lateral de navegação</li>
            <li>Infobox lateral</li>
            <li>Responsivo com Bootstrap</li>
          </ul>

          <h2>Referências</h2>
          <ol>
            <li>Fonte 1</li>
            <li>Fonte 2</li>
            <li>Fonte 3</li>
          </ol>
        </div>

        <!-- Infobox -->
        <div class="col-md-4">
          <div class="infobox">
            <h5 class="text-center">Informações Rápidas</h5>
            <img src="<?php base_url(relativePath: 'img/img.jpg') ?>" class="img-fluid mb-2" alt="">
            <table class="table table-sm">
              <tr>
                <th>Nome</th>
                <td>Exemplo</td>
              </tr>
              <tr>
                <th>Tipo</th>
                <td>Artigo</td>
              </tr>
              <tr>
                <th>Origem</th>
                <td>Brasil</td>
              </tr>
              <tr>
                <th>Criado em</th>
                <td>2026</td>
              </tr>
            </table>
          </div>
        </div>
      </div>
    </main>

  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>