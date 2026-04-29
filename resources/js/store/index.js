import { reactive, computed } from 'vue';

// ─── ESTADO GLOBAL ────────────────────────────────────────────────────────────
export const state = reactive({
    user: null,
    isCartOpen: false,
    cart: JSON.parse(localStorage.getItem('cart') || '[]'),
});

// ─── PRODUCTOS (desde la API) ─────────────────────────────────────────────────
export const products = reactive([]);

export const loadProducts = async () => {
    try {
        const res = await fetch('/api/productos');
        if (res.ok) {
            const data = await res.json();
            products.splice(0, products.length, ...data);
        }
    } catch (e) {
        console.error('Error cargando productos:', e);
    }
};

// ─── ARTISTAS (desde la API) ──────────────────────────────────────────────────
export const artists = reactive([]);

export const loadArtists = async () => {
    try {
        const res = await fetch('/api/artistas');
        if (res.ok) {
            const data = await res.json();
            // Transformamos 'productos' a 'gear' (array de IDs) para compatibilidad con vistas
            const mapped = data.map(a => ({
                ...a,
                gear: a.productos ? a.productos.map(p => p.id) : []
            }));
            artists.splice(0, artists.length, ...mapped);
            // Guardamos también los productos del gear en el store de productos si aún no están
            data.forEach(a => {
                if (a.productos) {
                    a.productos.forEach(p => {
                        if (!products.find(existing => existing.id === p.id)) {
                            products.push(p);
                        }
                    });
                }
            });
        }
    } catch (e) {
        console.error('Error cargando artistas:', e);
    }
};

// ─── CARRITO ──────────────────────────────────────────────────────────────────
export const saveCart = () => {
    localStorage.setItem('cart', JSON.stringify(state.cart));
};

export const addToCart = (productId) => {
    const product = products.find(p => p.id === productId);
    if (!product) return;
    const existingItem = state.cart.find(item => item.id === productId);
    if (existingItem) {
        existingItem.qty++;
    } else {
        state.cart.push({ ...product, qty: 1 });
    }
    saveCart();
};

export const removeFromCart = (productId) => {
    state.cart = state.cart.filter(item => item.id !== productId);
    saveCart();
};

export const increaseQty = (productId) => {
    const item = state.cart.find(i => i.id === productId);
    if (item) { item.qty++; saveCart(); }
};

export const decreaseQty = (productId) => {
    const item = state.cart.find(i => i.id === productId);
    if (item) {
        if (item.qty > 1) { item.qty--; }
        else { removeFromCart(productId); }
        saveCart();
    }
};

export const clearCart = () => {
    state.cart = [];
    saveCart();
};

export const cartTotal = computed(() =>
    state.cart.reduce((total, item) => total + (item.price * item.qty), 0)
);

export const cartCount = computed(() =>
    state.cart.reduce((count, item) => count + item.qty, 0)
);

// ─── AUTH ─────────────────────────────────────────────────────────────────────
export const getCsrfToken = () => {
    const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
    return match ? decodeURIComponent(match[1]) : '';
};

export const initAuth = async () => {
    try {
        const response = await fetch('/api/me');
        if (response.ok) {
            state.user = await response.json();
        }
    } catch (e) {}
};

export const login = async (email, password) => {
    try {
        const response = await fetch('/login', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json', 
                'Accept': 'application/json',
                'X-XSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify({ email, password })
        });
        if (response.ok) {
            state.user = await response.json();
            return true;
        }
    } catch (e) {}
    return false;
};

export const register = async (name, email, password, telefono) => {
    try {
        const response = await fetch('/register', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json', 
                'Accept': 'application/json',
                'X-XSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify({ name, email, password, telefono })
        });
        if (response.ok) {
            state.user = await response.json();
            return true;
        }
    } catch (e) {}
    return false;
};

export const logout = async () => {
    try {
        await fetch('/logout', { 
            method: 'POST',
            headers: { 'X-XSRF-TOKEN': getCsrfToken() }
        });
        state.user = null;
    } catch (e) {}
};

// ─── ARRANQUE ─────────────────────────────────────────────────────────────────
initAuth();
loadProducts();
loadArtists();

