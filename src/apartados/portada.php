<!-- SECCIÓN PRINCIPAL: MÓDULO DE AUXILIO E IDENTIFICACIÓN -->
<section class="seccion-hero-escaner">
    <div class="contenedor">
        
        <div class="tarjeta-escaner-principal animar-fade-up">
            
            <div class="insignia-emergencia">
                <span class="punto-pulso-rojo"></span> Módulo de Auxilio Inmediato
            </div>
            
            <h1 class="titulo-escaner">Identifica a un Adulto Mayor</h1>
            <p class="subtitulo-escaner">
                Aproxima tu teléfono móvil al <strong>sticker / chip NFC</strong> de la pulsera para abrir la ficha médica de auxilio. Si tu dispositivo no cuenta con lectura NFC, utiliza la cámara para escanear el código QR de respaldo.
            </p>

            <!-- CONTENEDOR PRINCIPAL DE MÉTODOS DE ESCANEO -->
            <div class="caja-metodos-escaner">
                
                <!-- Método 1: Lectura NFC Directa -->
                <div class="tarjeta-metodo nfc">
                    <div class="icono-metodo-nfc">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M6 8.32a7.43 7.43 0 0 1 0 7.36"/>
                            <path d="M9.46 6.21a11.76 11.76 0 0 1 0 11.58"/>
                            <path d="M12.91 4.1a16.1 16.1 0 0 1 0 15.8"/>
                            <path d="M16.37 2a20.44 20.44 0 0 1 0 20"/>
                        </svg>
                    </div>
                    <div class="detalles-metodo">
                        <h3>Lectura Automática NFC</h3>
                        <p>Aproxima la parte trasera del smartphone a la pulsera para abrir la ficha en segundos.</p>
                    </div>
                </div>

                <!-- Método 2: Escáner de Código QR por Cámara -->
                <div class="tarjeta-metodo qr">
                    <div class="detalles-metodo">
                        <h3>Escanear Código QR</h3>
                        <p>Si la lectura NFC no reacciona, utiliza la cámara de tu teléfono.</p>
                    </div>
                    <a href="escanear_qr.php" class="boton-abrir-qr">
                        📷 Abrir Cámara QR
                    </a>
                </div>

            </div>

            <!-- Demostración Rápida para Pruebas -->
            <div class="enlace-demo">
                <span>¿Realizando pruebas del proyecto?</span>
                <a href="emergencia.php?id=demo">Ver Ficha Médica de Ejemplo ➔</a>
            </div>

        </div>

    </div>
</section>

<!-- SECCIÓN: ACCESO A PANEL DE CUIDADORES -->
<section class="seccion-acceso-tutores">
    <div class="contenedor">
        <div class="tarjeta-tutor-banner animar-fade-up">
            <div class="info-tutor-banner">
                <div class="icono-banner">🏷️</div>
                <div>
                    <h2>Panel de Control para Cuidadores</h2>
                    <p>Vincula stickers NFC a la ficha médica de tu familiar, actualiza teléfonos de emergencia y dosis de medicamentos en la nube sin reprogramar el chip físico.</p>
                </div>
            </div>
            <div class="acciones-tutor-banner">
                <a href="login.php" class="boton-login">Iniciar Sesión</a>
                <a href="registro.php" class="boton-registro">Registrar Nuevo Tutor</a>
            </div>
        </div>
    </div>
</section>

<!-- SECCIÓN: VENTAJAS DEL STICKER NFC PASIVO -->
<section class="seccion-puntos-clave">
    <div class="contenedor">
        <div class="encabezado-seccion animar-fade-up">
            <h2>Ventajas de los Stickers NFC Pasivos</h2>
            <p>Infraestructura accesible, durable y de alto rendimiento adaptada a las condiciones locales de la Huasteca Potosina.</p>
        </div>

        <div class="cuadrícula-puntos">
            <div class="tarjeta-punto animar-fade-up">
                <div class="icono-punto">🏷️</div>
                <h3>Chips NTAG / Stickers Pasivos</h3>
                <p>No contienen baterías ni requieren recarga[cite: 6]. Operan por inducción magnética al detectar la antena del smartphone[cite: 6].</p>
            </div>
            
            <div class="tarjeta-punto animar-fade-up">
                <div class="icono-punto">💧</div>
                <h3>Encapsulado Impermeable</h3>
                <p>Al colocarse dentro o sobre la pulsera de silicona, el sticker resiste agua, sudor y el calor extremo de la región[cite: 5, 23].</p>
            </div>
            
            <div class="tarjeta-punto animar-fade-up">
                <div class="icono-punto">🌐</div>
                <h3>Formato Estándar NDEF</h3>
                <p>Graba enlaces web directos para apertura instantánea en cualquier celular sin necesidad de instalar aplicaciones[cite: 6, 7].</p>
            </div>
        </div>
    </div>
</section>