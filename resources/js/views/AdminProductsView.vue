<template>
  <main class="bg-light min-vh-100">
    <div class="container-lg py-5 px-3">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Gestión de Productos</h2>
        <router-link to="/admin/productos/nuevo" class="btn btn-primary fw-bold">Crear nuevo producto</router-link>
      </div>

      <div class="card shadow-sm border-0">
        <div class="card-body p-3 table-responsive">
          <table ref="tableRef" class="table table-hover align-middle mb-0 w-100">
            <thead class="table-dark">
              <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Precio</th>
                <th class="text-end">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="product in products" :key="product.id">
                <td class="fw-bold text-muted">#{{ product.id }}</td>
                <td class="fw-bold">{{ product.name }}</td>
                <td class="fw-bold">{{ product.type }}</td>
                <td class="fw-bold text-primary">{{ product.price }} €</td>
                <td class="text-end">
                  <router-link :to="`/admin/productos/editar/${product.id}`" class="btn btn-sm btn-outline-primary me-2"><i class="fa-solid fa-pencil"></i></router-link>
                  <button @click="deleteProduct(product.id)" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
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
import { products, state, loadProducts } from '../store/index.js';
import { useRouter } from 'vue-router';
import DataTable from 'datatables.net-bs5';
import 'datatables.net-bs5/css/dataTables.bootstrap5.min.css';

const router = useRouter();
const tableRef = ref(null);
let dtInstance = null;

const isAdmin = computed(() => state.user && state.user.role && state.user.role.nombre === 'Admin');
if (!isAdmin.value) router.push('/');

const getCsrfToken = () => {
    const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
    return match ? decodeURIComponent(match[1]) : '';
};

const initDT = async () => {
    await nextTick();
    if (tableRef.value && !dtInstance) {
        dtInstance = new DataTable(tableRef.value, {
            language: { url: 'https://cdn.datatables.net/plug-ins/2.1.8/i18n/es-ES.json' },
            pageLength: 10,
            order: [[0, 'asc']],
            columnDefs: [{ orderable: false, targets: 4 }]
        });
    }
};

const destroyDT = () => {
    if (dtInstance) { dtInstance.destroy(); dtInstance = null; }
};

const deleteProduct = async (id) => {
    if (!confirm('¿Seguro que deseas eliminar este producto?')) return;
    try {
        const res = await fetch(`/api/admin/productos/${id}`, {
            method: 'DELETE',
            headers: { 'X-XSRF-TOKEN': getCsrfToken(), 'Accept': 'application/json' }
        });
        if (res.ok) {
            await loadProducts(); // Recargar desde la BD
            destroyDT();
            initDT();
        } else {
            alert('Error al eliminar el producto');
        }
    } catch (e) {
        alert('Error de conexión');
    }
};

watch(() => products.length, async () => { destroyDT(); await initDT(); });
onMounted(initDT);
onUnmounted(destroyDT);
</script>
