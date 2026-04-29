<template>
  <main class="bg-light min-vh-100 d-flex align-items-center justify-content-center py-5" style="background-image: radial-gradient(circle at top left, rgba(99,102,241,0.05) 0%, transparent 40%);">
    <div class="container-lg w-100 d-flex justify-content-center">
      <div class="card shadow-lg border-0 rounded-4 w-100 overflow-hidden" style="max-width: 900px;">
        <!-- Header decorativo -->
        <div class="bg-primary bg-gradient p-2"></div>
        <div class="card-header bg-white border-0 pt-4 pb-0 px-4 px-md-5 d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-3">
            <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
              <i class="bi bi-pencil-square fs-4"></i>
            </div>
            <div>
              <h3 class="fw-bolder m-0 text-dark">Editar Producto</h3>
              <p class="text-muted small mb-0">Actualizando registro #{{ route.params.id }}</p>
            </div>
          </div>
          <router-link to="/admin/productos" class="btn btn-outline-secondary rounded-pill px-4 hover-shadow">
            <i class="bi bi-arrow-left me-2"></i>Volver
          </router-link>
        </div>
        <div class="card-body p-4 p-md-5" v-if="productForm.id">
          <form @submit.prevent="updateProduct">
            <div class="row g-4 mb-4">
              <div class="col-md-8">
                <div>
                  <label for="nameInput" class="form-label text-muted fw-bold small mb-1"><i class="bi bi-tag me-2"></i>Nombre del Producto</label>
                  <input type="text" v-model="productForm.name" class="form-control bg-light border-0 shadow-sm" id="nameInput" placeholder="Nombre del Producto" required>
                </div>
              </div>
              <div class="col-md-4">
                <div>
                  <label for="priceInput" class="form-label text-muted fw-bold small mb-1"><i class="bi bi-currency-euro me-2"></i>Precio (€)</label>
                  <input type="number" step="0.01" v-model="productForm.price" class="form-control bg-light border-0 shadow-sm" id="priceInput" placeholder="Precio" required>
                </div>
              </div>

              <div class="col-md-6">
                <div>
                  <label for="typeSelect" class="form-label text-muted fw-bold small mb-1"><i class="bi bi-collection me-2"></i>Categoría / Tipo</label>
                  <select v-model="productForm.type" class="form-select bg-light border-0 shadow-sm" id="typeSelect" required>
                      <option value="Guitarra">Guitarra</option>
                      <option value="Bajo">Bajo</option>
                      <option value="Amplificador">Amplificador</option>
                      <option value="Pedal">Pedal</option>
                  </select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-2">
                  <label for="imgInput" class="form-label text-muted fw-bold small mb-1"><i class="bi bi-image me-2"></i>URL de Imagen</label>
                  <input type="text" v-model="productForm.img" class="form-control bg-light border-0 shadow-sm" id="imgInput" placeholder="URL de Imagen">
                </div>
                <div v-if="productForm.img" class="text-center p-2 bg-white border rounded shadow-sm">
                    <img :src="productForm.img" alt="Vista previa" style="max-height: 80px; object-fit: contain;">
                </div>
              </div>

              <div class="col-12">
                  <div>
                    <label for="shortDescInput" class="form-label text-muted fw-bold small mb-1"><i class="bi bi-card-text me-2"></i>Descripción corta</label>
                    <input type="text" v-model="productForm.desc" class="form-control bg-light border-0 shadow-sm" id="shortDescInput" placeholder="Descripción corta" required>
                  </div>
                </div>
                <div class="col-12">
                  <div>
                    <label for="descInput" class="form-label text-muted fw-bold small mb-1"><i class="bi bi-card-text me-2"></i>Descripción detallada</label>
                    <textarea v-model="productForm.descripcion" class="form-control bg-light border-0 shadow-sm" id="descInput" placeholder="Descripción" style="height: 120px" required></textarea>
                  </div>
                </div>
            </div>

            <div v-if="error" class="alert alert-danger mb-4 d-flex align-items-center">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>
              {{ error }}
            </div>

            <hr class="text-muted mb-4">

            <div class="d-flex justify-content-end">
              <button type="submit" class="btn btn-primary px-5 py-3 fw-bold rounded-pill shadow hover-shadow transition-all" :disabled="loading">
                <span v-if="loading" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                <i v-else class="bi bi-save me-2"></i>
                {{ loading ? 'Guardando...' : 'Guardar Cambios' }}
              </button>
            </div>
          </form>
        </div>
        
        <div v-else class="text-center p-5 text-muted d-flex flex-column align-items-center">
          <div class="spinner-border text-primary mb-3" role="status"></div>
          <p class="mb-0">Cargando datos del producto...</p>
        </div>
      </div>
    </div>
  </main>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { state, loadProducts } from '../store/index.js';

const route = useRoute();
const router = useRouter();
const loading = ref(false);
const error = ref('');

const isAdmin = computed(() => state.user && state.user.role && state.user.role.nombre === 'Admin');
if (!isAdmin.value) router.push('/');

const productForm = ref({});

const getCsrfToken = () => {
    const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
    return match ? decodeURIComponent(match[1]) : '';
};

onMounted(async () => {
    try {
        const res = await fetch(`/api/productos/${route.params.id}`);
        if (res.ok) {
            productForm.value = await res.json();
        } else {
            alert('Producto no localizado.');
            router.push('/admin/productos');
        }
    } catch (e) {
        alert('Error de conexión');
        router.push('/admin/productos');
    }
});

const updateProduct = async () => {
    loading.value = true;
    error.value = '';
    try {
        const res = await fetch(`/api/admin/productos/${productForm.value.id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-XSRF-TOKEN': getCsrfToken(),
            },
            body: JSON.stringify(productForm.value)
        });
        if (res.ok) {
            await loadProducts();
            alert('¡Producto actualizado con éxito!');
            router.push('/admin/productos');
        } else {
            const data = await res.json();
            error.value = data.message || 'Error al actualizar';
        }
    } catch (e) {
        error.value = 'Error de conexión con el servidor';
    } finally {
        loading.value = false;
    }
};
</script>
