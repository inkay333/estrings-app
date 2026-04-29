<template>
  <main class="bg-light min-vh-100 d-flex align-items-center justify-content-center py-5" style="background-image: radial-gradient(circle at top right, rgba(99,102,241,0.05) 0%, transparent 40%);">
    <div class="container-lg w-100 d-flex justify-content-center">
      <div class="card shadow-lg border-0 rounded-4 w-100 overflow-hidden" style="max-width: 900px;">
        <!-- Header decorativo -->
        <div class="bg-primary bg-gradient p-2"></div>
        <div class="card-header bg-white border-0 pt-4 pb-0 px-4 px-md-5 d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-3">
            <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
              <i class="bi bi-person-gear fs-4"></i>
            </div>
            <div>
              <h3 class="fw-bolder m-0 text-dark">Editar Cliente</h3>
              <p class="text-muted small mb-0">Modificando registro #{{ route.params.id }}</p>
            </div>
          </div>
          <router-link to="/admin/usuarios" class="btn btn-outline-secondary rounded-pill px-4 hover-shadow">
            <i class="bi bi-arrow-left me-2"></i>Volver
          </router-link>
        </div>
        <div class="card-body p-4 p-md-5">
          <form @submit.prevent="updateUser" v-if="userForm.id">
            <div class="row g-4 mb-4">
              <div class="col-md-6">
                <div>
                  <label for="nameInput" class="form-label text-muted fw-bold small mb-1"><i class="bi bi-person me-2"></i>Nombre Completo</label>
                  <input type="text" v-model="userForm.name" class="form-control bg-light border-0 shadow-sm" id="nameInput" placeholder="Nombre" required>
                </div>
              </div>
              
              <div class="col-md-6">
                <div>
                  <label for="emailInput" class="form-label text-muted fw-bold small mb-1"><i class="bi bi-envelope me-2"></i>Correo Electrónico</label>
                  <input type="email" v-model="userForm.email" class="form-control bg-light border-0 shadow-sm" id="emailInput" placeholder="Correo" required>
                </div>
              </div>

              <div class="col-md-6">
                <div>
                  <label for="phoneInput" class="form-label text-muted fw-bold small mb-1"><i class="bi bi-telephone me-2"></i>Teléfono de Contacto</label>
                  <input type="text" v-model="userForm.telefono" class="form-control bg-light border-0 shadow-sm" id="phoneInput" placeholder="Teléfono">
                </div>
              </div>

              <div class="col-md-6">
                <div>
                  <label for="roleSelect" class="form-label text-muted fw-bold small mb-1"><i class="bi bi-shield-lock me-2"></i>Rol del Usuario</label>
                  <select v-model="userForm.rol_id" class="form-select bg-light border-0 shadow-sm" id="roleSelect">
                    <option :value="1">Administrador</option>
                    <option :value="2">Usuario Cliente</option>
                  </select>
                </div>
              </div>
            </div>

            <hr class="text-muted mb-4">

            <div class="d-flex justify-content-end">
              <button type="submit" class="btn btn-primary px-5 py-3 fw-bold rounded-pill shadow hover-shadow transition-all">
                <i class="bi bi-save me-2"></i>Guardar Cambios
              </button>
            </div>
          </form>
          
          <div v-else class="text-center p-5 text-muted d-flex flex-column align-items-center">
            <div class="spinner-border text-primary mb-3" role="status"></div>
            <p class="mb-0">Cargando datos del cliente...</p>
          </div>
        </div>
      </div>
    </div>
  </main>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';

const route = useRoute();
const router = useRouter();

const userForm = ref({
  id: null,
  name: '',
  email: '',
  telefono: '',
  rol_id: 2
});

onMounted(async () => {
  try {
    const res = await fetch(`/api/admin/users/${route.params.id}`);
    if (res.ok) {
      const data = await res.json();
      userForm.value = { ...data };
    } else {
      alert('Error cargando cliente');
      router.push('/admin/usuarios');
    }
  } catch(e) {}
});

const getCsrfToken = () => {
    const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
    return match ? decodeURIComponent(match[1]) : '';
};

const updateUser = async () => {
  try {
    const res = await fetch(`/api/admin/users/${userForm.value.id}`, {
      method: 'PUT',
      headers: { 
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-XSRF-TOKEN': getCsrfToken()
      },
      body: JSON.stringify(userForm.value)
    });
    if (res.ok) {
      alert('Cliente actualizado con éxito');
      router.push('/admin/usuarios');
    } else {
      alert('Error al actualizar');
    }
  } catch(e) {}
};
</script>
