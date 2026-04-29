<template>
  <main class="bg-light min-vh-100">
    <div class="container-lg py-5 px-3">

      <!-- Volver y título -->
      <div class="d-flex align-items-center gap-3 mb-4">
        <router-link to="/" class="btn btn-outline-secondary btn-sm">&larr; Volver</router-link>
        <h2 class="fw-bold m-0 text-capitalize">{{ route.params.category }}</h2>
      </div>

      <!-- Buscador -->
      <div class="d-flex justify-content-center mb-5">
        <div class="input-group shadow-sm" style="max-width: 480px; width: 100%;">
          <span class="input-group-text bg-white border-end-0">
            <i class="fa fa-search text-muted"></i>
          </span>
          <input
            type="text"
            v-model="searchQuery"
            class="form-control border-start-0 ps-0"
            placeholder="Buscar en esta categoría..."
          >
        </div>
      </div>

      <!-- Grid de productos -->
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4" v-if="filteredProducts.length">
        <div class="col" v-for="product in filteredProducts" :key="product.id">
          <div class="card h-100 shadow-sm border-0">
            <router-link :to="`/producto/${product.id}`" class="d-block cursor-pointer">
              <div class="bg-white border-bottom d-flex align-items-center justify-content-center overflow-hidden img-hover-zoom" style="height: 200px;">
                <img v-if="product.img" :src="product.img" alt="Producto" class="img-fluid" style="object-fit: cover; height: 100%; width: 100%;">
                <span v-else class="text-muted small">Sin imagen</span>
              </div>
            </router-link>
            <div class="card-body d-flex flex-column">
              <h5 class="card-title fw-bold fs-6">{{ product.name }}</h5>
              <p class="card-text text-muted small text-truncate" :title="product.desc">{{ product.desc }}</p>

              <div class="d-flex justify-content-between align-items-center mt-auto pt-3">
                <span class="fw-bold fs-5 text-primary">{{ product.price }} €</span>
                <router-link :to="`/producto/${product.id}`" class="btn btn-dark btn-sm">Ver producto</router-link>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Sin resultados -->
      <div v-else class="text-center py-5">
        <i class="fa fa-search fa-2x text-muted mb-3 d-block"></i>
        <h4 class="text-muted">No hay productos en esta categoría.</h4>
      </div>

    </div>
  </main>
</template>

<script setup>
import { computed, ref } from 'vue';
import { useRoute } from 'vue-router';
import { products } from '../store/index.js';

const route = useRoute();
const searchQuery = ref('');

const filteredProducts = computed(() => {
  const cat = route.params.category.toLowerCase();
  const typeMap = {
    'guitarras': 'guitarra',
    'bajos': 'bajo',
    'amplificadores': 'amplificador',
    'pedales': 'pedal'
  };
  const typeSearch = typeMap[cat] || cat;

  let result = products.filter(p => p.type.toLowerCase() === typeSearch);

  if (searchQuery.value.trim() !== '') {
    const q = searchQuery.value.toLowerCase();
    result = result.filter(p =>
      p.name.toLowerCase().includes(q) ||
      (p.desc && p.desc.toLowerCase().includes(q))
    );
  }

  return result;
});
</script>

<style scoped>
.cursor-pointer {
  cursor: pointer;
}
.img-hover-zoom img {
  transition: transform 0.4s ease;
}
.img-hover-zoom:hover img {
  transform: scale(1.1);
}

.input-group-text {
  border-right: none;
}
.input-group .form-control:focus {
  box-shadow: none;
  border-color: #dee2e6;
}
.input-group:focus-within {
  box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
  border-radius: 0.375rem;
}
.input-group:focus-within .input-group-text,
.input-group:focus-within .form-control {
  border-color: #86b7fe;
}
</style>