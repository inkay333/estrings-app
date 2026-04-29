<template>
  <main class="bg-light min-vh-100" style="padding-top: 3rem;">
    <div class="container-lg py-5 px-3">
      
      <div v-if="success" class="card shadow-sm border-0 text-center py-5">
        <div class="card-body">
          <i class="bi bi-check-circle text-success" style="font-size: 4rem;"></i>
          <h2 class="fw-bold mt-3">¡Pedido Confirmado!</h2>
          <p class="text-muted">Hemos guardado tu pedido en nuestra base de datos simulada.</p>
          <router-link to="/" class="btn btn-primary mt-3">Volver a la tienda</router-link>
        </div>
      </div>
      
      <div v-else class="row g-4">
        <!-- Columna Izquierda: Formulario de Envío -->
        <div class="col-lg-7">
          <div class="d-flex align-items-center mb-4 gap-3">
            <router-link to="/" class="btn btn-outline-secondary btn-sm">&larr; Seguir comprando</router-link>
            <h2 class="fw-bold m-0 d-flex align-items-center gap-2"><i class="bi bi-truck"></i> Datos de Envío</h2>
          </div>
          
          <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4">
              <form @submit.prevent="confirmOrder">
                <div class="mb-3">
                  <label class="form-label fw-bold small text-muted">Nombre Completo</label>
                  <input type="text" v-model="checkoutForm.name" class="form-control bg-light" readonly>
                </div>
                
                <h5 class="fw-bold mt-4 mb-3 border-bottom pb-2">Ubicación de entrega</h5>
                
                <div class="row g-3 mb-3">
                  <div class="col-md-8">
                    <label class="form-label fw-bold small text-muted">Dirección</label>
                    <input type="text" v-model="checkoutForm.direccion" class="form-control" placeholder="Ej: Calle Gran Vía 15, 2ºA" required>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted">Código Postal</label>
                    <input type="text" v-model="checkoutForm.cp" class="form-control" placeholder="28013" required>
                  </div>
                </div>
                
                <div class="row g-3 mb-4">
                  <div class="col-md-6">
                    <label class="form-label fw-bold small text-muted">Ciudad</label>
                    <input type="text" v-model="checkoutForm.ciudad" class="form-control" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold small text-muted">País</label>
                    <select class="form-select" v-model="checkoutForm.pais" required>
                      <option value="España">España</option>
                      <option value="Portugal">Portugal</option>
                      <option value="Francia">Francia</option>
                    </select>
                  </div>
                </div>
                
                <hr class="text-muted opacity-25 my-4">
                
                <button type="submit" class="btn btn-dark w-100 py-3 rounded-pill fw-bold fs-5 shadow-sm" :disabled="state.cart.length === 0 || loading">
                  {{ loading ? 'Procesando pedido...' : 'CONFIRMAR PEDIDO Y PAGAR' }}
                </button>
                <div v-if="checkoutError" class="text-danger text-center mt-3 fw-bold">{{ checkoutError }}</div>
              </form>
            </div>
          </div>
        </div>
        
        <!-- Columna Derecha: Resumen del Carrito -->
        <div class="col-lg-5">
           <div class="card shadow-sm border-0 sticky-top" style="top: 100px;">
              <div class="card-body p-4">
                <h4 class="fw-bold mb-4 border-bottom pb-3">Resumen de Compra</h4>
                
                <div class="list-group list-group-flush mb-4">
                  <div v-for="item in state.cart" :key="item.id" class="list-group-item px-0 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                      <img v-if="item.img" :src="item.img" class="border rounded p-1 bg-white" style="width: 50px; height: 50px; object-fit: scale-down;">
                      <div>
                        <h6 class="mb-0 fw-bold">{{ item.name }}</h6>
                        <small class="text-muted">Cant: {{ item.qty }}</small>
                      </div>
                    </div>
                    <span class="fw-bold">{{ (item.price * item.qty).toFixed(2) }} €</span>
                  </div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center border-top pt-3">
                  <span class="fs-5 text-muted">Subtotal</span>
                  <span class="fs-5 fw-bold">{{ cartTotal.toFixed(2) }} €</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2">
                  <span class="fs-5 text-muted">Envío</span>
                  <span class="fs-5 fw-bold text-success">Gratis</span>
                </div>
                
                <div class="d-flex justify-content-between align-items-center border-top mt-3 pt-3">
                  <span class="fs-4 fw-bolder">TOTAL</span>
                  <span class="fs-3 fw-bolder text-primary">{{ cartTotal.toFixed(2) }} €</span>
                </div>
              </div>
           </div>
        </div>
        
      </div>
    </div>
  </main>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { state, cartTotal, clearCart } from '../store/index.js';

const router = useRouter();
const success = ref(false);
const loading = ref(false);
const checkoutError = ref('');

const checkoutForm = ref({
  name: '',
  direccion: '',
  cp: '',
  ciudad: '',
  pais: 'España'
});

onMounted(() => {
  if (!state.user) {
    alert('Debes iniciar sesión para finalizar tu compra.');
    router.push('/auth');
    return;
  }
  if (state.cart.length === 0) {
    alert('Tu carrito está vacío.');
    router.push('/');
    return;
  }
  checkoutForm.value.name = state.user.name;
});

const getCsrfToken = () => {
    const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
    return match ? decodeURIComponent(match[1]) : '';
};

const confirmOrder = async () => {
    loading.value = true;
    checkoutError.value = '';
    try {
        const direccionCompleta = `${checkoutForm.value.direccion}, ${checkoutForm.value.cp} ${checkoutForm.value.ciudad} (${checkoutForm.value.pais})`;

        const payload = {
            cliente_nombre:  state.user.name,
            total:           cartTotal.value,
            direccion_envio: direccionCompleta,
            fecha:           new Date().toISOString().split('T')[0], // YYYY-MM-DD
            items: state.cart.map(item => ({
                producto_id: item.id,
                name:        item.name,
                price:       item.price,
                qty:         item.qty,
            }))
        };

        const res = await fetch('/api/pedidos', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-XSRF-TOKEN': getCsrfToken(),
            },
            body: JSON.stringify(payload)
        });

        if (res.ok) {
            clearCart();
            success.value = true;
        } else {
            const data = await res.json();
            checkoutError.value = data.message || 'Error al procesar el pedido';
        }
    } catch (e) {
        checkoutError.value = 'Error de conexión con el servidor';
    } finally {
        loading.value = false;
    }
};
</script>
