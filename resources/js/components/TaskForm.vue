<template>
  <div class="task-form">
    <h2>Create New Task</h2>
    <form @submit.prevent="handleSubmit">
      <div class="form-group">
        <label for="title">Title *</label>
        <input
          id="title"
          v-model="formData.title"
          type="text"
          required
          maxlength="255"
          placeholder="Enter task title"
        />
        <span v-if="errors.title" class="error">{{ errors.title[0] }}</span>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea
          id="description"
          v-model="formData.description"
          rows="3"
          placeholder="Enter task description (optional)"
        ></textarea>
        <span v-if="errors.description" class="error">{{ errors.description[0] }}</span>
      </div>

      <div class="form-group">
        <label for="status">Status *</label>
        <select id="status" v-model="formData.status" required>
          <option value="pending">Pending</option>
          <option value="in_progress">In Progress</option>
          <option value="completed">Completed</option>
        </select>
        <span v-if="errors.status" class="error">{{ errors.status[0] }}</span>
      </div>

      <div class="form-group">
        <label for="due_date">Due Date</label>
        <input
          id="due_date"
          v-model="formData.due_date"
          type="date"
          :min="today"
        />
        <span v-if="errors.due_date" class="error">{{ errors.due_date[0] }}</span>
      </div>

      <div class="form-actions">
        <button type="submit" :disabled="loading" class="submit-btn">
          {{ loading ? 'Creating...' : 'Create Task' }}
        </button>
      </div>

      <div v-if="successMessage" class="success-message">
        {{ successMessage }}
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, computed, defineEmits } from 'vue';
import { useTaskApi } from '../composables/useTaskApi';

const emit = defineEmits(['taskCreated']);

const { loading, createTask } = useTaskApi();

const formData = ref({
  title: '',
  description: '',
  status: 'pending',
  due_date: '',
});

const errors = ref({});
const successMessage = ref('');

const today = computed(() => {
  return new Date().toISOString().split('T')[0];
});

const handleSubmit = async () => {
  errors.value = {};
  successMessage.value = '';

  try {
    await createTask(formData.value);
    successMessage.value = 'Task created successfully!';
    
    // Reset form
    formData.value = {
      title: '',
      description: '',
      status: 'pending',
      due_date: '',
    };

    // Emit event to parent
    emit('taskCreated');

    // Clear success message after 3 seconds
    setTimeout(() => {
      successMessage.value = '';
    }, 3000);
  } catch (err) {
    if (typeof err === 'object') {
      errors.value = err;
    }
  }
};
</script>

<style scoped>
.task-form {
  background: white;
  padding: 20px;
  border-radius: 5px;
  border: 1px solid #ddd;
  margin-bottom: 30px;
}

.task-form h2 {
  margin-top: 0;
  margin-bottom: 20px;
}

.form-group {
  margin-bottom: 15px;
}

.form-group label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
}

.form-group input,
.form-group textarea,
.form-group select {
  width: 100%;
  padding: 8px;
  border: 1px solid #ddd;
  border-radius: 3px;
  font-size: 14px;
}

.form-group textarea {
  resize: vertical;
  font-family: inherit;
}

.error {
  color: #d63031;
  font-size: 12px;
  margin-top: 5px;
  display: block;
}

.form-actions {
  margin-top: 20px;
}

.submit-btn {
  padding: 10px 20px;
  background: #0984e3;
  color: white;
  border: none;
  border-radius: 3px;
  cursor: pointer;
  font-size: 16px;
}

.submit-btn:hover {
  background: #74b9ff;
}

.submit-btn:disabled {
  background: #dfe6e9;
  cursor: not-allowed;
}

.success-message {
  margin-top: 15px;
  padding: 10px;
  background: #55efc4;
  color: #00b894;
  border-radius: 3px;
  font-weight: bold;
}
</style>

