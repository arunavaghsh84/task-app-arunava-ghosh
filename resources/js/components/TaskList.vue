<template>
  <div class="task-list">
    <div class="list-header">
      <h2>Tasks</h2>
      <div class="filters">
        <label for="status-filter">Filter by Status:</label>
        <select id="status-filter" v-model="statusFilter" @change="loadTasks">
          <option value="">All</option>
          <option value="pending">Pending</option>
          <option value="in_progress">In Progress</option>
          <option value="completed">Completed</option>
        </select>
      </div>
    </div>

    <div v-if="loading" class="loading">Loading tasks...</div>

    <div v-else-if="error" class="error-message">{{ error }}</div>

    <div v-else-if="tasks.length === 0" class="no-tasks">
      No tasks found. Create one above!
    </div>

    <div v-else>
      <TaskItem
        v-for="task in tasks"
        :key="task.id"
        :task="task"
        @update="handleUpdate"
        @delete="handleDelete"
      />

      <div v-if="meta" class="pagination">
        <button
          @click="goToPage(meta.current_page - 1)"
          :disabled="meta.current_page === 1"
          class="page-btn"
        >
          Previous
        </button>
        <span class="page-info">
          Page {{ meta.current_page }} of {{ meta.total_pages }}
          ({{ meta.total }} tasks total)
        </span>
        <button
          @click="goToPage(meta.current_page + 1)"
          :disabled="meta.current_page === meta.total_pages"
          class="page-btn"
        >
          Next
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useTaskApi } from '../composables/useTaskApi';
import TaskItem from './TaskItem.vue';

const { loading, error, fetchTasks, updateTask, deleteTask } = useTaskApi();

const tasks = ref([]);
const meta = ref(null);
const statusFilter = ref('');
const currentPage = ref(1);

const loadTasks = async () => {
  try {
    const params = {
      page: currentPage.value,
    };

    if (statusFilter.value) {
      params.status = statusFilter.value;
    }

    const response = await fetchTasks(params);
    tasks.value = response.data;
    meta.value = response.meta;
  } catch (err) {
    console.error('Failed to load tasks:', err);
  }
};

const handleUpdate = async ({ id, status }) => {
  try {
    await updateTask(id, { status });
    // Reload tasks to get updated data
    await loadTasks();
  } catch (err) {
    console.error('Failed to update task:', err);
    alert('Failed to update task. Please try again.');
  }
};

const handleDelete = async (id) => {
  try {
    await deleteTask(id);
    // Reload tasks after deletion
    await loadTasks();
  } catch (err) {
    console.error('Failed to delete task:', err);
    alert('Failed to delete task. Please try again.');
  }
};

const goToPage = (page) => {
  currentPage.value = page;
  loadTasks();
};

// Expose loadTasks for parent component
defineExpose({
  loadTasks,
});

onMounted(() => {
  loadTasks();
});
</script>

<style scoped>
.task-list {
  background: white;
  padding: 20px;
  border-radius: 5px;
  border: 1px solid #ddd;
}

.list-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.list-header h2 {
  margin: 0;
}

.filters {
  display: flex;
  align-items: center;
  gap: 10px;
}

.filters label {
  font-weight: bold;
}

.filters select {
  padding: 5px 10px;
  border: 1px solid #ddd;
  border-radius: 3px;
  cursor: pointer;
}

.loading {
  text-align: center;
  padding: 40px;
  color: #666;
}

.error-message {
  padding: 15px;
  background: #ffeaa7;
  color: #d63031;
  border-radius: 3px;
  margin-bottom: 15px;
}

.no-tasks {
  text-align: center;
  padding: 40px;
  color: #666;
  font-style: italic;
}

.pagination {
  margin-top: 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 20px;
  border-top: 1px solid #ddd;
}

.page-btn {
  padding: 8px 15px;
  background: #0984e3;
  color: white;
  border: none;
  border-radius: 3px;
  cursor: pointer;
}

.page-btn:hover:not(:disabled) {
  background: #74b9ff;
}

.page-btn:disabled {
  background: #dfe6e9;
  cursor: not-allowed;
}

.page-info {
  color: #666;
}
</style>

