<template>
  <div class="container">
    <div class="auth-container">
      <div class="card auth-card">
        <h2>Registruotis</h2>
        <div v-if="error" class="alert alert-danger">{{ error }}</div>
        <form @submit.prevent="handleRegister">
          <div class="form-group">
            <label for="name">Vardas</label>
            <input
              type="text"
              id="name"
              v-model="form.name"
              class="form-control"
              required
            />
          </div>
          <div class="form-group">
            <label for="email">El. paštas</label>
            <input
              type="email"
              id="email"
              v-model="form.email"
              class="form-control"
              required
            />
          </div>
          <div class="form-group">
            <label for="organization">Organizacija</label>
            <input
              type="text"
              id="organization"
              v-model="form.organization_name"
              class="form-control"
              list="organizations-list"
              placeholder="Įveskite organizacijos pavadinimą"
              required
            />
            <datalist id="organizations-list">
              <option
                v-for="org in organizations"
                :key="org.id"
                :value="org.name"
              />
            </datalist>
            <small class="form-text">Galite pasirinkti esamą arba įvesti naują organizaciją</small>
          </div>
          <div class="form-group">
            <label for="role">Rolė</label>
            <select
              id="role"
              v-model="form.role"
              class="form-control"
              required
            >
              <option value="guest">Svečias</option>
              <option value="admin">Administratorius</option>
            </select>
          </div>
          <div class="form-group">
            <label for="password">Slaptažodis</label>
            <input
              type="password"
              id="password"
              v-model="form.password"
              class="form-control"
              required
              minlength="8"
            />
          </div>
          <div class="form-group">
            <label for="password_confirmation">Pakartoti slaptažodį</label>
            <input
              type="password"
              id="password_confirmation"
              v-model="form.password_confirmation"
              class="form-control"
              required
            />
          </div>
          <button type="submit" class="btn btn-primary btn-block" :disabled="loading">
            {{ loading ? 'Registruojama...' : 'Registruotis' }}
          </button>
        </form>
        <p class="auth-link">
          Jau turite paskyrą? <router-link to="/login">Prisijungti</router-link>
        </p>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'RegisterPage',
  data() {
    return {
      form: {
        name: '',
        email: '',
        organization_name: '',
        role: 'guest',
        password: '',
        password_confirmation: '',
      },
      organizations: [],
      error: null,
      loading: false,
    };
  },
  created() {
    this.loadOrganizations();
  },
  methods: {
    async loadOrganizations() {
      try {
        const response = await this.$axios.get('/organizations');
        this.organizations = response.data;
      } catch (error) {
        console.error('Error loading organizations:', error);
      }
    },
    async handleRegister() {
      this.error = null;
      this.loading = true;
      
      try {
        const response = await this.$axios.post('/register', this.form);
        const { user, token } = response.data;
        
        localStorage.setItem('auth_token', token);
        localStorage.setItem('user', JSON.stringify(user));
        this.$axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
        
        this.$emit('login', user);
        
        if (user.role === 'admin') {
          this.$router.push('/admin');
        } else {
          this.$router.push('/conferences');
        }
      } catch (error) {
        const errors = error.response?.data?.errors;
        if (errors) {
          this.error = Object.values(errors).flat().join(', ');
        } else {
          this.error = error.response?.data?.message || 'Registracijos klaida';
        }
      } finally {
        this.loading = false;
      }
    },
  },
};
</script>

<style scoped>
.auth-container {
  max-width: 450px;
  margin: 2rem auto;
}

.auth-card {
  padding: 2rem;
}

.auth-card h2 {
  text-align: center;
  margin-bottom: 1.5rem;
  color: #2c3e50;
}

.btn-block {
  width: 100%;
}

.auth-link {
  text-align: center;
  margin-top: 1rem;
}

.form-text {
  display: block;
  margin-top: 0.25rem;
  font-size: 0.875rem;
  color: #666;
}
</style>
