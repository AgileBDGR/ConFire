<template>
  <div class="container">
    <div class="page-header">
      <h1>Pranešimų valdymas</h1>
      <button @click="openForm" class="btn btn-primary">+ Naujas pranešimas</button>
    </div>

    <div class="filters card">
      <label>Filtruoti pagal konferenciją:</label>
      <select v-model="selectedConference" @change="loadPresentations" class="form-control">
        <option value="">Visos konferencijos</option>
        <option v-for="conf in conferences" :key="conf.id" :value="conf.id">{{ conf.name }}</option>
      </select>
    </div>

    <div v-if="showForm" class="modal-overlay" @click.self="closeForm">
      <div class="modal-content modal-large">
        <h2>{{ editingPresentation ? 'Redaguoti' : 'Naujas' }} pranešimas</h2>
        <div v-if="error" class="alert alert-danger">{{ error }}</div>
        <div v-if="validationErrors.length > 0" class="alert alert-warning">
          <strong>Konfliktai:</strong>
          <ul>
            <li v-for="(err, idx) in validationErrors" :key="idx">{{ err }}</li>
          </ul>
        </div>
        <div v-if="suggestedRooms.length > 0" class="alert alert-success">
          <strong>Siūlomos auditorijos:</strong>
          <div class="suggested-rooms">
            <button
              v-for="room in suggestedRooms"
              :key="room.id"
              @click="selectRoom(room)"
              class="btn btn-sm btn-success"
            >
              {{ room.name }} ({{ room.capacity }} vietų)
            </button>
          </div>
        </div>

        <form @submit.prevent="savePresentation">
          <div class="form-group">
            <label>Konferencija *</label>
            <select v-model="form.conference_id" class="form-control" required>
              <option value="">Pasirinkite konferenciją</option>
              <option v-for="conf in conferences" :key="conf.id" :value="conf.id">{{ conf.name }}</option>
            </select>
          </div>

          <div class="form-group">
            <label>Pavadinimas *</label>
            <input v-model="form.title" class="form-control" required />
          </div>

          <div class="form-group">
            <label>Aprašymas</label>
            <textarea v-model="form.description" class="form-control" rows="3"></textarea>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Pranešėjas *</label>
              <input v-model="form.presenter_name" class="form-control" required />
            </div>
            <div class="form-group">
              <label>Pranešėjo el. paštas</label>
              <input v-model="form.presenter_email" type="email" class="form-control" />
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Pradžios laikas *</label>
              <input v-model="form.start_time" type="datetime-local" class="form-control" required @change="checkConflicts" />
            </div>
            <div class="form-group">
              <label>Pabaigos laikas *</label>
              <input v-model="form.end_time" type="datetime-local" class="form-control" required @change="checkConflicts" />
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Numatomas dalyvių skaičius *</label>
              <input v-model.number="form.expected_attendees" type="number" min="1" class="form-control" required @change="suggestRooms" />
            </div>
            <div class="form-group">
              <label>Auditorija</label>
              <select v-model="form.room_id" class="form-control" @change="checkConflicts">
                <option value="">Automatiškai parinkti</option>
                <option v-for="room in rooms" :key="room.id" :value="room.id">
                  {{ room.name }} ({{ room.capacity }} vietų)
                </option>
              </select>
            </div>
          </div>

          <div class="form-actions">
            <button type="button" @click="suggestRooms" class="btn btn-secondary">Siūlyti auditorijas</button>
            <button type="button" @click="closeForm" class="btn btn-secondary">Atšaukti</button>
            <button type="submit" class="btn btn-success" :disabled="loading">Išsaugoti</button>
          </div>
        </form>
      </div>
    </div>

    <div v-if="isLoading" class="loading">Kraunama...</div>

    <div v-else-if="presentations.length === 0" class="card">
      <p>Pranešimų nėra</p>
    </div>

    <div v-else class="table-container">
      <table>
        <thead>
          <tr>
            <th>Pavadinimas</th>
            <th>Konferencija</th>
            <th>Pranešėjas</th>
            <th>Laikas</th>
            <th>Auditorija</th>
            <th>Dalyviai</th>
            <th>Veiksmai</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="pres in presentations" :key="pres.id">
            <td><strong>{{ pres.title }}</strong></td>
            <td>{{ pres.conference?.name }}</td>
            <td>{{ pres.presenter_name }}</td>
            <td>{{ formatDateTime(pres.start_time) }}</td>
            <td>{{ pres.room?.name || 'Neparinkta' }}</td>
            <td>{{ pres.expected_attendees }}</td>
            <td>
              <button @click="editPresentation(pres)" class="btn btn-sm btn-primary">Redaguoti</button>
              <button @click="deletePresentation(pres.id)" class="btn btn-sm btn-danger">Ištrinti</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ManagePresentations',
  data() {
    return {
      presentations: [],
      conferences: [],
      rooms: [],
      selectedConference: '',
      showForm: false,
      editingPresentation: null,
      form: {
        conference_id: '',
        room_id: '',
        title: '',
        description: '',
        presenter_name: '',
        presenter_email: '',
        start_time: '',
        end_time: '',
        expected_attendees: 10,
      },
      validationErrors: [],
      suggestedRooms: [],
      error: null,
      loading: false,
      isLoading: true,
    };
  },
  created() {
    this.loadConferences();
    this.loadRooms();
    this.loadPresentations();
  },
  methods: {
    async loadConferences() {
      try {
        const response = await this.$axios.get('/conferences');
        this.conferences = response.data;
      } catch (error) {
        console.error('Error loading conferences:', error);
      }
    },
    async loadRooms() {
      try {
        const response = await this.$axios.get('/rooms');
        this.rooms = response.data;
      } catch (error) {
        console.error('Error loading rooms:', error);
      }
    },
    async loadPresentations() {
      this.isLoading = true;
      try {
        const params = this.selectedConference ? { conference_id: this.selectedConference } : {};
        const response = await this.$axios.get('/presentations', { params });
        this.presentations = response.data;
      } catch (error) {
        console.error('Error loading presentations:', error);
      } finally {
        this.isLoading = false;
      }
    },
    openForm() {
      this.showForm = true;
      // Set default times
      const now = new Date();
      now.setHours(9, 0, 0, 0);
      const end = new Date(now);
      end.setHours(10, 0, 0, 0);
      this.form.start_time = this.formatDateTimeLocal(now);
      this.form.end_time = this.formatDateTimeLocal(end);
    },
    editPresentation(presentation) {
      this.editingPresentation = presentation;
      this.form = {
        conference_id: presentation.conference_id,
        room_id: presentation.room_id || '',
        title: presentation.title,
        description: presentation.description || '',
        presenter_name: presentation.presenter_name,
        presenter_email: presentation.presenter_email || '',
        start_time: this.formatDateTimeLocal(new Date(presentation.start_time)),
        end_time: this.formatDateTimeLocal(new Date(presentation.end_time)),
        expected_attendees: presentation.expected_attendees,
      };
      this.showForm = true;
    },
    async savePresentation() {
      this.error = null;
      this.loading = true;
      try {
        const data = { ...this.form };
        if (!data.room_id) delete data.room_id;
        
        if (this.editingPresentation) {
          await this.$axios.put(`/presentations/${this.editingPresentation.id}`, data);
        } else {
          await this.$axios.post('/presentations', data);
        }
        this.closeForm();
        this.loadPresentations();
      } catch (error) {
        const errors = error.response?.data?.errors;
        if (errors) {
          this.validationErrors = Object.values(errors).flat();
        } else {
          this.error = error.response?.data?.message || 'Klaida išsaugant pranešimą';
        }
      } finally {
        this.loading = false;
      }
    },
    async deletePresentation(id) {
      if (!confirm('Ar tikrai norite ištrinti šį pranešimą?')) return;
      try {
        await this.$axios.delete(`/presentations/${id}`);
        this.loadPresentations();
      } catch (error) {
        alert('Klaida trinant pranešimą');
      }
    },
    async checkConflicts() {
      if (!this.form.room_id || !this.form.start_time || !this.form.end_time) return;
      
      try {
        const response = await this.$axios.post('/presentations/check-conflicts', {
          room_id: this.form.room_id,
          start_time: this.form.start_time,
          end_time: this.form.end_time,
          presentation_id: this.editingPresentation?.id,
        });
        
        if (response.data.has_conflicts) {
          this.validationErrors = ['Pasirinkta auditorija tuo metu jau užimta'];
        } else {
          this.validationErrors = [];
        }
      } catch (error) {
        console.error('Error checking conflicts:', error);
      }
    },
    async suggestRooms() {
      if (!this.form.start_time || !this.form.end_time || !this.form.expected_attendees) {
        alert('Užpildykite laiką ir dalyvių skaičių');
        return;
      }
      
      try {
        const response = await this.$axios.post('/presentations/suggest-rooms', {
          start_time: this.form.start_time,
          end_time: this.form.end_time,
          expected_attendees: this.form.expected_attendees,
        });
        this.suggestedRooms = response.data;
        
        if (this.suggestedRooms.length === 0) {
          alert('Nerasta tinkamų laisvų auditorijų');
        }
      } catch (error) {
        console.error('Error suggesting rooms:', error);
      }
    },
    selectRoom(room) {
      this.form.room_id = room.id;
      this.suggestedRooms = [];
      this.checkConflicts();
    },
    closeForm() {
      this.showForm = false;
      this.editingPresentation = null;
      this.form = {
        conference_id: '',
        room_id: '',
        title: '',
        description: '',
        presenter_name: '',
        presenter_email: '',
        start_time: '',
        end_time: '',
        expected_attendees: 10,
      };
      this.validationErrors = [];
      this.suggestedRooms = [];
      this.error = null;
    },
    formatDateTime(datetime) {
      return new Date(datetime).toLocaleString('lt-LT');
    },
    formatDateTimeLocal(date) {
      const year = date.getFullYear();
      const month = String(date.getMonth() + 1).padStart(2, '0');
      const day = String(date.getDate()).padStart(2, '0');
      const hours = String(date.getHours()).padStart(2, '0');
      const minutes = String(date.getMinutes()).padStart(2, '0');
      return `${year}-${month}-${day}T${hours}:${minutes}`;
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

.filters {
  margin-bottom: 1.5rem;
  padding: 1rem;
}

.filters label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 500;
}

.table-container {
  background: white;
  border-radius: 8px;
  overflow-x: auto;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

table td {
  font-size: 0.9rem;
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
  max-width: 700px;
  width: 90%;
  max-height: 90vh;
  overflow-y: auto;
}

.modal-large {
  max-width: 900px;
}

.modal-content h2 {
  margin-bottom: 1.5rem;
  color: #2c3e50;
}

.suggested-rooms {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
  margin-top: 0.5rem;
}

ul {
  margin: 0.5rem 0 0 1.5rem;
}

.loading {
  text-align: center;
  padding: 3rem;
  color: #666;
}
</style>
