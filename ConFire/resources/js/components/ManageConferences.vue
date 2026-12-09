<template>
  <div class="container">
    <div class="page-header">
      <h1>Konferencijų valdymas</h1>
      <button @click="showForm = true" class="btn btn-primary">+ Nauja konferencija</button>
    </div>

    <div v-if="showForm" class="modal-overlay" @click.self="closeForm">
      <div class="modal-content">
        <h2>{{ editingConference ? 'Redaguoti' : 'Nauja' }} konferencija</h2>
        <div v-if="error" class="alert alert-danger">{{ error }}</div>
        <form @submit.prevent="saveConference">
          <div class="form-group">
            <label>Pavadinimas</label>
            <input v-model="form.name" class="form-control" required />
          </div>
          <div class="form-group">
            <label>Aprašymas</label>
            <textarea v-model="form.description" class="form-control" rows="3"></textarea>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Pradžios data</label>
              <input v-model="form.start_date" type="date" class="form-control" required />
            </div>
            <div class="form-group">
              <label>Pabaigos data</label>
              <input v-model="form.end_date" type="date" class="form-control" required />
            </div>
          </div>
          <div class="form-actions">
            <button type="button" @click="closeForm" class="btn btn-secondary">Atšaukti</button>
            <button type="submit" class="btn btn-success" :disabled="loading">Išsaugoti</button>
          </div>
        </form>
      </div>
    </div>

    <div v-if="isLoading" class="loading">Kraunama...</div>

    <div v-else-if="conferences.length === 0" class="card">
      <p>Konferencijų nėra</p>
    </div>

    <div v-else class="table-container">
      <table>
        <thead>
          <tr>
            <th>Pavadinimas</th>
            <th>Data</th>
            <th>Pranešimų</th>
            <th>Veiksmai</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="conference in conferences" :key="conference.id">
            <td>
              <strong>{{ conference.name }}</strong><br>
              <small>{{ conference.description }}</small>
            </td>
            <td>{{ formatDate(conference.start_date) }} - {{ formatDate(conference.end_date) }}</td>
            <td>{{ conference.presentations?.length || 0 }}</td>
            <td>
              <button @click="editConference(conference)" class="btn btn-sm btn-primary">Redaguoti</button>
              <button @click="deleteConference(conference.id)" class="btn btn-sm btn-danger">Ištrinti</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ManageConferences',
  data() {
    return {
      conferences: [],
      showForm: false,
      editingConference: null,
      form: {
        name: '',
        description: '',
        start_date: '',
        end_date: '',
      },
      error: null,
      loading: false,
      isLoading: true,
    };
  },
  created() {
    this.loadConferences();
  },
  methods: {
    async loadConferences() {
      this.isLoading = true;
      try {
        const response = await this.$axios.get('/conferences');
        this.conferences = response.data;
      } catch (error) {
        console.error('Error loading conferences:', error);
      } finally {
        this.isLoading = false;
      }
    },
    editConference(conference) {
      this.editingConference = conference;
      this.form = { ...conference };
      this.showForm = true;
    },
    async saveConference() {
      this.error = null;
      this.loading = true;
      try {
        if (this.editingConference) {
          await this.$axios.put(`/conferences/${this.editingConference.id}`, this.form);
        } else {
          await this.$axios.post('/conferences', this.form);
        }
        this.closeForm();
        this.loadConferences();
      } catch (error) {
        this.error = error.response?.data?.message || 'Klaida išsaugant konferenciją';
      } finally {
        this.loading = false;
      }
    },
    async deleteConference(id) {
      if (!confirm('Ar tikrai norite ištrinti šią konferenciją?')) return;
      try {
        await this.$axios.delete(`/conferences/${id}`);
        this.loadConferences();
      } catch (error) {
        alert('Klaida trinant konferenciją');
      }
    },
    closeForm() {
      this.showForm = false;
      this.editingConference = null;
      this.form = { name: '', description: '', start_date: '', end_date: '' };
      this.error = null;
    },
    formatDate(date) {
      return new Date(date).toLocaleDateString('lt-LT');
    },
  },
};
</script>

<style scoped>
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
}

.table-container {
  background: white;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}

.form-actions {
  display: flex;
  gap: 1rem;
  justify-content: flex-end;
  margin-top: 1.5rem;
}

.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0,0,0,0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.modal-content {
  background: white;
  padding: 2rem;
  border-radius: 8px;
  max-width: 600px;
  width: 90%;
  max-height: 90vh;
  overflow-y: auto;
}

.modal-content h2 {
  margin-bottom: 1.5rem;
  color: #2c3e50;
}

.loading {
  text-align: center;
  padding: 3rem;
  color: #666;
}
</style>
