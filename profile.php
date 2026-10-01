<?php
$pageTitle = "Perfil";
$currentPage = "profile";
include 'includes/header.php';
?>

<div class="profile-sticky-layout">

    <!-- Columna Izquierda: Estática / Fija al hacer Scroll -->
    <aside class="profile-sticky-sidebar">
        <span class="mono-label">profile / 01</span>
        <h1 class="profile-sticky-title">profile</h1>
        <p class="profile-sticky-bio">
            Estudiante de 1.º de DAW, desarrollador independiente y apasionado por las interfaces limpias y la arquitectura web desde España.
        </p>
    </aside>

    <!-- Columna Derecha: Contenido con Scroll -->
    <main class="profile-scroll-content">

        <!-- Sección 1: Working Thesis / Filosofía principal -->
        <section class="profile-block">
            <span class="mono-label">working thesis</span>
            <h2 class="thesis-title">
                understand the system.<br>
                <span class="accent-green">shape the surface.</span>
            </h2>
            
            <div class="block-divider"></div>

            <p class="section-lead-text">
                Me gusta comprender todo lo que ocurre detrás de la interfaz —desde la lógica en el servidor hasta las consultas a la base de datos— para luego construir experiencias web que realmente valga la pena utilizar.
            </p>
        </section>

        <!-- Sección 2: Background / Trayectoria en 2 columnas de texto -->
        <section class="profile-block">
            <span class="mono-label">background</span>
            <div class="background-columns">
                <p>
                    Actualmente estoy cursando el grado de Desarrollo de Aplicaciones Web (DAW). Mi enfoque se centra en la programación orientada a objetos con Java, la creación de backend con PHP y el modelado eficiente de bases de datos en MySQL.
                </p>
                <p>
                    Mi interés por la tecnología nació de la curiosidad por entender cómo funcionan los programas por dentro, la seguridad informática y la automatización, lo que me llevó a dedicarme por completo al desarrollo de software.
                </p>
            </div>
        </section>

        <!-- Sección 3: Intereses / Enfoques rápidos -->
        <section class="profile-block focus-row">
            <div class="focus-item">
                <span class="focus-label">studying —</span>
                <span class="focus-val">daw + backend logic</span>
            </div>
            <div class="focus-item">
                <span class="focus-label">building —</span>
                <span class="focus-val">web systems + mysql</span>
            </div>
            <div class="focus-item">
                <span class="focus-label">collecting —</span>
                <span class="focus-val">minimal UI + tools</span>
            </div>
        </section>

        <!-- Sección 4: Experiencia y Línea de Tiempo -->
        <section class="profile-block">
            <div class="block-header-flex">
                <span class="mono-label">timeline</span>
                <span class="mono-label muted">02 / steps</span>
            </div>

            <div class="timeline-minimal">
                <div class="timeline-row">
                    <span class="time-year">2025 — Pres.</span>
                    <div class="time-details">
                        <h4>C.F.G.S. Desarrollo de Aplicaciones Web</h4>
                        <p>Lógica de negocio, bases de datos relacionales, Java Swing, PHP y Git.</p>
                    </div>
                </div>
                <div class="timeline-row">
                    <span class="time-year">2024 — 2025</span>
                    <div class="time-details">
                        <h4>Formación Autodidacta</h4>
                        <p>Fundamentos de algoritmos, arquitectura web y entornos Linux.</p>
                    </div>
                </div>
            </div>
        </section>

    </main>
</div>

<?php include 'includes/footer.php'; ?>