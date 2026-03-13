 
        // Importaciones de Firebase (necesarias para el registro/login)
        import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
        import { 
            getAuth, 
            signInAnonymously, 
            signInWithCustomToken, 
            createUserWithEmailAndPassword, 
            signInWithEmailAndPassword, 
            GoogleAuthProvider, 
            signInWithPopup 
        } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";
        import { getFirestore, doc, setDoc, getDoc } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js";
        import { setLogLevel } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js";
        
        // Configuración de Firebase y Variables Globales (MANDATORIO)
        setLogLevel('Debug');
        const appId = typeof __app_id !== 'undefined' ? __app_id : 'default-app-id';
        const firebaseConfig = JSON.parse(typeof __firebase_config !== 'undefined' ? __firebase_config : '{}');
        
        // Inicialización de Firebase
        const app = initializeApp(firebaseConfig);
        const auth = getAuth(app);
        const db = getFirestore(app);

        // Proveedor de Google
        const googleProvider = new GoogleAuthProvider();

        // --- UTILIDADES ---
        
        /**
         * Redirige al usuario a la página principal.
         */
        function redirectToApp() {
            // Se asume que la página principal es index.html (como en tus archivos)
            window.location.href = 'index.html'; 
        }

        function showFeedback(message, type = 'error', redirect = false) {
            const msgEl = document.getElementById('feedback-message');
            msgEl.textContent = message;
            // Usa el color de resplandor para el éxito
            msgEl.style.backgroundColor = type === 'success' ? '#FFD700' : '#ef4444'; 
            msgEl.style.color = type === 'success' ? '#111' : 'white'; /* Texto oscuro en fondo dorado */
            
            // Mostrar
            msgEl.classList.add('show');
            
            // Ocultar después de 4 segundos y redirigir si es necesario
            setTimeout(() => {
                msgEl.classList.remove('show');
                if (redirect) {
                    redirectToApp();
                }
            }, 4000); 
        }

        /**
         * Maneja el inicio de sesión o registro con Google.
         */
        async function handleGoogleAuth() {
            try {
                const result = await signInWithPopup(auth, googleProvider);
                const user = result.user;

                // 1. Guardar/Actualizar perfil del usuario en Firestore (Private Data)
                const userDocRef = doc(db, `artifacts/${appId}/users/${user.uid}/profile/details`);
                const userDoc = await getDoc(userDocRef);

                if (!userDoc.exists()) {
                    // Si es un nuevo registro, guarda los datos básicos
                    await setDoc(userDocRef, {
                        uid: user.uid,
                        email: user.email,
                        displayName: user.displayName || 'Usuario ARTEVO',
                        createdAt: new Date().toISOString(),
                        lastLogin: new Date().toISOString()
                    });
                } else {
                    // Si ya existe, actualiza la fecha de último login
                    await setDoc(userDocRef, { lastLogin: new Date().toISOString() }, { merge: true });
                }

                showFeedback(`¡Bienvenido, ${user.displayName || 'Usuario'}! Sesión iniciada.`, 'success', true);
            
            } catch (error) {
                const errorMessage = error.message;
                // Manejo de errores específicos (ej. usuario cerró la ventana)
                if (error.code === 'auth/popup-closed-by-user') {
                    showFeedback('Inicio de sesión con Google cancelado.', 'error');
                } else {
                    showFeedback(`Error de Google Auth: ${errorMessage}`, 'error');
                }
            }
        }
        
        // --- MANEJO DE AUTENTICACIÓN (Correo/Contraseña) ---
        
        // Función para el Sign In
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;

            try {
                const userCredential = await signInWithEmailAndPassword(auth, email, password);
                const user = userCredential.user;
                
                // Opcional: Actualizar lastLogin en Firestore
                const userDocRef = doc(db, `artifacts/${appId}/users/${user.uid}/profile/details`);
                await setDoc(userDocRef, { lastLogin: new Date().toISOString() }, { merge: true });

                showFeedback(`¡Sesión iniciada correctamente! Redirigiendo...`, 'success', true);
            } catch (error) {
                const friendlyMessage = error.code === 'auth/invalid-credential' 
                    ? 'Credenciales inválidas. Verifica tu correo y contraseña.' 
                    : `Error al iniciar sesión: ${error.message}`;
                showFeedback(friendlyMessage, 'error');
            }
        });
        
        // Función para el Registro
        document.getElementById('registerForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const name = document.getElementById('registerName').value;
            const email = document.getElementById('registerEmail').value;
            const password = document.getElementById('registerPassword').value;

            try {
                const userCredential = await createUserWithEmailAndPassword(auth, email, password);
                const user = userCredential.user;

                // 2. Guardar perfil inicial del usuario en Firestore (Private Data)
                const userDocRef = doc(db, `artifacts/${appId}/users/${user.uid}/profile/details`);
                await setDoc(userDocRef, {
                    uid: user.uid,
                    email: user.email,
                    displayName: name,
                    createdAt: new Date().toISOString(),
                    lastLogin: new Date().toISOString()
                });
                
                showFeedback(`¡Registro exitoso! Bienvenido, ${name}. Redirigiendo...`, 'success', true);

            } catch (error) {
                 const friendlyMessage = error.code === 'auth/weak-password' 
                    ? 'La contraseña debe tener al menos 6 caracteres.' 
                    : error.code === 'auth/email-already-in-use' 
                    ? 'El correo electrónico ya está registrado.'
                    : `Error al registrarse: ${error.message}`;
                showFeedback(friendlyMessage, 'error');
            }
        });
        
        // Conectar botones de Google a la función
        document.getElementById('googleLoginBtn').addEventListener('click', handleGoogleAuth);
        document.getElementById('googleRegisterBtn').addEventListener('click', handleGoogleAuth);

        // --- AUTENTICACIÓN INICIAL (Canvas) ---
        // Asegurar que Firebase esté autenticado para que Firestore funcione
        if (typeof __initial_auth_token !== 'undefined' && __initial_auth_token) {
            signInWithCustomToken(auth, __initial_auth_token).catch((error) => {
                console.error("Error al iniciar sesión con token de Canvas:", error);
                signInAnonymously(auth).catch(e => console.error("Error al iniciar sesión anónimamente:", e));
            });
        } else {
             signInAnonymously(auth).catch(e => console.error("Error al iniciar sesión anónimamente:", e));
        }

    
        // --- LÓGICA DE TRANSICIÓN DE TARJETA Y FONDO ---
        const container = document.getElementById('container');
        
        /**
         * Alterna el estado de la tarjeta (Login <-> Registro) y el fondo del body.
         */
        function toggle() {
            container.classList.toggle('active');
            
            // Cambiar el fondo al girar
            document.body.style.background =
                container.classList.contains('active')
                    ? "linear-gradient(135deg, #2c2c2c 50%, #dcdcdc 50%)"
                    : "linear-gradient(135deg, #dcdcdc 50%, #2c2c2c 50%)";
        }