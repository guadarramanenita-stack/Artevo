<!DOCTYPE html>
<html lang="es">

<head>
  <title>Artevo </title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="format-detection" content="telephone=no">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="author" content="">
  <meta name="keywords" content="">
  <meta name="description" content="">
</head>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
<!--Chat bot-->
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

 :root {
  /* Modo Claro (Valores por defecto) */
  --body-bg-color: #E6DECC; /* Fondo un poco más claro */
  --text-color: #3E362E;
  --link-color: #000000;
  --navbar-link-color: #000000; /* Color de enlaces de la barra de navegación en modo claro */
  --navbar-bg: #D8CFBC !important; /* Barra de navegación */

}

.dark-mode {
  --body-bg-color: #000000;
  --text-color: #ffffff;
  --link-color: #ffffff;
  --navbar-link-color: #ffffff;
  --navbar-bg: #000000 !important;
  
}

/* ---------------------------------------------------------------------- */
/* --- Aplicación de Variables a Estilos Generales --- */
/* ---------------------------------------------------------------------- */

body {
  background-color: var(--body-bg-color);
  color: var(--text-color);
  transition: background-color 0.3s ease, color 0.3s ease;
}

/* Estilo para todo el texto dentro del body (incluyendo títulos y párrafos) */


/* Ajuste de color para enlaces para que respeten la variable general */
a:not(.btn) {
  color: var(--link-color);
}

/* Navbar: Es posible que necesites más selectores aquí para tu estructura específica */
.navbar {
  background-color: var(--body-bg-color); /* Fondo del navbar se adapta */
  border-bottom: 1px solid var(--text-color, #4c977c); /* Opcional: un borde que cambia */
  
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
  background: linear-gradient(135deg, #25D366 0%, #498f87 100%);
  color: white;
  border-radius: 12px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.18);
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
  box-shadow: 0 14px 28px rgba(0,0,0,0.24);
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
  #wa-floating svg { width: 22px; height: 22px; }
}

/* versión "discreta" si quieres escala de grises en ciertos modos (opcional) */
body.grayscale #wa-floating {
  filter: grayscale(100%) contrast(90%);
}

  /* Estilos para el icono flotante de WhatsApp */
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
  box-shadow: 0 8px 20px rgba(0,0,0,0.18);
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
  box-shadow: 0 14px 28px rgba(0,0,0,0.24);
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
  #wa-floating svg { width: 22px; height: 22px; }
}

/* versión "discreta" si quieres escala de grises en ciertos modos (opcional) */
body.grayscale #wa-floating {
  filter: grayscale(100%) contrast(90%);
}
/* Estilos generales para el chatbot */
        .chatbot-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #000000; /* Color del boton */
            color: rgb(0, 0, 0);
            border: none;
            padding: 18px;
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            font-size: 24px;
            cursor: pointer;
            z-index: 1001;
            transition: transform 0.3s ease-in-out;
        }

        /* Color de selección del botón */
        .chatbot-btn:hover {
            background-color: #004600;
            transform: scale(1.1);
        }

        /* Ícono dentro del botón */
        .chatbot-icon {
            font-size: 20px;
        }

        /* Estilos para el chatbot */
        #chatbot {
            display: none; /* Inicialmente oculto */
            position: fixed;
            bottom: 80px;
            right: 20px;
            width: 350px;
            max-height: 500px;
            background-color: #fff;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            border-radius: 15px;
            z-index: 1000;
            overflow-y: auto;
            transform: translateY(50px);
            opacity: 0;
            transition: transform 0.5s ease-in-out, opacity 0.5s ease-in-out;
        }

        #chatbot.show {
            transform: translateY(0);
            opacity: 1;
        }

        /* Estilos para el encabezado del chatbot */
        .chatbot-header {
            background-color: #000000;
            color: white;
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
            color: white;
            font-size: 20px;
            cursor: pointer;
        }

        /* Estilos para el cuerpo del chatbot */
        .chatbot-body {
            padding: 15px;
            color: #000000; /* Color negro para todo el cuerpo del chatbot */
            font-size: 14px;
            overflow-y: auto;
        }

        .chatbot-footer {
            padding: 10px;
            background-color: #f7f7f7;
            display: flex;
            justify-content: space-between;
            border-radius: 0 0 15px 15px;
        }

        #chat-input {
            width: 80%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 25px;
            font-size: 14px;
        }

        /* Color de boton de enviar */
        #send-btn {
            background-color: #000000;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
        }

        #send-btn:hover {
            background-color: #000000;
        }

        /* Estilo específico para el mensaje de saludo */
        #chatbot-message {
            color: #000000; /* Texto en negro */
        }

        /* Nuevas reglas para asegurarse de que las preguntas y respuestas sean en color negro */
        #chatbody p {
            color: black; /* Asegura que las preguntas y respuestas sean negras */
        }


/* CONTENEDOR PRINCIPAL */
.mega-menu {
  position: static;
}

/* PANEL GRANDE */
.mega-content {
  position: absolute;
  left: 0;
  top: 100%;
  width: 100%;
  background: #fff;
  display: none;
  padding: 30px 60px;
  box-shadow: 0 10px 30px rgba(0,0,0,.1);
  z-index: 999;
}

/* MOSTRAR AL HOVER */
.mega-menu:hover .mega-content {
  display: flex;
}

/* COLUMNAS */
.mega-column {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 12px;
}

/* LINKS */
.mega-column a {
  display: flex;
  align-items: center;
  gap: 10px;
  color: var(--text-color);
  font-size: 14px;
  text-decoration: none;
}

.mega-column a:hover {
  color: #ff3b3b;
}

/* ICONOS */
.mega-column .icon {
  font-size: 18px;
}
/* NAVBAR SIEMPRE CON SU COLOR */
.navbar,
.navbar.fixed-top,
.navbar.sticky,
.header-scrolled,
.header,
.main-menu {
  background-color: var(--navbar-bg) !important;
  transition: background-color 0.3s ease;
}
.navbar * {
  color: var(--navbar-link-color) !important;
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
            <span class="text-body-secondary">$120</span>
          </li>
          <li class="list-group-item d-flex justify-content-between lh-sm">
            <div>
              <h6 class="my-0">Mochila</h6>
              <small class="text-body-secondary">Breve descripción</small>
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

          <img src="images/LOGO_SHAILA-01[1].png" alt="logo" class="img-fluid" width="100" height="100">
      </a>
    </div>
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
              <a href="{{ url('/') }}" class="nav-link mx-2 active">Inicio</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link mx-2 dropdown-toggle" role="button" id="pages" data-bs-toggle="dropdown"
                aria-expanded="false">Páginas</a>
              <ul class="dropdown-menu" aria-labelledby="pages">
                <li>
                 <a href="{{ route('about') }}" class="dropdown-item">Acerca de nosotros</a>
                </li>
                <li>
                 <a href="{{ route('shop') }}" class="dropdown-item">Tienda</a>
                </li>
                <li><a href="{{ route('productos') }}" class="dropdown-item">Producto</a></li>
                </li>
                <!--Cambiar carrito por otra cosa-->
               <li><a href="{{ route('cart') }}" class="dropdown-item">Carro</a></li>
                </li>
                <li><a href="{{route('wishlist')}}" class="dropdown-item">Lista de deseos</a>
                </li>
                <li><a href="{{route('checkout')}}"" class="dropdown-item">Compra en línea </a>
                </li>
                <li><a href="{{route('blog')}}" class="dropdown-item">Blog</a></li>
                <li><a href="{{route('single-post')}}" class="dropdown-item">Publicación única</a>
                </li>
                <li><a href="{{route('contact')}}" class="dropdown-item">Contacto</a>
                </li>
                <li><a href="{{route('faqs')}}"class="dropdown-item">FAQs</a>
                </li>
                <li><a href="{{route('account')}}" class="dropdown-item">Cuenta</a>
                </li>
                <!-- Aquí veremos que nos puede llegar a hacer falta y se agregara en estos apartados-->
                
              </ul>
            </li>
            <li class="nav-item">
              <a href="{{ route('shop') }}" class="nav-link mx-2">Tienda</a>
            </li>
            <li class="nav-item">
              <a href="{{route('single-product')}}" class="nav-link mx-2">Personalizados</a>
            </li>


            <li class="nav-item mega-menu">
  

 
</li>
<script>
  document.querySelectorAll('.nav-item.dropdown').forEach(function (dropdown) {
    dropdown.addEventListener('mouseenter', function () {
      let menu = this.querySelector('.dropdown-menu');
      let toggle = this.querySelector('.dropdown-toggle');
      menu.classList.add('show');
      toggle.classList.add('show');
    });

    dropdown.addEventListener('mouseleave', function () {
      let menu = this.querySelector('.dropdown-menu');
      let toggle = this.querySelector('.dropdown-toggle');
      menu.classList.remove('show');
      toggle.classList.remove('show');
    });
  });
</script>









            
            <li class="nav-item">
            </li>
          </ul>

          <div class="d-none d-lg-flex align-items-end">
            <ul class="d-flex justify-content-end list-unstyled m-0">
              <li>
                <a href="{{route('account')}}l" class="mx-3">
                  <iconify-icon icon="healthicons:person" class="fs-4"></iconify-icon>
                </a>
              </li>
              <li>
                <a href="{{route('wishlist')}}" class="mx-3">
                  <iconify-icon icon="mdi:heart" class="fs-4"></iconify-icon>
                </a>
              </li>
              
              <li>
                <a href="htm" id="mode-toggle" class="mx-3" aria-label="Cambiar modo de visualización">
                  <iconify-icon icon="line-md:sun-to-moon-transition" class="fs-4"></iconify-icon>
                </a>
              </li>

       

             <li>
    <a href="{{ route('cart') }}" class="mx-3" aria-label="Carrito de compras">
        <iconify-icon icon="lucide:shopping-cart" class="fs-4"></iconify-icon>
    </a>
</li>
       <!-- >>> CONTENEDOR DE UTILIDADES (SIEMPRE VISIBLE) <<< -->
        <!-- Mantenemos el botón de Modo Oscuro fuera del colapso del menú principal -->
        <ul class="d-flex align-items-center list-unstyled m-0">
          <!-- Este es el botón de Modo Oscuro/Claro que ahora SIEMPRE está visible -->
          <li>
            <a href="#" id="mode-toggle" class="mx-3 d-flex align-items-center" aria-label="Cambiar a Modo Oscuro">
              <!-- Se añade id="mode-icon" para que el script pueda cambiar el icono -->
              <iconify-icon id="mode-icon" icon="line-md:sun-to-moon-transition" class="fs-4"></iconify-icon>
              <!-- El botón de texto lo ocultamos en móvil para que solo se vea el ícono y lo mostramos en PC -->
              <button class="toggle-btn d-none d-lg-inline" onclick="toggleMode()"> Cambiar Modo</button>
            </a>
          </li>
          <!-- Otros íconos de utilidad que puedas tener (carrito, etc.) -->
        </ul>
        <!-- >>> FIN DE CONTENEDOR DE UTILIDADES <<< -->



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
                <!-- Se añade id="mode-icon" para que el script pueda cambiar el icono -->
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

  <section id="hero" style="background-image:url(images/banner-img1.jpg);">
    <div class="container padding-large">
      <div class="row">
        <div class="col-md-6 col-lg-5 offset-md-2 text-center bg-black p-5">
          <h2 class="display-1 banner-text text-uppercase text-white mt-3">Artevo</h2>
          <p class="text-uppercase text-white mb-4">Venta de artículos promocionales</p>
          <a href="{{route('productos')}}" class="btn btn-outline-light btn-wrap">
            Comenzar Compras <i class="icon icon-arrow-io fs-5 align-text-bottom"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

  <section id="service" class="padding-medium">
    <div class="container">
      <div class="row g-md-5 pt-4">
        <div class="col-md-3 my-3">
          <div class="card">
            <div>
              <iconify-icon class="service-icon text-primary fs-2" icon="ci:shopping-cart-02"></iconify-icon>
            </div>
            <h4 class="py-2 m-0">Entrega gratuita</h3>
              <div class="card-text">
                <p class="blog-paragraph fs-6">No se que poner jaja.</p>
              </div>
          </div>
        </div>
        <div class="col-md-3 my-3">
          <div class="card">
            <div>
              <iconify-icon class="service-icon text-primary fs-2" icon="tdesign:secured"></iconify-icon>
            </div>
            <h4 class="py-2 m-0">Pago 100% seguro</h3>
              <div class="card-text">
                <p class="blog-paragraph fs-6">Todos sus pagos protegidos.</p>
              </div>
          </div>
        </div>
        <div class="col-md-3 my-3">
          <div class="card">
            <div>
              <iconify-icon class="service-icon text-primary fs-2" icon="la:award"></iconify-icon>
            </div>
            <h4 class="py-2 m-0">Garantía de calidad</h3>
              <div class="card-text">
                <p class="blog-paragraph fs-6">Garantías.</p>
              </div>
          </div>
        </div>
        <div class="col-md-3 my-3">
          <div class="card">
            <div>
              <iconify-icon class="service-icon text-primary fs-2" icon="solar:dollar-outline"></iconify-icon>
            </div>
            <h4 class="py-2 m-0">Oferta diaria</h3>
              <div class="card-text">
                <p class="blog-paragraph fs-6">Ofertas destacadas del día.</p>
              </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <section id="new-arrival" class="product-store">
    <div class="container">
      <h2 class="display-5 fw-light text-uppercase text-center mb-5">Recién llegados</h2>
      <div class="row">
        <div class="col-md-6 col-lg-3 my-4">
          <div class="product-item">
            <div class="image-holder" style="width: 250px; height: 35Opx;">
              <img src="images/TMPS-261-V.jpg" alt="Books" class="product-image img-fluid">
            </div>
            <div class="cart-concern">
              <div class="cart-button d-flex justify-content-between align-items-center">
                <!-- METER OTRA COSA DISTITNTA A UN CARRITO-->
                <a href="#" class="btn-wrap cart-link d-flex align-items-center text-capitalize fs-6 ">agregar al carrito<i
                    class="icon icon-arrow-io pe-1"></i>
                </a>
                <a href="{{route ('single-product')}}" class="view-btn">
                  <i class="icon icon-screen-full"></i>
                </a>
                //falta arreglar
                <a href="#" class="wishlist-btn">
                  <i class="icon icon-heart"></i>
                </a>
                //-----------------------
              </div>
            </div>
            <div class="product-detail d-flex justify-content-between align-items-center mt-4">
              <h4 class="product-title mb-0">
                <a href="{{route ('single-product')}}">Termo</a>
              </h4>
              <p class="m-0 fs-5 fw-normal">$300.00</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 my-4">
          <div class="z-1 position-absolute rounded-3 m-3 px-3 border border-dark-subtle">
            New
          </div>
          <div class="product-item">
            <div class="image-holder">
              <img src="images/SIN-531-N_1.jpg" alt="Books" class="product-image img-fluid">
            </div>
            <div class="cart-concern">
              <div class="cart-button d-flex justify-content-between align-items-center">
                <a href="#" class="btn-wrap cart-link d-flex align-items-center text-capitalize fs-6 ">agregar al carrito<i
                    class="icon icon-arrow-io pe-1"></i>
                </a>
                <a href="{{route('single-product')}}" class="view-btn">
                  <i class="icon icon-screen-full"></i>
                </a>
                <a href="#" class="wishlist-btn">
                  <i class="icon icon-heart"></i>
                </a>
              </div>
            </div>
            <div class="product-detail d-flex justify-content-between align-items-center mt-4">
              <h4 class="product-title mb-0">
                <a href="{{route ('single-product')}}">Mochila</a>
              </h4>
              <p class="m-0 fs-5 fw-normal">$550</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 my-4">
          <div class="product-item">
            <div class="image-holder">
              <img src="images/CEL-070.jpg" alt="Books" class="product-image img-fluid">
            </div>
            <div class="cart-concern">
              <div class="cart-button d-flex justify-content-between align-items-center">
                <a href="#" class="btn-wrap cart-link d-flex align-items-center text-capitalize fs-6 ">agregar al carrito <i
                    class="icon icon-arrow-io pe-1"></i>
                </a>
                <a href="{{route('single-product')}}" class="view-btn">
                  <i class="icon icon-screen-full"></i>
                </a>
                <a href="#" class="wishlist-btn">
                  <i class="icon icon-heart"></i>
                </a>
              </div>
            </div>
            <div class="product-detail d-flex justify-content-between align-items-center mt-4">
              <h4 class="product-title mb-0">
                <a href="{{('single-product')}}">Soporte de celular</a>
              </h4>
              <p class="m-0 fs-5 fw-normal">$100.00</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 my-4">
          <div class="z-1 position-absolute rounded-3 m-3 px-3 border border-dark-subtle">
            Sale
          </div>
          <div class="product-item">
            <div class="image-holder">
              <img src="images/AGSP-026-G_3.jpg" alt="Books" class="product-image img-fluid">
            </div>
            <div class="cart-concern">
              <div class="cart-button d-flex justify-content-between align-items-center">
                <a href="#" class="btn-wrap cart-link d-flex align-items-center text-capitalize fs-6 ">agregar al carrito <i
                    class="icon icon-arrow-io pe-1"></i>
                </a>
                <a href="single-product" class="view-btn">
                  <i class="icon icon-screen-full"></i>
                </a>
                <a href="#" class="wishlist-btn">
                  <i class="icon icon-heart"></i>
                </a>
              </div>
            </div>
            <div class="product-detail d-flex justify-content-between align-items-center mt-4">
              <h4 class="product-title mb-0">
                <a href="{{route('single-product')}}">Agenda</a>
              </h4>
              <p class="m-0 fs-5 fw-normal">$150.00</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 my-4">
          <div class="product-item">
            <div class="image-holder">
              <img src="images/TAZ-068-P_2.jpg" alt="Books" class="product-image img-fluid">
            </div>
            <div class="cart-concern">
              <div class="cart-button d-flex justify-content-between align-items-center">
                <a href="#" class="btn-wrap cart-link d-flex align-items-center text-capitalize fs-6 ">agregar al carrito <i
                    class="icon icon-arrow-io pe-1"></i>
                </a>
                <a href="{{route('single-product')}}" class="view-btn">
                  <i class="icon icon-screen-full"></i>
                </a>
                <a href="#" class="wishlist-btn">
                  <i class="icon icon-heart"></i>
                </a>
              </div>
            </div>
            <div class="product-detail d-flex justify-content-between align-items-center mt-4">
              <h4 class="product-title mb-0">
                <a href="{{route('single-product')}}">Taza moderna</a>
              </h4>
              <p class="m-0 fs-5 fw-normal">$80.00</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 my-4">
          <div class="product-item">
            <div class="image-holder">
              <img src="images/KTC-026-N.jpg" alt="Books" class="product-image img-fluid">
            </div>
            <div class="cart-concern">
              <div class="cart-button d-flex justify-content-between align-items-center">
                <a href="#" class="btn-wrap cart-link d-flex align-items-center text-capitalize fs-6 ">agregar al carrito <i
                    class="icon icon-arrow-io pe-1"></i>
                </a>
                <a href="{{route('single-product')}}" class="view-btn">
                  <i class="icon icon-screen-full"></i>
                </a>
                <a href="#" class="wishlist-btn">
                  <i class="icon icon-heart"></i>
                </a>
              </div>
            </div>
            <div class="product-detail d-flex justify-content-between align-items-center mt-4">
              <h4 class="product-title mb-0">
                <a href="{{route('single-product')}}">Mandil</a>
              </h4>
              <p class="m-0 fs-5 fw-normal">$600.00</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 my-4">
          <div class="product-item">
            <div class="z-1 position-absolute rounded-3 m-3 px-3 border border-dark-subtle">
              Sold
            </div>
            <div class="image-holder">
              <img src="images/DAM-901-D_7.jpg" alt="Books" class="product-image img-fluid">
            </div>
            <div class="cart-concern">
              <div class="cart-button d-flex justify-content-between align-items-center">
                <a href="#" class="btn-wrap cart-link d-flex align-items-center text-capitalize fs-6 ">agregar al carrito <i
                    class="icon icon-arrow-io pe-1"></i>
                </a>
                <a href="{{ route('single-product') }}" class="view-btn">
                  <i class="icon icon-screen-full"></i>
                </a>
                <a href="#" class="wishlist-btn">
                  <i class="icon icon-heart"></i>
                </a>
              </div>
            </div>
            <div class="product-detail d-flex justify-content-between align-items-center mt-4">
              <h4 class="product-title mb-0">
                <a href="{{route( 'single-product')}}">Collar para dama</a>
              </h4>
              <p class="m-0 fs-5 fw-normal">$200.00</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 my-4">
          <div class="product-item">
            <div class="image-holder">
              <img src="images/DAM-060.jpg" alt="Books" class="product-image img-fluid">
            </div>
            <div class="cart-concern">
              <div class="cart-button d-flex justify-content-between align-items-center">
                <a href="#" class="btn-wrap cart-link d-flex align-items-center text-capitalize fs-6 ">agregar al carrito<i
                    class="icon icon-arrow-io pe-1"></i>
                </a>
                <a href="{{route('single-product')}}" class="view-btn">
                  <i class="icon icon-screen-full"></i>
                </a>
                <a href="#" class="wishlist-btn">
                  <i class="icon icon-heart"></i>
                </a>
              </div>
            </div>
            <div class="product-detail d-flex justify-content-between align-items-center mt-4">
              <h4 class="product-title mb-0">
                <a href="">Secadora</a>
              </h4>
              <p class="m-0 fs-5 fw-normal">$1500.00</p>
            </div>
          </div>
        </div>
      </div>
      <div class="text-center mt-5 pt-4">
  <a href="{{ route('productos') }}" class="btn btn-dark rounded-3">Ver Todos los Productos</a>
</div>


  <section id="category" class="padding-medium">
    <div class="container-fluid">
      <div class="row px-md-5">

            <div class="row justify-content-center">

      <!-- 👜 Mochilas -->
      <div class="col-md-3 mb-4">
        <a href="{{route('mochilas')}}" class="d-block">
          <div class="product-frame">
            <img src="images/models/portada.jpg" alt="Mochilas" class="product-img rounded-4 shadow-sm">
          </div>
        </a>
        <div class="mt-3">
          <h5 class="text-uppercase text-dark">Mochilas</h5>
        </div>
      </div>

      <!-- ☕ Termos -->
      <div class="col-md-3 mb-4">
        <a href="{{ route('termos') }}" class="d-block">
          <div class="product-frame">
            <img src="images/termos/PORTADA.jpg" alt="Termos" class="product-img rounded-4 shadow-sm">
          </div>
        </a>
        <div class="mt-3">
          <h5 class="text-uppercase text-dark">Termos</h5>
        </div>
      </div>

      <!-- 👜 Bolsas -->
      <div class="col-md-3 mb-4">
        <a href="{{route ('bolsas')}}" class="d-block">
          <div class="product-frame">
            <img src="images/bolsas/Bolsas_2.jpg" alt="Bolsas" class="product-img rounded-4 shadow-sm">
          </div>
        </a>
        <div class="mt-3">
          <h5 class="text-uppercase text-dark">Bolsas</h5>
        </div>
      </div>

      <!-- 🖊️ Bolígrafos -->
      <div class="col-md-3 mb-4">
        <a href="{{ route('boligrafos') }}" class="d-block">
          <div class="product-frame">
            <img src="images/boligrafos/boligrafos_5.jpg" alt="Bolígrafos" class="product-img rounded-4 shadow-sm">
          </div>
        </a>
        <div class="mt-3">
          <h5 class="text-uppercase text-dark">Bolígrafos</h5>
        </div>
      </div>

      <!-- 📓 Libretas -->
      <div class="col-md-3 mb-4">
        <a href="{{route ('libretas')}}" class="d-block">
          <div class="product-frame">
            <img src="images/libretas y carpetas/libretas_3.jpg" alt="Libretas" class="product-img rounded-4 shadow-sm">
          </div>
        </a>
        <div class="mt-3">
          <h5 class="text-uppercase text-dark">Libretas y Carpetas</h5>
        </div>
      </div>

  
      <!-- 🔧 Herramientas -->
      <div class="col-md-3 mb-4">
        <a href="{{ route('herramientas') }}" class="d-block">
          <div class="product-frame">
            <img src="images/herramientas/herramientas_4.jpg" alt="Herramientas" class="product-img rounded-4 shadow-sm">
          </div>
        </a>
        <div class="mt-3">
          <h5 class="text-uppercase text-dark">Herramientas</h5>
        </div>
      </div>

      <!-- 🧊 Hieleras y loncheras -->
      <div class="col-md-3 mb-4">
        <a href="{{route('hieleras')}}" class="d-block">
          <div class="product-frame">
            <img src="images/hieleras y loncheras/Hieleras_2.jpg" alt="Hieleras y Loncheras" class="product-img rounded-4 shadow-sm">
          </div>
        </a>
        <div class="mt-3">
          <h5 class="text-uppercase text-dark">Hieleras y Loncheras</h5>
        </div>
      </div>

      <!-- 🧢 Gorras y sombreros -->
      <div class="col-md-3 mb-4">
        <a href="{{route('gorras')}}" class="d-block">
          <div class="product-frame">
            <img src="images/gorras y sombreros/gorras-y-sombreros_1.jpg" alt="Gorras y Sombreros" class="product-img rounded-4 shadow-sm">
          </div>
        </a>
        <div class="mt-3">
          <h5 class="text-uppercase text-dark">Gorras y Sombreros</h5>
        </div>
      </div>

      <!-- 💾 USB -->
      <div class="col-md-3 mb-4">
        <a href="{{route('usb')}}" class="d-block">
          <div class="product-frame">
            <img src="images/usb/usb_3.jpg" alt="USB" class="product-img rounded-4 shadow-sm">
          </div>
        </a>
        <div class="mt-3">
          <h5 class="text-uppercase text-dark">USB</h5>
        </div>
      </div>

      <!-- 🧴 Cilíndricos de plástico -->
      <div class="col-md-3 mb-4">
        <a href="{{route('cilindros')}}" class="d-block">
          <div class="product-frame">
            <img src="images/cilindricos/cilindros_3.jpg" alt="Cilíndricos de Plástico" class="product-img rounded-4 shadow-sm">
          </div>
        </a>
        <div class="mt-3">
          <h5 class="text-uppercase text-dark">Cilíndricos de Plástico</h5>
        </div>
      </div>

      <!-- 🎒 Maletas -->
      <div class="col-md-3 mb-4">
        <a href="{{route ('maletas')}}" class="d-block">
          <div class="product-frame">
            <img src="images/maletas/maletas_2.jpg" alt="Maletas" class="product-img rounded-4 shadow-sm">
          </div>
        </a>
        <div class=" mt-3">
          <h5 class="text-uppercase text-dark">Maletas</h5>
        </div>
      </div>

      <!-- 🔊 Bocinas -->
      <div class="col-md-3 mb-4">
        <a href="{{ route('bocinas') }}" class="d-block">
          <div class="product-frame">
            <img src="images/bocinas/audio_1.jpg" alt="Bocinas" class="product-img rounded-4 shadow-sm">
          </div>
        </a>
        <div class="mt-3">
          <h5 class="text-uppercase text-dark">Bocinas</h5>
        </div>
      </div>

      <!-- 👜 Prendas-->
      <div class="col-md-3 mb-4">
        <a href="{{route('Prendas')}}" class="d-block">
          <div class="product-frame">
            <img src="images/prendas/latinmafia.jpg" alt="Prendas" class="product-img rounded-4 shadow-sm">
          </div>
        </a>
        <div class="mt-3">
          <h5 class="text-uppercase text-dark">Prendas</h5>
        </div>
      </div>
    </div>
  </div>
</section>


<style>
.product-frame {
  width: 230px;
  height: 230px;
  margin: 0 auto;
  overflow: hidden;
  border-radius: 20px;
  box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.product-frame:hover {
  transform: scale(1.05);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
}

.product-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 20px;
}

h2 {
  letter-spacing: 2px;
  color: #333;
}

section {
  background-color: #f8f9fa;
}



</style>
      
  <section id="register" style="background-image:url(images/background-img.jpg);">
    <div class="container padding-medium">
      <div class="row banner-content align-items-center">
        <div class="col-md-4 offset-md-1">
          <h2 class="register-text text-white mt-3">Obten <span> <em>20% descuento</em> </span> en tu primera compra</h2>
          <p class="mb-4">Suscríbete a nuestro boletín y no te pierdas ninguna oferta.</p>
        </div>
        <div class="col-md-4 offset-md-1">
          <form>
            <div class="mb-3">
              <input type="email" class="form-control form-control-lg rounded-3" name="email" id="email"
                placeholder="Enter Your Email Address">
            </div>
            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-dark btn-lg rounded-3">Regístrelo ahora</button>
            </div>
          </form>
        </div>

      </div>
    </div>
  </section>

  <footer id="footer" class="bg-black">
    <div class="container padding-medium pt-5">
      <div class="row mt-5">
        <div class="col-md-4 offset-md-1">
          <div class="footer-menu">
            <img src="images/logo-dark.png" alt="logo">
            <div class="social-links mt-4">
              <ul class="d-flex list-unstyled gap-3">
                <li class="social">
                  <a href="#">
                    <iconify-icon class="social-icon fs-5 text-white me-4" icon="ri:facebook-fill"></iconify-icon>
                  </a>
                </li>
                <li class="social">
                  <a href="#">
                    <iconify-icon class="social-icon fs-5 text-white me-4" icon="ri:twitter-fill"></iconify-icon>
                  </a>
                </li>
                <li class="social">
                  <a href="#">
                    <iconify-icon class="social-icon fs-5 text-white me-4" icon="ri:pinterest-fill"></iconify-icon>
                  </a>
                </li>
                <li class="social">
                  <a href="#">
                    <iconify-icon class="social-icon fs-5 text-white me-4" icon="ri:instagram-fill"></iconify-icon>
                  </a>
                </li>
                <li class="social">
                  <a href="#">
                    <iconify-icon class="social-icon fs-5 text-white me-4" icon="ri:youtube-fill"></iconify-icon>
                  </a>
                </li>

              </ul>
            </div>
          </div>
        </div>
        <div class="col-md-2">
          <div class="footer-menu">
            <!-- WhatsApp floating icon - colocar antes de </body> -->
<a
  id="wa-floating"
  href="https://wa.me/525646002581?text=Hola%20😊,%20te%20contacto%20desde%20la%20web"
  target="_blank"
  rel="noopener noreferrer"
  aria-label="Abrir chat de WhatsApp"
>
  <!-- SVG de WhatsApp -->
  <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false">
    <path d="M20.52 3.48A11.88 11.88 0 0 0 12 0C5.373 0 .063 5.31.063 11.94c0 2.11.55 4.17 1.6 5.98L0 24l6.34-1.65a11.91 11.91 0 0 0 5.66 1.45h.01c6.63 0 11.94-5.31 11.94-11.94 0-3.19-1.25-6.18-3.42-8.18zM12 21.6c-1.84 0-3.64-.5-5.2-1.46l-.37-.22-3.76.98.99-3.66-.24-.38A9.03 9.03 0 0 1 2.94 11.94C2.94 7.03 7.09 2.88 12 2.88c2.98 0 5.79 1.17 7.88 3.29a10.9 10.9 0 0 1 3.12 7.77c.01 5-4.05 9.86-9.99 9.66z"/>
    <path d="M17.2 14.12c-.26-.13-1.54-.76-1.78-.85-.24-.08-.41-.13-.58.13-.17.26-.66.85-.81 1.03-.15.17-.3.18-.56.06-.26-.13-1.1-.4-2.1-1.31-.78-.7-1.3-1.56-1.45-1.82-.15-.26-.02-.4.11-.53.11-.11.26-.29.39-.44.13-.15.17-.26.26-.43.09-.17.04-.32-.02-.45-.06-.12-.58-1.4-.8-1.93-.21-.5-.43-.43-.58-.44l-.5-.01c-.17 0-.45.06-.69.32-.24.26-.92.9-.92 2.2 0 1.29.94 2.54 1.07 2.72.13.17 1.85 2.8 4.48 3.92 3.13 1.36 3.13.91 3.69.85.13-.02.99-.4 1.13-.79.13-.39.13-.72.09-.79-.04-.07-.14-.11-.3-.18z"/>
  </svg>
</a>


            <h6 class="text-uppercase fw-bold text-white mb-4">Enlaces rápidos</h6>
            <ul class="menu-list list-unstyled">
              <li class="menu-item">
                <a href="{{ url('/') }}" class="footer-link">Inicio</a>
              </li>
              <li class="menu-item">
                <a href="{{route('sobreno')}}" class="footer-link">Sobre nosotros</a>
              </li>
              <li class="menu-item">
                <a href="{{ route('oferta') }}" class="footer-link">Oferta </a>
              </li>
              <li class="menu-item">
                <a href="{{ route('servicio') }}" class="footer-link">Servicios</a>
              </li>
              <li class="menu-item">
                <a href="{{ route('contact') }}" class="footer-link">Contacta con nosotros</a>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-md-2">
          <div class="footer-menu">
            <h6 class="text-uppercase fw-bold text-white mb-4">Acerca de</h6>
            <ul class="menu-list list-unstyled">
              <li class="menu-item">
                <a href="{{ route('funcion') }}" class="footer-link">Cómo funciona</a>
              </li>
              <li class="menu-item">
                <a href="{{route('paquetes')}}" class="footer-link">Nuestros Paquetes</a>
              </li>
              <li class="menu-item">
                <a href="{{ route('promo') }}" class="footer-link">promociones</a>
              </li>
              <li class="menu-item">
                <a href="{{route('recomendaciones')}}" class="footer-link">Recomendar a un amigo</a>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-md-2">
          <div class="footer-menu">
            <h6 class="text-uppercase fw-bold text-white mb-4">Centro de ayuda</h6>
            <ul class="menu-list list-unstyled">
              <li class="menu-item">
                <a href="{{ route('pagos') }}" class="footer-link">Pagos</a>
              </li>
              <li class="menu-item">
                <a href="{{ route('envio') }}" class="footer-link">Envío</a>
              </li>
              <li class="menu-item">
                <a href="{{ route('devolucion') }}" class="footer-link">Devolución de productos </a>
              </li>
              <li class="menu-item">
                <a href="{{ route('faqs') }}" class="footer-link">FAQs</a>
              </li>
              <li class="menu-item">
                <a href="{{ route('checkout') }}" class="footer-link">Checkout</a>
              </li>
              <li class="menu-item">
                <a href="{{ route('otros') }}" class="footer-link">Otros problemas</a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </footer>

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
    <!-- Botón flotante para abrir el chatbot -->
    <button id="chatbot-btn" class="chatbot-btn">
        <span class="chatbot-icon"><i class="fas fa-tshirt"></i></span>
    </button>

    <!-- Ventana del chatbot -->
    <div id="chatbot" class="chatbot">
        <div class="chatbot-header">
            <h3 style="color: white;">Artevo te ayuda!!</h3> <!-- Texto en blanco -->
            <button id="close-chatbot" class="close-btn">❌</button>
        </div>
        <div class="chatbot-body" id="chat-body">
            <p id="chatbot-message">¡Hola! ¿Cómo te puedo ayudar?</p> <!-- Mensaje de saludo -->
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
  <script src="js/plugins.js"></script>
  <script src="js/script.js"></script>
  <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
  <script>
function applyMode(mode) {
      const body = document.body;
      const icon = document.getElementById('mode-icon');
      const toggleBtn = document.querySelector('.toggle-btn'); // Selecciona el botón de texto
      const toggleLink = document.getElementById('mode-toggle');

      if (mode === 'dark') {
        body.classList.add('dark-mode');
        // Cambiar ícono a sol y texto a "Modo Claro"
        if (icon) {
          icon.setAttribute('icon', 'line-md:moon-to-sun-transition');
        }
        if (toggleLink) {
          toggleLink.setAttribute('aria-label', 'Cambiar a Modo Claro');
        }
        // El texto del botón solo existe en vistas grandes (d-lg-inline)
        if (toggleBtn) {
          toggleBtn.textContent = 'Modo Claro';
        }
        localStorage.setItem('colorMode', 'dark');
      } else {
        body.classList.remove('dark-mode');
        // Cambiar ícono a luna y texto a "Modo Oscuro"
        if (icon) {
          icon.setAttribute('icon', 'line-md:sun-to-moon-transition');
        }
        if (toggleLink) {
          toggleLink.setAttribute('aria-label', 'Cambiar a Modo Oscuro');
        }
        // El texto del botón solo existe en vistas grandes (d-lg-inline)
        if (toggleBtn) {
          toggleBtn.textContent = 'Modo Oscuro';
        }
        localStorage.setItem('colorMode', 'light');
      }
    }

    /* Función llamada por el evento onclick del botón */
    function toggleMode() {
      // Determina el modo futuro (si tiene dark-mode, cambiará a light, sino a dark)
      const currentMode = document.body.classList.contains('dark-mode') ? 'light' : 'dark';
      applyMode(currentMode);
    }

    /* Aplicar el modo al cargar la página */
    document.addEventListener('DOMContentLoaded', () => {
      const storedMode = localStorage.getItem('colorMode');
      
      if (storedMode) {
        // Usa la preferencia guardada
        applyMode(storedMode);
      } else {
        // Si no hay preferencia, usa la configuración del sistema operativo
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        applyMode(prefersDark ? 'dark' : 'light');
      }
    });
    </script>







     <!-- JavaScript Chat-Bot-->
    <script>
        const chatbotBtn = document.getElementById('chatbot-btn');
        const chatbot = document.getElementById('chatbot');
        const closeChatbot = document.getElementById('close-chatbot');
        const chatInput = document.getElementById('chat-input');
        const chatBody = document.getElementById('chat-body');
        const sendBtn = document.getElementById('send-btn');

        let step = 0; // 0 = saludo, 1 = mostrar productos, 2 = preguntar color, 3 = confirmar
        let productoSeleccionado = "";
        let colorSeleccionado = "";

        // Función para narrar la respuesta
        const hablar = (mensaje) => {
            const voz = new SpeechSynthesisUtterance(mensaje);
            voz.lang = 'es-ES';
            voz.rate = 1;
            window.speechSynthesis.speak(voz);
        };

        // Mostrar el chatbot con animación
        chatbotBtn.addEventListener('click', () => {
            chatbot.style.display = 'block';
            setTimeout(() => {
                chatbot.classList.add('show');
                if (step === 0) {
                    const saludo = "¡Hola! ¿En qué te puedo ayudar?";
                    if (!document.querySelector('#chat-body p')) {  // Ensure the greeting only shows once
                        mostrarMensaje(saludo);
                    }
                    step = 1;
                }
            }, 10);
        });

        // Cerrar el chatbot
        closeChatbot.addEventListener('click', () => {
            chatbot.classList.remove('show');
            setTimeout(() => {
                chatbot.style.display = 'none';
            }, 500);
        });

        // Función para mostrar mensajes en el chat
        const mostrarMensaje = (mensaje, isUser = false) => {
            const p = document.createElement('p');
            p.textContent = isUser ? `Tú: ${mensaje}` : mensaje;
            chatBody.appendChild(p);
            chatBody.scrollTop = chatBody.scrollHeight;
            if (!isUser) hablar(mensaje);
        };

        // Lista de productos
        const productos = [
            { nombre: "Termo", precio: "$120" },
            { nombre: "Mochila", precio: "$180" },
            { nombre: "Vaso", precio: "$50" }
        ];

        // Función para procesar la respuesta del usuario
        const responderAlUsuario = (mensaje) => {
            if (step === 1) {
                if (mensaje.toLowerCase().includes("productos")) {
                    let lista = "Estos son nuestros productos disponibles:\n";
                    productos.forEach(p => {
                        lista += `- ${p.nombre}\n`;
                    });
                    mostrarMensaje(lista);
                    mostrarMensaje("¿Cuál de estos productos quieres?");
                    step = 2;
                } else {
                    mostrarMensaje("Hola. Qué gusto saludarte.");
                }
            } else if (step === 2) {
                const encontrado = productos.find(p => p.nombre.toLowerCase() === mensaje.toLowerCase());
                if (encontrado) {
                    productoSeleccionado = encontrado.nombre;
                    // Mostrar el precio del producto seleccionado antes de preguntar por el color
                    mostrarMensaje(`Has seleccionado: ${productoSeleccionado}. El precio es ${encontrado.precio}. ¿De qué color lo quieres?`);
                    step = 3;
                } else {
                    mostrarMensaje("No reconocí ese producto. Por favor escribe el nombre exacto de uno de la lista.");
                }
            } else if (step === 3) {
                colorSeleccionado = mensaje;
                mostrarMensaje(`¡Perfecto! Tu ${productoSeleccionado} de color ${colorSeleccionado} está listo. Puedes consultarlo en el apartado del carrito.`);
                step = 4;
            } else {
                mostrarMensaje("Si quieres conocer productos, escribe 'quiero saber qué productos tienes'.");
            }
        };

        // Lógica para el envío de mensajes
        sendBtn.addEventListener('click', () => {
            const mensajeUsuario = chatInput.value.trim();
            if (mensajeUsuario) {
                mostrarMensaje(mensajeUsuario, true);
                chatInput.value = "";
                responderAlUsuario(mensajeUsuario);
            }
        });

        // También responder al presionar "Enter"
        chatInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                sendBtn.click();
            }
        });
    </script>
    <script src="\Proyecto\js\chatbot.js"></script>
</body>

</html>