<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mochila Personalizable | ARTEVO - Diseño & Evolución</title>
    
    <!--MODELADO 3D EN EL PERSONALIZADO-->
    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.4.0/model-viewer.min.js"></script>
    <!-- Carga de Iconify para los iconos -->
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>

    <style>
        /* ---------------------------------------------------------------------- */
        /* --- VARIABLES Y MODO OSCURO (Optimizado) --- */
        /* ---------------------------------------------------------------------- */
        :root {
            --body-bg-color: #ffffff;
            --text-color: #1a1a1a;
            --secondary-text-color: #666;
            --link-color: #000000;
            --navbar-bg-color: #ffffff;
            --card-bg-color: #ffffff;
            --shadow-color: rgba(0, 0, 0, 0.08);
            --border-color: #e0e0e0;
            --primary-button-bg: #1a1a1a;
            --primary-button-hover: #333333;
        }

        .dark-mode {
            --body-bg-color: #0d0d0d;
            --text-color: #f0f0f0;
            --secondary-text-color: #a0a0a0;
            --link-color: #f0f0f0;
            --navbar-bg-color: #1a1a1a;
            --card-bg-color: #1a1a1a;
            --shadow-color: rgba(255, 255, 255, 0.05);
            --border-color: #333333;
            --primary-button-bg: #f0f0f0;
            --primary-button-hover: #ffffff;
        }

        /* ---------------------------------------------------------------------- */
        /* --- Estilos Base y Tipografía --- */
        /* ---------------------------------------------------------------------- */
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Inter', 'Segoe UI', Tahoma, sans-serif; }
        
        body {
            background-color: var(--body-bg-color);
            color: var(--text-color);
            transition: background-color 0.5s ease, color 0.5s ease;
            min-height: 100vh;
        }
        
        /* Asegura que todos los elementos usen el color de texto definido */
        body, body h1, body h2 {
            color: var(--text-color);
        }
        
        /* Enlaces de navegación */
        nav a {
            color: var(--secondary-text-color);
        }
        nav a:hover {
            color: var(--text-color); /* Negro o Blanco */
        }


        /* ---------------------------------------------------------------------- */
        /* --- Header y Navegación --- */
        /* ---------------------------------------------------------------------- */
        header {
            background-color: var(--navbar-bg-color);
            box-shadow: 0 4px 10px var(--shadow-color);
            padding: 16px 40px; /* Reducido un poco para ser más compacto */
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            transition: background-color 0.5s ease, box-shadow 0.5s ease;
        }
        header h1 { 
            font-size: 28px; 
            font-weight: 800; /* Extra bold */
            letter-spacing: 2px; 
            color: var(--text-color);
        }
        header nav a {
            margin: 0 18px; /* Más espacio entre enlaces */
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            transition: color 0.3s;
        }

        /* Utilidades (Modo Oscuro/Carrito) */
        .util-icons {
            display: flex;
            align-items: center;
            list-style: none;
            margin: 0;
        }
        .util-icons a {
            padding: 0 15px;
        }
        .toggle-btn {
            background: none;
            border: none;
            color: var(--secondary-text-color);
            cursor: pointer;
            padding: 0;
            margin-left: 8px;
            font-size: 15px;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .util-icons iconify-icon {
            font-size: 24px;
            color: var(--secondary-text-color);
            transition: color 0.3s;
        }
        .util-icons iconify-icon:hover {
            color: var(--text-color);
        }

        /* ---------------------------------------------------------------------- */
        /* --- Layout Principal y Estilos Elegantes --- */
        /* ---------------------------------------------------------------------- */

        .product-container {
            display: flex;
            gap: 80px; /* MUCHO MÁS ESPACIO */
            padding: 60px; /* Mayor padding interno */
            background-color: var(--card-bg-color);
            margin: 60px auto; /* Mayor margen externo */
            max-width: 1300px; /* Contenedor más ancho */
            border-radius: 20px; /* Bordes más redondeados */
            box-shadow: 0 10px 30px var(--shadow-color); /* Sombra más pronunciada y suave */
            transition: background-color 0.5s ease, box-shadow 0.5s ease;
        }

        /* Imagen */
        .product-image {
            flex: 1;
            display: flex;
            align-items: center;
        }
        .product-image img {
            width: 100%;
            max-width: 600px;
            border-radius: 16px; /* Más redondeado */
            box-shadow: 0 6px 15px var(--shadow-color); /* Sombra sutil en la imagen */
        }

        /* Detalles */
        .product-details {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: flex-start; /* Alinear arriba */
        }
        .product-details h2 {
            font-size: 42px; /* Título más grande */
            font-weight: 700;
            margin-bottom: 8px;
            line-height: 1.2;
        }
        .product-details p {
            font-size: 18px; /* Párrafo más grande */
            color: var(--secondary-text-color);
            margin-bottom: 30px; /* Más espacio después de la descripción */
            line-height: 1.6;
        }
        .price {
            font-size: 48px; /* Precio mucho más grande y llamativo */
            font-weight: 900;
            color: var(--text-color);
            margin-bottom: 40px; /* Más espacio antes de las opciones */
        }

        /* Personalización (Opciones de input) */
        .options label {
            font-weight: 600;
            display: block;
            margin: 25px 0 10px; /* Más espacio vertical */
            font-size: 16px;
            color: var(--text-color);
        }
        select, input[type="text"], input[type="number"] {
            width: 100%;
            padding: 15px; /* Más padding interno */
            border: 1px solid var(--border-color);
            background-color: var(--body-bg-color);
            border-radius: 12px; /* Más redondeado */
            margin-bottom: 10px;
            font-size: 16px;
            color: var(--text-color);
            transition: border-color 0.3s, background-color 0.3s;
        }
        select:focus, input:focus {
            border-color: var(--primary-button-hover);
            outline: none;
            box-shadow: 0 0 0 2px rgba(26, 26, 26, 0.1); /* Sombra de foco sutil */
        }
        .dark-mode select:focus, .dark-mode input:focus {
            box-shadow: 0 0 0 2px rgba(240, 240, 240, 0.1);
        }


        /* Botón de Acción */
        .btn {
            padding: 20px; /* Botón más grande */
            background-color: var(--primary-button-bg);
            color: var(--body-bg-color); /* Color de texto opuesto al fondo para contraste */
            border: none;
            border-radius: 14px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
            margin-top: 40px; /* Mucho más espacio superior */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        .dark-mode .btn {
             color: var(--primary-button-bg); /* En modo oscuro, el texto del botón es claro */
             box-shadow: 0 4px 15px rgba(255, 255, 255, 0.1);
        }
        .btn:hover { 
            background-color: var(--primary-button-hover); 
            transform: translateY(-2px); /* Efecto 3D sutil */
        }
        .btn:active {
            transform: translateY(0);
        }

        /* ---------------------------------------------------------------------- */
        /* --- Estilos Flotantes (WA) --- */
        /* ---------------------------------------------------------------------- */

        #wa-floating {
            position: fixed;
            left: 20px; 
            bottom: 20px;
            width: 60px; /* Ligeramente más grande */
            height: 60px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            color: white;
            border-radius: 50%; /* Circular */
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
            text-decoration: none;
            z-index: 1000;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        #wa-floating:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
        }
        #wa-floating svg {
            width: 30px;
            height: 30px;
            fill: white;
        }

        /* ---------------------------------------------------------------------- */
        /* --- Responsive Design --- */
        /* ---------------------------------------------------------------------- */

        @media(max-width: 1024px) {
            .product-container { gap: 40px; padding: 40px; max-width: 90%; }
            .product-details h2 { font-size: 36px; }
            .price { font-size: 40px; }
        }

        @media(max-width: 768px) {
            header { padding: 15px 25px; }
            header nav { display: none; } /* Ocultar navegación tradicional en móvil */
            .product-container { 
                flex-direction: column; 
                padding: 30px; 
                margin: 30px auto;
                gap: 30px; 
            }
            .product-details h2 { font-size: 30px; }
            .price { font-size: 36px; margin-bottom: 20px; }
            .btn { margin-top: 25px; }
        }
        /* ---------------------------------------------------------------------- */
/* --- Estilos para la Transición 3D/2D --- */
/* ---------------------------------------------------------------------- */
    .product-image {
        flex: 1;
        display: flex;
        align-items: center;
        /* Establece un contexto de apilamiento para las vistas 3D/2D */
        position: relative;
        /* Asegura que el contenedor de la imagen mantenga las proporciones */
        aspect-ratio: 1 / 1; 
        max-width: 600px;
        width: 100%;
        margin: 0 auto; /* Centrar la imagen dentro de su flexbox */
    }
    /* Estilo para el visor 3D  */
    model-viewer{
        width: 100%;
        height: 100%;
        border-radius: 16px;
        box-shadow: 0 6px 15px var(--shadow-color);
        display: block; 
    }
    /* Estilo base para las dos vistas */
    .visualizer-view {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0.5s ease;
        transition: opacity 0.5s ease;
        z-index: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        opacity: 0;
    }

    /* Clase para mostrar la vista activa */
    .visualizer-view.active {
        opacity: 1;
        z-index: 2; /* Asegura que la vista activa esté encima */
    }
    /*.visualizer-view.active .three-d-placeholder{
        display: none;
    }*/

    /* Asegurar que la imagen 2D ocupe todo el espacio del contenedor */
    #product-2d-view img {
        width: 100%;
        height: 100%;
        object-fit: contain; /* Ajustar sin cortar */
        border-radius: 16px;
        box-shadow: 0 6px 15px var(--shadow-color);
    }

    @media(max-width: 768px){
        .product-image{
            height: 350px;
        }
    }
    /* Estilo para el texto placeholder 3D */
    .three-d-placeholder {
        font-size: 20px;
        position: absolute;
        z-index: 3;
        color: var(--secondary-text-color);
    }
    /* --- ESTILOS PARA LA VISTA 2D (Arrastre y Selección de lado) --- */

.vista-previa {
    position: relative;
    /* Para que ocupe todo el espacio del contenedor padre (.visualizer-view) */
    width: 100%; 
    height: 100%;
    overflow: hidden; 
    border-radius: 16px; 
    /* El borde es ahora el del contenedor principal */
}

/* Oculta la vista trasera por defecto */
#vista-trasera {
    display: none;
}

/* Estilo para la imagen base dentro de la vista 2D */
.vista-previa img {
    width: 100%;
    height: 100%;
    object-fit: contain; /* Ajustar sin cortar */
    display: block;
}

/* --- ESTILOS PARA ELEMENTOS PERSONALIZADOS (Texto e Imagen) --- */

.elemento-personalizado {
    position: absolute;
    cursor: move; 
    user-select: none;
    z-index: 10; 
    min-width: 50px;
    border: 1px dashed rgba(0, 0, 0, 0.3); /* Borde temporal para arrastrar */
    padding: 2px; /* Espacio para el borde */
    /* Asegura que el texto y la imagen se vean en modo oscuro */
    color: var(--text-color); 
    background-color: transparent;
}

#texto-personalizado-delantera, #texto-personalizado-trasera {
    font-weight: bold;
    text-align: center;
    white-space: pre-wrap;
    /* Ajusta el color del texto para el modo oscuro */
    color: var(--text-color);
}

#imagen-personalizada-delantera, #imagen-personalizada-trasera {
    display: none; 
}

/* Estilos de botones de vista (Delantera/Trasera) */
.botones-vista {
    display: flex; 
    justify-content: center;
    gap: 10px; 
    margin-top: 20px;
}
.botones-vista button {
    padding: 8px 15px;
    border: 1px solid var(--border-color);
    background-color: var(--body-bg-color);
    color: var(--text-color);
    cursor: pointer;
    border-radius: 8px;
    transition: all 0.2s;
}
.botones-vista button.active {
    background-color: var(--primary-button-bg);
    color: var(--body-bg-color); 
    border-color: var(--primary-button-bg);
}
.dark-mode .botones-vista button.active {
    background-color: var(--primary-button-hover);
    color: #1a1a1a;
}

/* Estilos para que los controles se vean bien */
.controles-2d h2, .controles-2d h3 {
    margin-top: 15px;
    margin-bottom: 5px;
}
.controles-2d .control-group {
    border: 1px solid var(--border-color);
    padding: 15px;
    border-radius: 12px;
    margin-top: 15px;
}
.controles-2d label {
    margin-top: 10px;
    margin-bottom: 5px;
}

/* Ocultar la vista 2D por defecto, la mostraremos con JS */
#product-2d-view {
    display: none; 
}

/* Clase para la vista activa 2D/3D */
#product-2d-view.active {
    display: flex;
}


.botones-vista button.active {
    /* El botón activo debe ser más prominente */
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    transform: translateY(-1px);
}
.dark-mode .botones-vista button.active {
    box-shadow: 0 4px 10px rgba(255, 255, 255, 0.1);
}

/* Contenedores de Opciones */
.controles-2d h2 {
    font-size: 24px;
    margin-bottom: 20px;
}
.controles-2d h3 {
    font-size: 18px;
    font-weight: 600;
    padding-bottom: 5px;
    border-bottom: 1px dashed var(--border-color); /* Separador sutil */
    margin-bottom: 15px;
}

/* Estilo para el campo de texto de personalización */
.controles-2d textarea {
    resize: none; /* Evitar que el usuario lo redimensione */
    font-family: inherit;
    /* Herencia del estilo de inputs genéricos */
}

/* Estilo para los inputs de color y tamaño en línea */
.control-inline-group {
    display: flex;
    gap: 15px;
    margin-top: 15px;
}
.control-inline-group > div {
    flex: 1;
}

/* Estilos del elemento personalizado (para mejor feedback de arrastre) */
.elemento-personalizado {
    border: 2px dashed rgba(255, 165, 0, 0.8); /* Naranja/Ámbar para visibilidad */
    box-shadow: 0 0 5px rgba(255, 165, 0, 0.5);
    background-color: rgba(255, 255, 255, 0.2); /* Fondo semi-transparente */
    border-radius: 5px;
    /* Ajustar las posiciones iniciales un poco más al centro para que no se pierda el elemento */
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%); /* Centrar el elemento */
    transition: transform 0.1s; /* Transición sutil al arrastrar */
}
.elemento-personalizado:hover {
    box-shadow: 0 0 10px rgba(255, 165, 0, 0.8);
}
    </style>
</head>
<body>

    <!-- Header Elegante -->
    <header>
        <h1>ARTEVO</h1>
        <div class="flex items-center">
            <!-- Navegación de escritorio -->
            <nav class="hidden sm:flex"> 
                <a href="{{ url('/') }}">Inicio</a>
                <a href="{{route('sobreno')}}">Nosotros</a>
                <a href="{{route('shop')}}">Tienda</a>
                <a href="{{route('contact')}}">Contacto</a>
            </nav>
            
            <!-- Contenedor de Utilidades -->
            <ul class="util-icons">
                <!-- Modo Oscuro/Claro -->
                <li>
                    <a href="#" id="mode-toggle" class="d-flex align-items-center" aria-label="Cambiar a Modo Oscuro" onclick="event.preventDefault(); toggleMode();">
                        <iconify-icon id="mode-icon" icon="line-md:sun-to-moon-transition"></iconify-icon>
                        <button class="toggle-btn hidden sm:inline" onclick="toggleMode()"> Modo Oscuro</button>
                    </a>
                </li>
                <!-- Carrito de compras -->
                <li><a href="{{route('cart')}}" aria-label="Carrito de compras"><iconify-icon icon="lucide:shopping-cart"></iconify-icon></a></li>
            </ul>
        </div>
    </header>

    <!-- Producto único (Contenedor central y espacioso) -->
    <div class="product-container">
        <!-- Imagen -->
        <div class="product-image">
            <div id="product-3d-view" class="visualizer-view"> 
                <p class="three-d-placeholder"></p>
                <model-viewer 
                src="/Proyecto/3D/bolso/scene.gltf"
                alt="Modelo 3D de la bolsa"
                shadow-intensity="1"
                camera-controls
                auto-rotate
                ar
                interaction-promt="none">
                </model-viewer>
            </div>

        <div id="product-2d-view" class="visualizer-view">
            
            <div class="vista-previa active-2d" id="vista-delantera">
                <img id="playera-base-delantera" src="/ProyectoU3/ProyectoU2/Proyecto/images/Personalizado/Bolso1.png" alt="Bolso Delantero">
                <div id="texto-personalizado-delantera" class="elemento-personalizado">TU TEXTO AQUÍ</div>
                <img id="imagen-personalizada-delantera" class="elemento-personalizado" src="" alt="Imagen del usuario">
            </div>

            <div class="vista-previa" id="vista-trasera">
                <img id="playera-base-trasera" src="/ProyectoU3/ProyectoU2/Proyecto/images/Personalizado/Bolso1.png" alt="Bolso Trasero">
                <div id="texto-personalizado-trasera" class="elemento-personalizado"></div>
                <img id="imagen-personalizada-trasera" class="elemento-personalizado" src="" alt="Imagen del usuario">
            </div>
            
            </div>      
        </div> 

        <!-- Detalles y Personalización -->
        <div class="product-details">
            <h2 class="tracking-tight">Bolsa Minimalista "Evolve"</h2>
            <p>Diseño exclusivo de ARTEVO. Personaliza los detalles para crear una prenda única. Confeccionada con algodón orgánico de tacto premium.</p>
            
            <span class="price">$599 MXN</span>

           <div class="controles-2d"> <h2>Personalización 2D (<span id="vista-actual-nombre">Delantera</span>)</h2>
    
    <div class="botones-vista">
        <button id="btn-delantera" class="btn-sm active">Vista Delantera</button>
        <button id="btn-trasera" class="btn-sm">Vista Trasera</button>
    </div>
    
    <div class="control-group">
        <h3>✍️ Texto</h3>
        <label for="input-texto">Texto (Se aplica al frente)</label>
        <textarea id="input-texto" rows="2" maxlength="50" placeholder="Ej. ARTEVO BAGS"></textarea>

        <label for="tipo-letra">Fuente:</label>
            <select id="tipo-letra">
                <option value="Arial, sans-serif">Clásica (Arial)</option>
                <option value="'Inter', sans-serif">Moderno (Inter)</option>
                <option value="'Roboto', sans-serif">Técnico (Roboto)</option>
                <option value="'Montserrat', sans-serif">Geométrico (Montserrat)</option>

                <option value="'Times New Roman', serif">Formal (Times)</option>
                <option value="'Merriweather', serif">Clásico (Merriweather)</option>

                <option value="'Pacifico', cursive">Manuscrita (Pacifico)</option>
                <option value="'Bebas Neue', sans-serif">Deportivo (Bebas Neue)</option>
                <option value="'Permanent Marker', cursive">Pincel (Marker)</option>
                <option value="'Tangerine', cursive">Lujoso (Tangerine)</option>
            </select>

        <div style="display: flex; gap: 15px;">
             <div>
                    <label for="color-texto">Color:</label>
                    <input type="color" id="color-texto" value="#000000" style="width: 100px;">
             </div>
             <div>
                   <label for="tamano-texto">Tamaño (px):</label>
                    <input type="number" id="tamano-texto" value="24" min="10" max="100" style="width: 100px;">
             </div>
            </div>
     </div>
    
     <div class="control-group">
         <h3>🖼️ Imagen</h3>
         <label for="input-imagen">Subir Imagen (Logo/Diseño):</label>
         <input type="file" id="input-imagen" accept="image/*">
        
            <label for="tamano-imagen">Tamaño (Alto en px): <span id="valor-tamano-imagen">150</span>px</label>
            <input type="range" id="tamano-imagen" min="50" max="300" value="150">
        </div>

        </div>
            <button class="btn">Añadir al Carrito</button>
        </div>
    </div>
    
    <!-- WHATSAPP FLOATING BUTTON -->
    <a href="https://wa.me/XXXXXXXXXX" target="_blank" id="wa-floating" aria-label="Chatea con nosotros por WhatsApp">
        <svg viewBox="0 0 24 24" preserveAspectRatio="xMidYMid meet" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24" xml:space="preserve" fill="white"><path d="M12 2C6.5 2 2 6.5 2 12c0 1.5 0.4 2.9 1 4.2L2.1 22l6.2-1.7c1.2 0.4 2.5 0.7 3.7 0.7 5.5 0 10-4.5 10-10S17.5 2 12 2zm3.3 14.8c-.3.8-1.5 1.4-2.2 1.5-.7.1-1.3.1-2.1-.2-2.1-.9-3.5-3.3-3.6-3.3-.3-.4-.7-.9-.7-1.3-.2-.4-.2-.8 0-1.1.2-.4.7-.6 1.1-.8.4-.2.9-.2 1.3-.2.3 0 .6 0 .9.1.4.1.7.2.9.4.2.3.4.7.6 1.1.2.4.3.7.1 1.1-.2.4-.4.7-.7 1-.3.3-.6.6-.9.8-.3.2-.5.3-.8.4-.4.1-.7 0-1-.1-.3-.1-.5-.2-.7-.4-.3-.3-.5-.7-.7-1.1l-.1-.2c-.3-.7-.6-1.4-.6-2.2.3-.7.7-1.4 1-2.1.3-.7.6-1.3.8-1.8.2-.5.5-1 .7-1.4.3-.6.6-1.1 1-1.5.4-.5.8-.8 1.3-1.1.5-.3 1-.5 1.5-.6.5-.1 1.1-.1 1.6 0 .5 0 1 .1 1.4.3.4.2.8.5 1.1.8.3.3.6.7.8 1.1.2.5.3 1 .3 1.5 0 .5-.1 1-.3 1.5-.2.5-.5 1-.8 1.4-.3.4-.6.8-1 1.1-.4.3-.8.6-1.2.8-.4.2-.8.3-1.2.3-.5 0-.9-.1-1.3-.3-.4-.2-.7-.4-1-.7zm.9-8.4c-.1 0-.2 0-.3.1-.1 0-.2.1-.3.2-.1.1-.1.2-.2.3-.1.1-.1.2-.1.3s0 .2.1.3c.1.1.2.2.3.3.1.1.2.1.3.1.1 0 .2 0 .3-.1.1-.1.2-.2.3-.3.1-.1.1-.2.1-.3s0-.2-.1-.3c-.1-.1-.2-.2-.3-.2-.1-.1-.2-.1-.3-.1z"/></svg>
    </a>

    <!-- Footer simple (Añadido para completar la página) -->
    <footer class="bg-gray-100 dark-mode:bg-gray-900 py-6 text-center border-t border-gray-200 dark-mode:border-gray-800 transition duration-500">
        <p class="text-base text-gray-500 dark-mode:text-gray-400">&copy; 2025 ARTEVO. Diseño con propósito.</p>
    </footer>

    <script>
        // --- LÓGICA DE MODO OSCURO (Mantenida) ---

        function applyMode(mode) {
            const body = document.body;
            const icon = document.getElementById('mode-icon');
            const toggleBtn = document.querySelector('.toggle-btn');
            const toggleLink = document.getElementById('mode-toggle');

            if (mode === 'dark') {
                body.classList.add('dark-mode');
                if (icon) icon.setAttribute('icon', 'line-md:moon-to-sun-transition');
                if (toggleLink) toggleLink.setAttribute('aria-label', 'Cambiar a Modo Claro');
                if (toggleBtn) toggleBtn.textContent = 'Modo Claro';
                localStorage.setItem('colorMode', 'dark');
            } else {
                body.classList.remove('dark-mode');
                if (icon) icon.setAttribute('icon', 'line-md:sun-to-moon-transition');
                if (toggleLink) toggleLink.setAttribute('aria-label', 'Cambiar a Modo Oscuro');
                if (toggleBtn) toggleBtn.textContent = 'Modo Oscuro';
                localStorage.setItem('colorMode', 'light');
            }
        }

        function toggleMode() {
            const currentMode = document.body.classList.contains('dark-mode') ? 'light' : 'dark';
            applyMode(currentMode);
        }

        // --- VARIABLES GLOBALES Y ALMACENAMIENTO DE ESTADO (2D) ---

        let configuracion = {
            delantera: {
                texto: { content: "TU TEXTO AQUÍ", font: "Arial, sans-serif", color: "#000000", size: 24, x: 200, y: 200 },
                imagen: { src: "", size: 150, x: 200, y: 200, visible: false }
            },
            trasera: {
                texto: { content: "", font: "Arial, sans-serif", color: "#000000", size: 24, x: 200, y: 200 },
                imagen: { src: "", size: 150, x: 200, y: 200, visible: false }
            }
        };

        let vistaActual = 'delantera'; 
        let isCustomizing = false; // Estado para la transición 3D/2D

        // --- 1. REFERENCIAS DEL DOM (CONTROLES) ---
        const inputTexto = document.getElementById('input-texto');
        const colorTexto = document.getElementById('color-texto');
        const tamanoTexto = document.getElementById('tamano-texto');
        const tipoLetra = document.getElementById('tipo-letra');
        const inputImagen = document.getElementById('input-imagen');
        const tamanoImagenSlider = document.getElementById('tamano-imagen');
        const valorTamanoImagen = document.getElementById('valor-tamano-imagen');
        const vista3d = document.getElementById('product-3d-view');
        const vista2d = document.getElementById('product-2d-view');
        const vistaDelantera = document.getElementById('vista-delantera');
        const vistaTrasera = document.getElementById('vista-trasera');
        const vistaActualNombre = document.getElementById('vista-actual-nombre');
        const btnDelantera = document.getElementById('btn-delantera');
        const btnTrasera = document.getElementById('btn-trasera');

        let textoPersonalizado, imagenPersonalizada, vistaPrevia;

        // --- 2. FUNCIONES DE TRANSICIÓN 3D/2D ---

        function switchProductView(view) {
            if (view === '2d' && !isCustomizing) {
                // Transición de 3D a 2D
                vista3d.classList.remove('active');
                vista2d.classList.add('active'); // Muestra el contenedor principal 2D
                vista2d.style.display = 'flex'; // Asegura la visibilidad
                isCustomizing = true;
                console.log("Cambiando a vista 2D para personalización.");
                
            } else if (view === '3d' && isCustomizing) {
                // Transición de 2D a 3D 
                vista2d.classList.remove('active');
                vista2d.style.display = 'none';
                vista3d.classList.add('active');
                isCustomizing = false;
                console.log("Cambiando a vista 3D.");
            }
        } 

        // --- 3. FUNCIONES DE VISTA PREVIA (APLICAR ESTADO 2D) ---

        // --- LÓGICA PARA IMPORTAR FUENTES DE GOOGLE FONTS ---

        function importarFuente(fuente) {
            // Lista de las fuentes de Google Fonts que necesitan ser cargadas dinámicamente
            const fuentesGoogle = [
                'Inter', 'Roboto', 'Montserrat', 'Merriweather', 
                'Pacifico', 'Bebas Neue', 'Permanent Marker', 'Tangerine'
            ];

            // Extrae el nombre principal de la fuente del valor de la opción
            const nombreFuente = fuente.split(',')[0].replace(/['"]/g, '').trim();
            
            // 1. Verifica si la fuente necesita ser importada
            if (fuentesGoogle.includes(nombreFuente)) {
                
                // 2. Genera un ID limpio para el tag <link> (ej: font-Inter)
                const idFuente = `font-${nombreFuente.replace(/\s/g, '-')}`;
                
                // 3. Si la fuente ya está cargada, no hacemos nada
                if (document.getElementById(idFuente)) {
                    return;
                }

                // 4. Crea y añade el tag <link> al <head>
                const link = document.createElement('link');
                link.id = idFuente;
                link.rel = 'stylesheet';
                
                // Formatea el nombre para la URL (ej: Bebas Neue -> Bebas+Neue)
                const urlNombre = nombreFuente.replace(/\s/g, '+');
                
                link.href = `https://fonts.googleapis.com/css2?family=${urlNombre}:wght@400;700;900&display=swap`;
                document.head.appendChild(link);
            }
        }
        
        function aplicarConfiguracion() {
            const estado = configuracion[vistaActual];
            
            // 1. Aplicar a Controles (Inputs)
            inputTexto.value = estado.texto.content;
            colorTexto.value = estado.texto.color;
            tamanoTexto.value = estado.texto.size;
            tipoLetra.value = estado.texto.font;
            tamanoImagenSlider.value = estado.imagen.size;
            valorTamanoImagen.textContent = estado.imagen.size;

            // 2. Referencias a elementos actuales
            textoPersonalizado = document.getElementById(`texto-personalizado-${vistaActual}`);
            imagenPersonalizada = document.getElementById(`imagen-personalizada-${vistaActual}`);
            vistaPrevia = document.getElementById(`vista-${vistaActual}`);

            // 3. Aplicar a Elementos (Visual)
            textoPersonalizado.textContent = estado.texto.content.toUpperCase(); 
            textoPersonalizado.style.color = estado.texto.color;
            textoPersonalizado.style.fontSize = estado.texto.size + 'px';
            textoPersonalizado.style.fontFamily = estado.texto.font;
            textoPersonalizado.style.left = estado.texto.x + 'px';
            textoPersonalizado.style.top = estado.texto.y + 'px';

            // Imagen
            imagenPersonalizada.src = estado.imagen.src;
            // Solo mostrar si tiene una fuente (src)
            imagenPersonalizada.style.display = estado.imagen.src ? 'block' : 'none'; 
            imagenPersonalizada.style.height = estado.imagen.size + 'px';
            imagenPersonalizada.style.width = 'auto';
            imagenPersonalizada.style.left = estado.imagen.x + 'px';
            imagenPersonalizada.style.top = estado.imagen.y + 'px';

            importarFuente(estado.texto.font);
        }

        // --- 4. FUNCIONES DE ACTUALIZACIÓN (GUARDAR ESTADO 2D) ---

        function actualizarTexto(e) {
            // Activa la vista 2D al primer cambio
            switchProductView('2d'); 

            const estado = configuracion[vistaActual].texto;
            
            if (e.target === inputTexto) estado.content = e.target.value;
            if (e.target === colorTexto) estado.color = e.target.value;
            if (e.target === tamanoTexto) estado.size = parseInt(e.target.value) || 0;
            if (e.target === tipoLetra) estado.font = e.target.value;
            
            aplicarConfiguracion();
        }
        
        function actualizarTamanoImagen(e) {
            switchProductView('2d');

            const estadoImagen = configuracion[vistaActual].imagen;
            estadoImagen.size = parseInt(e.target.value);
            valorTamanoImagen.textContent = estadoImagen.size;
            aplicarConfiguracion();
        }

        // Carga la imagen al estado
        function handleImageUpload(e) {
            switchProductView('2d');

            const archivo = e.target.files[0];
            if (archivo) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const estadoImagen = configuracion[vistaActual].imagen;
                    estadoImagen.src = event.target.result;
                    estadoImagen.visible = true;
                    // Posición de reinicio
                    estadoImagen.x = 200; 
                    estadoImagen.y = 200;
                    aplicarConfiguracion();
                };
                reader.readAsDataURL(archivo);
            }
        }
        inputImagen.addEventListener('change', handleImageUpload);


        // --- 5. CAMBIO DE VISTA (DELANTERA/TRASERA) ---

        function cambiarVista(nuevaVista) {
            // La vista 2D ya debe estar activa si estamos aquí, pero forzamos el switch por si acaso
            switchProductView('2d'); 
            
            vistaDelantera.style.display = (nuevaVista === 'delantera') ? 'flex' : 'none';
            vistaTrasera.style.display = (nuevaVista === 'trasera') ? 'flex' : 'none';
            
            btnDelantera.classList.toggle('active', nuevaVista === 'delantera');
            btnTrasera.classList.toggle('active', nuevaVista === 'trasera');
            
            vistaActual = nuevaVista;
            vistaActualNombre.textContent = (nuevaVista === 'delantera') ? 'Delantera' : 'Trasera';

            aplicarConfiguracion();
        }

        // --- 6. ARRASTRAR Y SOLTAR (DRAG-AND-DROP) ---
        
        let elementoArrastrado = null; 
        let offsetX, offsetY; 
        let isMovingText = false;

        function iniciarArrastre(e) {
            const target = e.target.closest('.elemento-personalizado');
            if (target) {
                elementoArrastrado = target;
                
                isMovingText = elementoArrastrado.id.includes('texto');

                const rect = elementoArrastrado.getBoundingClientRect();
                offsetX = e.clientX - rect.left;
                offsetY = e.clientY - rect.top;
                
                elementoArrastrado.style.zIndex = 20; 

                document.addEventListener('mousemove', moverElemento);
                document.addEventListener('mouseup', finalizarArrastre);
                e.preventDefault(); // Previene arrastre de imagen por defecto
            }
        }

        function moverElemento(e) {
            if (!elementoArrastrado || !vistaPrevia) return;

            const vistaRect = vistaPrevia.getBoundingClientRect();

            let x = e.clientX - vistaRect.left - offsetX;
            let y = e.clientY - vistaRect.top - offsetY;

            // Limitar los movimientos para que no se salga del contenedor
            x = Math.max(0, Math.min(x, vistaRect.width - elementoArrastrado.offsetWidth));
            y = Math.max(0, Math.min(y, vistaRect.height - elementoArrastrado.offsetHeight));
            
            elementoArrastrado.style.left = x + 'px';
            elementoArrastrado.style.top = y + 'px';
        }

        function finalizarArrastre() {
            if (elementoArrastrado) {
                const x = parseFloat(elementoArrastrado.style.left);
                const y = parseFloat(elementoArrastrado.style.top);
                
                if (isMovingText) {
                    configuracion[vistaActual].texto.x = x;
                    configuracion[vistaActual].texto.y = y;
                } else {
                    configuracion[vistaActual].imagen.x = x;
                    configuracion[vistaActual].imagen.y = y;
                }
                
                elementoArrastrado.style.zIndex = 10;
                elementoArrastrado = null;
                document.removeEventListener('mousemove', moverElemento);
                document.removeEventListener('mouseup', finalizarArrastre);
            }
        }

        // --- 7. INICIALIZACIÓN Y ASIGNACIÓN DE OYENTES ---

        document.addEventListener('DOMContentLoaded', () => {
            // 1. Inicializar Modo Oscuro
            const storedMode = localStorage.getItem('colorMode');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            applyMode(storedMode || (prefersDark ? 'dark' : 'light'));

            // 2. INICIALIZAR VISTAS
            // Al inicio, la vista 3D debe estar activa y la 2D inactiva
            vista3d.classList.add('active');
            vista2d.classList.remove('active');
            vista2d.style.display = 'none';

            // 3. Asignar oyentes de eventos a los controles 2D
            inputTexto.addEventListener('input', actualizarTexto);
            colorTexto.addEventListener('input', actualizarTexto);
            tamanoTexto.addEventListener('input', actualizarTexto);
            tipoLetra.addEventListener('change', actualizarTexto); 
            tamanoImagenSlider.addEventListener('input', actualizarTamanoImagen);

            // Oyentes de cambio de vista (Delantera/Trasera)
            btnDelantera.addEventListener('click', () => cambiarVista('delantera'));
            btnTrasera.addEventListener('click', () => cambiarVista('trasera'));

            // Oyentes de arrastre (Drag-and-Drop)
            vistaDelantera.addEventListener('mousedown', iniciarArrastre);
            vistaTrasera.addEventListener('mousedown', iniciarArrastre);
            
            // Inicializa la configuración 2D (oculta, pero con valores iniciales)
            aplicarConfiguracion(); 
            
            // 4. Oyente para el botón de modo oscuro
            document.getElementById('mode-toggle').addEventListener('click', function(e) {
                e.preventDefault();
                toggleMode();
            });
        });
    </script>
</body>
</html>