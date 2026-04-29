<template>
  <div class="offcanvas offcanvas-end" :class="{ show: state.isCartOpen }" style="width: min(420px, 92vw);" tabindex="-1" :style="{ display: state.isCartOpen ? 'flex' : 'none' }">
    
    <div class="offcanvas-header border-bottom">
      <h5 class="offcanvas-title fw-bold">Carrito</h5>
      <button type="button" class="btn-close text-reset" aria-label="Close" @click="state.isCartOpen = false"></button>
    </div>
    
    <div class="offcanvas-body p-0" style="overflow-y: auto;">
      <div v-if="state.cart.length === 0" class="p-4 text-center text-muted">
        Tu carrito está vacío.
      </div>
      
      <div v-else class="list-group list-group-flush">
        <div v-for="item in state.cart" :key="item.id" class="list-group-item d-flex align-items-center py-3">
          <img v-if="item.img" :src="item.img" :alt="item.name" class="border rounded me-3 bg-white" style="width: 56px; height: 56px; object-fit: scale-down; padding: 4px;">
          <div v-else class="bg-light border rounded me-3 d-flex align-items-center justify-content-center text-muted" style="width: 56px; height: 56px; font-size: 10px;">—</div>
          <div class="flex-grow-1">
            <h6 class="mb-0 fw-bold">{{ item.name }}</h6>
            <div class="text-muted small mt-1 d-flex align-items-center gap-2">
              <span>{{ Number(item.price).toFixed(2) }} € x</span>
              <button class="btn btn-sm btn-light py-0 px-2" @click="decreaseQty(item.id)">-</button>
              <span>{{ item.qty }}</span>
              <button class="btn btn-sm btn-light py-0 px-2" @click="increaseQty(item.id)">+</button>
            </div>
          </div>
          <button class="btn btn-sm btn-outline-danger ms-2" @click="removeFromCart(item.id)"><i class="fa-solid fa-trash"></i></button>
        </div>
      </div>
    </div>
    
    <div class="offcanvas-header border-top d-flex flex-column align-items-stretch" style="background-color: #f8f9fa;">
      <div v-if="cartError" class="text-danger small mb-2 fw-bold text-center">{{ cartError }}</div>
      <div class="d-flex justify-content-between align-items-center">
        <strong class="fs-5">Total: <span>{{ cartTotal.toFixed(2) }} €</span></strong>
        <button class="btn btn-primary" @click="checkout">Finalizar compra</button>
      </div>
    </div>
  </div>

  <!-- Backdrop para el offcanvas -->
  <div v-if="state.isCartOpen" class="offcanvas-backdrop fade show" @click="state.isCartOpen = false"></div>
</template>

<script setup>
import { ref } from 'vue';
import { state, cartTotal, increaseQty, decreaseQty, removeFromCart, clearCart } from '../store/index.js';
import { useRouter } from 'vue-router';

const router = useRouter();
const cartError = ref('');

const checkout = () => {
  cartError.value = '';
  if (state.cart.length === 0) {
    cartError.value = 'Tu carrito está vacío.';
    return;
  }
  
  if (!state.user) {
    cartError.value = 'Por favor, inicia sesión para finalizar la compra.';
    return;
  }
  
  state.isCartOpen = false;
  router.push('/checkout');
};
</script>
