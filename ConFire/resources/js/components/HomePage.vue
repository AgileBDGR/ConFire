<template>
  <div class="container">
    <div class="hero">
      <h1>Konferencijų tvarkaraščio ir auditorijų planavimo sistema</h1>
      <p class="lead">
        Sistema, skirta universitetams ir organizacijoms, kurios organizuoja konferencijas.
        Administratoriai gali kurti konferencijas, pridėti pranešimus, valdyti auditorijas,
        o sistema automatiškai tikrina konfliktus.
      </p>
      <div class="hero-actions">
        <router-link to="/conferences" class="btn btn-primary btn-lg">Peržiūrėti konferencijas</router-link>
        <router-link v-if="!user" to="/register" class="btn btn-secondary btn-lg">Registruotis</router-link>
      </div>
    </div>

    <div class="features">
      <h2>Pagrindinės funkcijos</h2>
      <div class="features-grid">
        <div class="feature-card">
          <h3>📅 Tvarkaraščių valdymas</h3>
          <p>Kurkite ir tvarkykite konferencijų tvarkaraščius su automatine konfliktų tikrinimo sistema</p>
        </div>
        <div class="feature-card">
          <h3>🏢 Auditorijų planavimas</h3>
          <p>Valdykite auditorijas, jų talpinius ir automatiškai parinkite tinkamas auditorijas</p>
        </div>
        <div class="feature-card">
          <h3>👥 Kelių organizacijų palaikymas</h3>
          <p>Kiekviena organizacija mato ir valdo tik savo konferencijas bei auditorijas</p>
        </div>
        <div class="feature-card">
          <h3>✅ Konfliktų tikrinimas</h3>
          <p>Sistema automatiškai patikrina auditorijų ir pranešėjų užimtumą</p>
        </div>
      </div>
    </div>

    <div class="organizations" v-if="organizations.length > 0">
      <h2>Organizacijos sistemoje</h2>
      <div class="orgs-grid">
        <div v-for="org in organizations" :key="org.id" class="org-card">
          <h3>{{ org.name }}</h3>
          <p>{{ org.description }}</p>
          <div class="org-stats">
            <span>Konferencijos: {{ org.conferences_count }}</span>
            <span>Auditorijos: {{ org.rooms_count }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'HomePage',
  data() {
    return {
      organizations: [],
      user: null,
    };
  },
  created() {
    this.user = JSON.parse(localStorage.getItem('user') || 'null');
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
  },
};
</script>

<style scoped>
.hero {
  text-align: center;
  padding: 3rem 0;
  background: white;
  border-radius: 8px;
  margin-bottom: 3rem;
}

.hero h1 {
  font-size: 2.5rem;
  margin-bottom: 1rem;
  color: #2c3e50;
}

.lead {
  font-size: 1.25rem;
  color: #666;
  max-width: 800px;
  margin: 0 auto 2rem;
}

.hero-actions {
  display: flex;
  gap: 1rem;
  justify-content: center;
}

.btn-lg {
  padding: 1rem 2rem;
  font-size: 1.1rem;
}

.features {
  margin-bottom: 3rem;
}

.features h2 {
  text-align: center;
  margin-bottom: 2rem;
  color: #2c3e50;
}

.features-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 1.5rem;
}

.feature-card {
  background: white;
  padding: 2rem;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.feature-card h3 {
  margin-bottom: 1rem;
  color: #2c3e50;
  font-size: 1.3rem;
}

.organizations h2 {
  text-align: center;
  margin-bottom: 2rem;
  color: #2c3e50;
}

.orgs-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 1.5rem;
}

.org-card {
  background: white;
  padding: 1.5rem;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.org-card h3 {
  color: #2c3e50;
  margin-bottom: 0.5rem;
}

.org-stats {
  display: flex;
  gap: 1rem;
  margin-top: 1rem;
  color: #666;
  font-size: 0.9rem;
}
</style>
