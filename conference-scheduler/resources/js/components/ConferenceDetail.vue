<template>
  <div class="container">
    <div v-if="loading" class="loading">Kraunama...</div>
    
    <div v-else-if="conference">
      <div class="conference-header">
        <router-link to="/conferences" class="back-link">← Atgal į sąrašą</router-link>
        <h1>{{ conference.name }}</h1>
        <p class="org-name">{{ conference.organization.name }}</p>
        <p class="description">{{ conference.description }}</p>
        <div class="conference-dates">
          📅 {{ formatDate(conference.start_date) }} - {{ formatDate(conference.end_date) }}
        </div>
      </div>

      <div class="schedule">
        <h2>Pranešimų tvarkaraštis</h2>
        
        <div v-if="conference.presentations.length === 0" class="card">
          <p>Pranešimų nėra</p>
        </div>
        
        <div v-else class="presentations-list">
          <div
            v-for="presentation in sortedPresentations"
            :key="presentation.id"
            class="presentation-card"
          >
            <div class="presentation-time">
              <div class="time-badge">
                {{ formatTime(presentation.start_time) }} - {{ formatTime(presentation.end_time) }}
              </div>
              <div class="duration">
                {{ getDuration(presentation.start_time, presentation.end_time) }}
              </div>
            </div>
            <div class="presentation-details">
              <h3>{{ presentation.title }}</h3>
              <p class="presenter">👤 {{ presentation.presenter_name }}</p>
              <p v-if="presentation.description" class="description">{{ presentation.description }}</p>
              <div class="presentation-info">
                <span v-if="presentation.room" class="room">🏢 {{ presentation.room.name }}</span>
                <span class="attendees">👥 {{ presentation.expected_attendees }} dalyviai</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ConferenceDetail',
  data() {
    return {
      conference: null,
      loading: true,
    };
  },
  computed: {
    sortedPresentations() {
      if (!this.conference) return [];
      return [...this.conference.presentations].sort((a, b) => 
        new Date(a.start_time) - new Date(b.start_time)
      );
    },
  },
  created() {
    this.loadConference();
  },
  methods: {
    async loadConference() {
      try {
        const response = await this.$axios.get(`/conferences/${this.$route.params.id}`);
        this.conference = response.data;
      } catch (error) {
        console.error('Error loading conference:', error);
      } finally {
        this.loading = false;
      }
    },
    formatDate(date) {
      return new Date(date).toLocaleDateString('lt-LT');
    },
    formatTime(datetime) {
      return new Date(datetime).toLocaleTimeString('lt-LT', {
        hour: '2-digit',
        minute: '2-digit',
      });
    },
    getDuration(start, end) {
      const diff = new Date(end) - new Date(start);
      const minutes = Math.floor(diff / 60000);
      const hours = Math.floor(minutes / 60);
      const mins = minutes % 60;
      
      if (hours > 0) {
        return `${hours}h ${mins}min`;
      }
      return `${mins} min`;
    },
  },
};
</script>

<style scoped>
.loading {
  text-align: center;
  padding: 3rem;
  color: #666;
}

.back-link {
  display: inline-block;
  color: #3498db;
  text-decoration: none;
  margin-bottom: 1rem;
}

.back-link:hover {
  text-decoration: underline;
}

.conference-header {
  background: white;
  padding: 2rem;
  border-radius: 8px;
  margin-bottom: 2rem;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.conference-header h1 {
  color: #2c3e50;
  margin-bottom: 0.5rem;
}

.org-name {
  color: #3498db;
  font-weight: 500;
  font-size: 1.1rem;
  margin-bottom: 0.5rem;
}

.description {
  color: #666;
  margin-bottom: 1rem;
}

.conference-dates {
  color: #666;
  font-size: 1rem;
}

.schedule {
  background: white;
  padding: 2rem;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.schedule h2 {
  color: #2c3e50;
  margin-bottom: 1.5rem;
}

.presentations-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.presentation-card {
  display: flex;
  gap: 1.5rem;
  padding: 1.5rem;
  border: 1px solid #e0e0e0;
  border-radius: 8px;
  transition: box-shadow 0.3s;
}

.presentation-card:hover {
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.presentation-time {
  flex-shrink: 0;
  min-width: 120px;
}

.time-badge {
  background: #3498db;
  color: white;
  padding: 0.5rem;
  border-radius: 4px;
  text-align: center;
  font-weight: 500;
  margin-bottom: 0.5rem;
  font-size: 0.9rem;
}

.duration {
  text-align: center;
  color: #666;
  font-size: 0.85rem;
}

.presentation-details {
  flex-grow: 1;
}

.presentation-details h3 {
  color: #2c3e50;
  margin-bottom: 0.5rem;
}

.presenter {
  color: #666;
  margin-bottom: 0.5rem;
}

.presentation-info {
  display: flex;
  gap: 1rem;
  margin-top: 0.5rem;
  color: #666;
  font-size: 0.9rem;
}

.room,
.attendees {
  display: inline-flex;
  align-items: center;
  gap: 0.25rem;
}
</style>
