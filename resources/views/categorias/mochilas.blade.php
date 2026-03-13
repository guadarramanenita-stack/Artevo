<!DOCTYPE html>
<html lang="en">

<head>
  <title>Mochilas Artevo</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="format-detection" content="telephone=no">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="author" content="">
  <meta name="keywords" content="productos, tienda, promocionales, artevo">
  <meta name="description" content="Descubre todos los artículos promocionales y productos disponibles en Artevo.">

  <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.4.0/model-viewer.min.js"></script>
  <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
  <link rel="stylesheet" href="{{ asset('css/chatbot.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

 <link rel="stylesheet" href="{{ asset('icomoon/icomoon.css') }}">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">

<link rel="stylesheet" href="{{ asset('css/vendor.css') }}">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">


  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;600;700&family=Jost:wght@400;600;700&display=swap"
    rel="stylesheet">
  <style>
  /* boton de favoritos*/
  .heart-icon {
  font-size: 22px;
  color: #999;
  transition: 0.3s;
}

.wishlist-btn.active .heart-icon {
  color: black;
}


    /* VARIABLES DE MODO CLARO/OSCURO COPIADAS DE index.html */
    :root {
  /* Modo Claro (Valores por defecto) */
  --body-bg-color: #ffffff; 
      --text-color: #333333;
      --link-color: #007bff;
      --navbar-link-color: #000000;
      /* Color de enlaces de la barra de navegación en modo claro */
    }

    .dark-mode {
      /* Modo Oscuro */
      --body-bg-color: #121212;
      --text-color: #ffffff;
      --link-color: #7abaff;
      --navbar-link-color: #787676;
      /* Color de enlaces de la barra de navegación en modo oscuro */
    }

    /* --- Aplicación de Variables a Estilos Generales --- */
    body {
      background-color: var(--body-bg-color);
      color: var(--text-color);
      transition: background-color 0.3s ease, color 0.3s ease;
    }

    /* Estilo para todo el texto dentro del body (incluyendo títulos y párrafos) */
    body * {
      color: var(--text-color);
    }

    /* Ajuste de color para enlaces para que respeten la variable general */
    a:not(.btn) {
      color: var(--link-color);
    }

    /* Navbar: Es posible que necesites más selectores aquí para tu estructura específica */
    .navbar {
      background-color: var(--body-bg-color);
      /* Fondo del navbar se adapta */
      border-bottom: 1px solid var(--text-color, #f0f0f0);
      /* Opcional: un borde que cambia */
    }

    /* Navbar links y iconos (REGLA CRÍTICA PARA VISIBILIDAD DEL BOTÓN) */
    /* Aplica el color de texto a todos los íconos de utilidad en el navbar */
    .main-menu .d-flex a iconify-icon {
      color: var(--navbar-link-color) !important;
      transition: color 0.3s ease;
    }

    /* El botón dentro del enlace para el modo oscuro/claro */
    .toggle-btn {
      background: none;
      border: none;
      color: var(--navbar-link-color);
      cursor: pointer;
      padding: 0;
      margin-left: 5px;
      font-size: 1rem;
      transition: color 0.3s ease;
    }

    /* Si tu footer usa un fondo oscuro (bg-black) no necesita cambio, 
       pero si otras secciones lo necesitan, aplícales las variables: */
    .bg-light-section {
      background-color: var(--body-bg-color);
    }

    .dark-mode .bg-black {
      /* En modo oscuro, si tienes un elemento bg-black, podrías querer aclararlo un poco si el fondo es #121212 */
      background-color: #0d0d0d !important;
    }


    /* ---------------------------------------------------------------------- */
    /* --- Estilos Flotantes (WA) --- */
    /* ---------------------------------------------------------------------- */

    /* Estilos para el icono flotante de WhatsApp (tal cual lo proporcionaste) */
    #wa-floating {
      position: fixed;
      left: 18px;
      bottom: 18px;
      width: 56px;
      height: 56px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
      color: white;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.18);
      text-decoration: none;
      z-index: 1000;
      transition: transform 0.17s ease, box-shadow 0.17s ease, filter 0.17s ease;
      -webkit-tap-highlight-color: transparent;
      outline: none;
    }

    /* sombra y leve escala al pasar el mouse */
    #wa-floating:hover,
    #wa-floating:focus {
      transform: translateY(-4px) scale(1.02);
      box-shadow: 0 14px 28px rgba(0, 0, 0, 0.24);
      filter: saturate(1.05);
    }

    /* icono SVG centrado y con tamaño adecuado */
    #wa-floating svg {
      width: 26px;
      height: 26px;
      fill: white;
    }

    /* adaptaciones para pantallas pequeñas */
    @media (max-width: 480px) {
      #wa-floating {
        left: 12px;
        bottom: 12px;
        width: 50px;
        height: 50px;
        border-radius: 10px;
      }

      #wa-floating svg {
        width: 22px;
        height: 22px;
      }
    }

    /* versión "discreta" si quieres escala de grises en ciertos modos (opcional) */
    body.grayscale #wa-floating {
      filter: grayscale(100%) contrast(90%);
    }
    
    /* 🌸 Estilos generales para el chatbot (copiados de index.html) */
    .chatbot-btn {
        position: fixed;
        bottom: 40px; /* Subido un poco */
        right: 40px;
        background-color: #b2d9f7; /* Color claro para el botón */
        color: white;
        border: none;
        padding: 18px;
        border-radius: 50%;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        font-size: 28px;
        cursor: pointer;
        z-index: 1001;
        transition: transform 0.3s ease-in-out, background-color 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .chatbot-btn:hover {
        background-color: #a0c9ef;
        transform: scale(1.1);
    }

    /* Ícono dentro del botón */
    .chatbot-icon {
        font-size: 25px;
    }

    /* 💬 Ventana del chatbot */
    #chatbot {
        display: none;
        position: fixed;
        bottom: 130px; /* más arriba */
        right: 25px;
        width: 380px;
        max-height: 520px;
        background-color: #ffffff;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        border-radius: 15px;
        z-index: 1000;
        overflow-y: auto;
        transform: translateY(20px);
        opacity: 0;
        transition: transform 0.4s ease-in-out, opacity 0.4s ease-in-out;
        font-family: "Segoe UI", sans-serif;
    }

    #chatbot.show {
        transform: translateY(0);
        opacity: 1;
    }

    /* 💭 Encabezado del chatbot */
    .chatbot-header {
        background-color: #c3d9f6;
        color: #2b2b2b;
        padding: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 15px 15px 0 0;
    }

    .chatbot-header h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
    }

    .close-btn {
        background-color: transparent;
        border: none;
        color: #333;
        font-size: 20px;
        cursor: pointer;
    }

    /* 📝 Cuerpo del chatbot */
    .chatbot-body {
        padding: 15px;
        color: #333;
        font-size: 14px;
        background-color: #ffffff;
        overflow-y: auto;
    }

    /* 📩 Pie del chatbot */
    .chatbot-footer {
        padding: 10px;
        background-color: #f1f6fb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 0 0 15px 15px;
    }

    #chat-input {
        width: 80%;
        padding: 10px;
        border: 1px solid #bcd2e8;
        border-radius: 25px;
        font-size: 14px;
        outline: none;
    }

    #send-btn {
        background-color: #a0c9ef;
        color: white;
        border: none;
        padding: 10px 16px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 16px;
        transition: background-color 0.3s;
    }

    #send-btn:hover {
        background-color: #8ebfe9;
    }

    /* 💬 Estilo del mensaje de saludo */
    #chatbot-message {
        color: #000000;
    }

    /* 🔤 Asegura que las preguntas y respuestas sean negras */
    #chatbody p {
        color: #000000;
    }

    /* 🌟 Animación de aparición */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);

        }

    }
        .product-item{
  background:#fff;
  padding:15px;
  border-radius:15px;
  transition:.4s;
  box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.dark-mode .product-item{
  background:#1e1e1e;
}

.product-item:hover model-viewer{
  transform:rotateY(12deg) rotateX(6deg) scale(1.05);
  transition:.6s;
}

.heart-icon{
  font-size:22px;
  color:#999;
  transition:.3s;
}

.wishlist-btn.active .heart-icon{
  color:red;
}

    }
  </style>
</head>

<body>

  <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
    <defs>
      <symbol xmlns="http://www.w3.org/2000/svg" id="link" viewBox="0 0 24 24">
        <path fill="currentColor"
          d="M12 19a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm5 0a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm0-4a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm-5 0a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm7-12h-1V2a1 1 0 0 0-2 0v1H8V2a1 1 0 0 0-2 0v1H5a3 3 0 0 0-3 3v14a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3V6a3 3 0 0 0-3-3Zm1 17a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-9h16Zm0-11H4V6a1 1 0 0 1 1-1h1v1a1 1 0 0 0 2 0V5h8v1a1 1 0 0 0 2 0V5h1a1 1 0 0 1 1 1ZM7 15a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm0 4a1 1 0 1 0-1-1a1 1 0 0 0 1 1Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="arrow-right" viewBox="0 0 24 24">
        <path fill="currentColor"
          d="M17.92 11.62a1 1 0 0 0-.21-.33l-5-5a1 1 0 0 0-1.42 1.42l3.3 3.29H7a1 1 0 0 0 0 2h7.59l-3.3 3.29a1 1 0 0 0 0 1.42a1 1 0 0 0 1.42 0l5-5a1 1 0 0 0 .21-.33a1 1 0 0 0 0-.76Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="category" viewBox="0 0 24 24">
        <path fill="currentColor"
          d="M19 5.5h-6.28l-.32-1a3 3 0 0 0-2.84-2H5a3 3 0 0 0-3 3v13a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3v-10a3 3 0 0 0-3-3Zm1 13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-13a1 1 0 0 1 1-1h4.56a1 1 0 0 1 .95.68l.54 1.64a1 1 0 0 0 .95.68h7a1 1 0 0 1 1 1Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="calendar" viewBox="0 0 24 24">
        <path fill="currentColor"
          d="M19 4h-2V3a1 1 0 0 0-2 0v1H9V3a1 1 0 0 0-2 0v1H5a3 3 0 0 0-3 3v12a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3Zm1 15a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-7h16Zm0-9H4V7a1 1 0 0 1 1-1h2v1a1 1 0 0 0 2 0V6h6v1a1 1 0 0 0 2 0V6h2a1 1 0 0 1 1 1Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="heart" viewBox="0 0 24 24">
        <path fill="currentColor"
          d="M20.16 4.61A6.27 6.27 0 0 0 12 4a6.27 6.27 0 0 0-8.16 9.48l7.45 7.45a1 1 0 0 0 1.42 0l7.45-7.45a6.27 6.27 0 0 0 0-8.87Zm-1.41 7.46L12 18.81l-6.75-6.74a4.28 4.28 0 0 1 3-7.3a4.25 4.25 0 0 1 3 1.25a1 1 0 0 0 1.42 0a4.27 4.27 0 0 1 6 6.05Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="plus" viewBox="0 0 24 24">
        <path fill="currentColor"
          d="M19 11h-6V5a1 1 0 0 0-2 0v6H5a1 1 0 0 0 0 2h6v6a1 1 0 0 0 2 0v-6h6a1 1 0 0 0 0-2Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="minus" viewBox="0 0 24 24">
        <path fill="currentColor" d="M19 11H5a1 1 0 0 0 0 2h14a1 1 0 0 0 0-2Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="cart" viewBox="0 0 24 24">
        <path fill="currentColor"
          d="M8.5 19a1.5 1.5 0 1 0 1.5 1.5A1.5 1.5 0 0 0 8.5 19ZM19 16H7a1 1 0 0 1 0-2h8.491a3.013 3.013 0 0 0 2.885-2.176l1.585-5.55A1 1 0 0 0 19 5H6.74a3.007 3.007 0 0 0-2.82-2H3a1 1 0 0 0 0 2h.921a1.005 1.005 0 0 1 .962.725l.155.545v.005l1.641 5.742A3 3 0 0 0 7 18h12a1 1 0 0 0 0-2Zm-1.326-9l-1.22 4.274a1.005 1.005 0 0 1-.963.726H8.754l-.255-.892L7.326 7ZM16.5 19a1.5 1.5 0 1 0 1.5 1.5a1.5 1.5 0 0 0-1.5-1.5Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="check" viewBox="0 0 24 24">
        <path fill="currentColor"
          d="M18.71 7.21a1 1 0 0 0-1.42 0l-7.45 7.46l-3.13-3.14A1 1 0 1 0 5.29 13l3.84 3.84a1 1 0 0 0 1.42 0l8.16-8.16a1 1 0 0 0 0-1.47Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="trash" viewBox="0 0 24 24">
        <path fill="currentColor"
          d="M10 18a1 1 0 0 0 1-1v-6a1 1 0 0 0-2 0v6a1 1 0 0 0 1 1ZM20 6h-4V5a3 3 0 0 0-3-3h-2a3 3 0 0 0-3 3v1H4a1 1 0 0 0 0 2h1v11a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V8h1a1 1 0 0 0 0-2ZM10 5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v1h-4Zm7 14a1 1 0 0 1-1 1H8a1 1 0 0 1-1-1V8h10Zm-3-1a1 1 0 0 0 1-1v-6a1 1 0 0 0-2 0v6a1 1 0 0 0 1 1Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="star-outline" viewBox="0 0 15 15">
        <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
          d="M7.5 9.804L5.337 11l.413-2.533L4 6.674l2.418-.37L7.5 4l1.082 2.304l2.418.37l-1.75 1.793L9.663 11L7.5 9.804Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="star-solid" viewBox="0 0 15 15">
        <path fill="currentColor"
          d="M7.953 3.788a.5.5 0 0 0-.906 0L6.08 5.85l-2.154.33a.5.5 0 0 0-.283.843l1.574 1.613l-.373 2.284a.5.5 0 0 0 .736.518l1.92-1.063l1.921 1.063a.5.5 0 0 0 .736-.519l-.373-2.283l1.574-1.613a.5.5 0 0 0-.283-.844L8.921 5.85l-.968-2.062Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="search" viewBox="0 0 24 24">
        <path fill="currentColor"
          d="M21.71 20.29L18 16.61A9 9 0 1 0 16.61 18l3.68 3.68a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.39ZM11 18a7 7 0 1 1 7-7a7 7 0 0 1-7 7Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="user" viewBox="0 0 24 24">
        <path fill="currentColor"
          d="M15.71 12.71a6 6 0 1 0-7.42 0a10 10 0 0 0-6.22 8.18a1 1 0 0 0 2 .22a8 8 0 0 1 15.9 0a1 1 0 0 0 1 .89h.11a1 1 0 0 0 .88-1.1a10 10 0 0 0-6.25-8.19ZM12 12a4 4 0 1 1 4-4a4 4 0 0 1-4 4Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="close" viewBox="0 0 15 15">
        <path fill="currentColor"
          d="M7.953 3.788a.5.5 0 0 0-.906 0L6.08 5.85l-2.154.33a.5.5 0 0 0-.283.843l1.574 1.613l-.373 2.284a.5.5 0 0 0 .736.518l1.92-1.063l1.921 1.063a.5.5 0 0 0 .736-.519l-.373-2.283l1.574-1.613a.5.5 0 0 0-.283-.844L8.921 5.85l-.968-2.062Z" />
      </symbol>
    </defs>
  </svg>

  <div class="preloader-wrapper">
    <div class="preloader">
    </div>
  </div>

  <div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1" id="offcanvasCart" aria-labelledby="My Cart">
    <div class="offcanvas-header justify-content-center">
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="order-md-last">
        <h4 class="d-flex justify-content-between align-items-center mb-4">
          <span class="text-primary">Tu carrito</span>
          <span class="badge bg-primary rounded-circle pt-2">3</span>
        </h4>

        <ul class="list-group mb-4">
          <li class="list-group-item d-flex justify-content-between lh-sm">
            <div>
              <h6 class="my-0">Termo</h6>
              <small class="text-body-secondary">Breve descripción</small>
            </div>
            <span class="text-body-secondary">$300</span>
          </li>
          <li class="list-group-item d-flex justify-content-between lh-sm">
            <div>
              <h6 class="my-0">Mochila</h6>
              <small class="text-body-secondary">Breve descripcón</small>
            </div>
            <span class="text-body-secondary">$180</span>
          </li>
          <li class="list-group-item d-flex justify-content-between lh-sm">
            <div>
              <h6 class="my-0">Vaso</h6>
              <small class="text-body-secondary">Breve descripción</small>
            </div>
            <span class="text-body-secondary">$50</span>
          </li>
          <li class="list-group-item d-flex justify-content-between">
            <span class="fw-bold">Total (Pesos Mexicanos)</span>
            <strong>$250</strong>
          </li>
        </ul>

        <button class="w-100 btn btn-dark" type="submit">Continúe comprobando</button>
      </div>
    </div>
  </div>

  <div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1" id="offcanvasSearch"
    aria-labelledby="Search">
    <div class="offcanvas-header justify-content-center">
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">

      <div class="order-md-last">
        <h4 class="text-primary text-uppercase mb-3">
          Buscar
        </h4>
        <div class="search-bar border rounded-2 border-dark-subtle">
          <form id="search-form" class="text-center d-flex align-items-center" action="" method="">
            <input type="text" class="form-control border-0 bg-transparent" placeholder="Search Here" />
            <iconify-icon icon="tabler:search" class="fs-4 me-3"></iconify-icon>
          </form>
        </div>
      </div>
    </div>
  </div>

  <nav class="main-menu d-flex navbar fixed-top navbar-expand-lg py-4 ">
    <div class="container">
      <div class="main-logo">
        <a href="{{ url('/') }}">
          <img src="images/LOGO_SHAILA-01[1].png" alt="logo" class="img-fluid" width="100" height="100">
        </a>
      </div>

      <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
        aria-controls="offcanvasNavbar">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">

        <div class="offcanvas-header justify-content-center">
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body justify-content-between">

          <ul class="navbar-nav menu-list list-unstyled d-flex gap-md-3 ps-lg-5 mb-0">
            <li class="nav-item">
              <a href="{{ url('/') }}" class="nav-link mx-2">Inicio</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link mx-2 dropdown-toggle" role="button" id="pages" data-bs-toggle="dropdown"
                aria-expanded="false">Páginas</a>
              <ul class="dropdown-menu" aria-labelledby="pages">
                <li>
                  <a href="{{ route('about')}}" class="dropdown-item"> nosotros</a>
                </li>
                <li>
                  <a href="{{route ('shop')}}" class="dropdown-item">Tienda</a>
                </li>
                <li><a href="{{route('single-product')}}" class="dropdown-item">Producto único</a>
                </li>
                <li><a href="{{route('cart')}}" class="dropdown-item">Carro</a>
                </li>
                <li><a href="{{ route('wishlist')}}" class="dropdown-item">Lista de deseos</a>
                </li>
                <li><a href="{{ route('checkout')}}" class="dropdown-item">Compra en línea </a>
                </li>
                <li><a href="{{route('blog')}}" class="dropdown-item">Blog</a></li>
                <li><a href="{{ route ('single-post')}}" class="dropdown-item">Publicación única</a>
                </li>
                <li><a href="{{route('contact')}}" class="dropdown-item">Contacto</a>
                </li>
                <li><a href="{{route('faqs')}}" class="dropdown-item">FAQs</a>
                </li>
                <li><a href="{{route('account')}}" class="dropdown-item">Cuenta</a>
                </li>
              </ul>
            </li>
            <li class="nav-item">
              <a href="{{route('shop')}}" class="nav-link mx-2">Tienda</a>
            </li>
            <li class="nav-item">
              <a href="{{ route('personalizado') }}" class="nav-link mx-2">Personalizados</a>
            </li>
            
            <li class="nav-item">
              <a href="{{ route('productos') }}" class="nav-link mx-2 active">Recomendaciones</a>
            </li>
            <li class="nav-item">
            </li>
          </ul>

          <div class="d-none d-lg-flex align-items-end">
            <ul class="d-flex justify-content-end list-unstyled m-0">
              <li>
                <a href="{{ route('account')}}" class="mx-3">
                  <iconify-icon icon="healthicons:person" class="fs-4"></iconify-icon>
                </a>
              </li>
              <li>
                <a href="{{route ('wishlist')}}" class="mx-3">
                  <iconify-icon icon="mdi:heart" class="fs-4"></iconify-icon>
                </a>
              </li>

              <ul class="d-flex align-items-center list-unstyled m-0">
                <li>
                  <a href="#" id="mode-toggle" class="mx-3 d-flex align-items-center"
                    aria-label="Cambiar a Modo Oscuro">
                    <iconify-icon id="mode-icon" icon="line-md:sun-to-moon-transition" class="fs-4"></iconify-icon>
                    <button class="toggle-btn d-none d-lg-inline" onclick="toggleMode()"> Cambiar Modo</button>
                  </a>
                </li>
                <li><a href="#" class="mx-3" aria-label="Carrito de compras" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasCart"><iconify-icon icon="lucide:shopping-cart"
                      class="fs-4"></iconify-icon></a></li>
              </ul>
              <li>
                <a href="#" class="mx-3" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSearch"
                  aria-controls="offcanvasSearch">
                  <iconify-icon icon="tabler:search" class="fs-4"></iconify-icon>
                </a>
              </li>

            </ul>

          </div>

        </div>
      </div>

    </div>
    <div class="container d-lg-none">
      <div class="d-flex  align-items-end mt-3">
        <ul class="d-flex justify-content-end list-unstyled m-0">
          <li>
            <a href="{{route('account')}}" class="me-4">
              <iconify-icon icon="healthicons:person" class="fs-4 me-2"></iconify-icon>
            </a>
          </li>
          <li>
            <a href="{{route('wishlist')}}" class="me-4">
              <iconify-icon icon="mdi:heart" class="fs-4 me-2"></iconify-icon>
            </a>
          </li>
          <a href="#" class="me-4" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart"
            aria-controls="offcanvasCart">
            <iconify-icon icon="mdi:cart" class="fs-4 me-2 position-relative"></iconify-icon>

            <span class="position-absolute translate-middle badge rounded-circle bg-primary">
              03
            </span>
          </a>
          </li>
          <li>
            <a href="#" id="mode-toggle" class="mx-3" aria-label="Cambiar a Modo Oscuro">
              <iconify-icon id="mode-icon" icon="line-md:sun-to-moon-transition" class="fs-4"></iconify-icon>
              <button class="toggle-btn" onclick="toggleMode()"> Cambiar Modo</button>
            </a>
          </li>

          <li>
            <a href="#" class="me-4" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSearch"
              aria-controls="offcanvasSearch">
              <iconify-icon icon="tabler:search" class="fs-4 me-2"></iconify-icon>
            </a>
          </li>
        </ul>

      </div>
    </div>
  </nav>
  
  <div class="py-5 mt-5"></div>

  <div class="container py-3">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
        <li class="breadcrumb-item active" aria-current="page">Mochilas</li>
      </ol>
    </nav>
  </div>
  
  <section id="all-products" class="product-store padding-medium">
    <div class="container">
      <h1 class="display-5 fw-bold text-uppercase text-center mb-5 pt-3">NUestra varierdad de mochilas</h1>
      
      <div class="row">
        
        <div class="col-md-4 col-lg-3 my-4">
  <div class="product-item">

    <!-- IMAGEN / MODELO 3D -->
    <div class="image-holder" style="height:260px;">

      <model-viewer
        src="models/mochilas viaje frome sin-777/Frome negro.glb"
        alt="Mochila De Viaje Froome en 3D"
        camera-controls
        auto-rotate
        shadow-intensity="1"
        exposure="1"
        style="width:100%; height:100%;">

        <div slot="poster" class="d-flex justify-content-center align-items-center h-100">
          <iconify-icon icon="line-md:loading-twotone-loop" width="35"></iconify-icon>
        </div>

      </model-viewer>

    </div>

    <!-- BOTONES -->
    <div class="cart-concern">
      <div class="cart-button d-flex justify-content-between align-items-center">

        <a href="#" class="btn btn-medium btn-black">
          Agregar
        </a>

        <a href="{{ route('frome') }}" class="btn btn-medium btn-outline-black">
          Ver
        </a>

        <!-- ❤️ WISHLIST -->
        <a href="javascript:void(0)" class="wishlist-btn" onclick="toggleHeart(this)">
          <iconify-icon icon="mdi:heart-outline" class="heart-icon"></iconify-icon>
        </a>

      </div>
    </div>

    <!-- INFO -->
    <div class="d-flex justify-content-between mt-3">
      <h6 class="product-title">Mochila de Viaje Frome</h6>
      <p>$300</p>
    </div>

  </div>
</div>

         <!-- ...................................................................................................... -->
        <div class="col-md-4 col-lg-3 my-4">
  <div class="product-item">

    <!-- IMAGEN / MODELO 3D -->
    <div class="image-holder" style="height:260px;">

      <model-viewer
        src="models/mochila holde sin 531/MOCHILA HOLDE.glb"
        alt="Mochila Holde en 3D"
        camera-controls
        auto-rotate
        shadow-intensity="1"
        exposure="1"
        style="width:100%; height:100%;">

        <div slot="poster" class="d-flex justify-content-center align-items-center h-100">
          <iconify-icon icon="line-md:loading-twotone-loop" width="35"></iconify-icon>
        </div>

      </model-viewer>

    </div>

    <!-- BOTONES -->
    <div class="cart-concern">
      <div class="cart-button d-flex justify-content-between align-items-center">

        <a href="#" class="btn btn-medium btn-black">
          Agregar
        </a>

        <a href="{{ route('single-product') }}" class="btn btn-medium btn-outline-black">
          Ver
        </a>

        <!-- ❤️ WISHLIST -->
        <a href="javascript:void(0)" class="wishlist-btn" onclick="toggleHeart(this)">
          <iconify-icon icon="mdi:heart-outline" class="heart-icon"></iconify-icon>
        </a>

      </div>
    </div>

    <!-- INFO -->
    <div class="d-flex justify-content-between mt-3">
      <h6 class="product-title">Mochila Holde</h6>
      <p>$300</p>
    </div>

  </div>
</div>

    <!-- ...................................................................................................... -->
        <div class="col-md-4 col-lg-3 my-4">
  <div class="product-item">

    <!-- IMAGEN / MODELO 3D -->
    <div class="image-holder" style="height:260px;">

      <model-viewer
        src="models/MOCHILA AKAZI SIN 557/sin-557.glb"
        alt="Mochila Akazi en 3D"
        camera-controls
        auto-rotate
        shadow-intensity="1"
        exposure="1"
        style="width:100%; height:100%;">

        <div slot="poster" class="d-flex justify-content-center align-items-center h-100">
          <iconify-icon icon="line-md:loading-twotone-loop" width="35"></iconify-icon>
        </div>

      </model-viewer>

    </div>

    <!-- BOTONES -->
    <div class="cart-concern">
      <div class="cart-button d-flex justify-content-between align-items-center">

        <a href="#" class="btn btn-medium btn-black">
          Agregar
        </a>

        <a href="{{ route('single-product') }}" class="btn btn-medium btn-outline-black">
          Ver
        </a>

        <!-- ❤️ WISHLIST -->
        <a href="javascript:void(0)" class="wishlist-btn" onclick="toggleHeart(this)">
          <iconify-icon icon="mdi:heart-outline" class="heart-icon"></iconify-icon>
        </a>

      </div>
    </div>

    <!-- INFO -->
    <div class="d-flex justify-content-between mt-3">
      <h6 class="product-title">Mochila Akazi</h6>
      <p>$300</p>
    </div>

  </div>
</div>

 <!-- ...................................................................................................... -->
        <div class="col-md-4 col-lg-3 my-4">
  <div class="product-item">

    <!-- IMAGEN / MODELO 3D -->
    <div class="image-holder" style="height:260px;">

      <model-viewer
        src="models/mochila dabir 570/Dabir.glb"
        alt="MOCHILA DABIR en 3D"
        camera-controls
        auto-rotate
        shadow-intensity="1"
        exposure="1"
        style="width:100%; height:100%;">

        <div slot="poster" class="d-flex justify-content-center align-items-center h-100">
          <iconify-icon icon="line-md:loading-twotone-loop" width="35"></iconify-icon>
        </div>

      </model-viewer>

    </div>

    <!-- BOTONES -->
    <div class="cart-concern">
      <div class="cart-button d-flex justify-content-between align-items-center">

        <a href="#" class="btn btn-medium btn-black">
          Agregar
        </a>

        <a href="{{ route('single-product') }}" class="btn btn-medium btn-outline-black">
          Ver
        </a>

        <!-- ❤️ WISHLIST -->
        <a href="javascript:void(0)" class="wishlist-btn" onclick="toggleHeart(this)">
          <iconify-icon icon="mdi:heart-outline" class="heart-icon"></iconify-icon>
        </a>

      </div>
    </div>

    <!-- INFO -->
    <div class="d-flex justify-content-between mt-3">
      <h6 class="product-title">Mochila Dabir</h6>
      <p>$300</p>
    </div>

  </div>
</div>

 <!-- ...................................................................................................... -->
 <!-- ...................................................................................................... -->
        <div class="col-md-4 col-lg-3 my-4">
  <div class="product-item">

    <!-- IMAGEN / MODELO 3D -->
    <div class="image-holder" style="height:260px;">

      <model-viewer
        src="models/MOCHILA KAVINN SIN 560/KAVINN.glb"
        alt="Mochila Minimal Diaria en 3D"
        camera-controls
        auto-rotate
        shadow-intensity="1"
        exposure="1"
        style="width:100%; height:100%;">

        <div slot="poster" class="d-flex justify-content-center align-items-center h-100">
          <iconify-icon icon="line-md:loading-twotone-loop" width="35"></iconify-icon>
        </div>

      </model-viewer>

    </div>

    <!-- BOTONES -->
    <div class="cart-concern">
      <div class="cart-button d-flex justify-content-between align-items-center">

        <a href="#" class="btn btn-medium btn-black">
          Agregar
        </a>

        <a href="{{ route('single-product') }}" class="btn btn-medium btn-outline-black">
          Ver
        </a>

        <!-- ❤️ WISHLIST -->
        <a href="javascript:void(0)" class="wishlist-btn" onclick="toggleHeart(this)">
          <iconify-icon icon="mdi:heart-outline" class="heart-icon"></iconify-icon>
        </a>

      </div>
    </div>

    <!-- INFO -->
    <div class="d-flex justify-content-between mt-3">
      <h6 class="product-title">Mochila Kavinn</h6>
      <p>$300</p>
    </div>

  </div>
</div>

 <!-- ...................................................................................................... -->
 <!-- ...................................................................................................... -->
        <div class="col-md-4 col-lg-3 my-4">
  <div class="product-item">

    <!-- IMAGEN / MODELO 3D -->
    <div class="image-holder" style="height:260px;">

      <model-viewer
        src="models/MOCHILA DAGAT SIN 558/Dagat.glb"
        alt="Mochila Dagat en 3D"
        camera-controls
        auto-rotate
        shadow-intensity="1"
        exposure="1"
        style="width:100%; height:100%;">

        <div slot="poster" class="d-flex justify-content-center align-items-center h-100">
          <iconify-icon icon="line-md:loading-twotone-loop" width="35"></iconify-icon>
        </div>

      </model-viewer>

    </div>

    <!-- BOTONES -->
    <div class="cart-concern">
      <div class="cart-button d-flex justify-content-between align-items-center">

        <a href="#" class="btn btn-medium btn-black">
          Agregar
        </a>

        <a href="{{ route('single-product') }}" class="btn btn-medium btn-outline-black">
          Ver
        </a>

        <!-- ❤️ WISHLIST -->
        <a href="javascript:void(0)" class="wishlist-btn" onclick="toggleHeart(this)">
          <iconify-icon icon="mdi:heart-outline" class="heart-icon"></iconify-icon>
        </a>

      </div>
    </div>

    <!-- INFO -->
    <div class="d-flex justify-content-between mt-3">
      <h6 class="product-title">Mochila Dagat</h6>
      <p>$300</p>
    </div>

  </div>
</div>

 <!-- ...................................................................................................... -->
 <!-- ...................................................................................................... -->
        <div class="col-md-4 col-lg-3 my-4">
  <div class="product-item">

    <!-- IMAGEN / MODELO 3D -->
    <div class="image-holder" style="height:260px;">

      <model-viewer
        src="models/MOCHILA JORNET SIN 549/jornet.glb"
        alt="Mochila Jornet en 3D"
        camera-controls
        auto-rotate
        shadow-intensity="1"
        exposure="1"
        style="width:100%; height:100%;">

        <div slot="poster" class="d-flex justify-content-center align-items-center h-100">
          <iconify-icon icon="line-md:loading-twotone-loop" width="35"></iconify-icon>
        </div>

      </model-viewer>

    </div>

    <!-- BOTONES -->
    <div class="cart-concern">
      <div class="cart-button d-flex justify-content-between align-items-center">

        <a href="#" class="btn btn-medium btn-black">
          Agregar
        </a>

        <a href="{{ route('single-product') }}" class="btn btn-medium btn-outline-black">
          Ver
        </a>

        <!-- ❤️ WISHLIST -->
        <a href="javascript:void(0)" class="wishlist-btn" onclick="toggleHeart(this)">
          <iconify-icon icon="mdi:heart-outline" class="heart-icon"></iconify-icon>
        </a>

      </div>
    </div>

    <!-- INFO -->
    <div class="d-flex justify-content-between mt-3">
      <h6 class="product-title">Mochila Jornet</h6>
      <p>$300</p>
    </div>

  </div>
</div>

 <!-- ...................................................................................................... -->
        <div class="col-md-4 col-lg-3 my-4">
  <div class="product-item">

    <!-- IMAGEN / MODELO 3D -->
    <div class="image-holder" style="height:260px;">

      <model-viewer
        src="models/mochila alus sin 575/Alus.glb"
        alt="Mochila Alus en 3D"
        camera-controls
        auto-rotate
        shadow-intensity="1"
        exposure="1"
        style="width:100%; height:100%;">

        <div slot="poster" class="d-flex justify-content-center align-items-center h-100">
          <iconify-icon icon="line-md:loading-twotone-loop" width="35"></iconify-icon>
        </div>

      </model-viewer>

    </div>

    <!-- BOTONES -->
    <div class="cart-concern">
      <div class="cart-button d-flex justify-content-between align-items-center">

        <a href="#" class="btn btn-medium btn-black">
          Agregar
        </a>

        <a href="{{ route('single-product') }}" class="btn btn-medium btn-outline-black">
          Ver
        </a>

        <!-- ❤️ WISHLIST -->
        <a href="javascript:void(0)" class="wishlist-btn" onclick="toggleHeart(this)">
          <iconify-icon icon="mdi:heart-outline" class="heart-icon"></iconify-icon>
        </a>

      </div>
    </div>

    <!-- INFO -->
    <div class="d-flex justify-content-between mt-3">
      <h6 class="product-title">Mochila Alus</h6>
      <p>$300</p>
    </div>

  </div>
</div>

 <!-- ...................................................................................................... -->
        <div class="col-md-4 col-lg-3 my-4">
  <div class="product-item">

    <!-- IMAGEN / MODELO 3D -->
    <div class="image-holder" style="height:260px;">

      <model-viewer
        src="models/MOCHILA MEDDAL SIN 545/MEDDAL.glb"
        alt="Mochila Meddal en 3D"
        camera-controls
        auto-rotate
        shadow-intensity="1"
        exposure="1"
        style="width:100%; height:100%;">

        <div slot="poster" class="d-flex justify-content-center align-items-center h-100">
          <iconify-icon icon="line-md:loading-twotone-loop" width="35"></iconify-icon>
        </div>

      </model-viewer>

    </div>

    <!-- BOTONES -->
    <div class="cart-concern">
      <div class="cart-button d-flex justify-content-between align-items-center">

        <a href="#" class="btn btn-medium btn-black">
          Agregar
        </a>

        <a href="{{ route('single-product') }}" class="btn btn-medium btn-outline-black">
          Ver
        </a>

        <!-- ❤️ WISHLIST -->
        <a href="javascript:void(0)" class="wishlist-btn" onclick="toggleHeart(this)">
          <iconify-icon icon="mdi:heart-outline" class="heart-icon"></iconify-icon>
        </a>

      </div>
    </div>

    <!-- INFO -->
    <div class="d-flex justify-content-between mt-3">
      <h6 class="product-title">Mochila MEDDAL</h6>
      <p>$300</p>
    </div>

  </div>
</div>

        <!-- ...................................................................................................... -->
        
         <div class="col-md-4 col-lg-3 my-4">
  <div class="product-item">

    <!-- IMAGEN / MODELO 3D -->
    <div class="image-holder" style="height:260px;">

      <model-viewer
        src="models/Mochila REGOP SIN 544/regop.glb"
        alt="Mochila REGOP en 3D"
        camera-controls
        auto-rotate
        shadow-intensity="1"
        exposure="1"
        style="width:100%; height:100%;">

        <div slot="poster" class="d-flex justify-content-center align-items-center h-100">
          <iconify-icon icon="line-md:loading-twotone-loop" width="35"></iconify-icon>
        </div>

      </model-viewer>

    </div>

    <!-- BOTONES -->
    <div class="cart-concern">
      <div class="cart-button d-flex justify-content-between align-items-center">

        <a href="#" class="btn btn-medium btn-black">
          Agregar
        </a>

        <a href="{{ route('single-product') }}" class="btn btn-medium btn-outline-black">
          Ver
        </a>

        <!-- ❤️ WISHLIST -->
        <a href="javascript:void(0)" class="wishlist-btn" onclick="toggleHeart(this)">
          <iconify-icon icon="mdi:heart-outline" class="heart-icon"></iconify-icon>
        </a>

      </div>
    </div>

    <!-- INFO -->
    <div class="d-flex justify-content-between mt-3">
      <h6 class="product-title">Mochila REGOP</h6>
      <p>$300</p>
    </div>

  </div>
</div>
<!-- .............................................................................................................................................. -->  
       <div class="col-md-4 col-lg-3 my-4">
  <div class="product-item">

    <!-- IMAGEN / MODELO 3D -->
    <div class="image-holder" style="height:260px;">

      <model-viewer
        src="models/Mochila DOKU SIN 541/MOCHILADOKU.glb"
        alt="Mochila DOKU 3D"
        camera-controls
        auto-rotate
        shadow-intensity="1"
        exposure="1"
        style="width:100%; height:100%;">

        <div slot="poster" class="d-flex justify-content-center align-items-center h-100">
          <iconify-icon icon="line-md:loading-twotone-loop" width="35"></iconify-icon>
        </div>

      </model-viewer>

    </div>

    <!-- BOTONES -->
    <div class="cart-concern">
      <div class="cart-button d-flex justify-content-between align-items-center">

        <a href="#" class="btn btn-medium btn-black">
          Agregar
        </a>

        <a href="{{ route('single-product') }}" class="btn btn-medium btn-outline-black">
          Ver
        </a>

        <!-- ❤️ WISHLIST -->
        <a href="javascript:void(0)" class="wishlist-btn" onclick="toggleHeart(this)">
          <iconify-icon icon="mdi:heart-outline" class="heart-icon"></iconify-icon>
        </a>

      </div>
    </div>

    <!-- INFO -->
    <div class="d-flex justify-content-between mt-3">
      <h6 class="product-title">Mochila DOKU</h6>
      <p>$300</p>
    </div>

  </div>
</div>
<!-- ...................................................................................................................... -->
        
         <div class="col-md-4 col-lg-3 my-4">
  <div class="product-item">

    <!-- IMAGEN / MODELO 3D -->
    <div class="image-holder" style="height:260px;">

      <model-viewer
        src="models/Mochila  NOYl sim 538/NOYl.glb"
        alt="Mochila NOYl en 3D"
        camera-controls
        auto-rotate
        shadow-intensity="1"
        exposure="1"
        style="width:100%; height:100%;">

        <div slot="poster" class="d-flex justify-content-center align-items-center h-100">
          <iconify-icon icon="line-md:loading-twotone-loop" width="35"></iconify-icon>
        </div>

      </model-viewer>

    </div>

    <!-- BOTONES -->
    <div class="cart-concern">
      <div class="cart-button d-flex justify-content-between align-items-center">

        <a href="#" class="btn btn-medium btn-black">
          Agregar
        </a>

        <a href="{{ route('nooyi') }}" class="btn btn-medium btn-outline-black">
          Ver
        </a>

        <!-- ❤️ WISHLIST -->
        <a href="javascript:void(0)" class="wishlist-btn" onclick="toggleHeart(this)">
          <iconify-icon icon="mdi:heart-outline" class="heart-icon"></iconify-icon>
        </a>

      </div>
    </div>

    <!-- INFO -->
    <div class="d-flex justify-content-between mt-3">
      <h6 class="product-title">Mochila NOOYl</h6>
      <p>$300</p>
    </div>

  </div>
</div>
<!-- ......................................................................................................................... -->
        <div class="col-md-4 col-lg-3 my-4">
  <div class="product-item">

    <!-- IMAGEN / MODELO 3D -->
    <div class="image-holder" style="height:260px;">

      <model-viewer
        src="models/Mochila Nuchter sin 532/NUCHTER.glb"
        alt="Mochila NUCHTER en 3D"
        camera-controls
        auto-rotate
        shadow-intensity="1"
        exposure="1"
        style="width:100%; height:100%;">

        <div slot="poster" class="d-flex justify-content-center align-items-center h-100">
          <iconify-icon icon="line-md:loading-twotone-loop" width="35"></iconify-icon>
        </div>

      </model-viewer>

    </div>

    <!-- BOTONES -->
    <div class="cart-concern">
      <div class="cart-button d-flex justify-content-between align-items-center">

        <a href="#" class="btn btn-medium btn-black">
          Agregar
        </a>

        <a href="{{ route('single-product') }}" class="btn btn-medium btn-outline-black">
          Ver
        </a>

        <!-- ❤️ WISHLIST -->
        <a href="javascript:void(0)" class="wishlist-btn" onclick="toggleHeart(this)">
          <iconify-icon icon="mdi:heart-outline" class="heart-icon"></iconify-icon>
        </a>

      </div>
    </div>

    <!-- INFO -->
    <div class="d-flex justify-content-between mt-3">
      <h6 class="product-title">Mochila NUCHTER</h6>
      <p>$300</p>
    </div>

  </div>
</div>

<!-- ............................................................................................................................................... -->
          <div class="col-md-4 col-lg-3 my-4">
  <div class="product-item">

    <!-- IMAGEN / MODELO 3D -->
    <div class="image-holder" style="height:260px;">

      <model-viewer
        src="models/Mochila Reiziger sin 920/Reiziger.glb"
        alt="Mochila REIZIGER en 3D"
        camera-controls
        auto-rotate
        shadow-intensity="1"
        exposure="1"
        style="width:100%; height:100%;">

        <div slot="poster" class="d-flex justify-content-center align-items-center h-100">
          <iconify-icon icon="line-md:loading-twotone-loop" width="35"></iconify-icon>
        </div>

      </model-viewer>

    </div>

    <!-- BOTONES -->
    <div class="cart-concern">
      <div class="cart-button d-flex justify-content-between align-items-center">

        <a href="#" class="btn btn-medium btn-black">
          Agregar
        </a>

        <a href="{{ route('single-product') }}" class="btn btn-medium btn-outline-black">
          Ver
        </a>

        <!-- ❤️ WISHLIST -->
        <a href="javascript:void(0)" class="wishlist-btn" onclick="toggleHeart(this)">
          <iconify-icon icon="mdi:heart-outline" class="heart-icon"></iconify-icon>
        </a>

      </div>
    </div>

    <!-- INFO -->
    <div class="d-flex justify-content-between mt-3">
      <h6 class="product-title">Mochila REIZIGER</h6>
      <p>$300</p>
    </div>

  </div>
</div>
<!-- ..............................................................................................................................................................-->       
        <div class="col-md-4 col-lg-3 my-4">
  <div class="product-item">

    <!-- IMAGEN / MODELO 3D -->
    <div class="image-holder" style="height:260px;">

      <model-viewer
        src="models/Mochila Maciez sin 536/MACIEZ.glb"
        alt="Mochila MACIEZ 15 en 3D"
        camera-controls
        auto-rotate
        shadow-intensity="1"
        exposure="1"
        style="width:100%; height:100%;">

        <div slot="poster" class="d-flex justify-content-center align-items-center h-100">
          <iconify-icon icon="line-md:loading-twotone-loop" width="35"></iconify-icon>
        </div>

      </model-viewer>

    </div>

    <!-- BOTONES -->
    <div class="cart-concern">
      <div class="cart-button d-flex justify-content-between align-items-center">

        <a href="#" class="btn btn-medium btn-black">
          Agregar
        </a>

        <a href="{{ route('single-product') }}" class="btn btn-medium btn-outline-black">
          Ver
        </a>

        <!-- ❤️ WISHLIST -->
        <a href="javascript:void(0)" class="wishlist-btn" onclick="toggleHeart(this)">
          <iconify-icon icon="mdi:heart-outline" class="heart-icon"></iconify-icon>
        </a>

      </div>
    </div>

    <!-- INFO -->
    <div class="d-flex justify-content-between mt-3">
      <h6 class="product-title">Mochila MACIEZ</h6>
      <p>$300</p>
    </div>

  </div>
</div>

<!-- ...................................................................................................................................................................-->
        <div class="col-md-4 col-lg-3 my-4">
  <div class="product-item">

    <!-- IMAGEN / MODELO 3D -->
    <div class="image-holder" style="height:260px;">

      <model-viewer
        src="models/Mochila Delag sin 535/DELAG.glb"
        alt="Mochila DELAG en 3D"
        camera-controls
        auto-rotate
        shadow-intensity="1"
        exposure="1"
        style="width:100%; height:100%;">

        <div slot="poster" class="d-flex justify-content-center align-items-center h-100">
          <iconify-icon icon="line-md:loading-twotone-loop" width="35"></iconify-icon>
        </div>

      </model-viewer>

    </div>

    <!-- BOTONES -->
    <div class="cart-concern">
      <div class="cart-button d-flex justify-content-between align-items-center">

        <a href="#" class="btn btn-medium btn-black">
          Agregar
        </a>

        <a href="{{ route('single-product') }}" class="btn btn-medium btn-outline-black">
          Ver
        </a>

        <!-- ❤️ WISHLIST -->
        <a href="javascript:void(0)" class="wishlist-btn" onclick="toggleHeart(this)">
          <iconify-icon icon="mdi:heart-outline" class="heart-icon"></iconify-icon>
        </a>

      </div>
    </div>

    <!-- INFO -->
    <div class="d-flex justify-content-between mt-3">
      <h6 class="product-title">Mochila DELAG</h6>
      <p>$300</p>
    </div>

  </div>
</div>

<!-- .......................................................................................................................................................-->
        <div class="d-flex justify-content-center mt-4">
    {{ $mochilas->links('pagination::bootstrap-5') }}
</div>


      </div>
    </div>
  </section>


 

  <div id="footer-bottom" class="bg-black">
    <hr class="m-0">
    <div class="container padding-medium pt-3">
      <div class="row mt-3">
        <div class="col-md-6 copyright">
          <p class="secondary-font">© 2025 Artevo. Reservados todos los derechos.</p>
        </div>
        <div class="col-md-6 text-md-end">
        </div>
      </div>
    </div>
    <button id="chatbot-btn" class="chatbot-btn">
        <span class="chatbot-icon"><i class="fas fa-tshirt"></i></span>
    </button>

    <div id="chatbot" class="chatbot">
        <div class="chatbot-header">
            <h3 style="color: white;">Artevo te ayuda!!</h3> <button id="close-chatbot" class="close-btn">❌</button>
        </div>
        <div class="chatbot-body" id="chat-body">
        </div>
        <div class="chatbot-footer">
            <input type="text" id="chat-input" placeholder="Escribe tu mensaje...">
            <button id="send-btn"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>
  </div>


  <script src="js/jquery-1.11.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe"
    crossorigin="anonymous"></script>
  <script src="{{ asset('js/plugins.js') }}"></script>
  <script src="{{ asset('js/script.js') }}"></script>

  <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
  
  <script>

  //boton de favoritos 
  function toggleHeart(btn) {
  const icon = btn.querySelector('.heart-icon');
  btn.classList.toggle('active');

  icon.setAttribute(
    'icon',
    btn.classList.contains('active') ? 'mdi:heart' : 'mdi:heart-outline'
  );
}
  
    function applyMode(mode) {
      const body = document.body;
      const icon = document.getElementById('mode-icon');
      const toggleBtn = document.querySelector('.toggle-btn');
      const toggleLink = document.getElementById('mode-toggle');

      if (mode === 'dark') {
        body.classList.add('dark-mode');
        if (icon) {
          icon.setAttribute('icon', 'line-md:moon-to-sun-transition');
        }
        if (toggleLink) {
          toggleLink.setAttribute('aria-label', 'Cambiar a Modo Claro');
        }
        if (toggleBtn) {
          toggleBtn.textContent = 'Modo Claro';
        }
        localStorage.setItem('colorMode', 'dark');
      } else {
        body.classList.remove('dark-mode');
        if (icon) {
          icon.setAttribute('icon', 'line-md:sun-to-moon-transition');
        }
        if (toggleLink) {
          toggleLink.setAttribute('aria-label', 'Cambiar a Modo Oscuro');
        }
        if (toggleBtn) {
          toggleBtn.textContent = 'Modo Oscuro';
        }
        localStorage.setItem('colorMode', 'light');
      }
    }

    /* Función llamada por el evento onclick del botón */
    function toggleMode() {
      const currentMode = document.body.classList.contains('dark-mode') ? 'light' : 'dark';
      applyMode(currentMode);
    }

    /* Aplicar el modo al cargar la página */
    document.addEventListener('DOMContentLoaded', () => {
      const storedMode = localStorage.getItem('colorMode');
      
      if (storedMode) {
        applyMode(storedMode);
      } else {
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        applyMode(prefersDark ? 'dark' : 'light');
      }
    });
  </script>

  <script>
    const chatbotBtn = document.getElementById('chatbot-btn');
    const chatbot = document.getElementById('chatbot');
    const closeChatbot = document.getElementById('close-chatbot');
    const chatInput = document.getElementById('chat-input');
    const chatBody = document.getElementById('chat-body');
    const sendBtn = document.getElementById('send-btn');

    let step = 0;
    let productoSeleccionado = "";
    let colorSeleccionado = "";

    // 🗣️ Función para narrar las respuestas
    const hablar = (mensaje) => {
        const voz = new SpeechSynthesisUtterance(mensaje);
        voz.lang = 'es-US'; // Español de México (latino)
        voz.rate = 1;
        

        // Seleccionar la voz específicamente si hay varias disponibles
        const voces = window.speechSynthesis.getVoices();
        // Buscar la voz que tenga 'mexico' o 'latino'
        const vozLatina = voces.find(v => v.lang === 'es-MX') || voces[0];
        voz.voice = vozLatina;

        window.speechSynthesis.speak(voz);
    };

    // Necesario cargar voces primero en algunos navegadores
    window.speechSynthesis.onvoiceschanged = () => {
        console.log(window.speechSynthesis.getVoices());
    };

    // 💬 Mostrar el chatbot
    chatbotBtn.addEventListener('click', () => {
        chatbot.style.display = 'block';
        setTimeout(() => {
            chatbot.classList.add('show');
            if (step === 0) {
                const hora = new Date().getHours();
                let saludo = "¡Hola!";
                if (hora < 12) saludo = "¡Buenos días!";
                else if (hora < 18) saludo = "¡Buenas tardes!";
                else saludo = "¡Buenas noches!";

                const mensaje = `${saludo} Soy Artevo, tu asistente virtual. ¿En qué te puedo ayudar hoy?`;
                mostrarMensaje(mensaje);
                step = 1;
            }
        }, 10);
    });

    // ❌ Cerrar el chatbot
    closeChatbot.addEventListener('click', () => {
        chatbot.classList.remove('show');
        setTimeout(() => {
            chatbot.style.display = 'none';
        }, 500);
    });

    // 💭 Función para mostrar mensajes
    const mostrarMensaje = (mensaje, isUser = false) => {
        const p = document.createElement('p');
        p.textContent = isUser ? `Tú: ${mensaje}` : mensaje;
        chatBody.appendChild(p);
        chatBody.scrollTop = chatBody.scrollHeight;
        if (!isUser) hablar(mensaje);
    };

    //  Lista de productos
    const productos = [
        { nombre: "Termo", precio: "$120" },
        { nombre: "Mochila", precio: "$180" },
        { nombre: "Vaso", precio: "$50" },
        { nombre: "Playera", precio: "$150" },
        { nombre: "Sudadera", precio: "$250" }
    ];

    // 🤖 Lógica de respuestas
    const responderAlUsuario = (mensaje) => {
        const texto = mensaje.toLowerCase();

        if (texto.includes("hola") || texto.includes("buenas")) {
            mostrarMensaje("¡Hola!  ¿Deseas conocer nuestros productos o saber algo sobre Artevo?");
            return;
        }

        if (texto.includes("horario")) {
            mostrarMensaje(" Nuestro horario es de lunes a sábado, de 9:00 a 18:00 horas.");
            return;
        }

        if (texto.includes("ubicación") || texto.includes("dónde")) {
            mostrarMensaje(" Nos encontramos en el centro de la ciudad, cerca de la plaza principal.");
            return;
        }

        if (texto.includes("contacto") || texto.includes("número")) {
            mostrarMensaje(" Puedes contactarnos al número 55-1234-5678 o por WhatsApp al mismo número.");
            return;
        }

        if (texto.includes("redes")) {
            mostrarMensaje("📱 Síguenos en Instagram y Facebook como @ArtevoStore.");
            return;
        }

        if (texto.includes("gracias") || texto.includes("ok")) {
            mostrarMensaje("¡De nada! Estoy aquí para ayudarte cuando quieras.");
            return;
        }

        if (texto.includes("producto") || texto.includes("tienes")) {
            let lista = "Estos son nuestros productos disponibles:\n";
            productos.forEach(p => {
                lista += `- ${p.nombre} (${p.precio})\n`;
            });
            mostrarMensaje(lista);
            mostrarMensaje("¿Cuál de estos productos te interesa?");
            step = 2;
            return;
        }

        // 🔄 Flujo de selección de producto y color
        if (step === 2) {
            const encontrado = productos.find(p => p.nombre.toLowerCase() === texto);
            if (encontrado) {
                productoSeleccionado = encontrado.nombre;
                mostrarMensaje(`Perfecto 🛍️ Has elegido un ${productoSeleccionado}. Su precio es ${encontrado.precio}. ¿De qué color lo quieres?`);
                step = 3;
            } else {
                mostrarMensaje("No reconocí ese producto 😅. Intenta escribir el nombre exacto de uno de la lista.");
            }
            return;
        }

        if (step === 3) {
            colorSeleccionado = mensaje;
            mostrarMensaje(`Genial 😄 Tu ${productoSeleccionado} de color ${colorSeleccionado} ha sido agregado al carrito virtual.`);
            mostrarMensaje("¿Deseas conocer otro producto o finalizar la consulta?");
            step = 4;
            return;
        }

        if (step === 4) {
            if (texto.includes("otro")) {
                mostrarMensaje("Perfecto 👌 ¿Qué otro producto te gustaría ver?");
                step = 2;
            } else {
                mostrarMensaje("¡Gracias por visitar Artevo! ❤️ Espero haberte ayudado.");
                step = 1;
            }
            return;
        }

        // Respuesta por defecto
        mostrarMensaje("No estoy seguro de haber entendido 😅. Puedes preguntarme por productos, horarios, contacto o ubicación.");
    };

    // ✉️ Envío de mensajes
    sendBtn.addEventListener('click', () => {
        const mensajeUsuario = chatInput.value.trim();
        if (mensajeUsuario) {
            mostrarMensaje(mensajeUsuario, true);
            chatInput.value = "";
            responderAlUsuario(mensajeUsuario);
        }
    });

    // Enter = enviar
    chatInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            sendBtn.click();
        }
    });

    function toggleHeart(btn){
  btn.classList.toggle("active");

  const icon = btn.querySelector("iconify-icon");

  if(btn.classList.contains("active")){
    icon.setAttribute("icon","mdi:heart");
  }else{
    icon.setAttribute("icon","mdi:heart-outline");
  }
}
  </script>

</body>
</html>