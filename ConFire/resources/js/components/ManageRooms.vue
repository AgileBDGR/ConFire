<template>
  <div class="container">
    <div class="page-header">
      <h1>Auditorijų valdymas</h1>
      <button @click="showForm = true" class="btn btn-primary">+ Nauja auditorija</button>
    </div>

    <div v-if="showForm" class="modal-overlay" @click.self="closeForm">
      <div class="modal-content">
        <h2>{{ editingRoom ? 'Redaguoti' : 'Nauja' }} auditorija</h2>
        <div v-if="error" class="alert alert-danger">{{ error }}</div>
        <form @submit.prevent="saveRoom">
          <div class="form-group">
            <label>Pavadinimas</label>
            <input v-model="form.name" class="form-control" required />
          </div>
          <div class="form-group">
            <label>Talpa (žmonių)</label>
            <input v-model.number="form.capacity" type="number" min="1" class="form-control" required />
          </div>
          <div class="form-group">
            <label>Aprašymas</label>
            <textarea v-model="form.description" class="form-control" rows="3"></textarea>
          </div>
          <div class="form-actions">
            <button type="button" @click="closeForm" class="btn btn-secondary">Atšaukti</button>
            <button type="submit" class="btn btn-success" :disabled="loading">Išsaugoti</button>
          </div>
        </form>
      </div>
    </div>

    <div v-if="isLoading" class="loading">Kraunama...</div>

    <div v-else-if="rooms.length === 0" class="card">
      <p>Auditorijų nėra</p>
    </div>

    <div v-else class="table-container">
      <table>
        <thead>
          <tr>
            <th>Pavadinimas</th>
            <th>Talpa</th>
            <th>Aprašymas</th>
            <th>Veiksmai</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="room in rooms" :key="room.id">
            <td><strong>{{ room.name }}</strong></td>
            <td>{{ room.capacity }} žmonių</td>
            <td>{{ room.description || '-' }}</td>
            <td>
              <button @click="editRoom(room)" class="btn btn-sm btn-primary">Redaguoti</button>
              <button @click="deleteRoom(room.id)" class="btn btn-sm btn-danger">Ištrinti</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ManageRooms',
  data() {
    return {
      rooms: [],
      showForm: false,
      editingRoom: null,
      form: {
        name: '',
        capacity: 10,
        description: '',
      },
      error: null,
      loading: false,
      isLoading: true,
    };
  },
  created() {
    this.loadRooms();
  },
  methods: {
    async loadRooms() {
      this.isLoading = true;
      try {
        const response = await this.$axios.get('/rooms');
        this.rooms = response.data;
      } catch (error) {
        console.error('Error loading rooms:', error);
      } finally {
        this.isLoading = false;
      }
    },
    editRoom(room) {
      this.editingRoom = room;
      this.form = { ...room };
      this.showForm = true;
    },
    async saveRoom() {
      this.error = null;
      this.loading = true;
      try {
        if (this.editingRoom) {
          await this.$axios.put(`/rooms/${this.editingRoom.id}`, this.form);
        } else {
          await this.$axios.post('/rooms', this.form);
        }
        this.closeForm();
        this.loadRooms();
      } catch (error) {
        this.error = error.response?.data?.message || 'Klaida išsaugant auditoriją';
      } finally {
        this.loading = false;
      }
    },
    async deleteRoom(id) {
      if (!confirm('Ar tikrai norite ištrinti šią auditoriją?')) return;
      try {
        await this.$axios.delete(`/rooms/${id}`);
        this.loadRooms();
      } catch (error) {
        alert('Klaida trinant auditoriją');
      }
    },
    closeForm() {
      this.showForm = false;
      this.editingRoom = null;
      this.form = { name: '', capacity: 10, description: '' };
      this.error = null;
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
