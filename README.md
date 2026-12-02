# Sistema de Identificación y Auxilio NFC – Alzheimer
 
Plataforma web y pulsera NFC para identificar y auxiliar a personas con Alzheimer o demencia senil que se encuentren desorientadas en Ciudad Valles, S.L.P.
 
Al acercar un teléfono a la pulsera (o escanear su código QR de respaldo) se abre una **ficha de auxilio** con los datos médicos esenciales del paciente y botones para llamar a su tutor o al 911, sin instalar ninguna app.
 
## Características
 
- Ficha de emergencia pública por pulsera (`emergencia.php?id=NFC-XXXXX`)
- Registro e inicio de sesión de tutores
- Panel para editar los datos del paciente
- Escáner de código QR
- Modo demo si no hay base de datos
## Tecnologías
 
PHP 8.2 · Apache · MySQL 8 · HTML/CSS/JavaScript · Docker
 
## Instalación
 
1. Clona el repositorio:
```bash
git clone <URL-DEL-REPOSITORIO>
cd proyect_NFC
```
 
2. Levanta los contenedores:
```bash
docker compose up -d --build
```
 
3. Importa la base de datos:
```bash
docker exec -i pulseras_nfc_db mysql -uroot -proot < src/bd_pulseras.sql
```
 
4. En `src/conexion.php` cambia `$host = 'db';` y `$pass = 'root';`.
5. Abre <http://localhost:8080>.
## Cuenta de prueba
 
- Correo: `tutor@ejemplo.com`
- Contraseña: `123456`
- Ficha de ejemplo: `/emergencia.php?id=NFC-98231`
## Estructura
 
```
proyect_NFC/
├── Dockerfile
├── docker-compose.yml
└── src/
    ├── index.php, login.php, registro.php, panel.php
    ├── emergencia.php, escaner_qr.php, admin.php
    ├── conexion.php, bd_pulseras.sql
    └── apartados/, css/, js/
```
 
## Equipo
 
Instituto Tecnológico de Ciudad Valles – Ing. en Sistemas Computacionales.
 

 
