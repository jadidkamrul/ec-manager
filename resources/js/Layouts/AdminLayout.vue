<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3'
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';

</script>

<template>
  <div class="min-h-screen flex bg-gray-100">
    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white">
      <div class="p-4 text-xl font-bold">
        Admin
      </div>

      <nav class="px-4 space-y-2">
        <!-- <Link href="/admin/dashboard" class="block px-3 py-2 rounded hover:bg-gray-700"> -->
        <Link href="/dashboard" class="block px-3 py-2 rounded hover:bg-gray-700">
          Dashboard
        </Link>
        <Link href="/admin/users" class="block px-3 py-2 rounded hover:bg-gray-700">
          Users
        </Link>
        <Link href="registration" class="block px-3 py-2 rounded hover:bg-gray-700">
          Registration
        </Link>
      </nav>
    </aside>

    <!-- Main -->
    <div class="flex-1">
      <!-- Header -->
      <header class="bg-white shadow px-6 py-4 flex justify-between">
        <div class="font-semibold">Admin Panel</div>
        <!-- <form method="post" action="/logout">
          <input type="hidden" name="_token" :value="$page.props.csrf_token">
          <button class="text-sm text-red-600">Logout</button>
        </form> -->



        <div class="hidden sm:ms-6 sm:flex sm:items-right">
          <!-- Settings Dropdown -->
          <div class="relative ms-3">
              <Dropdown align="right" width="48">
                  <template #trigger>
                      <span class="inline-flex rounded-md">
                          <button
                              type="button"
                              class="inline-flex items-center rounded-md border border-transparent bg-white px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition duration-150 ease-in-out hover:text-gray-700 focus:outline-none"
                          >
                              {{ $page.props.auth.user.name }}

                              <svg
                                  class="-me-0.5 ms-2 h-4 w-4"
                                  xmlns="http://www.w3.org/2000/svg"
                                  viewBox="0 0 20 20"
                                  fill="currentColor"
                              >
                                  <path
                                      fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                      clip-rule="evenodd"
                                  />
                              </svg>
                          </button>
                      </span>
                  </template>

                  <template #content>
                      <DropdownLink
                          :href="route('profile.edit')"
                      >
                          Profile
                      </DropdownLink>
                      <DropdownLink
                          :href="route('logout')"
                          method="post"
                          as="button"
                      >
                          Log Out
                      </DropdownLink>
                  </template>

              </Dropdown>
          </div>
      </div>
                  
      </header>

      <main class="p-6">
        <slot />
      </main>
    </div>
  </div>
</template>
