import { createApp } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import axios from 'axios';
import App from './App.vue';

// Import components
import HomePage from './components/HomePage.vue';
import LoginPage from './components/LoginPage.vue';
import RegisterPage from './components/RegisterPage.vue';
import ConferencesList from './components/ConferencesList.vue';
import ConferenceDetail from './components/ConferenceDetail.vue';
import AdminDashboard from './components/AdminDashboard.vue';
import ManageConferences from './components/ManageConferences.vue';
import ManageRooms from './components/ManageRooms.vue';
import ManagePresentations from './components/ManagePresentations.vue';

// Setup axios
axios.defaults.baseURL = '/api';
axios.defaults.headers.common['Accept'] = 'application/json';
axios.defaults.headers.common['Content-Type'] = 'application/json';

// Add token from localStorage if exists
const token = localStorage.getItem('auth_token');
if (token) {
    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
}

// Router setup
const routes = [
    { path: '/', name: 'home', component: HomePage },
    { path: '/login', name: 'login', component: LoginPage },
    { path: '/register', name: 'register', component: RegisterPage },
    { path: '/conferences', name: 'conferences', component: ConferencesList },
    { path: '/conferences/:id', name: 'conference-detail', component: ConferenceDetail },
    { 
        path: '/admin', 
        name: 'admin', 
        component: AdminDashboard,
        meta: { requiresAuth: true, requiresAdmin: true }
    },
    { 
        path: '/admin/conferences', 
        name: 'manage-conferences', 
        component: ManageConferences,
        meta: { requiresAuth: true, requiresAdmin: true }
    },
    { 
        path: '/admin/rooms', 
        name: 'manage-rooms', 
        component: ManageRooms,
        meta: { requiresAuth: true, requiresAdmin: true }
    },
    { 
        path: '/admin/presentations', 
        name: 'manage-presentations', 
        component: ManagePresentations,
        meta: { requiresAuth: true, requiresAdmin: true }
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

// Navigation guard
router.beforeEach((to, from, next) => {
    const user = JSON.parse(localStorage.getItem('user') || 'null');
    const requiresAuth = to.matched.some(record => record.meta.requiresAuth);
    const requiresAdmin = to.matched.some(record => record.meta.requiresAdmin);

    if (requiresAuth && !user) {
        next('/login');
    } else if (requiresAdmin && user?.role !== 'admin') {
        next('/');
    } else {
        next();
    }
});

// Create and mount app
const app = createApp(App);
app.use(router);
app.config.globalProperties.$axios = axios;
app.mount('#app');
