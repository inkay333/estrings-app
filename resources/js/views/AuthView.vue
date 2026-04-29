<template>
  <main>
    <section class="bg-light border-bottom py-5">
      <div class="container-lg px-3">
        <h1 class="display-5 fw-bold">Acceso</h1>
        <p class="lead text-muted mb-0">Inicia sesión o crea tu cuenta para guardar tu carrito y tus datos.</p>
      </div>
    </section>

    <div class="container-lg py-5 px-3">
      <div class="row row-cols-1 row-cols-md-2 g-4 justify-content-center">
        <!-- LOGIN -->
        <div class="col">
          <div class="card shadow-sm border-0 h-100 p-4">
            <h2 class="h4 fw-bold mb-3">Iniciar sesión</h2>
            <div v-if="loginError" class="text-danger small mb-3 fw-bold">{{ loginError }}</div>
            <form @submit.prevent="handleLogin">
              <div class="mb-3">
                <label class="form-label text-muted small fw-bold">Email</label>
                <input type="email" v-model="loginForm.email" class="form-control" required placeholder="tucorreo@example.com">
              </div>
              <div class="mb-4">
                <label class="form-label text-muted small fw-bold">Contraseña</label>
                <input type="password" v-model="loginForm.password" class="form-control" required placeholder="••••••••">
              </div>
              <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">Entrar</button>
                <router-link to="/artistas" class="btn btn-outline-primary px-4">Cancelar</router-link>
              </div>
            </form>
          </div>
        </div>

        <!-- REGISTRO -->
        <div class="col">
          <div class="card shadow-sm border-0 h-100 p-4">
            <h2 class="h4 fw-bold mb-3">Crear cuenta</h2>
            <div v-if="registerError" class="text-danger small mb-3 fw-bold">{{ registerError }}</div>
            <form @submit.prevent="handleRegister">
              <div class="mb-3">
                <label class="form-label text-muted small fw-bold">Nombre</label>
                <input type="text" v-model="registerForm.name" class="form-control" required placeholder="Tu nombre">
              </div>
              <div class="mb-3">
                <label class="form-label text-muted small fw-bold">Email</label>
                <input type="email" v-model="registerForm.email" class="form-control" required placeholder="tucorreo@example.com">
              </div>
              <div class="mb-3">
                <label class="form-label text-muted small fw-bold">Teléfono</label>
                <input type="text" v-model="registerForm.telefono" class="form-control" placeholder="Opcional">
              </div>
              <div class="mb-4">
                <label class="form-label text-muted small fw-bold">Contraseña</label>
                <input type="password" v-model="registerForm.password" class="form-control" required minlength="6" placeholder="Mín. 6 caracteres">
              </div>
              <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">Registrarme</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </main>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import { login, register } from '../store/index.js';

const router = useRouter();

const loginError = ref('');
const registerError = ref('');

const loginForm = reactive({
  email: '',
  password: ''
});

const registerForm = reactive({
  name: '',
  email: '',
  telefono: '',
  password: ''
});

const handleLogin = async () => {
  loginError.value = '';
  const success = await login(loginForm.email, loginForm.password);
  if (success) {
    router.push('/artistas');
  } else {
    loginError.value = 'Credenciales no válidas o campos incompletos.';
  }
};

const handleRegister = async () => {
  registerError.value = '';
  const success = await register(registerForm.name, registerForm.email, registerForm.password, registerForm.telefono);
  if (success) {
    router.push('/artistas');
  } else {
    registerError.value = 'Error en el registro, email ya existente o campos incompletos.';
  }
};
</script>
