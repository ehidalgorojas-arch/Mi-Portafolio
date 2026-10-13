# Documentación Técnica del Proyecto: Mi-Portafolio

## 1. Resumen Ejecutivo y Visión del Proyecto

**Mi-Portafolio** es una plataforma web personal, interactiva y modular desarrollada por **Purur_In** (estudiante de Desarrollo de Aplicaciones Web - DAW). El sitio funciona como escaparate profesional, catálogo técnico de proyectos y biblioteca musical personal.

### Objetivos Principales:
1. **Presentación Profesional e Identidad Técnica:** Exponer competencias en desarrollo backend (PHP 8, Java, SQL relacional) y frontend con diseño estructurado estilo *Bento Grid*.
2. **Experiencia de Usuario Fluida (SPA Híbrida):** Implementar navegación sin recargas completas (PJAX/Fetch) para permitir la persistencia ininterrumpida de música de fondo ambiental (*Background Music*).
3. **Internacionalización Nativa (i18n):** Soporte multi-idioma (Español, Inglés y Japonés) basado en diccionarios desacoplados, sesiones y cookies de larga duración.
4. **Integración con Servicios Externos:** 
   - Widget interactivo en vivo con la API oficial de Spotify (mostrando la canción en reproducción en tiempo real mediante OAuth).
   - Scraper y analizador dinámico de playlists públicas de Spotify con enriquecimiento de metadatos (portadas en alta resolución mediante OpenGraph y clasificación de géneros musicales vía Apple iTunes API).
5. **Persistencia Ligera y Eficiente:** Libro de visitas público y sistemas de caché estructurados en archivos JSON sin necesidad obligatoria de motor de bases de datos para su despliegue base.

---

## 2. Infraestructura y Arquitectura del Sistema

### 2.1 Pila Tecnológica (Tech Stack)
* **Servidor Web:** Apache HTTP Server (Compatible con entornos locales XAMPP/WAMP/LAMP y hosting Linux).
* **Lenguaje Backend:** PHP 8.x (orientado a modularidad mediante `includes/`, gestión de peticiones cURL concurrentes y manejo de sesiones).
* **Frontend:**
  * **HTML5 Semántico:** Estructura accesible con tags (`<main>`, `<aside>`, `<nav>`, `<article>`, `<header>`, `<footer>`).
  * **CSS3 Moderno:** Variables CSS personalizadas (`CSS Custom Properties`) para cambio reactivo de tema Claro/Oscuro, CSS Grid de 12 columnas (Bento Grid) y Flexbox.
  * **JavaScript Vanilla (ES6+):** Sin dependencias pesadas de frameworks; arquitectura basada en módulos funcionales, eventos delegados, `IntersectionObserver`, `DOMParser` y llamadas asíncronas `fetch()`.
* **APIs Externas y CDN:**
  * **Spotify Web API & Spotify Embeds:** Consulta de estado en tiempo real y lectura de listas.
  * **iTunes Search API:** Inferencia automatizada de géneros por artista.
  * **GitHub Contributions API (ghchart):** Gráfico SVG dinámico del historial de commits.
  * **Google Fonts:** Fuentes *DM Mono*, *Instrument Sans*, *JetBrains Mono*, *Inter*, etc.
  * **Font Awesome 6.7.0 (CDN):** Iconografía vectorial con soporte de accesibilidad.

### 2.2 Diagrama Arquitectónico

```text
+-----------------------------------------------------------------------------------+
|                                 CLIENTE (Navegador)                               |
|  - ThemeManager (theme.js)           - BGM Controller (music.js)                  |
|  - SPA Router / PJAX (nav.js)         - Spotify Poller (spotify.js)                |
|  - CD Modal & Shelf (cd-archive.js)   - Main Interactions (main.js)                |
+-----------------------------------------------------------------------------------+
                                   │            ▲
           HTTP / Fetch (PJAX)     │            │ JSON / HTML Partials
                                   ▼            │
+-----------------------------------------------------------------------------------+
|                            SERVIDOR WEB (Apache / PHP 8)                          |
|                                                                                   |
|  [Vistas Principales]                                                             |
|   ├── index.php (Bento Grid)             ├── toolkit.php (Habilidades)            |
|   ├── profile.php (Perfil Sticky)        ├── guestbook.php (Libro Visitas)        |
|   └── work.php (Proyectos)               └── cd-archive.php (Catálogo Musical)    |
|                                                                                   |
|  [Módulos y Núcleo]                                                               |
|   ├── includes/header.php (HTML base, nav, theme switch, selector idioma)         |
|   ├── includes/footer.php (Cierre, escaneo automático de audio, scripts)          |
|   ├── includes/lang.php   (Motor de i18n: sesiones, cookies, helper t())          |
|   └── includes/icon_helper.php (Traducción de emojis a Font Awesome)              |
|                                                                                   |
|  [Endpoints API]                                                                  |
|   ├── api/spotify.php (Currently Playing con caché de token en sys_get_temp_dir)  |
|   ├── api/spotify-auth.php (OAuth 2.0 handshake con Spotify Developer)            |
|   └── api/spotify-playlist.php (Scraper concurrente cURL + iTunes Genre Resolver) |
+-----------------------------------------------------------------------------------+
          │                                                  │
          ▼                                                  ▼
+-----------------------+                         +----------------------+
|  ALMACÉN DE DATOS     |                         |  SERVICIOS EXTERNOS  |
|  (data/*.json)        |                         |                      |
|  - guestbook.json     |                         |  - Spotify Accounts  |
|  - spotify.json       |                         |  - Spotify API       |
|  - tracks_cache.json  |                         |  - iTunes API        |
|  - artists_genre_cache|                         |  - GitHub Chart      |
+-----------------------+                         +----------------------+
```

---

## 3. Estructura de Directorios del Proyecto

```text
Mi-Portafolio/
│
├── api/                                 # Endpoints JSON y servicios backend
│   ├── spotify.php                      # Consulta de canción actual en vivo
│   ├── spotify-auth.php                 # Autenticación y obtención de refresh_token
│   └── spotify-playlist.php             # Procesador concurrente de playlists
│
├── assets/                              # Recursos estáticos
│   ├── css/
│   │   └── styles.css                   # Hoja de estilos globales (1400+ líneas)
│   ├── img/
│   │   ├── avatar.png                   # Imagen de perfil de Purur_In
│   │   ├── idioma.png                   # Icono para selector de idioma
│   │   ├── idiomaN.png                  # Variante de icono de idioma
│   │   └── language.jpg                 # Recurso gráfico de idioma
│   ├── js/
│   │   ├── cd-archive.js                # Lógica del modal y búsqueda de CDs
│   │   ├── main.js                      # Inicialización, menús, scroll y breadcrumbs
│   │   ├── music.js                     # Reproductor de música de fondo (BGM)
│   │   ├── nav.js                       # Enrutador SPA/PJAX sin corte de audio
│   │   ├── spotify.js                   # Polling asíncrono del widget Spotify
│   │   └── theme.js                     # Gestor de tema claro/oscuro (ThemeManager)
│   ├── media/
│   │   └── Youkoso Hitori Bocchi...mp3  # Audio principal de fondo detectado
│   └── music/
│       └── 午睡にたらす釣り糸...mp3       # Pistas adicionales de colección
│
├── config/                              # Archivos de configuración
│   ├── db.php                           # Configuración reservada para Base de Datos
│   └── spotify.php                      # Credenciales y tokens de la API de Spotify
│
├── data/                                # Persistencia y cachés en formato JSON
│   ├── artists_genre_cache.json         # Caché de géneros musicales por artista
│   ├── guestbook.json                   # Almacén de firmas del libro de visitas
│   ├── spotify.json                     # Lista curada de temas y playlist por defecto
│   └── tracks_cache.json                # Caché de carátulas y metadatos de canciones
│
├── includes/                            # Componentes PHP reutilizables
│   ├── footer.php                       # Pie de página y reproductor de audio
│   ├── header.php                       # Cabecera HTML, navegación y barra de estado
│   ├── icon_helper.php                  # Reemplazo accesible de emojis por iconos
│   └── lang.php                         # Núcleo de internacionalización (i18n)
│
├── lang/                                # Diccionarios de traducción
│   ├── en.php                           # Traducciones en Inglés
│   ├── es.php                           # Traducciones en Español
│   └── ja.php                           # Traducciones en Japonés
│
├── cd-archive.php                       # Vista: Colección y explorador de música
├── guestbook.php                        # Vista: Libro de firmas público interactivo
├── index.php                            # Vista: Página de inicio Bento Grid
├── profile.php                          # Vista: Perfil extendido y trayectoria
├── toolkit.php                          # Vista: Inventario de tecnologías y herramientas
└── work.php                             # Vista: Catálogo de proyectos destacados
```

---

## 4. Documentación Detallada de Archivos PHP

### 4.1 Vistas Principales (Páginas del Sitio)

#### 1. `index.php`
* **Finalidad:** Página de aterrizaje (*Landing page*) del portafolio. Presenta una vista panorámica del perfil profesional del autor utilizando un diseño estructurado tipo *Bento Grid*.
* **Estructura Modular (Bento Cards):**
  * `col-5 (home)`: Presentación breve (`brand-bio`) y menú vertical de navegación interna con descripciones rápidas.
  * `col-7 (profile-bento-card)`: Tarjeta de perfil con avatar (`avatar.png`), estado "dnd" (*Do Not Disturb*), rol profesional, descripción detallada y pie de metadatos procesados con `process_icons_in_text()`.
  * `col-12 (spotify-bento-card)`: Widget que se actualiza dinámicamente mediante `spotify.js` reflejando la canción activa o el estado en silencio (*quiet*).
  * `col-12 (github-card)`: Módulo de actividad de desarrollo que incrusta el gráfico de contribuciones de GitHub generado en tiempo real vía `https://ghchart.rshah.org/0A7F67/ehidalgorojas-arch`.
  * `col-6 (Core Stack)`: Lista de tecnologías dominantes (Java & Swing, MySQL, PHP & HTML5, Git & VS Code).
  * `col-6 (Proyecto Destacado)`: Resumen del proyecto principal "Federación Deportiva" con enlace directo a `work.php`.
  * `col-12 (guestbook-card)`: Banner publicitario que invita a firmar el libro de visitas público.

#### 2. `profile.php`
* **Finalidad:** Página de perfil en profundidad, diseñada con un esquema dividido *Sticky Sidebar + Scroll Content*.
* **Secciones Técnicas:**
  * `profile-sticky-sidebar`: Columna izquierda fijada que muestra el identificador de página `profile / 01` y la biografía sintética.
  * `profile-scroll-content`:
    * *Sección 1 (Working Thesis):* Filosofía de desarrollo ("primero entiendo cómo funciona, luego lo hago cómodo de usar").
    * *Sección 2 (Background):* Trayectoria académica y motivación autodidacta en dos columnas.
    * *Sección 3 (Focus Row):* Indicadores de enfoque actual (Estudiando, Construyendo, Coleccionando).
    * *Sección 4 (Timeline Minimal):* Línea de tiempo cronológica con los hitos educativos y proyectos formativos.

#### 3. `work.php`
* **Finalidad:** Catálogo de proyectos de software categorizados según estado y especialidad técnica.
* **Componentes:**
  * *Proyecto Destacado (Featured Card):* "Federación Deportiva", sistema híbrido de escritorio (Java Swing + JDBC) y web (PHP 8 + MySQL con Triggers y Procedimientos Almacenados).
  * *Rejilla de Proyectos Secundarios (`work-grid`):*
    1. *Web Interface (Completado):* Maquetación y componentes de interfaces web en PHP y CSS3.
    2. *Music Library (Completado):* Integración de APIs de Spotify y filtrado dinámico.
    3. *Java Desktop (En desarrollo):* Aplicaciones modulares con Swing y persistencia JDBC.
    4. *AI & Automation (En desarrollo):* Scripts de procesamiento de texto y utilidades en Python.

#### 4. `toolkit.php`
* **Finalidad:** Desglose categorizado de herramientas, lenguajes, entornos de desarrollo y prácticas profesionales.
* **Módulos:**
  * `01 / CORE LANGUAGES`: Java 17/21, PHP 8.x, SQL (MySQL) y HTML5/CSS3.
  * `02 / DEV ENVIRONMENT`: VS Code, NetBeans/IntelliJ, Git & GitHub, MySQL Workbench, XAMPP/Apache.
  * `03 / OS & TERMINAL`: Windows 11 y Linux (Debian / WSL).
  * `04 / PRACTICES`: Clean Code, arquitectura MVC y modularidad desacoplada.
  * `05 / LEARNING NEXT`: Docker, APIs RESTful avanzadas y frameworks modernos.

#### 5. `guestbook.php`
* **Finalidad:** Sistema interactivo de libro de visitas donde los visitantes pueden dejar mensajes públicos.
* **Lógica Backend y Flujo de Datos:**
  * Verifica y crea la carpeta `data/` y el archivo `data/guestbook.json` si no existen previamente.
  * **Procesamiento POST:**
    * Valida que los campos `name` y `message` no estén vacíos.
    * Sanitiza las entradas con `htmlspecialchars($str, ENT_QUOTES, 'UTF-8')` y `nl2br()` para mitigar vulnerabilidades de inyección XSS.
    * Genera un identificador único con `uniqid()` y fecha formateada (`d M Y, H:i`).
    * Inserta el registro al principio del array con `array_unshift()` para mantener el orden cronológico descendente.
    * Guarda en `guestbook.json` con `JSON_PRETTY_PRINT`.
    * Aplica el patrón **Post-Redirect-Get (PRG)** redireccionando a `guestbook.php?submitted=1` para evitar reenvíos accidentales por recarga de página.
  * **Renderizado:** Lee el archivo JSON y dibuja las tarjetas públicas o un mensaje de lista vacía.

#### 6. `cd-archive.php`
* **Finalidad:** Catálogo multimedia interactivo de música personal que actúa como archivador de discos CD y explorador en vivo de playlists de Spotify.
* **Lógica Backend (PHP):**
  * Lee la lista de canciones desde `data/spotify.json`.
  * Ordena los temas por índice de popularidad mediante `usort()`.
  * Calcula dinámicamente frecuencias de géneros musicales (`$genreCounts`) y relación de artistas únicos.
  * Extrae portadas distintas para el efecto visual *Hero Stack* 3D.
  * Serializa la lista en JavaScript seguro mediante `json_encode(..., JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP)`.
* **Lógica Frontend (Script embebido):**
  * `cardHTML(t, i)`: Genera tarjetas de canciones con carga perezosa (`loading="lazy"`) y fallback automático de carátulas (`svg placeholder`).
  * `renderMore()`: Paginación infinita por bloques de 20 discos.
  * `apply()`: Filtrado reactivo en memoria por texto y género seleccionado.
  * Integración con `#playlistForm`: Consume `api/spotify-playlist.php` para cargar playlists externas en tiempo real, regenerando filtros y métricas al instante.
  * `openCdModal(t, imgSrc)` / `closeCdModal()`: Muestra modal emergente con detalles, valoración en estrellas basada en popularidad y bloqueo del scroll del documento.

---

### 4.2 Módulos Reutilizables (`includes/`)

#### 1. `includes/header.php`
* **Finalidad:** Cabecera común a todas las vistas. Inicia sesión PHP, carga el motor de traducción `lang.php`, define metadatos HTML5, fuentes e iconos CDN.
* **Componentes Clave:**
  * Carga anticipada de `assets/js/theme.js` en el `<head>` para evitar parpadeos visuales de tema (*FOUC*).
  * Estilos globales con parámetro de invalidación de caché (`styles.css?v=<?php echo time(); ?>`).
  * Barra de navegación con indicador de clase `.active` evaluando la variable `$currentPage`.
  * Menú desplegable de selección de idioma (Español, English, 日本語).
  * Botón accesible de alternancia de tema (`#theme-toggle`) con atributos ARIA.
  * Botón hamburguesa responsive (`#menu-toggle`).

#### 2. `includes/footer.php`
* **Finalidad:** Cierre de estructura HTML, créditos de autoría y motor de reproducción de música ambiental.
* **Mecanismo de Detección de Audio:**
  * Escanea dinámicamente el directorio `assets/media/` con `scandir()`.
  * Detecta extensiones válidas de audio (`mp3`, `ogg`, `wav`, `m4a`, `aac`).
  * Si localiza una pista, renderiza el elemento `<audio id="bgm">` con controles flotantes (Play/Pause, Reinicio, Slider de volumen) y enlaza `assets/js/music.js`.
  * Inyecta de forma centralizada los scripts `main.js`, `spotify.js` y `nav.js`.

#### 3. `includes/lang.php`
* **Finalidad:** Controlador de internacionalización (i18n).
* **Variables y Funciones:**
  * `$available = ['es', 'en', 'ja']`: Idiomas permitidos.
  * **Gestión de Selección:** Si se recibe `$_GET['lang']`, lo almacena en `$_SESSION['lang']`, establece una cookie persistente `lang` válida por 1 año (`time() + 31536000`), y redirige a la URL limpia sin parámetros mediante `header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'))`.
  * **Carga de Diccionario:** Requiere el archivo correspondiente en `lang/{$lang}.php`.
  * **Función `t(string $key): string`:**
    * *Objetivo:* Devuelve el texto traducido para una clave dada.
    * *Seguridad:* Protege contra inyecciones XSS aplicando `htmlspecialchars()`. Si la clave no existe en el diccionario, retorna la propia clave como fallback.

#### 4. `includes/icon_helper.php`
* **Finalidad:** Mapeo de emojis textuales a iconos vectoriales de Font Awesome para mantener un diseño visual profesional y accesible.
* **Funciones:**
  * **`render_icon($emoji)`:**
    * Mapea `'📍'` a `<i class="fas fa-map-pin" title="Location"></i>`.
    * Mapea `'📅'` a `<i class="fas fa-calendar" title="Date"></i>`.
    * Mapea `'⚡'` a `<i class="fas fa-bolt" title="Lightning"></i>`.
    * Retorna el icono HTML o el emoji original si no está registrado.
  * **`process_icons_in_text($text)`:**
    * Recorre el texto de entrada y sustituye todas las ocurrencias de emojis reconocidos mediante `str_replace()`.

---

### 4.3 Endpoints Backend y Servicios de API (`api/`)

#### 1. `api/spotify.php`
* **Finalidad:** Endpoint JSON que proporciona los datos de la canción que Purur_In está escuchando en Spotify en tiempo real.
* **Lógica Técnica y Flujo de Ejecución:**
  * Define cabeceras JSON y directivas contra almacenamiento en caché (`Cache-Control: no-cache, no-store, must-revalidate`).
  * Lee credenciales de `config/spotify.php` (`client_id`, `client_secret`, `refresh_token`).
  * **Mecanismo de Caché de Tokens:** 
    * Comprueba la existencia de un archivo temporal en `sys_get_temp_dir() . '/spotify_access_token_' . md5($clientId) . '.json'`.
    * Si el token en caché es válido y le restan más de 30 segundos de vigencia, lo reutiliza directamente, ahorrando peticiones HTTP a Spotify.
    * Si expiró o no existe, ejecuta una llamada cURL POST a `https://accounts.spotify.com/api/token` con `grant_type=refresh_token` y cabecera HTTP Basic Auth. Al recibir el nuevo token, lo guarda en el archivo temporal con su marca de tiempo de expiración.
  * **Consulta de Reproductor:**
    * Ejecuta llamada cURL GET a `https://api.spotify.com/v1/me/player/currently-playing` con el Access Token Bearer.
    * Si la API retorna código HTTP `204 No Content` o el usuario no está reproduciendo música, devuelve `{"isPlaying": false}`.
    * Si hay una pista en reproducción, extrae nombre, artistas concatenados, álbum, carátula, URL externa y tiempos de progreso (`progress_ms`) y duración total (`duration_ms`).

#### 2. `api/spotify-auth.php`
* **Finalidad:** Herramienta administrativa para realizar el flujo de autorización OAuth 2.0 (Authorization Code Flow) y obtener el `refresh_token` permanente de Spotify.
* **Flujo de Trabajo:**
  * **Paso 1 (Redirección):** Si se invoca sin parámetros, construye dinámicamente la URL de autorización hacia `https://accounts.spotify.com/authorize` solicitando los alcances `user-read-currently-playing` y `user-read-playback-state`, redirigiendo al navegador.
  * **Paso 2 (Intercambio de Código):** Al regresar de Spotify con `$_GET['code']`, envía una petición cURL POST a `https://accounts.spotify.com/api/token` con el código y credenciales.
  * **Persistencia Automatizada:** Al obtener el `refresh_token`, regenera y sobrescribe directamente el archivo `config/spotify.php` mediante `var_export()`, dejando el sistema configurado sin necesidad de edición manual.

#### 3. `api/spotify-playlist.php`
* **Finalidad:** Scraper y procesador concurrente de playlists públicas de Spotify. Permite explorar cualquier lista pública introduciendo su URL.
* **Mecanismos de Alto Rendimiento:**
  1. **Extracción de ID:** Extrae el identificador alfanumérico de la playlist desde URLs completas o códigos de embed.
  2. **Lectura de Embed Público:** Realiza una petición cURL al embed oficial de Spotify (`https://open.spotify.com/embed/playlist/{id}`) y extrae el JSON hidratado de la etiqueta `<script id="__NEXT_DATA__">`.
  3. **Descarga Concurrente de Metadatos con `curl_multi`:**
     * Para obtener carátulas en alta calidad y años de lanzamiento reales, divide las canciones en lotes de 30 (`array_chunk`) y ejecuta peticiones paralelas con `curl_multi_init()`.
     * Parsea las etiquetas OpenGraph (`og:image` y `og:description`).
     * Persiste los resultados en `data/tracks_cache.json`.
  4. **Inferencia Automática de Géneros con iTunes API:**
     * Extrae los artistas primarios únicos de la lista.
     * Consulta de forma concurrente mediante `curl_multi` en lotes de 20 a `https://itunes.apple.com/search?term={artista}&entity=musicArtist&limit=1`.
     * Obtiene el valor `primaryGenreName` y lo almacena en `data/artists_genre_cache.json`.
  5. **Salida JSON:** Devuelve el listado completo procesado con éxito, listo para alimentar el catálogo en el navegador.

---

### 4.4 Archivos de Configuración y Diccionarios

* **`config/spotify.php`:** Retorna un array con las credenciales de Spotify Developer (`client_id`, `client_secret`, `refresh_token`).
* **`config/db.php`:** Archivo reservado para futuras conexiones PDO/MySQL destinadas a la gestión ampliada de proyectos de base de datos.
* **`lang/es.php`, `lang/en.php`, `lang/ja.php`:** Diccionarios de traducción estructurados en arrays asociativos clave-valor. Proveen textos para navegación, biografía, descripciones de proyectos, textos de la API de Spotify y etiquetas del libro de visitas en sus respectivos idiomas.

---

## 5. Documentación Detallada de Archivos JavaScript (`assets/js/`)

### 1. `assets/js/theme.js`
* **Finalidad:** Gestionar el cambio de tema visual (Modo Oscuro / Modo Claro) con persistencia en el navegador y prevención del efecto de parpadeo inicial (*Flash of Unstyled Theme*).
* **Objeto Global:** `window.ThemeManager`
* **Métodos y Responsabilidades:**
  * `init()`: Lee el tema almacenado en `localStorage.getItem('theme')` (o aplica `'dark'` por defecto) y ejecuta `applyTheme()` antes de que el navegador complete el renderizado del DOM.
  * `applyTheme(theme)`: Modifica el elemento raíz `<html>`, añadiendo o eliminando el atributo `data-theme="light"`. Llama a `updateSwitch()`.
  * `toggleTheme()`: Alterna entre `'dark'` y `'light'`, actualiza `localStorage` y aplica el nuevo tema.
  * `updateSwitch(theme)`: Sincroniza el elemento `#theme-toggle` actualizando `aria-checked`, la clase `.light-active`, el título descriptivo y la clase del icono de Font Awesome (`fas fa-sun` vs `fas fa-moon`).
  * `setupListeners()`: Vincula un listener permanente al `document` para capturar clics en `#theme-toggle` y soporte de teclado accesible para las teclas `Enter` y `Espacio` (`e.key === ' '`).

### 2. `assets/js/nav.js`
* **Finalidad:** Proporcionar navegación fluida estilo Single Page Application (SPA) / PJAX ligero, evitando la recarga completa del navegador. Su objetivo primordial es **evitar que la música de fondo se interrumpa al cambiar de sección**.
* **Lógica y Flujo de Ejecución:**
  * **Intercepción de Enlaces:** Captura el evento `click` sobre enlaces locales `<a>` que apunten a archivos `.php`, excluyendo enlaces externos, descargas y cambios de idioma con `?lang=`.
  * **Intercepción de Formularios:** Captura envíos `POST` dentro de `.site-container` (como el del libro de visitas) y los despacha vía `fetch()` con `FormData`.
  * **Función `load(url, options, push)`:**
    1. Realiza una petición asíncrona `fetch(url)`.
    2. Convierte la respuesta HTML en un documento DOM virtual usando `DOMParser()`.
    3. Actualiza el título (`document.title`) y el atributo de página del body (`data-page`).
    4. Sincroniza las clases `.active` de la barra de navegación.
    5. Reemplaza exclusivamente el contenedor `.site-container` del DOM actual con el nuevo, **manteniendo intacto el reproductor `<audio id="bgm">` del footer**.
    6. Re-ejecuta scripts en línea presentes en el nuevo contenido creando nuevos elementos `<script>`.
    7. Gestiona el historial con `history.pushState()` y soporta la navegación del usuario mediante el evento `window.addEventListener('popstate', ...)`.
    8. Llama a `window.initPage()` y `window.updateSpotifyWidget()` para reiniciar listeners y widgets.

### 3. `assets/js/music.js`
* **Finalidad:** Controlar el reproductor de audio ambiental (*Background Music - BGM*), gestionando volumen, tiempo transcurrido y superando las políticas estrictas de Autoplay de los navegadores modernos.
* **Lógica Técnica:**
  * **Persistencia de Estado:** Almacena en `localStorage` con la clave `'bgm-state-v2'` un objeto JSON con `{ time, paused, volume }`.
  * **Control de Volumen:** Enlaza el input `#bgmVolume` para ajustar `audio.volume` en tiempo real y guardar cambios.
  * **Reanudación Exacta:** En el evento `loadedmetadata`, posiciona `audio.currentTime` en el segundo exacto donde se quedó el usuario al cambiar de página.
  * **Bypass de Autoplay:** Si `audio.play()` es bloqueado por el navegador (común en Chrome/Firefox sin interacción previa), activa `audio.muted = true` para iniciar la reproducción en silencio. Registra listeners únicos en `pointerdown`, `keydown` y `touchstart` para desmutear (`audio.muted = false`) tan pronto como el usuario interactúe con la página.
  * **Botones de Control:**
    * `#bgmToggle`: Alterna entre reproducción y pausa, actualizando el símbolo del botón (`❚❚` vs `▶`).
    * `#bgmRestart`: Reinicia la canción al segundo 0 (`audio.currentTime = 0`).

### 4. `assets/js/spotify.js`
* **Finalidad:** Consultar periódicamente la actividad musical del autor y actualizar el widget interactivo en la página principal.
* **Lógica Técnica:**
  * **Función `updateSpotifyWidget()`:**
    * Ejecuta `fetch('api/spotify.php')`.
    * Si `isPlaying: true`: calcula tiempos en formato `m:ss`, calcula el porcentaje de reproducción `(progressMs / durationMs) * 100`, inyecta la portada del álbum, título, artista y barra de progreso animada, asignando la clase `.active`.
    * Si `isPlaying: false`: retira la clase `.active` y asigna `.quiet` mostrando el estado en reposo.
  * **Polling Automático:** Ejecuta la función al cargar el DOM y establece un temporizador recurrente con `setInterval(updateSpotifyWidget, 12000)` (cada 12 segundos).

### 5. `assets/js/main.js`
* **Finalidad:** Orquestar componentes interactivos globales de interfaz y animaciones de entrada.
* **Componentes:**
  * **Menú de Idioma:** Controla el despliegue de `.lang-menu` al pulsar el botón y gestiona el cierre automático al hacer clic fuera del menú.
  * **Menú Móvil Hamburguesa:** Controla el botón `#menu-toggle` y los enlaces `#nav-links`, sincronizando el atributo `aria-expanded` para lectores de pantalla.
  * **Función `initPage()`:**
    * *Animaciones de Entrada:* Utiliza `IntersectionObserver` para añadir clases `.fade-in` y `.fade-in-up` escalonadas con retardo (`index * 50ms`) a tarjetas Bento y elementos de proyectos.
    * *Efecto Hover en Enlaces:* Aplica una traslación suave (`translateX(6px)`) en enlaces de secciones.
    * *Migas de Pan Dinámicas (Breadcrumbs):* Genera e inserta automáticamente un componente `<nav class="breadcrumbs">` en páginas internas basándose en `document.body.dataset.page`.
  * **Exportación Global:** Expone `window.initPage = initPage` para permitir que `nav.js` reactive las animaciones tras una transición PJAX.

### 6. `assets/js/cd-archive.js`
* **Finalidad:** Complemento para la interacción del catálogo de música y apertura de modales basados en atributos HTML `data-*`.
* **Funciones:**
  * `openCdModal(card)`: Extrae información de los atributos `data-img`, `data-title`, `data-artist`, `data-note` y `data-rating`, genera la representación en estrellas (`★`/`☆`), activa el modal y bloquea el desplazamiento del body.
  * `closeCdModal(event)`: Cierra el modal y restablece el scroll del body.
  * *Filtrado Dinámico en Tiempo Real:* Listener sobre `.cd-search-input` para mostrar u ocultar tarjetas `.cd-card` mediante coincidencia de texto en título, artista o género.

---

## 6. Documentación de Archivos Multimedia y Recursos Estáticos

### 6.1 Audio (`assets/media/` y `assets/music/`)
* **`assets/media/Youkoso Hitori Bocchi - Suuito.mp3`:**
  * *Propósito:* Pista de audio ambiental principal. Es detectada automáticamente por el escáner de `includes/footer.php` para ser reproducida en bucle (`loop`) como música de fondo.
* **`assets/music/午睡にたらす釣り糸 - Pearl Brothers.mp3`:**
  * *Propósito:* Pista de música de archivo/reserva que forma parte del repositorio de audio personal.

### 6.2 Imágenes (`assets/img/`)
* **`avatar.png`:** Fotografía de perfil del autor en formato PNG con fondo transparente, optimizada para la tarjeta de presentación Bento en `index.php`.
* **`idioma.png` / `idiomaN.png`:** Iconos en mapa de bits para ilustrar el selector de idiomas en el encabezado.
* **`language.jpg`:** Imagen gráfica complementaria para recursos de localización.

---

## 7. Documentación de Archivos de Datos (`data/`)

Los archivos en `data/` proporcionan persistencia sin sobrecarga de base de datos relacional para funciones de lectura/escritura rápida:

| Archivo | Estructura | Finalidad |
|---|---|---|
| `guestbook.json` | Array de objetos `[{ id, name, handle, message, date }]` | Almacén persistente de mensajes y firmas públicas del libro de visitas. |
| `spotify.json` | Objeto `{ playlist_url, tracks: [...] }` | Colección musical predefinida y base para el catálogo inicial de `cd-archive.php`. |
| `tracks_cache.json` | Objeto clave-valor indexado por Track ID `{ [id]: { img, album, year } }` | Caché persistente de carátulas y años resueltos por web scraping OpenGraph. |
| `artists_genre_cache.json` | Objeto clave-valor indexado por Artista `{ [nombre]: "Género" }` | Caché persistente de géneros musicales clasificados a través de Apple iTunes API. |

---

## 8. Arquitectura de Estilos (`assets/css/styles.css`)

El archivo CSS principal contiene más de 1400 líneas estructuradas con metodología de diseño modular y diseño de sistemas:

### 8.1 Sistema de Tokens y Variables CSS
* **Modo Oscuro (`:root`):**
  * Fondo: `#0B0F17` (Azul marino pizarra profundo).
  * Tarjetas: `#161F30` y bordes sutiles `#243047`.
  * Acento primario: `#0A7F67` (Verde bosque profundo).
  * Tipografías: Variables para fuentes monoespaciadas (`--font-mono: 'JetBrains Mono'`) y sans-serif (`--font-sans: 'Inter'`).
* **Modo Claro (`html[data-theme="light"]`):**
  * Fondo: `#F4F5F7` (Gris neutro limpio).
  * Tarjetas: `#FFFFFF` (Blanco puro con sombras suaves).
  * Acento primario: `#1A4D7A` (Azul zafiro).

### 8.2 Grid Bento de 12 Columnas
El diseño de `index.php` utiliza una cuadrícula adaptable dividida en columnas:
* `.col-5` (41.6% de ancho) para la tarjeta de marca y enlaces.
* `.col-7` (58.3% de ancho) para la tarjeta principal de perfil.
* `.col-6` (50% de ancho) para el stack y proyecto destacado.
* `.col-12` (100% de ancho) para el widget de Spotify, gráfico de GitHub y banner del libro de visitas.
* Sistema completamente responsive que colapsa a 1 columna completa en dispositivos móviles (`max-width: 768px`).

---

## 9. Seguridad, Rendimiento y Mantenibilidad

1. **Prevención de Cross-Site Scripting (XSS):**
   * Toda salida generada por usuarios en `guestbook.php` o traducciones en `lang.php` pasa por `htmlspecialchars()` con flags `ENT_QUOTES` y codificación `UTF-8`.
2. **Caché Multinivel de APIs Externas:**
   * Las peticiones de autorización a Spotify utilizan archivos temporales en el sistema operativo para evitar la saturación de cuotas.
   * Las búsquedas de iTunes y metadatos de pistas se almacenan en archivos JSON de caché permanente para garantizar tiempos de respuesta inmediatos tras la primera consulta.
3. **Peticiones Concurrente con `curl_multi`:**
   * El scraper de playlists no ejecuta peticiones en serie; utiliza llamadas paralelas en lotes de 20-30 peticiones concurrentes, reduciendo tiempos de espera de 30 segundos a menos de 2 segundos.
4. **Patrón Post-Redirect-Get (PRG):**
   * Garantiza que el usuario no envíe duplicados de firmas al refrescar la página tras firmar en `guestbook.php`.
5. **Accesibilidad (a11y):**
   * Uso de atributos `aria-label`, `aria-expanded`, roles (`role="switch"`, `role="group"`) y soporte de navegación completa mediante teclado.
