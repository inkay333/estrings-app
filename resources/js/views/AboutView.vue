<template>
  <main class="fade-in pb-5">
    <!-- HERO SECTION -->
    <section class="bg-dark text-white position-relative overflow-hidden py-5 d-flex align-items-center" style="min-height: 45vh;">
      <div class="position-absolute w-100 h-100" style="z-index: 1;">
        <img src="/img/about-hero.jpg" alt="Music shop background" class="w-100 h-100" style="object-fit: cover; filter: brightness(0.2);">
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(135deg, rgba(13,110,253,0.3) 0%, rgba(0,0,0,0) 100%);"></div>
      </div>
      <div class="container-lg position-relative text-center px-3" style="z-index: 2;">
        <span class="badge bg-primary px-3 py-2 text-uppercase mb-3 rounded-pill" style="letter-spacing: 2px;">Nuestra Historia</span>
        <h1 class="display-3 fw-bolder mb-4 text-shadow-sm">Quiénes somos</h1>
        <p class="lead text-light mx-auto fs-4" style="max-width: 800px; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">
          La historia detrás de ESTRINGS y nuestra pasión inquebrantable por el tono perfecto, el volumen y las seis cuerdas.
        </p>
      </div>
    </section>

    <!-- CONTENT SECTION 1 -->
    <div class="container-lg py-5 px-3 mt-4">
      <div class="row align-items-center g-5">
        <div class="col-md-6 mb-4 mb-md-0 position-relative">
          <div class="rounded-4 overflow-hidden shadow-lg position-relative" style="z-index: 2;">
            <img src="/img/store.jpg" alt="Nuestra tienda" class="img-fluid img-hover-zoom">
          </div>
          <div class="bg-primary position-absolute rounded-4" style="top: -15px; left: -15px; width: 100%; height: 100%; z-index: 1; opacity: 0.1;"></div>
        </div>
        <div class="col-md-6 ps-lg-5">
          <h2 class="fw-bolder mb-4 display-6">Más de 20 años de experiencia sonora</h2>
          <p class="text-muted mb-1">
            ESTRINGS nació de una pasión compartida por varios músicos que sentían que faltaba un lugar donde encontrar asesoramiento profesional genuino. Empezamos en un pequeño local reparando instrumentos, y poco a poco la comunidad nos hizo crecer.
          </p>
          
          <p class="text-muted mb-0">
            Hoy en día, somos distribuidores oficiales de las mejores marcas del mundo (Fender, Gibson, Marshall, Boss). Nos enorgullece ajustar cada instrumento que sale de nuestra tienda, tratándolo con el mimo que se merece, para que puedas empezar a tocar en cuanto lo saques de su estuche.
          </p>
        </div>
      </div>
    </div>

    <!-- DIV SERVICIOS -->
    <div class="bg-light py-5 my-5">
      <div class="container-lg px-3">
        <div class="row g-4 text-center">
          <div class="col-md-4">
            <div class="p-4 bg-white rounded-4 shadow-sm h-100 hover-card">
              <i class="bi bi-tools text-primary display-4 mb-3 d-block"></i>
              <h4 class="fw-bold mb-3">Luthier Propio</h4>
              <p class="text-muted small">Cada guitarra y bajo es revisado y ajustado por nuestro luthier antes de ser entregado.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="p-4 bg-white rounded-4 shadow-sm h-100 hover-card">
              <i class="bi bi-shield-check text-primary display-4 mb-3 d-block"></i>
              <h4 class="fw-bold mb-3">Garantía Extendida</h4>
              <p class="text-muted small">Ofrecemos hasta 3 años de garantía en instrumentos y electrónica, porque confiamos en lo que vendemos.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="p-4 bg-white rounded-4 shadow-sm h-100 hover-card">
              <i class="bi bi-truck text-primary display-4 mb-3 d-block"></i>
              <h4 class="fw-bold mb-3">Envío Seguro</h4>
              <p class="text-muted small">Empaquetamos con materiales de máxima absorción. Tu pedido llegará intacto, garantizado.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- CONTENT SECTION 2 -->
    <div class="container-lg py-5 px-3 mb-5">
      <div class="row align-items-center g-5 flex-column-reverse flex-md-row">
        <div class="col-md-6 pe-lg-5">
          <h2 class="fw-bolder mb-4 display-6">Músicos ayudando a músicos</h2>
          <p class="text-muted">
            No somos simples vendedores. Nuestro equipo está formado por músicos en activo, ingenieros de sonido y fanáticos del gear que te ayudarán a definir tu identidad sonora sin importar tu nivel.
          </p>
          <p class="text-muted">
            Ya sea que busques el tono saturado perfecto para metal, la nitidez de un amplificador de jazz, o el pedal más psicodélico para tus solos, estamos aquí para guiarte en tu viaje musical.
          </p>
          <router-link to="/productos" class="btn btn-primary btn-lg mt-4 px-5 rounded-pill shadow-sm hover-shadow fw-bold">
            Ver Catálogo
          </router-link>
        </div>
        <div class="col-md-6 position-relative">
          <div class="rounded-4 overflow-hidden shadow-lg">
            <img src="/img/about-musician.jpg" alt="Músico en directo" class="img-fluid img-hover-zoom">
          </div>
        </div>
      </div>
    </div>


    <!-- CONTACTO / UBICACIÓN -->
    <div class="bg-light py-5 mt-5 border-top">
      <div class="container-lg px-3">
        <div class="text-center mb-5">
          <span class="text-primary fw-bold text-uppercase small mb-2 d-block" style="letter-spacing: 2px;">Dónde Encontrarnos</span>
          <h2 class="display-6 fw-bolder text-dark">Visita nuestra tienda</h2>
        </div>
        <div class="row align-items-stretch g-5">
          <!-- Mapa Izquierda -->
          <div class="col-md-6">
            <div class="rounded-4 overflow-hidden shadow-sm h-100 bg-white p-2">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3081.7614126528943!2d-0.4686563243310332!3d39.42951931513228!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd6051c6c56cfbf7%3A0x342b9d1e78f763c!2sIES%20Serra%20Perenxisa!5e0!3m2!1ses!2ses!4v1777360312313!5m2!1ses!2ses" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>
          
          <!-- Info Derecha -->
          <div class="col-md-6">
            <div class="bg-white p-4 p-lg-5 rounded-4 shadow-sm h-100 d-flex flex-column justify-content-center">
              <h3 class="fw-bold mb-4">Información de Contacto</h3>
              
              <div class="d-flex align-items-start mb-4 hover-card p-3 rounded-3" style="transition: all 0.3s;">
                <div class="bg-light rounded-circle text-primary me-4 d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm" style="width: 55px; height: 55px;">
                  <i class="bi bi-geo-alt-fill fs-4"></i>
                </div>
                <div>
                  <h5 class="fw-bold mb-1">Ubicación</h5>
                  <p class="text-muted mb-0">IES Serra Perenxisa<br>Torrente, Valencia</p>
                </div>
              </div>

              <div class="d-flex align-items-start mb-4 hover-card p-3 rounded-3" style="transition: all 0.3s;">
                <div class="bg-light rounded-circle text-primary me-4 d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm" style="width: 55px; height: 55px;">
                  <i class="bi bi-telephone-fill fs-4"></i>
                </div>
                <div>
                  <h5 class="fw-bold mb-1">Teléfono</h5>
                  <p class="text-muted mb-0">+34 900 123 456<br><small>Lunes a Sábado, 10:00 - 20:30</small></p>
                </div>
              </div>

              <div class="d-flex align-items-start hover-card p-3 rounded-3" style="transition: all 0.3s;">
                <div class="bg-light rounded-circle text-primary me-4 d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm" style="width: 55px; height: 55px;">
                  <i class="bi bi-envelope-fill fs-4"></i>
                </div>
                <div>
                  <h5 class="fw-bold mb-1">Correo de Soporte</h5>
                  <p class="text-muted mb-0">soporte@estrings.com<br><small>Respondemos en menos de 24h</small></p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
</template>

<style scoped>
.fade-in {
  animation: fadeIn 0.8s ease-out;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(15px); }
  to { opacity: 1; transform: translateY(0); }
}

.img-hover-zoom {
  transition: transform 0.6s ease;
}
.img-hover-zoom:hover {
  transform: scale(1.05);
}

.hover-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important;
}

.hover-shadow {
  transition: box-shadow 0.3s ease, transform 0.3s ease;
}
.hover-shadow:hover {
  box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3) !important;
  transform: translateY(-2px);
}

.text-shadow-sm {
  text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

.accordion-button:not(.collapsed) {
  background-color: rgba(13, 110, 253, 0.05) !important;
  color: var(--bs-primary) !important;
  box-shadow: none;
}
.accordion-button:focus {
  box-shadow: none;
  border-color: rgba(0,0,0,0.125);
}
</style>
