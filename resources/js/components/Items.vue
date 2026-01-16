<template>
  <div class="container p-4">
    <select
      v-model="filter"
      @change="fetchItems()"
      class="form-select w-25 mb-3"
    >
      <option value="">All</option>
      <option value="active">Active</option>
      <option value="inactive">Inactive</option>
    </select>

    <button
      class="btn btn-success position-absolute top-0 end-0"
      @click="create"
    >
      Create New Item
    </button>

    <table class="table table-striped table-hover align-middle shadow-sm">
      <thead>
        <tr>
          <th>UUID</th>
          <th>Name</th>
          <th>Code</th>
          <th>Status</th>
          <th>Description</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="item in items" :key="item.uuid">
          <td>{{ item.uuid }}</td>
          <td>{{ item.name }}</td>
          <td>{{ item.code }}</td>
          <td>{{ item.status }}</td>
          <td>{{ item.description }}</td>
          <td>
            <div class="btn-group" role="group" aria-label="actions">
              <a :href="`/items/${item.uuid}`" class="btn btn-sm btn-outline-secondary">View</a>
              <button class="btn btn-sm btn-outline-primary" @click="edit(item)">Edit</button>
              <button class="btn btn-sm btn-outline-danger" @click="remove(item.uuid)">Delete</button>
            </div>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Modal -->
    <div class="modal fade" id="editModal">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <label>Name:</label>
            <input v-model="form.name" class="form-control mb-2" />
            <label>Code:</label>
            <input type="text" v-model="form.code" class="form-control mb-2" />
            <label>Status:</label>
            <select v-model="form.status" class="form-select mb-2">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
            <label>Description:</label>
            <textarea v-model="form.description" class="form-control"></textarea>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-primary" @click="save">Save changes</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Toasts -->
    <div class="toast-container" aria-live="polite" aria-atomic="true">
      <div v-for="t in toasts" :key="t.id" class="toast-box" :class="t.type" role="status">
        <div class="toast-content">
          <strong class="toast-message">{{ t.message }}</strong>
        </div>
        <button type="button" class="btn-close btn-sm" aria-label="Close" @click="dismissToast(t.id)"></button>
        <div class="toast-progress" :style="{ width: t.progress + '%' }" aria-hidden="true"></div>
      </div>
    </div>
  </div>
</template>

<script>
import { Modal } from 'bootstrap'
import axios from 'axios'

export default {
  data() {
    return {
      items: [],
      form: {},
      modal: null,
      filter: '',
      loading: false,
      csrfReady: false,
      error: '',
      toasts: []
    }
  },
  mounted() {
    this.modal = new Modal(document.getElementById('editModal'))

    const m = window.location.pathname.match(/^\/items\/([0-9a-fA-F\-]{36})$/)
    if (m) {
      const uuid = m[1]
      this.fetchItem(uuid)
    } else {
      this.fetchItems()
    }
  },
  methods: {
    // Ensure CSRF cookie is set
    async ensureCsrf() {
      if (this.csrfReady) return
      await axios.get('/sanctum/csrf-cookie')
      this.csrfReady = true
    },

    // Fetch all items
    fetchItems(suppressToast = false) {
      const params = {}
      if (this.filter) params.status = this.filter

      this.loading = true
      axios.get('/api/items', { params })
        .then(r => {
          this.items = r.data
          if (!suppressToast) this.showToast('Items loaded', 'success')
        })
        .catch(err => {
          console.error(err)
          this.items = []
          this.error = 'Failed to load items'
          this.showToast('Failed to load items', 'error')
        })
        .finally(() => { this.loading = false })
    },

    // Fetch single item by UUID
    fetchItem(uuid) {
      this.loading = true
      axios.get(`/api/items/${uuid}`)
        .then(r => {
          this.items = [r.data]
          this.showToast('Item loaded', 'success')
        })
        .catch(err => {
          console.error(err)
          this.items = []
          this.error = 'Failed to load item'
          this.showToast('Failed to load item', 'error')
        })
        .finally(() => { this.loading = false })
    },

    // Edit item
    edit(item) {
      this.form = { ...item }
      this.modal.show()
    },

    // Create new item
    create() {
      this.form = { name: '', description: '', code: '', status: 'active' }
      this.modal.show()
    },

    // Save (create or update) item
    save() {
      this.loading = true

      if (this.form.id || this.form.uuid) {
        // Update existing
        this.ensureCsrf().then(() => {
          const id = this.form.uuid ?? this.form.id
          return axios.put(`/api/items/${id}`, this.form)
        })
        .then(() => {
          this.modal.hide()
          this.fetchItems(true)
          this.showToast('Item updated', 'success')
        })
        .catch(err => {
          console.error(err)
          this.showToast('Save failed', 'error')
        })
        .finally(() => { this.loading = false })
      } else {
        // Create new
        this.ensureCsrf().then(() => {
          return axios.post('/api/items', this.form, {
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' }
          })
        })
        .then(() => {
          this.modal.hide()
          this.fetchItems(true)
          this.showToast('Item created', 'success')
        })
        .catch(err => {
          console.error(err)
          this.showToast('Save failed', 'error')
        })
        .finally(() => { this.loading = false })
      }
    },

    // Delete item
    remove(uuid) {
      if (!confirm('Are you sure you want to delete this item?')) return
      this.ensureCsrf().then(() => {
        return axios.delete(`/api/items/${uuid}`)
      })
      .then(() => {
        this.fetchItems(true)
        this.showToast('Item deleted', 'success')
      })
      .catch(err => {
        console.error(err)
        this.showToast('Delete failed', 'error')
      })
    },

    // Show toast
    showToast(message, type = 'info', duration = 3000) {
      const id = Date.now().toString(36) + Math.random().toString(36).slice(2, 8)
      const toast = { id, message, type, show: true, progress: 100 }
      this.toasts.push(toast)

      const start = Date.now()
      const tick = 100
      const timer = setInterval(() => {
        const elapsed = Date.now() - start
        toast.progress = Math.max(0, 100 - Math.round((elapsed / duration) * 100))
        if (elapsed >= duration) {
          clearInterval(timer)
          toast.show = false
          setTimeout(() => {
            const idx = this.toasts.findIndex(t => t.id === id)
            if (idx !== -1) this.toasts.splice(idx, 1)
          }, 200)
        }
      }, tick)

      return id
    },

    // Dismiss toast manually
    dismissToast(id) {
      const idx = this.toasts.findIndex(t => t.id === id)
      if (idx !== -1) this.toasts.splice(idx, 1)
    }
  }
}
</script>

<style scoped>
.toast-container {
  position: fixed;
  right: 1rem;
  bottom: 1rem;
  z-index: 1080;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  align-items: flex-end;
}

.toast-box {
  position: relative;
  min-width: 220px;
  max-width: 360px;
  padding: 0.6rem 0.8rem;
  border-radius: 0.375rem;
  color: #fff;
  box-shadow: 0 6px 18px rgba(0,0,0,0.12);
  display: flex;
  align-items: center;
  gap: 0.5rem;
  overflow: hidden;
}

.toast-box .toast-message { flex: 1; }
.toast-box .btn-close { background: transparent; border: 0; color: rgba(255,255,255,0.9); }
.toast-box.success { background: #198754; }
.toast-box.error { background: #dc3545; }
.toast-box.info { background: #0dcaf0; color: #000; }

.toast-progress {
  position: absolute;
  left: 0;
  bottom: 0;
  height: 4px;
  background: rgba(255,255,255,0.6);
  transition: width 0.1s linear;
}
</style>
