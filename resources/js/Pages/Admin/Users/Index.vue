<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Pagination from '@/Components/Pagination.vue'

defineProps({
  users: Object,
})
</script>

<template>
  <AdminLayout>
    <h1 class="text-2xl font-bold mb-4">Users</h1>

    <table class="w-full bg-white shadow rounded">
      <thead>
        <tr class="border-b">
          <th class="p-2 text-left">ID</th>
          <th class="p-2 text-left">Name</th>
          <th class="p-2 text-left">Email</th>
        </tr>
      </thead>
      <tbody>
        <tr
          v-for="user in users.data"
          :key="user.id"
          class="border-b"
        >
          <td class="p-2">{{ user.id }}</td>
          <td class="p-2">{{ user.name }}</td>
          <td class="p-2">{{ user.email }}</td>
        </tr>
      </tbody>
    </table>

    <!-- 👇 Pagination -->
    <Pagination :links="users.links" />
  </AdminLayout>
</template>
