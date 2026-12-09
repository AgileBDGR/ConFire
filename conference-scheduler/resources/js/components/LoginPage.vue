<template>
  <div class="container">
    <div class="auth-container">
      <div class="card auth-card">
        <h2>Prisijungti</h2>
        <div v-if="error" class="alert alert-danger">{{ error }}</div>
        <form @submit.prevent="handleLogin">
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
            <label for="password">Slaptažodis</label>
            <input
              type="password"
              id="password"
              v-model="form.password"
              class="form-control"
              required
            />
          </div>
          <button type="submit" class="btn btn-primary btn-block" :disabled="loading">
            {{ loading ? 'Jungiamasi...' : 'Prisijungti' }}
          </button>
        </form>
        <p class="auth-link">
          Neturite paskyros? <router-link to="/register">Registruotis</router-link>
        </p>
        <div class="demo-credentials">
          <h4>Demo prisijungimo duomenys:</h4>
          <p><strong>VU Administratorius:</strong> admin@vu.lt / password</p>
          <p><strong>VU Svečias:</strong> guest@vu.lt / password</p>
          <p><strong>KTU Administratorius:</strong> admin@ktu.lt / password</p>
          <p><strong>KTU Svečias:</strong> guest@ktu.lt / password</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'LoginPage',
  data() {
    return {
      form: {
        email: '',
        password: '',
      },
      error: null,
      loading: false,
    };
  },
  methods: {
    async handleLogin() {
      this.error = null;
      this.loading = true;
      
      try {
        const response = await this.$axios.post('/login', this.form);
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
        this.error = error.response?.data?.message || 'Neteisingi prisijungimo duomenys';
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

.demo-credentials {
  margin-top: 2rem;
  padding-top: 1.5rem;
  border-top: 1px solid #ddd;
}

.demo-credentials h4 {
  font-size: 0.9rem;
  margin-bottom: 0.5rem;
  color: #666;
}

.demo-credentials p {
  font-size: 0.85rem;
  color: #666;
  margin: 0.25rem 0;
}
</style>
