<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Acceso | Iniciar Sesión / Registro</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>

 <style>
        
        /* ---------------------------------------------------------------------- */
        /* --- ESTILOS GENERALES Y BASE OSCURA --- */
        /* ---------------------------------------------------------------------- */
        :root {
            --primary-color: #fff;
            --secondary-color: #000;
            --accent-color: #4285f4; /* Azul de Google para botones destacados */
            --card-bg: #111; /* Fondo oscuro principal de la tarjeta */
            --input-bg: #222; /* Fondo más claro para inputs */
            --glow-color: #FFD700; /* Color Dorado para el efecto LED/Neon */
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            /* Fondo dinámico del usuario (dcdcdc 50% / 2c2c2c 50%) */
            background: linear-gradient(135deg, #dcdcdc 50%, #2c2c2c 50%);
            transition: background 1s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        /* --- CONTENEDOR FLIP (3D) --- */
        .container {
            width: 90vw;
            max-width: 800px;
            height: 550px; /* Ajuste para el contenido */
            max-height: 90vh;
            perspective: 1500px;
        }

        .card {
            width: 100%;
            height: 100%;
            position: relative;
            transform-style: preserve-3d;
            transition: transform 1.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .container.active .card {
            transform: rotateY(180deg);
        }

        .side {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            
            /* Estilo oscuro original */
            background: var(--card-bg);
            color: var(--primary-color);
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.7);
            overflow: hidden;
            padding: 40px;
        }
        
        /* --- EFECTOS VISUALES (BRILLO Y LUZ) --- */
        /* 1. Efecto de esquinas brillantes (Dazzling effect) */
        .side::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 20px;
            padding: 2px;
            background: linear-gradient(
                135deg,
                rgba(255,255,255,0.6),
                transparent 30%,
                transparent 70%,
                rgba(255,255,255,0.6)
            );
            /* ESENCIAL para que el click llegue al formulario: */
            pointer-events: none; 
            z-index: 1;
        }

        /* 2. Nuevo efecto de luz LED/NEON (Golden Glow) */
        .side::after {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(
                circle at center,
                rgba(255,215,0,0.08) 0%,
                transparent 60%
            );
            filter: blur(50px);
            /* ESENCIAL para que el click llegue al formulario: */
            pointer-events: none; 
            z-index: 1;
        }
        
        @keyframes pulse-glow {
            from { opacity: 0.8; transform: scale(1); }
            to { opacity: 1; transform: scale(1.05); }
        }

        .back {
            transform: rotateY(180deg);
        }
        /* SOLUCIÓN DEL BLOQUEO DE INPUTS */
.front {
    z-index: 2;
}

.back {
    z-index: 1;
}

.container.active .front {
    z-index: 1;
}

.container.active .back {
    z-index: 2;
}

        /* --- FORMULARIOS Y ELEMENTOS --- */
        /* ESTE ES EL BLOQUE CORREGIDO - Asegura el z-index más alto */
        .side form {
            width: 100%;
            max-width: 350px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            position: relative;
            z-index: 10; /* Aumentado para pasar por encima de ::before y ::after */
        }

        h2 {
            text-align: center;
            font-size: 2.2rem;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .input-group {
            position: relative;
        }
        
        /* Icono dentro del input */
        .input-group iconify-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.2rem;
            color: #94a3b8;
            pointer-events: none;
            transition: color 0.3s;
        }

        input {
            width: 100%;
            padding: 15px 15px 15px 50px; /* Ajuste para el icono */
            border: none;
            outline: none;
            background: var(--input-bg);
            border-bottom: 2px solid #555;
            color: var(--primary-color);
            font-size: 1rem;
            border-radius: 8px 8px 0 0; /* Suaviza las esquinas superiores */
            transition: all 0.3s;
        }

        input:focus {
            border-bottom: 2px solid var(--glow-color); /* Borde dorado al enfocar */
        }
        
        .input-group input:focus + iconify-icon {
            color: var(--glow-color); /* Color de acento (dorado) para el icono */
        }

        /* --- BOTONES --- */
        .auth-button {
            padding: 15px;
            border: 2px solid var(--primary-color); /* Borde blanco transparente */
            background: transparent;
            color: var(--primary-color);
            font-size: 1rem;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }
        
        .auth-button:hover {
            background: var(--primary-color);
            color: var(--secondary-color);
            box-shadow: 0 5px 15px rgba(255, 255, 255, 0.2);
        }

        /* Botón de Google (Estilo más sutil en el fondo oscuro) */
        .google-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: #333; /* Fondo gris oscuro */
            color: var(--primary-color);
            border: 1px solid #444;
            margin-bottom: 15px;
        }
        
        .google-button iconify-icon {
            position: static;
            transform: none;
            color: var(--accent-color); /* Color de Google/Azul */
            font-size: 1.5rem;
        }
        
        .google-button:hover {
            background: #444;
            color: var(--primary-color);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.4);
        }

        /* --- TEXTOS AUXILIARES --- */
        
        .separator {
            text-align: center;
            margin: 5px 0 10px;
            font-size: 0.9rem;
            opacity: 0.5;
            color: #ccc;
        }

        .switch {
            text-align: center;
            font-size: 0.95rem;
            margin-top: 15px;
            color: #ccc; /* Color sutil */
        }

        .switch span {
            color: var(--glow-color); /* Color destacado (Dorado) */
            cursor: pointer;
            font-weight: bold;
            transition: color 0.3s;
        }

        .switch span:hover {
            color: var(--primary-color);
        }
        
        /* --- MENSAJES Y RESPONSIVE --- */
        #feedback-message {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #ef4444;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-50px);
            transition: all 0.4s ease-in-out;
            font-weight: 500;
        }
        
        #feedback-message.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        @media (max-width: 600px) {
            .container {
                height: auto;
                min-height: 500px;
                padding: 10px;
            }
            .side {
                padding: 30px 20px;
            }
            h2 {
                font-size: 1.8rem;
                margin-bottom: 15px;
            }
        }
    </style>

</head>

<body>

<div class="container" id="container">
  <div class="card">

    <!-- LOGIN -->
    <div class="side front">
      <form action="{{route('login')}}" method="POST">
        <h2>Acceso al Sistema</h2>

        <p class="separator">Ingresa tus datos</p>

        <div class="input-group">
          <input type="email" name="email" placeholder="Correo" required>
          <iconify-icon icon="lucide:mail"></iconify-icon>
        </div>

        <div class="input-group">
          <input type="password" name="password" placeholder="Contraseña" required>
          <iconify-icon icon="lucide:lock"></iconify-icon>
        </div>

        <button class="auth-button">Entrar</button>
        <p class="switch">¿No tienes cuenta? <span onclick="toggle()">Regístrate</span></p>
      </form>
    </div>

    <!-- REGISTRO -->
   <!-- REGISTRO -->
<div class="side back">
<form action="{{ route('register') }}" method="POST">
@csrf

<h2>Crear Cuenta</h2>

<div class="input-group">
<input type="text" name="name" placeholder="Nombre" required>
<iconify-icon icon="lucide:user"></iconify-icon>
</div>

<div class="input-group">
<input type="text" name="lastname" placeholder="Apellido" required>
<iconify-icon icon="lucide:user"></iconify-icon>
</div>

<div class="input-group">
<input type="email" name="email" placeholder="Correo electrónico" required>
<iconify-icon icon="lucide:mail"></iconify-icon>
</div>

<div class="input-group">
<input type="text" name="phone" placeholder="Teléfono">
<iconify-icon icon="lucide:phone"></iconify-icon>
</div>

<div class="input-group">
<input type="text" name="address" placeholder="Dirección">
<iconify-icon icon="lucide:map-pin"></iconify-icon>
</div>

<div class="input-group">
<input type="password" name="password" placeholder="Contraseña" required>
<iconify-icon icon="lucide:lock"></iconify-icon>
</div>

<div class="input-group">
<input type="password" name="password_confirmation" placeholder="Confirmar contraseña" required>
<iconify-icon icon="lucide:shield-check"></iconify-icon>
</div>

<button class="auth-button">Registrarme</button>

<p class="switch">¿Ya tienes cuenta? <span onclick="toggle()">Inicia sesión</span></p>

</form>
</div>

  </div>
</div>
@if(session('success'))
<div style="color:lightgreen;text-align:center;">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div style="color:#ff6b6b;text-align:center;">
    {{ session('error') }}
</div>
@endif

<script>
function toggle() {
  document.getElementById('container').classList.toggle('active');
}
</script>

</body>
</html>
