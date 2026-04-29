<template>
  <main class="bg-white min-vh-100" style="padding-top: 2rem;">
    <div class="container-fluid px-4 px-lg-5" v-if="product">
      
      <!-- Navegación de migas de pan (Breadcrumbs) simuladas -->
      <nav aria-label="breadcrumb" class="mb-4 small">
        <ol class="breadcrumb m-0 text-muted" style="font-size: 13px;">
          <li class="breadcrumb-item"><router-link to="/" class="text-decoration-none text-muted">Inicio</router-link></li>
          <li class="breadcrumb-item"><router-link :to="`/categoria/${pluralizeType(product.type).toLowerCase()}`" class="text-decoration-none text-muted">{{ pluralizeType(product.type) }}</router-link></li>
          <li class="breadcrumb-item active text-dark" aria-current="page">{{ product.name }}</li>
        </ol>
      </nav>

      <div class="row g-5">
        <!-- COLUMNA IMAGEN (Gris Claro) -->
        <div class="col-lg-7">
          <div class="bg-light d-flex align-items-center justify-content-center p-5 rounded-4" style="min-height: 600px;">
            <img v-if="product.img" :src="product.img" :alt="product.name" class="img-fluid rounded-3" style="max-height: 400px;">
            <span v-else class="text-muted">No visual disponible</span>
          </div>
        </div>
        
        <!-- COLUMNA DETALLES (Blanca) -->
        <div class="col-lg-5 d-flex flex-column pt-3 pe-lg-5">
          <h1 class="fw-bolder mb-1" style="font-size: 2.2rem; letter-spacing: -0.5px;">{{ product.name }}</h1>
          <p class="text-muted small mb-4">Ref. #{{ product.id }}</p>
          
          <h4 class="text-muted fw-normal mb-3" style="font-size: 1.1rem;">{{ product.desc }}</h4>
          <p class="text-dark mb-4" style="font-size: 0.95rem; line-height: 1.8;">{{ product.descripcion }}</p>

          <h3 class="fw-bold mt-2" style="font-size: 1.6rem; color: var(--bs-primary);">{{ product.price }} € <span class="text-muted small fw-normal" style="font-size: 0.8rem;">IVA incl.</span></h3>
          
          <hr class="text-muted opacity-25 my-4">

          
          <!-- Botón de añadir -->
          <button @click="addToCart(product.id)" class="btn btn-dark rounded-pill py-3 fw-bold w-100 shadow-sm mt-2 mb-3" style="font-size: 1rem; letter-spacing: 0.5px;">
            Añadir al carrito
          </button>

        </div>
      </div>
    </div>
    
    <div v-else class="container-lg py-5 text-center">
      <h2 class="text-muted">Producto no encontrado.</h2>
      <router-link to="/" class="btn btn-primary mt-3">Volver al inicio</router-link>
    </div>
  </main>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { products, addToCart } from '../store/index.js';

const route = useRoute();
const router = useRouter();

const product = computed(() => {
  // El ID en la ruta es string, lo convertimos a número para comparar
  return products.find(p => p.id === Number(route.params.id));
});

const pluralizeType = (type) => {
  if (!type) return '';
  if (type === 'Amplificador' || type === 'Pedal') return `${type}es`;
  return `${type}s`;
};
</script>

<style scoped>
.cursor-pointer {
  cursor: pointer;
}
.cursor-pointer:hover {
  background-color: #f8f9fa;
}
</style>
