import { ref } from 'vue';
import axios from 'axios';

/**
 * Task API Composable
 * 
 * Reusable composable for Task API operations with loading and error states.
 */
export function useTaskApi() {
    const loading = ref(false);
    const error = ref(null);

    const apiClient = axios.create({
        baseURL: '/api',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
    });

    /**
     * Fetch all tasks with optional filtering and pagination
     */
    const fetchTasks = async (params = {}) => {
        loading.value = true;
        error.value = null;

        try {
            const response = await apiClient.get('/tasks', { params });
            return response.data;
        } catch (err) {
            error.value = err.response?.data?.message || 'Failed to fetch tasks';
            throw err;
        } finally {
            loading.value = false;
        }
    };

    /**
     * Create a new task
     */
    const createTask = async (taskData) => {
        loading.value = true;
        error.value = null;

        try {
            const response = await apiClient.post('/tasks', taskData);
            return response.data;
        } catch (err) {
            error.value = err.response?.data?.message || 'Failed to create task';
            if (err.response?.data?.errors) {
                throw err.response.data.errors;
            }
            throw err;
        } finally {
            loading.value = false;
        }
    };

    /**
     * Update an existing task
     */
    const updateTask = async (id, taskData) => {
        loading.value = true;
        error.value = null;

        try {
            const response = await apiClient.put(`/tasks/${id}`, taskData);
            return response.data;
        } catch (err) {
            error.value = err.response?.data?.message || 'Failed to update task';
            if (err.response?.data?.errors) {
                throw err.response.data.errors;
            }
            throw err;
        } finally {
            loading.value = false;
        }
    };

    /**
     * Delete a task
     */
    const deleteTask = async (id) => {
        loading.value = true;
        error.value = null;

        try {
            await apiClient.delete(`/tasks/${id}`);
            return true;
        } catch (err) {
            error.value = err.response?.data?.message || 'Failed to delete task';
            throw err;
        } finally {
            loading.value = false;
        }
    };

    return {
        loading,
        error,
        fetchTasks,
        createTask,
        updateTask,
        deleteTask,
    };
}

