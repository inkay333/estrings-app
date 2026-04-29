<template>
  <main class="bg-light min-vh-100">
    <div class="container-lg py-5 px-3">
      <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center gap-3">
            <router-link to="/admin/pedidos" class="btn btn-outline-secondary btn-sm">&larr; Volver</router-link>
            <h2 class="fw-bold m-0 text-dark">Detalle del Pedido #{{ route.params.id }}</h2>
        </div>
        <div class="d-flex gap-2 align-items-center" v-if="order">
            <span class="fw-bold small text-muted">Cambiar estado:</span>
            <select v-model="order.estado" class="form-select form-select-sm" @change="updateEstado" style="width: 200px;">
                <option value="en preparación">En preparación</option>
                <option value="enviado">Enviado</option>
                <option value="compra finalizada">Compra finalizada</option>
            </select>
        </div>
      </div>

      <div class="row g-4" v-if="order">
        <!-- Detalles del comprador -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom pt-4 pb-3">
                    <h5 class="fw-bold m-0">Información del Comprador</h5>
                </div>
                <div class="card-body pt-4">
                    <p class="mb-2"><strong class="text-muted">Nombre:</strong> {{ order.cliente_nombre }}</p>
                    <p class="mb-2"><strong class="text-muted">ID de Cliente:</strong> {{ order.user_id }}</p>
                    <p class="mb-2"><strong class="text-muted">Fecha de compra:</strong> {{ order.fecha }}</p>
                    <div class="bg-light p-3 rounded mt-3">
                        <strong class="d-block mb-1 text-dark">Dirección de Envío:</strong>
                        <span>{{ order.direccion_envio }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Productos del pedido -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom pt-4 pb-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold m-0">Artículos</h5>
                    <span class="badge bg-primary rounded-pill">{{ order.items?.length || 0 }}</span>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li v-for="item in order.items" :key="item.id" class="list-group-item p-3 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-3">
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ item.name }}</h6>
                                    <small class="text-muted">{{ item.price }} € x {{ item.qty }}</small>
                                </div>
                            </div>
                            <span class="fw-bold">{{ (item.price * item.qty).toFixed(2) }} €</span>
                        </li>
                    </ul>
                </div>
                <div class="card-footer bg-white border-top p-3 d-flex justify-content-between align-items-center">
                    <b class="fs-5">TOTAL PAGADO</b>
                    <span class="fs-4 fw-bolder text-primary">{{ Number(order.total).toFixed(2) }} €</span>
                </div>
            </div>
        </div>

      </div>
      
      <div v-else class="text-center py-5">
        <h4 class="text-muted">Cargando pedido...</h4>
      </div>
      
    </div>
  </main>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { state } from '../store/index.js';

const route = useRoute();
const router = useRouter();
const order = ref(null);

const isAdmin = computed(() => state.user && state.user.role && state.user.role.nombre === 'Admin');
if (!isAdmin.value) router.push('/');

const getCsrfToken = () => {
    const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
    return match ? decodeURIComponent(match[1]) : '';
};

onMounted(async () => {
    try {
        const res = await fetch(`/api/admin/pedidos/${route.params.id}`, {
            headers: { 'Accept': 'application/json' }
        });
        if (res.ok) {
            order.value = await res.json();
        } else {
            alert('Pedido no encontrado');
            router.push('/admin/pedidos');
        }
    } catch (e) {
        console.error('Error cargando pedido:', e);
    }
});

const updateEstado = async () => {
    try {
        await fetch(`/api/admin/pedidos/${order.value.id}/estado`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-XSRF-TOKEN': getCsrfToken(),
            },
            body: JSON.stringify({ estado: order.value.estado })
        });
    } catch (e) {
        console.error('Error actualizando estado:', e);
    }
};
</script>
