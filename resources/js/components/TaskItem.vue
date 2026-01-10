<template>
  <div class="task-item">
    <div class="task-content">
      <h3>{{ task.title }}</h3>
      <p v-if="task.description">{{ task.description }}</p>
      <div class="task-meta">
        <span class="task-status" :class="`status-${task.status}`">
          {{ formatStatus(task.status) }}
        </span>
        <span v-if="task.due_date" class="task-due-date">
          Due: {{ task.due_date }}
        </span>
      </div>
    </div>
    <div class="task-actions">
      <select 
        :value="task.status" 
        @change="handleStatusChange"
        class="status-select"
      >
        <option value="pending">Pending</option>
        <option value="in_progress">In Progress</option>
        <option value="completed">Completed</option>
      </select>
      <button @click="handleDelete" class="delete-btn">Delete</button>
    </div>
  </div>
</template>

<script setup>
import { defineProps, defineEmits } from 'vue';

const props = defineProps({
  task: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(['update', 'delete']);

const formatStatus = (status) => {
  return status.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
};

const handleStatusChange = (event) => {
  emit('update', { id: props.task.id, status: event.target.value });
};

const handleDelete = () => {
  if (confirm('Are you sure you want to delete this task?')) {
    emit('delete', props.task.id);
  }
};
</script>

<style scoped>
.task-item {
  border: 1px solid #ddd;
  padding: 15px;
  margin-bottom: 10px;
  border-radius: 5px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: white;
}

.task-content {
  flex: 1;
}

.task-content h3 {
  margin: 0 0 5px 0;
  font-size: 18px;
}

.task-content p {
  margin: 0 0 10px 0;
  color: #666;
}

.task-meta {
  display: flex;
  gap: 15px;
  align-items: center;
}

.task-status {
  padding: 3px 10px;
  border-radius: 3px;
  font-size: 12px;
  font-weight: bold;
}

.status-pending {
  background: #ffeaa7;
  color: #d63031;
}

.status-in_progress {
  background: #74b9ff;
  color: #0984e3;
}

.status-completed {
  background: #55efc4;
  color: #00b894;
}

.task-due-date {
  font-size: 12px;
  color: #666;
}

.task-actions {
  display: flex;
  gap: 10px;
  align-items: center;
}

.status-select {
  padding: 5px 10px;
  border: 1px solid #ddd;
  border-radius: 3px;
  cursor: pointer;
}

.delete-btn {
  padding: 5px 15px;
  background: #d63031;
  color: white;
  border: none;
  border-radius: 3px;
  cursor: pointer;
}

.delete-btn:hover {
  background: #e17055;
}
</style>

