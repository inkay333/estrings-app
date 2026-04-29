<template>
  <main class="bg-light min-vh-100">
    <div class="container-lg py-5 px-3">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Gestión de Usuarios</h2>
      </div>

      <div class="card shadow-sm border-0">
        <div class="card-body p-3 table-responsive">
          <table ref="tableRef" class="table table-hover align-middle mb-0 w-100">
            <thead class="table-dark">
              <tr>

                <th>Nombre</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Rol</th>
                <th class="text-end">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="user in usersList" :key="user.id">

                <td class="fw-bold">{{ user.name }}</td>
                <td class="fw-bold">{{ user.email }}</td>
                <td class="fw-bold">{{ user.telefono || 'Sin teléfono' }}</td>
                <td>
                  <span class="badge" :class="user.role?.nombre === 'Admin' ? 'bg-danger' : 'bg-primary'">
                    {{ user.role?.nombre || 'User' }}
                  </span>
                </td>
                <td class="text-end">
                  <router-link :to="`/admin/editar/${user.id}`" class="btn btn-sm btn-outline-primary me-2"><i class="fa-solid fa-pencil"></i></router-link>
                  <button @click="deleteUser(user.id)" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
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
import { ref, watchEffect, computed, onMounted, onUnmounted, nextTick } from 'vue';
import { state } from '../store/index.js';
import { useRouter } from 'vue-router';
import DataTable from 'datatables.net-bs5';
import 'datatables.net-bs5/css/dataTables.bootstrap5.min.css';

const router = useRouter();
const tableRef = ref(null);
const usersList = ref([]);
let dtInstance = null;
const isAdmin = computed(() => state.user && state.user.role && state.user.role.nombre === 'Admin');

const initDT = async () => {
  await nextTick();
  if (tableRef.value && !dtInstance) {
    dtInstance = new DataTable(tableRef.value, {
      language: {
        url: 'https://cdn.datatables.net/plug-ins/2.1.8/i18n/es-ES.json'
      },
      pageLength: 10,
      order: [[0, 'asc']],
      columnDefs: [{ orderable: false, targets: 4 }]
    });
  }
};

const destroyDT = () => {
  if (dtInstance) {
    dtInstance.destroy();
    dtInstance = null;
  }
};

const fetchUsers = async () => {
  if (isAdmin.value) {
    try {
      const res = await fetch('/api/admin/users');
      if (res.ok) {
        usersList.value = await res.json();
        destroyDT();
        initDT();
      }
    } catch(e) {}
  } else {
    router.push('/');
  }
};

const getCsrfToken = () => {
  const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
  return match ? decodeURIComponent(match[1]) : '';
};

const deleteUser = async (id) => {
  if (state.user && state.user.id === id) {
    alert('Acción denegada: no puedes eliminarte a ti mismo.');
    return;
  }
  if (!confirm('¿Estás seguro de eliminar este usuario?')) return;
  try {
    const res = await fetch(`/api/admin/users/${id}`, { 
      method: 'DELETE',
      headers: {
        'X-XSRF-TOKEN': getCsrfToken(),
        'Accept': 'application/json'
      }
    });
    if (res.ok) {
      usersList.value = usersList.value.filter(u => u.id !== id);
      destroyDT();
      initDT();
    } else {
      const error = await res.json();
      alert(error.message || 'Error al eliminar');
    }
  } catch(e) {}
};

onMounted(() => {
  if (state.user) fetchUsers();
});

watchEffect(() => {
  if (state.user) fetchUsers();
});

onUnmounted(destroyDT);
</script>
