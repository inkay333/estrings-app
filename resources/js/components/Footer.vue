<template>
  <footer class="mt-auto py-5 bg-dark text-light border-top border-secondary">
    <div class="container-lg">
      <div class="row g-4 justify-content-between">
        <!-- Columna de Información -->
        <div class="col-md-4">
          <h5 class="fw-bold mb-3"><span class="text-white">E</span><span class="text-primary">STRINGS</span></h5>
          <p class="text-white small mb-4">
            Tu tienda de instrumentos musicales de confianza desde 2004. Distribuidores oficiales de las mejores marcas, ofreciendo calidad, garantía y un trato personalizado.
          </p>
          <div class="d-flex gap-3">
            <a href="#" class="text-white fs-5 hover-primary" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
            <a href="#" class="text-white fs-5 hover-primary" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
            <a href="#" class="text-white fs-5 hover-primary" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
            <a href="#" class="text-white fs-5 hover-primary" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
          </div>
        </div>
        
        <!-- Columna de Enlaces -->
        <div class="col-md-3">
          <h5 class="fw-bold mb-3 text-white">Enlaces Útiles</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><router-link to="/productos" class="text-white text-decoration-none hover-primary">Catálogo de Productos</router-link></li>
            <li class="mb-2"><router-link to="/artistas" class="text-white text-decoration-none hover-primary">Nuestros Artistas</router-link></li>
            <li class="mb-2"><router-link to="/quienes-somos" class="text-white text-decoration-none hover-primary">Quiénes Somos</router-link></li>
            <li class="mb-2"><router-link to="/faq" class="text-white text-decoration-none hover-primary">Preguntas Frecuentes</router-link></li>
          </ul>
        </div>
        
        <!-- Columna de Contacto -->
        <div class="col-md-4">
          <h5 class="fw-bold mb-3 text-white">Contacto</h5>
          <ul class="list-unstyled text-white small">
            <li class="mb-3 d-flex align-items-start gap-2">
              <i class="bi bi-geo-alt-fill text-primary mt-1"></i>
              <div>IES Serra Perenxisa<br>Torrente, Valencia</div>
            </li>
            <li class="mb-3 d-flex align-items-center gap-2">
              <i class="bi bi-telephone-fill text-primary"></i>
              <a href="tel:+34900123456" class="text-white text-decoration-none hover-primary">+34 900 123 456</a>
            </li>
            <li class="mb-3 d-flex align-items-center gap-2">
              <i class="bi bi-envelope-fill text-primary"></i>
              <a href="mailto:soporte@estrings.com" class="text-white text-decoration-none hover-primary">soporte@estrings.com</a>
            </li>
          </ul>
        </div>
      </div>
      
      <hr class="border-secondary my-4">
      
      <div class="text-center text-white small">
        <p class="mb-0">© {{ year }} ESTRINGS. Todos los derechos reservados.</p>
      </div>
    </div>
  </footer>
</template>

<style scoped>
.hover-primary {
  transition: color 0.3s ease;
}
.hover-primary:hover {
  color: var(--bs-primary) !important;
}
</style>

<script setup>
import { computed } from 'vue';

const year = computed(() => new Date().getFullYear());
</script>
