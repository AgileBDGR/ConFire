<template>
  <div class="container">
    <h1>Konferencijos</h1>
    
    <div v-if="loading" class="loading">Kraunama...</div>
    
    <div v-else-if="conferences.length === 0" class="card">
      <p>Konferencijų nerasta</p>
    </div>
    
    <div v-else class="conferences-grid">
      <div
        v-for="conference in conferences"
        :key="conference.id"
        class="conference-card"
      >
        <h3>{{ conference.name }}</h3>
        <p class="org-name">{{ conference.organization.name }}</p>
        <p class="description">{{ conference.description }}</p>
        <div class="conference-dates">
          <span>📅 {{ formatDate(conference.start_date) }} - {{ formatDate(conference.end_date) }}</span>
        </div>
        <div class="conference-stats">
          <span>📋 Pranešimų: {{ conference.presentations.length }}</span>
        </div>
        <router-link
          :to="`/conferences/${conference.id}`"
          class="btn btn-primary"
        >
          Peržiūrėti tvarkaraštį
        </router-link>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ConferencesList',
  data() {
    return {
      conferences: [],
      loading: true,
    };
  },
  created() {
    this.loadConferences();
  },
  methods: {
    async loadConferences() {
      try {
        const response = await this.$axios.get('/conferences');
        this.conferences = response.data;
      } catch (error) {
        console.error('Error loading conferences:', error);
      } finally {
        this.loading = false;
      }
    },
    formatDate(date) {
      return new Date(date).toLocaleDateString('lt-LT');
    },
  },
};
</script>

<style scoped>
h1 {
  margin-bottom: 2rem;
  color: #2c3e50;
}

.loading {
  text-align: center;
  padding: 3rem;
  color: #666;
}

.conferences-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
  gap: 1.5rem;
}

.conference-card {
  background: white;
  padding: 1.5rem;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  display: flex;
  flex-direction: column;
}

.conference-card h3 {
  color: #2c3e50;
  margin-bottom: 0.5rem;
}

.org-name {
  color: #3498db;
  font-weight: 500;
  margin-bottom: 0.5rem;
}

.description {
  color: #666;
  margin-bottom: 1rem;
  flex-grow: 1;
}

.conference-dates,
.conference-stats {
  margin-bottom: 0.5rem;
  color: #666;
  font-size: 0.9rem;
}

.conference-card .btn {
  margin-top: 1rem;
  align-self: flex-start;
}
</style>
