<template>
  <main class="bg-white min-vh-100 pb-5">
    <div v-if="artista">
        <!-- Portada del Artista Detalle -->
        <div class="position-relative" style="height: 55vh; overflow: hidden; background-color: #111;">
            <img :src="artista.img" :alt="artista.name" class="w-100 h-100 opacity-50" style="object-fit: cover; object-position: top;">
            <div class="position-absolute top-50 start-50 translate-middle text-center w-100 px-3">
                <h1 class="display-2 fw-bolder text-white mb-2" style="letter-spacing: -2px;">{{ artista.name }}</h1>
            </div>
        </div>

        <div class="container-lg mt-5">
            <div class="row g-5">
                <!-- Biografía Musical -->
                <div class="col-lg-7">
                    <h3 class="fw-bold mb-4 text-dark">Recorrido Musical</h3>
                    <p class="text-muted fs-5" style="line-height: 1.8;">
                        {{ artista.bio }}
                    </p>
                </div>
                
                <!-- Gear List (Sidebar) -->
                <div class="col-lg-5">
                    <div class="bg-light p-4 rounded-4 border">
                        <h4 class="fw-bold mb-4 text-dark border-bottom pb-3">El Equipo de {{ artista.name.split(' ')[0] }}</h4>
                        
                        <div class="d-flex flex-column gap-3">
                            <div v-for="product in artistGear" :key="product.id" class="card border-0 shadow-sm">
                                <div class="card-body p-3 d-flex align-items-center gap-3">
                                    <div class="bg-white border rounded d-flex align-items-center justify-content-center p-2" style="width: 80px; height: 80px;">
                                        <img v-if="product.img" :src="product.img" :alt="product.name" class="img-fluid" style="max-height: 60px; object-fit: contain;">
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold m-0 text-dark">{{ product.name }}</h6>
                                        <p class="text-muted small m-0 mb-2">{{ product.type }}</p>
                                        <router-link :to="`/producto/${product.id}`" class="btn btn-sm btn-dark fw-bold rounded-pill" style="font-size: 0.75rem;">Ver Producto</router-link>
                                    </div>
                                </div>
                            </div>
                            
                            <div v-if="artistGear.length === 0" class="text-muted small">
                                No se ha definido equipamiento para este artista.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div v-else class="text-center py-5 mt-5">
        <h2 class="text-muted">Artista no encontrado</h2>
        <router-link to="/artistas" class="btn btn-primary mt-3">Volver a lista</router-link>
    </div>
  </main>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';
import { artists, products } from '../store/index.js';

const route = useRoute();

const artista = computed(() => {
    return artists.find(a => a.id.toString() === route.params.id);
});

const artistGear = computed(() => {
    if (!artista.value || !artista.value.gear) return [];
    // Filtramos los productos que existan dentro del array gear del artista
    return products.filter(p => artista.value.gear.includes(p.id));
});
</script>
