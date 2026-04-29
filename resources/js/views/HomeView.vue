<template>
  <main>
    <!-- HERO IMAGEN GIGANTE -->
    <section class="position-relative overflow-hidden bg-dark text-white d-flex align-items-center justify-content-center" style="min-height: 80vh;">
      <div class="position-absolute w-100 h-100" style="z-index: 1;">
        <img src="/img/hero.png" alt="ESTRINGS Background" class="w-100 h-100" style="object-fit: cover; filter: brightness(0.4);">
      </div>
      <div class="position-relative text-center" style="z-index: 2;">
        <h1 class="display-1 fw-bolder mb-3" style="letter-spacing: 5px;"><strong>E<span class="text-primary">STRINGS</span></strong></h1>
        <p class="lead fs-3 fw-light">Tu sonido, sencillo y directo.</p>
        <div class="mt-4">
          <a href="#categorias" class="btn btn-primary btn-lg px-5 border-0">Nuestros Productos</a>
        </div>
      </div>
    </section>

    <!-- CONTENT CATEGORÍAS TIPO FENDER -->
    <div class="container-fluid px-0" id="categorias">
      <div class="text-start px-4 px-lg-5 pt-5 pb-3">
        <h2 class="fw-bold fs-4 m-0">Modelos principales</h2>
      </div>
      
      <div class="row g-0 row-cols-1 row-cols-sm-2 row-cols-lg-4">
        
        <!-- GUITARRAS -->
        <div class="col">
          <router-link to="/categoria/guitarras" class="text-decoration-none">
            <div class="card h-100 border-0 rounded-0 text-white category-card fender-card">
              <div class="card-img-wrapper">
                <img src="/img/cat-gtr.png" class="fender-img" alt="Guitarras">
              </div>
              <div class="card-img-overlay d-flex flex-row justify-content-between align-items-end p-4">
                <span class="fw-bold fs-6">Guitarras</span>
                <div class="arrow-circle text-dark bg-white rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                  <i class="fa-solid fa-arrow-right"></i>
                </div>
              </div>
            </div>
          </router-link>
        </div>

        <!-- BAJOS -->
        <div class="col">
          <router-link to="/categoria/bajos" class="text-decoration-none">
            <div class="card h-100 border-0 rounded-0 text-white category-card fender-card">
              <div class="card-img-wrapper">
                <img src="/img/cat-bajo.png" class="fender-img" alt="Bajos">
              </div>
              <div class="card-img-overlay d-flex flex-row justify-content-between align-items-end p-4">
                <span class="fw-bold fs-6">Bajos</span>
                <div class="arrow-circle text-dark bg-white rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                  <i class="fa-solid fa-arrow-right"></i>
                </div>
              </div>
            </div>
          </router-link>
        </div>

        <!-- AMPLIFICADORES -->
        <div class="col">
          <router-link to="/categoria/amplificadores" class="text-decoration-none">
            <div class="card h-100 border-0 rounded-0 text-white category-card fender-card">
              <div class="card-img-wrapper">
                <img src="/img/cat-amp.png" class="fender-img" alt="Amplificadores">
              </div>
              <div class="card-img-overlay d-flex flex-row justify-content-between align-items-end p-4">
                <span class="fw-bold fs-6">Amplificadores</span>
                <div class="arrow-circle text-dark bg-white rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                  <i class="fa-solid fa-arrow-right"></i>
                </div>
              </div>
            </div>
          </router-link>
        </div>

        <!-- PEDALES -->
        <div class="col">
          <router-link to="/categoria/pedales" class="text-decoration-none">
            <div class="card h-100 border-0 rounded-0 text-white category-card fender-card">
              <div class="card-img-wrapper">
                <img src="/img/cat-otro.png" class="fender-img" alt="Pedales">
              </div>
              <div class="card-img-overlay d-flex flex-row justify-content-between align-items-end p-4">
                <span class="fw-bold fs-6">Pedales</span>
                <div class="arrow-circle text-dark bg-white rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                  <i class="fa-solid fa-arrow-right"></i>
                </div>
              </div>
            </div>
          </router-link>
        </div>

      </div>
    </div>

    <!-- SECCIÓN QUIÉNES SOMOS EN EL HOME (Expandida con bordes) -->
    <div class="container-fluid px-3 px-xl-5 py-5" style="margin-top: 2rem;">
      <div class="row g-0 align-items-stretch bg-light rounded-5 overflow-hidden border shadow-sm">
        <!-- Izquierda: Imagen de la tienda ampliada -->
        <div class="col-md-6 p-0">
          <img src="/img/store.jpg" alt="Tienda de guitarras Estrings" class="img-fluid w-100 h-100 border-end" style="object-fit: cover; min-height: 550px;">
        </div>
        
        <!-- Derecha: Textos y Botón -->
        <div class="col-md-6 d-flex align-items-center p-5 p-xl-5">
          <div class="ps-md-4 w-100">
            <span class="text-primary fw-bold text-uppercase small mb-3 d-block" style="letter-spacing: 2px;">Conócenos</span>
            <h2 class="display-4 fw-bolder mb-4" style="letter-spacing: -1px;">Quiénes Somos</h2>
            <p class="text-muted mb-5" style="line-height: 1.8; font-size: 1.15rem;">
              Estrings nació de la pasión irrefrenable por el tono perfecto y el tacto sobre las seis cuerdas. Llevamos más de tres décadas suministrando a músicos locales e internacionales el equipamiento necesario para definir su sonido único.
            </p>
            <router-link to="/quienes-somos" class="btn btn-dark btn-lg px-5 py-3 fw-bold rounded-pill shadow-sm" style="letter-spacing: 1px;">
              DESCUBRE NUESTRA HISTORIA
            </router-link>
          </div>
        </div>
      </div>
    </div>

    <!-- SECCIÓN REVIEWS (NUEVO) -->
    <div class="bg-white py-5 mt-5 border-top">
      <div class="container-lg px-3 py-4">
        <div class="text-center mb-5">
          <span class="text-primary fw-bold text-uppercase small mb-2 d-block" style="letter-spacing: 2px;">Testimonios</span>
          <h2 class="display-6 fw-bolder text-dark">Lo que dicen nuestros clientes</h2>
        </div>

        <div class="row g-4">
          <!-- Review 1 -->
          <div class="col-md-4">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-4 hover-card bg-light">
              <div class="d-flex text-warning mb-3 fs-5">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <p class="text-dark fst-italic mb-4" style="line-height: 1.7;">
                "Increíble el trato en Estrings. Compré mi Fender Stratocaster y me la enviaron perfectamente octavada. El luthier hizo un trabajo espectacular. 10/10."
              </p>
              <div class="mt-auto d-flex align-items-center gap-3">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">C</div>
                <div>
                  <h6 class="fw-bold mb-0">Carlos G.</h6>
                  <span class="text-muted small">Cliente verificado</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Review 2 -->
          <div class="col-md-4">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-4 hover-card bg-light">
              <div class="d-flex text-warning mb-3 fs-5">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <p class="text-dark fst-italic mb-4" style="line-height: 1.7;">
                "Necesitaba un ampli de válvulas urgente para el Estotema y me asesoraron perfectamente por teléfono. Lo recogí en tienda el mismo día y el servicio fué excelente."
              </p>
              <div class="mt-auto d-flex align-items-center gap-3">
                <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">X</div>
                <div>
                  <h6 class="fw-bold mb-0">Xavito G.</h6>
                  <span class="text-muted small">Guitarrista profesional</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Review 3 -->
          <div class="col-md-4">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-4 hover-card bg-light">
              <div class="d-flex text-warning mb-3 fs-5">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <p class="text-dark fst-italic mb-4" style="line-height: 1.7;">
                "Llevo años comprando pedales aquí. Nadie tiene el catálogo tan bien seleccionado como ellos. Siempre me asesoran para encontrar ese sonido que tanto andaba buscando."
              </p>
              <div class="mt-auto d-flex align-items-center gap-3">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">S</div>
                <div>
                  <h6 class="fw-bold mb-0">Sandra A.</h6>
                  <span class="text-muted small">Bajista</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </main>
</template>

<script setup>
</script>

<style scoped>
.fender-card {
  min-height: 550px; /* Tarjeta alta */
  position: relative;
  overflow: hidden;
  border-right: 5px solid white !important; /* Espaciador simulación imagen */
}
.fender-card:last-child {
  border-right: 0 !important;
}

.fender-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
  transition: transform 0.4s ease;
}

.card-img-overlay {
  background: linear-gradient(to top, rgba(0,0,0,0.6) 0%, transparent 40%);
}

.card-img-wrapper {
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  display: flex;
  justify-content: center;
  align-items: center;
}

.fender-card:hover .fender-img {
  transform: scale(1.08); /* Zoom ligero al hacer hover */
}

.arrow-circle {
  transition: transform 0.2s ease, background-color 0.2s ease;
}

.fender-card:hover .arrow-circle {
  transform: scale(1.1);
}

.hover-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important;
}

/* Animación global para la vista */
main {
  animation: fadeIn 0.8s ease-out;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(15px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
