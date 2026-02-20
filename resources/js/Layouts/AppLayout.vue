<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
    <nav class="bg-gray-200 text-black shadow">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
          <div class="flex-shrink-0 font-bold text-xl">
            Todo App
          </div>

          <div class="hidden sm:flex space-x-4">
            <a href="/todos" class="hover:bg-gray-700 px-3 py-2 rounded">Todos</a>
            <a href="#" class="hover:bg-gray-700 px-3 py-2 rounded">Profil</a>
          </div>

          <div class="sm:hidden">
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 rounded hover:bg-gray-700">
              <span v-if="!mobileMenuOpen">☰</span>
              <span v-else>✕</span>
            </button>
          </div>
        </div>
      </div>

      <div v-if="mobileMenuOpen" class="sm:hidden bg-gray-700">
        <a href="/todos" class="block px-3 py-2 hover:bg-gray-600">Todos</a>
        <a href="#" class="block px-3 py-2 hover:bg-gray-600">Profil</a>
      </div>
    </nav>

    <main class="p-6">
      <slot /> 
    </main>
  </div>
</template>

<script setup>
import { ref } from 'vue'
const mobileMenuOpen = ref(false)
</script>
