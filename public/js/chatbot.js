const chatbotBtn = document.getElementById('chatbot-btn');
const chatbot = document.getElementById('chatbot');
const closeChatbot = document.getElementById('close-chatbot');
const chatInput = document.getElementById('chat-input');
const chatBody = document.getElementById('chat-body');
const sendBtn = document.getElementById('send-btn');

// Variables para controlar el flujo de la conversación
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
        // Saludo inicial
        if (step === 0) {
            const saludo = "¡Hola! ¿En qué te puedo ayudar?";
            mostrarMensaje(saludo);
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
        // Mostrar productos
        if (mensaje.toLowerCase().includes("productos")) {
            let lista = "Estos son nuestros productos disponibles:\n";
            productos.forEach(p => {
                lista += `- ${p.nombre}\n`;
            });
            mostrarMensaje(lista);
            mostrarMensaje("¿Cuál de estos productos quieres?");
            step = 2;
        } else {
            mostrarMensaje("Hola, bienvenido, ¿Quieres conocer los productos disponibles?");
        }
    } else if (step === 2) {
        // Usuario elige un producto
        const encontrado = productos.find(p => p.nombre.toLowerCase() === mensaje.toLowerCase());
        if (encontrado) {
            productoSeleccionado = encontrado.nombre;
            mostrarMensaje(`Has seleccionado: ${productoSeleccionado}. Aquí está el precio: ${encontrado.precio}. ¿De qué color lo quieres?`);
            step = 3;
        } else {
            mostrarMensaje("No reconocí ese producto. Por favor escribe el nombre exacto de uno de la lista.");
        }
    } else if (step === 3) {
        // Usuario elige color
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
