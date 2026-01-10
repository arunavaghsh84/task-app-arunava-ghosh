<template>
  <div id="app">
    <header class="app-header">
      <h1>Task Management System</h1>
      <p>Manage your tasks efficiently with CRUD operations, filtering, and pagination</p>
    </header>

    <main class="app-main">
      <div class="container">
        <TaskForm @taskCreated="handleTaskCreated" />
        <TaskList ref="taskListRef" />
      </div>
    </main>

    <footer class="app-footer">
      <p>&copy; 2026 Task Management System - Laravel + Vue.js</p>
    </footer>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import TaskForm from './components/TaskForm.vue';
import TaskList from './components/TaskList.vue';

const taskListRef = ref(null);

const handleTaskCreated = () => {
  // Reload task list when a new task is created
  if (taskListRef.value) {
    taskListRef.value.loadTasks();
  }
};
</script>

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: #f5f6fa;
  color: #2d3436;
}

#app {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.app-header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 30px 20px;
  text-align: center;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.app-header h1 {
  margin-bottom: 10px;
  font-size: 32px;
}

.app-header p {
  opacity: 0.9;
  font-size: 14px;
}

.app-main {
  flex: 1;
  padding: 40px 20px;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
}

.app-footer {
  background: #2d3436;
  color: white;
  padding: 20px;
  text-align: center;
  font-size: 14px;
}

/* Responsive */
@media (max-width: 768px) {
  .app-header h1 {
    font-size: 24px;
  }

  .app-main {
    padding: 20px 10px;
  }
}
</style>

