import { createRouter, createWebHistory } from 'vue-router';
import HomeView from '../views/HomeView.vue';
import ArtistasView from '../views/ArtistasView.vue';
import ArtistaDetailView from '../views/ArtistaDetailView.vue';
import ProductosCategoriasView from '../views/ProductosCategoriasView.vue';
import AuthView from '../views/AuthView.vue';
import CategoryView from '../views/CategoryView.vue';
import ProductDetailView from '../views/ProductDetailView.vue';
import AdminView from '../views/AdminView.vue';
import EditarClienteView from '../views/EditarClienteView.vue';
import AboutView from '../views/AboutView.vue';
import FaqView from '../views/FaqView.vue';

// ... other imports stay the same below
import AdminProductsView from '../views/AdminProductsView.vue';
import AdminProductEditView from '../views/AdminProductEditView.vue';
import AdminProductCreateView from '../views/AdminProductCreateView.vue';
import AdminOrdersView from '../views/AdminOrdersView.vue';
import AdminOrderDetailView from '../views/AdminOrderDetailView.vue';
import CheckoutView from '../views/CheckoutView.vue';

const routes = [
    {
        path: '/',
        name: 'home',
        component: HomeView
    },
    {
        path: '/quienes-somos',
        name: 'about',
        component: AboutView
    },
    {
        path: '/faq',
        name: 'faq',
        component: FaqView
    },
    {
        path: '/productos',
        name: 'productos',
        component: ProductosCategoriasView
    },
    {
        path: '/artistas',
        name: 'artistas',
        component: ArtistasView
    },
    {
        path: '/artista/:id',
        name: 'artista-detail',
        component: ArtistaDetailView
    },
    {
        path: '/auth',
        name: 'auth',
        component: AuthView
    },
    {
        path: '/categoria/:category',
        name: 'category',
        component: CategoryView
    },
    {
        path: '/producto/:id',
        name: 'product-detail',
        component: ProductDetailView
    },
    {
        path: '/checkout',
        name: 'checkout',
        component: CheckoutView
    },
    {
        path: '/admin/usuarios',
        name: 'admin-users',
        component: AdminView
    },
    {
        path: '/admin/editar/:id',
        name: 'admin-edit',
        component: EditarClienteView
    },
    {
        path: '/admin/productos',
        name: 'admin-products',
        component: AdminProductsView
    },
    {
        path: '/admin/productos/nuevo',
        name: 'admin-product-create',
        component: AdminProductCreateView
    },
    {
        path: '/admin/productos/editar/:id',
        name: 'admin-product-edit',
        component: AdminProductEditView
    },
    {
        path: '/admin/pedidos',
        name: 'admin-orders',
        component: AdminOrdersView
    },
    {
        path: '/admin/pedidos/:id',
        name: 'admin-order-detail',
        component: AdminOrderDetailView
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior(to, from, savedPosition) {
        if (to.hash) {
            return {
                el: to.hash,
                behavior: 'smooth',
            };
        }
        return { top: 0 };
    }
});

export default router;
