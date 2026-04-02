
<link rel="stylesheet" href="{{ asset('css/portada-buscar.css') }}">
<header>
    <a href="#">Gmail</a>
    <a href="#">Imágenes</a>
  </header>

  <div class="logo">
    <img src="https://www.google.com/images/branding/googlelogo/1x/googlelogo_color_272x92dp.png" alt="Google" />
  </div>

  <form id="searchForm" onsubmit="return buscar(event)">
    <input type="text" id="searchInput" placeholder="Buscar en Google o escribe una URL" autofocus autocomplete="off" />
    <button type="submit">Buscar</button>
  </form>

  <footer>
    Google disponible en: Español (Latinoamérica) Quechua
  </footer>
