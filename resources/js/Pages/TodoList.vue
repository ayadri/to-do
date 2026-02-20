<template>
<AppLayout>
    <div class="container mx-auto px-4 py-8">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Liste des tâches</h1>
        <button @click="showAddModal = true" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 shadow">
          + 
        </button>
      </div>

      <ul class="space-y-3 max-w-3xl mx-auto">
        <li v-for="todo in todos" :key="todo.id" class="flex justify-between items-center bg-white p-4 rounded-lg shadow hover:shadow-md transition">
          <div class="flex-1">
            <div class="font-semibold text-lg">{{ todo.task }}</div>
            <div class="text-sm text-gray-600 mt-1">
              <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded mr-2">{{ todo.priority }}</span>
              <span class="inline-block bg-green-100 text-green-800 px-2 py-1 rounded mr-2">{{ todo.statut }}</span>
              <span class="text-gray-500"> {{ todo.delai }}</span>
            </div>
          </div>
          <div class="flex gap-2 ml-4">
            <button @click="openEditModal(todo)" class="text-blue-600 font-bold hover:text-blue-800 px-3 py-1 rounded hover:bg-blue-50">
               EDIT
            </button>
            <button @click="deleteTodo(todo.id)" class="text-red-600 font-bold hover:text-red-800 px-3 py-1 rounded hover:bg-red-50">
               X
            </button>
          </div>
        </li>
      </ul>

      <div v-if="showAddModal" class="fixed inset-0 flex items-center justify-center z-50 pointer-events-none">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4 shadow-2xl border-2 border-blue-300 pointer-events-auto">
          <h2 class="text-2xl font-bold mb-4 text-blue-600">Nouvelle tâche</h2>
          
          <form @submit.prevent="addTodo" class="space-y-4">
            <div>
              <label class="block text-sm font-medium mb-1">Tâche</label>
              <input v-model="form.task"  class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required/>
            </div>
            
            <div>
              <label class="block text-sm font-medium mb-1">Priorité</label>
              <input v-model="form.priority" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required/>
            </div>
            
            <div>
              <label class="block text-sm font-medium mb-1">Statut</label>
              <input v-model="form.statut" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required/>
            </div>
            
            <div>
              <label class="block text-sm font-medium mb-1">Délai</label>
              <input type="date" v-model="form.delai" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required/>
            </div>
            
            <div class="flex gap-2 pt-2">
              <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 font-medium">
                Ajouter
              </button>
              <button @click="closeAddModal" type="button" class="flex-1 bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 font-medium">
                Retour
              </button>
            </div>
          </form>
        </div>
      </div>

      <div v-if="showEditModal" class="fixed inset-0 flex items-center justify-center z-50 pointer-events-none">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4 shadow-2xl border-2 border-green-300 pointer-events-auto">
          <h2 class="text-2xl font-bold mb-4 text-green-600">Modifier la tâche</h2>
          
          <form @submit.prevent="updateTodo" class="space-y-4">
            <div>
              <label class="block text-sm font-medium mb-1">Tâche</label>
              <input v-model="editForm.task" placeholder="Tâche" class="w-full border p-2 rounded focus:ring-2 focus:ring-green-500 focus:border-green-500" required/>
            </div>
            
            <div>
              <label class="block text-sm font-medium mb-1">Priorité</label>
              <input v-model="editForm.priority" placeholder="Priorité" class="w-full border p-2 rounded focus:ring-2 focus:ring-green-500 focus:border-green-500" required/>
            </div>
            
            <div>
              <label class="block text-sm font-medium mb-1">Statut</label>
              <input v-model="editForm.statut" placeholder="Statut" class="w-full border p-2 rounded focus:ring-2 focus:ring-green-500 focus:border-green-500" required/>
            </div>
            
            <div>
              <label class="block text-sm font-medium mb-1">Délai</label>
              <input type="date" v-model="editForm.delai" class="w-full border p-2 rounded focus:ring-2 focus:ring-green-500 focus:border-green-500" required/>
            </div>
            
            <div class="flex gap-2 pt-2">
              <button type="submit" class="flex-1 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 font-medium">
                Modifier
              </button>
              <button @click="closeEditModal" type="button" class="flex-1 bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 font-medium">
                Retour
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { useForm } from '@inertiajs/vue3'
import { Inertia } from '@inertiajs/inertia'
import { ref } from 'vue'

defineProps({
  todos: Array
})

const form = useForm({
  task: '',
  priority: '',
  statut: '',
  delai: ''
})

const editForm = useForm({
  task: '',
  priority: '',
  statut: '',
  delai: ''
})

const showAddModal = ref(false)
const showEditModal = ref(false)
const editingId = ref(null)

function addTodo() {
  form.post('/todos', {
    onSuccess: () => {
      form.reset()
      closeAddModal()
    }
  })
}

function closeAddModal() {
  showAddModal.value = false
  form.reset()
}

function openEditModal(todo) {
  showEditModal.value = true
  editingId.value = todo.id
  editForm.task = todo.task
  editForm.priority = todo.priority
  editForm.statut = todo.statut
  editForm.delai = todo.delai
}

function closeEditModal() {
  showEditModal.value = false
  editingId.value = null
  editForm.reset()
}

function updateTodo() {
  editForm.put(`/todos/${editingId.value}`, {
    onSuccess: () => {
      closeEditModal()
    }
  })
}

function deleteTodo(id) {
  if (confirm('Supprimer cette tâche ?')) {
    Inertia.delete(`/todos/${id}`)
  }
}
</script>