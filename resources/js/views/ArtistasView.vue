<template>
  <main class="fade-in bg-light pb-5 min-vh-100">
    <!-- Hero de Artistas -->
    <section class="bg-dark text-white text-center py-5 mb-5 d-flex align-items-center justify-content-center" style="min-height: 40vh; background-image: url('/img/faq-hero.jpg'); background-size: cover; background-position: center; position: relative;">
        <div style="position: absolute; top:0; left:0; width:100%; height:100%; background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.8));"></div>
        <div class="container position-relative py-5" style="z-index: 2;">
            <span class="text-primary fw-bold text-uppercase small mb-2 d-block" style="letter-spacing: 2px;">Comunidad Estrings</span>
            <h1 class="display-3 fw-bolder mb-3" style="letter-spacing: -2px;">Nuestros Artistas</h1>
            <p class="lead fw-light text-light mx-auto" style="max-width: 600px;">Voces reales utilizando equipo real para definir su identidad y sonido sobre los escenarios del mundo.</p>
        </div>
    </section>

    <div class="container-lg">
      <div class="row g-4">
        <!-- Renderizar cada artista -->
        <div class="col-md-6" v-for="artist in artists" :key="artist.id">
            <router-link :to="`/artista/${artist.id}`" class="text-decoration-none">
                <div class="card border-0 overflow-hidden artist-card rounded-4 shadow-sm hover-shadow bg-dark text-white h-100">
                    <img :src="artist.img" class="card-img" :alt="artist.name" style="height: 550px; object-fit: cover; opacity: 0.75;">
                    <div class="card-img-overlay d-flex flex-column justify-content-end p-5" style="background: linear-gradient(to top, rgba(0,0,0,0.95) 0%, rgba(0,0,0,0.4) 50%, transparent 100%);">
                        <div class="card-content-fx">
                            <h2 class="card-title fw-bold display-5 mb-2 text-white">{{ artist.name }}</h2>
                            <p class="card-text text-light mb-4 fs-6" style="line-height: 1.6;">{{ artist.desc }}</p>
                            <div>
                                <span class="btn btn-primary btn-lg rounded-pill fw-bold px-4 hover-btn-fx d-inline-flex align-items-center gap-2">
                                  Ver Gear <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </router-link>
        </div>
      </div>
    </div>
  </main>
</template>

<script setup>
import { artists } from '../store/index.js';
</script>

<style scoped>
.fade-in {
  animation: fadeIn 0.8s ease-out;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(15px); }
  to { opacity: 1; transform: translateY(0); }
}

.artist-card img {
    transition: transform 0.6s ease, opacity 0.4s ease;
}

.hover-shadow {
    transition: box-shadow 0.4s ease, transform 0.4s ease;
}

.artist-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.2) !important;
}

.artist-card:hover img {
    transform: scale(1.08);
    opacity: 0.95;
}

.card-content-fx {
    transition: transform 0.4s ease;
    transform: translateY(10px);
}

.artist-card:hover .card-content-fx {
    transform: translateY(0);
}

.hover-btn-fx i {
    transition: transform 0.3s ease;
}

.artist-card:hover .hover-btn-fx i {
    transform: translateX(5px);
}
</style>
