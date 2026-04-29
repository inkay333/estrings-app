<template>
  <nav class="navbar navbar-expand-lg bg-white sticky-top shadow-sm py-3">
    <div class="container-lg">
      <!-- BRAND (IZQUIERDA) -->
      <router-link class="navbar-brand d-flex align-items-center gap-2 fw-bold me-auto" style="letter-spacing: 2px;" to="/">
        <span class="text-dark"><strong>E</strong><span class="text-primary">STRINGS</span></span>
      </router-link>

      <!-- BOTÓN MOBILE -->
      <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- ENLACES Y CARRITO (CENTRO Y DERECHA) -->
      <div class="collapse navbar-collapse" id="navbarNav">
        
        <!-- LINKS DEL CENTRO -->
        <ul class="navbar-nav mx-auto align-items-center gap-4 fw-medium">
          <li class="nav-item">
            <router-link class="nav-link text-dark nav-hover-fx" active-class="text-primary fw-bold" to="/">Inicio</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link text-dark nav-hover-fx" active-class="text-primary fw-bold" to="/productos">Productos</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link text-dark nav-hover-fx" active-class="text-primary fw-bold" to="/artistas">Artistas</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link text-dark nav-hover-fx" active-class="text-primary fw-bold" to="/quienes-somos">Quiénes somos</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link text-dark nav-hover-fx" active-class="text-primary fw-bold" to="/faq">Preguntas Frecuentes</router-link>
          </li>
        </ul>

        <!-- USUARIO Y CARRITO (DERECHA) -->
        <ul class="navbar-nav ms-auto align-items-center gap-3 mt-3 mt-lg-0">
          <li class="nav-item dropdown d-flex align-items-center" v-if="state.user">
            <div class="dropdown">
              <button class="btn btn-light rounded-pill px-4 dropdown-toggle fw-medium shadow-sm d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle text-primary"></i> {{ state.user.name }}
              </button>
              <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-4">
                <li v-if="state.user.role?.nombre === 'Admin'">
                    <span class="dropdown-header fw-bold text-primary">Admin Panel</span>
                    <router-link class="dropdown-item py-2" to="/admin/usuarios">Usuarios</router-link>
                    <router-link class="dropdown-item py-2" to="/admin/productos">Productos</router-link>
                    <router-link class="dropdown-item py-2" to="/admin/pedidos">Pedidos</router-link>
                    <hr class="dropdown-divider">
                </li>
                <li><button @click="handleLogout" class="dropdown-item text-danger fw-bold py-2"><i class="bi bi-box-arrow-right me-2"></i> Cerrar sesión</button></li>
              </ul>
            </div>
          </li>
          <li class="nav-item" v-else>
             <router-link class="btn btn-outline-dark rounded-pill px-4 fw-bold shadow-sm hover-shadow" to="/auth">Login</router-link>
          </li>
          <li class="nav-item ps-lg-2">
            <button @click="state.isCartOpen = true" class="btn btn-primary rounded-pill px-4 d-flex align-items-center gap-2 fw-bold shadow-sm hover-shadow" title="Ver Carrito">
              <i class="fa-solid fa-cart-shopping fs-5"></i>
              <span class="badge bg-white text-primary rounded-pill">{{ cartCount }}</span>
            </button>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</template>

<style scoped>
.nav-hover-fx {
  position: relative;
  transition: color 0.3s ease;
}
.nav-hover-fx::after {
  content: '';
  position: absolute;
  width: 0;
  height: 2px;
  display: block;
  margin-top: 2px;
  right: 0;
  background: var(--bs-primary);
  transition: width 0.3s ease;
  -webkit-transition: width 0.3s ease;
}
.nav-hover-fx:hover::after {
  width: 100%;
  left: 0;
  background: var(--bs-primary);
}

.hover-shadow {
  transition: box-shadow 0.3s ease, transform 0.3s ease;
}
.hover-shadow:hover {
  box-shadow: 0 4px 12px rgba(210, 31, 31, 0.25) !important;
  transform: translateY(-2px);
}
.btn-outline-dark.hover-shadow:hover {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
}
</style>

<script setup>
import { state, cartCount, logout } from '../store/index.js';
import { useRouter } from 'vue-router';

const router = useRouter();

const handleLogout = async () => {
  await logout();
  router.push('/');
};
</script>
