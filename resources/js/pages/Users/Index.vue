<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppSidebarLayout from '../../layouts/app/AppSidebarLayout.vue';
import Heading from '../../components/Heading.vue';
import { Button } from '../../components/ui/button';
import { PlusIcon, EditIcon, EyeIcon, SearchIcon } from 'lucide-vue-next';

declare function route(name: string, params?: any): string;

interface User {
  id: number;
  name: string;
  email: string;
  created_at: string;
}

interface Props {
  users: {
    data: User[];
    links: {
      url: string | null;
      label: string;
      active: boolean;
    }[];
  };
}

const props = defineProps<Props>();
const searchQuery = ref('');

const filteredUsers = computed(() => {
  if (!searchQuery.value) return props.users.data;
  const query = searchQuery.value.toLowerCase();
  return props.users.data.filter(
    user => user.name.toLowerCase().includes(query) || 
            user.email.toLowerCase().includes(query)
  );
});
</script>

<template>
  <AppSidebarLayout>
    <Head title="Usuarios" />

    <div class="container py-8">
      <!-- Header -->
      <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-8">
        <div>
          <Heading class="text-2xl font-light tracking-tight mb-1">Usuarios</Heading>
          <p class="text-muted-foreground">Gestiona los usuarios del sistema</p>
        </div>
        
        <Link :href="route('users.create')">
          <Button class="bg-primary hover:bg-primary/90 transition-all duration-300 shadow-lg hover:shadow-xl">
            <PlusIcon class="mr-2 h-4 w-4" />
            Nuevo Usuario
          </Button>
        </Link>
      </div>

      <!-- Search bar -->
      <div class="relative mb-6">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
          <SearchIcon class="h-5 w-5 text-muted-foreground" />
        </div>
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Buscar usuarios..."
          class="pl-10 pr-4 py-3 w-full rounded-lg bg-card border border-border focus:border-primary focus:ring-1 focus:ring-primary transition-all duration-200 outline-none"
        />
      </div>

      <!-- User Cards for Mobile -->
      <div class="grid grid-cols-1 gap-4 md:hidden">
        <div 
          v-for="user in filteredUsers" 
          :key="user.id"
          class="bg-card rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-all duration-300 border border-border/50"
        >
          <div class="p-4">
            <div class="flex justify-between items-start mb-2">
              <Link 
                :href="route('users.show', user.id)"
                class="text-lg font-medium text-primary hover:text-primary/80 transition-colors"
              >
                {{ user.name }}
              </Link>
              <div class="flex space-x-2">
                <Link :href="route('users.show', user.id)" class="text-muted-foreground hover:text-primary transition-colors">
                  <EyeIcon class="h-5 w-5" />
                </Link>
                <Link :href="route('users.edit', user.id)" class="text-muted-foreground hover:text-primary transition-colors">
                  <EditIcon class="h-5 w-5" />
                </Link>
              </div>
            </div>
            <p class="text-muted-foreground">{{ user.email }}</p>
            <p class="text-xs text-muted-foreground/70 mt-2">{{ user.created_at }}</p>
          </div>
        </div>
      </div>

      <!-- Table for Desktop -->
      <div class="hidden md:block bg-card shadow-md rounded-lg overflow-hidden border border-border/50">
        <table class="min-w-full divide-y divide-border">
          <thead>
            <tr class="bg-muted/30">
              <th class="px-6 py-4 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Nombre</th>
              <th class="px-6 py-4 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Email</th>
              <th class="px-6 py-4 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Fecha Creación</th>
              <th class="px-6 py-4 text-center text-xs font-medium text-muted-foreground uppercase tracking-wider">Acciones</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border">
            <tr 
              v-for="user in filteredUsers" 
              :key="user.id"
              class="hover:bg-muted/10 transition-colors"
            >
              <td class="px-6 py-4 whitespace-nowrap">
                <Link 
                  :href="route('users.show', user.id)"
                  class="font-medium text-primary hover:text-primary/80 transition-colors"
                >
                  {{ user.name }}
                </Link>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-muted-foreground">{{ user.email }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-muted-foreground">{{ user.created_at }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-center">
                <div class="flex justify-center space-x-3">
                  <Link 
                    :href="route('users.show', user.id)"
                    class="text-muted-foreground hover:text-primary transition-colors"
                    title="Ver detalles"
                  >
                    <EyeIcon class="h-5 w-5" />
                  </Link>
                  <Link 
                    :href="route('users.edit', user.id)"
                    class="text-muted-foreground hover:text-primary transition-colors"
                    title="Editar usuario"
                  >
                    <EditIcon class="h-5 w-5" />
                  </Link>
                </div>
              </td>
            </tr>
            <tr v-if="filteredUsers.length === 0">
              <td colspan="4" class="px-6 py-8 text-center text-muted-foreground">
                No se encontraron usuarios
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="mt-6 flex justify-center">
        <div class="inline-flex rounded-md shadow-sm">
          <div v-for="(link, index) in users.links" :key="index" class="inline-flex">
            <Link
              v-if="link.url"
              :href="link.url"
              class="px-4 py-2 border border-border first:rounded-l-md last:rounded-r-md"
              :class="{
                'bg-primary text-white border-primary': link.active,
                'bg-card text-muted-foreground hover:bg-muted/50 transition-colors': !link.active
              }"
              v-html="link.label"
            />
            <span
              v-else
              v-html="link.label"
              class="px-4 py-2 border border-border text-muted-foreground/50 first:rounded-l-md last:rounded-r-md bg-muted/20"
            ></span>
          </div>
        </div>
      </div>
    </div>
  </AppSidebarLayout>
</template>
