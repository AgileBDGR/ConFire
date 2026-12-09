<template>
  <div class="container">
    <h1>Administravimo panelė</h1>
    
    <div class="admin-menu">
      <router-link to="/admin/conferences" class="admin-card">
        <h3>📅 Konferencijos</h3>
        <p>Valdyti organizacijos konferencijas</p>
      </router-link>
      
      <router-link to="/admin/rooms" class="admin-card">
        <h3>🏢 Auditorijos</h3>
        <p>Valdyti organizacijos auditorijas</p>
      </router-link>
      
      <router-link to="/admin/presentations" class="admin-card">
        <h3>📋 Pranešimai</h3>
        <p>Valdyti konferencijų pranešimus ir tvarkaraščius</p>
      </router-link>
    </div>

    <div class="stats">
      <h2>Statistika</h2>
      <div v-if="statsLoading" class="loading">Kraunama...</div>
      <div v-else-if="stats" class="stats-grid">
        <div class="stat-card">
          <div class="stat-value">{{ stats.conferences }}</div>
          <div class="stat-label">Konferencijos</div>
        </div>
        <div class="stat-card">
          <div class="stat-value">{{ stats.rooms }}</div>
          <div class="stat-label">Auditorijos</div>
        </div>
        <div class="stat-card">
          <div class="stat-value">{{ stats.presentations }}</div>
          <div class="stat-label">Pranešimai</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'AdminDashboard',
  data() {
    return {
      stats: null,
      statsLoading: true,
    };
  },
  created() {
    this.loadStats();
  },
  methods: {
    async loadStats() {
      this.statsLoading = true;
      try {
        const [conferencesRes, roomsRes, presentationsRes] = await Promise.all([
          this.$axios.get('/conferences'),
          this.$axios.get('/rooms'),
          this.$axios.get('/presentations'),
        ]);
        
        this.stats = {
          conferences: conferencesRes.data.length,
          rooms: roomsRes.data.length,
          presentations: presentationsRes.data.length,
        };
      } catch (error) {
        console.error('Error loading stats:', error);
      } finally {
        this.statsLoading = false;
      }
    },
  },
};
</script>

<style scoped>
h1 {
  margin-bottom: 2rem;
  color: #2c3e50;
}

.admin-menu {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 1.5rem;
  margin-bottom: 3rem;
}

.admin-card {
  background: white;
  padding: 2rem;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  text-decoration: none;
  color: inherit;
  transition: transform 0.3s, box-shadow 0.3s;
}

.admin-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.admin-card h3 {
  color: #2c3e50;
  margin-bottom: 0.5rem;
}

.admin-card p {
  color: #666;
}

.stats {
  margin-top: 3rem;
}

.stats h2 {
  margin-bottom: 1.5rem;
  color: #2c3e50;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1.5rem;
}

.stat-card {
  background: white;
  padding: 2rem;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  text-align: center;
}

.stat-value {
  font-size: 3rem;
  font-weight: bold;
  color: #3498db;
  margin-bottom: 0.5rem;
}

.stat-label {
  color: #666;
  font-size: 1.1rem;
}

.loading {
  text-align: center;
  padding: 2rem;
  color: #666;
}
</style>
