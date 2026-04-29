<template>
  <div class="d-flex flex-column min-vh-100 text-dark" style="background-color: var(--bs-body-bg);">
    <Navbar />
    
    <div class="flex-grow-1">
      <router-view />
    </div>

    <CartSidebar />
    <Footer />
  </div>
</template>

<script setup>
import Navbar from './components/Navbar.vue';
import Footer from './components/Footer.vue';
import CartSidebar from './components/CartSidebar.vue';
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');

:root, [data-bs-theme="light"], [data-bs-theme="dark"] {
  --bs-primary: #6366f1; /* Indigo 500 */
  --bs-primary-rgb: 99, 102, 241;
  --bs-font-sans-serif: 'Outfit', system-ui, -apple-system, sans-serif;
  --bs-body-bg: #f8fafc; /* Slate 50 */
}

body {
  font-family: var(--bs-font-sans-serif) !important;
  background-color: var(--bs-body-bg) !important;
  color: #334155;
  -webkit-font-smoothing: antialiased;
}

/* Redefinimos paleta primaria (Indigo) */
.text-primary { color: #6366f1 !important; }
.bg-primary { background-color: #6366f1 !important; color: white !important; }
.border-primary { border-color: #6366f1 !important; }
.bg-primary-subtle { background-color: #e0e7ff !important; }

/* Botones */
.btn {
  border-radius: 0.75rem !important;
  font-weight: 600 !important;
  padding: 0.6rem 1.25rem !important;
  transition: all 0.3s ease !important;
}

.btn-primary {
  background-color: #6366f1 !important;
  border-color: #6366f1 !important;
  color: white !important;
  box-shadow: 0 4px 14px 0 rgba(99, 102, 241, 0.39) !important;
}

.btn-primary:hover {
  background-color: #4f46e5 !important;
  border-color: #4f46e5 !important;
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(99, 102, 241, 0.5) !important;
}

.btn-outline-primary {
  color: #6366f1 !important;
  border-color: #6366f1 !important;
  border-width: 2px !important;
}

.btn-outline-primary:hover {
  background-color: #6366f1 !important;
  color: white !important;
  transform: translateY(-2px);
  box-shadow: 0 4px 14px 0 rgba(99, 102, 241, 0.39) !important;
}

/* Sombras modernas (Glassmorphism sutil) */
.shadow-sm {
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04), 0 1px 2px rgba(0, 0, 0, 0.02) !important;
}

.shadow {
  box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01) !important;
}

.shadow-lg {
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.03) !important;
}

/* Contenedores y Tarjetas */
.card {
  border-radius: 1.25rem !important;
  border: none !important;
  background-color: white !important;
  box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01) !important;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
  transform: translateY(-3px);
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.03) !important;
}

.card-header {
  background-color: transparent !important;
  border-bottom: 1px solid rgba(0,0,0,0.05) !important;
}

/* Inputs de formulario elegantes */
.form-control, .form-select {
  border-radius: 0.75rem !important;
  border: 1px solid #e2e8f0 !important;
  background-color: #f8fafc !important;
  padding: 0.75rem 1rem !important;
  box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.02) !important;
  transition: all 0.3s ease !important;
  font-weight: 500;
}

.form-control:focus, .form-select:focus {
  border-color: #6366f1 !important;
  background-color: white !important;
  box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15) !important;
  outline: none !important;
}
</style>
