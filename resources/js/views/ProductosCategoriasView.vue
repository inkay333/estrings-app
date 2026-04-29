<template>
  <main class="bg-light min-vh-100 py-5 fade-in">
    <div class="container-lg px-3">
      <div class="text-center mb-5">
        <span class="text-primary fw-bold text-uppercase small mb-2 d-block" style="letter-spacing: 2px;">Catálogo</span>
        <h1 class="display-4 fw-bolder text-dark" style="letter-spacing: -1px;">Nuestros Productos</h1>
        <p class="lead text-muted mx-auto mt-3" style="max-width: 600px;">
          Explora nuestras categorías y encuentra el sonido que siempre has estado buscando. Trabajamos con las mejores marcas del mercado.
        </p>
      </div>

      <div class="row row-cols-1 row-cols-md-2 g-4">
        
        <!-- GUITARRAS -->
        <div class="col">
          <router-link to="/categoria/guitarras" class="text-decoration-none">
            <div class="card border-0 rounded-4 shadow-sm h-100 overflow-hidden hover-card">
              <div class="row g-0 h-100">
                <div class="col-6 position-relative overflow-hidden p-0" style="min-height: 250px;">
                  <img src="/img/cat-gtr.png" alt="Guitarras" class="img-zoom position-absolute w-100 h-100 top-0 start-0" style="object-fit: cover;">
                </div>
                <div class="col-6 d-flex align-items-center bg-white">
                  <div class="card-body p-4 p-lg-5">
                    <h3 class="fw-bold text-dark mb-3">Guitarras</h3>
                    <p class="text-muted small mb-4">Descubre nuestra amplia selección de guitarras eléctricas, acústicas y clásicas.</p>
                    <span class="text-primary fw-bold d-flex align-items-center gap-2">
                      Ver colección <i class="bi bi-arrow-right"></i>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </router-link>
        </div>

        <!-- BAJOS -->
        <div class="col">
          <router-link to="/categoria/bajos" class="text-decoration-none">
            <div class="card border-0 rounded-4 shadow-sm h-100 overflow-hidden hover-card">
              <div class="row g-0 h-100">
                <div class="col-6 position-relative overflow-hidden p-0" style="min-height: 250px;">
                  <img src="/img/cat-bajo.png" alt="Bajos" class="img-zoom position-absolute w-100 h-100 top-0 start-0" style="object-fit: cover;">
                </div>
                <div class="col-6 d-flex align-items-center bg-white">
                  <div class="card-body p-4 p-lg-5">
                    <h3 class="fw-bold text-dark mb-3">Bajos</h3>
                    <p class="text-muted small mb-4">El cimiento de cualquier banda. Precisión, Jazz Bass y más.</p>
                    <span class="text-primary fw-bold d-flex align-items-center gap-2">
                      Ver colección <i class="bi bi-arrow-right"></i>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </router-link>
        </div>

        <!-- AMPLIFICADORES -->
        <div class="col">
          <router-link to="/categoria/amplificadores" class="text-decoration-none">
            <div class="card border-0 rounded-4 shadow-sm h-100 overflow-hidden hover-card">
              <div class="row g-0 h-100">
                <div class="col-6 d-flex align-items-center bg-white">
                  <div class="card-body p-4 p-lg-5">
                    <h3 class="fw-bold text-dark mb-3">Amplificadores</h3>
                    <p class="text-muted small mb-4">Potencia y tono a válvulas o transistores para casa y directo.</p>
                    <span class="text-primary fw-bold d-flex align-items-center gap-2">
                      Ver colección <i class="bi bi-arrow-right"></i>
                    </span>
                  </div>
                </div>
                <div class="col-6 position-relative overflow-hidden p-0" style="min-height: 250px;">
                  <img src="/img/cat-amp.png" alt="Amplificadores" class="img-zoom position-absolute w-100 h-100 top-0 start-0" style="object-fit: cover;">
                </div>
              </div>
            </div>
          </router-link>
        </div>

        <!-- PEDALES -->
        <div class="col">
          <router-link to="/categoria/pedales" class="text-decoration-none">
            <div class="card border-0 rounded-4 shadow-sm h-100 overflow-hidden hover-card">
              <div class="row g-0 h-100">
                <div class="col-6 d-flex align-items-center bg-white">
                  <div class="card-body p-4 p-lg-5">
                    <h3 class="fw-bold text-dark mb-3">Pedales</h3>
                    <p class="text-muted small mb-4">Modula, satura y expande tu creatividad con efectos.</p>
                    <span class="text-primary fw-bold d-flex align-items-center gap-2">
                      Ver colección <i class="bi bi-arrow-right"></i>
                    </span>
                  </div>
                </div>
                <div class="col-6 position-relative overflow-hidden p-0" style="min-height: 250px;">
                  <img src="/img/cat-otro.png" alt="Pedales" class="img-zoom position-absolute w-100 h-100 top-0 start-0" style="object-fit: cover;">
                </div>
              </div>
            </div>
          </router-link>
        </div>

      </div>
    </div>
  </main>
</template>

<style scoped>
.hover-card {
  transition: all 0.3s ease;
}
.hover-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
}

.img-zoom {
  transition: transform 0.5s ease;
}
.hover-card:hover .img-zoom {
  transform: scale(1.1) rotate(2deg);
}

.fade-in {
  animation: fadeIn 0.8s ease-out;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(15px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
