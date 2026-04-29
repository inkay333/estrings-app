<template>
  <main class="bg-light min-vh-100">
    <div class="container-lg py-5 px-3">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Pedidos Recientes</h2>
      </div>

      <div class="card shadow-sm border-0">
        <div class="card-body p-3 table-responsive">
          <table ref="tableRef" class="table table-hover align-middle mb-0 w-100">
            <thead class="table-dark">
              <tr>
                <th>ID Pedido</th>
                <th>Cliente</th>
                <th>Total</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th class="text-end">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="order in orders" :key="order.id">
                <td class="text-muted fw-bold">#{{ order.id }}</td>
                <td class="fw-bold">{{ order.cliente_nombre }}</td>
                <td>{{ Number(order.total).toFixed(2) }} €</td>
                <td>{{ order.fecha }}</td>
                <td>
                  <span class="badge"
                        :class="{
                          'bg-warning text-dark': order.estado === 'en preparación',
                          'bg-primary text-white': order.estado === 'enviado',
                          'bg-success': order.estado === 'compra finalizada'
                        }">
                    {{ order.estado }}
                  </span>
                </td>
                <td class="text-end">
                  <router-link :to="`/admin/pedidos/${order.id}`" class="btn btn-sm btn-outline-dark"><i class="fa-solid fa-eye"></i></router-link>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch, nextTick } from 'vue';
import { state } from '../store/index.js';
import { useRouter } from 'vue-router';
import DataTable from 'datatables.net-bs5';
import 'datatables.net-bs5/css/dataTables.bootstrap5.min.css';

const router = useRouter();
const tableRef = ref(null);
const orders = ref([]);
let dtInstance = null;

const isAdmin = computed(() => state.user && state.user.role && state.user.role.nombre === 'Admin');
if (!isAdmin.value) router.push('/');

const loadOrders = async () => {
    try {
        const res = await fetch('/api/admin/pedidos', { headers: { 'Accept': 'application/json' } });
        if (res.ok) {
            orders.value = await res.json();
        }
    } catch (e) {
        console.error('Error cargando pedidos:', e);
    }
};

const initDT = async () => {
    await nextTick();
    if (tableRef.value && !dtInstance) {
        dtInstance = new DataTable(tableRef.value, {
            language: { url: 'https://cdn.datatables.net/plug-ins/2.1.8/i18n/es-ES.json' },
            pageLength: 10,
            order: [[3, 'desc']],
            columnDefs: [{ orderable: false, targets: 5 }]
        });
    }
};

const destroyDT = () => {
    if (dtInstance) { dtInstance.destroy(); dtInstance = null; }
};

watch(() => orders.value.length, async () => { destroyDT(); await initDT(); });
onMounted(async () => { await loadOrders(); initDT(); });
onUnmounted(destroyDT);
</script>
