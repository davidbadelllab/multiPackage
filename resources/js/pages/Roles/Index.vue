<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppSidebarLayout from '@/layouts/app/AppSidebarLayout.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';

interface Role {
  id: number;
  name: string;
  guard_name: string;
  permissions_count: number;
  created_at: string;
}

interface Props {
  roles: {
    data: Role[];
    links: {
      url: string | null;
      label: string;
      active: boolean;
    }[];
  };
}

const props = defineProps<Props>();
</script>

<template>
  <AppSidebarLayout>
    <Head title="Roles" />

    <div class="container py-6">
      <div class="flex items-center justify-between mb-6">
        <Heading>Roles</Heading>
        <Link :href="route('roles.create')">
          <Button>Add Role</Button>
        </Link>
      </div>

      <div class="bg-card shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-border">
          <thead class="bg-muted/50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Name</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Guard</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Permissions</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Created At</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border">
            <tr v-for="role in roles.data" :key="role.id">
              <td class="px-6 py-4 whitespace-nowrap">
                <Link 
                  :href="route('roles.show', role.id)"
                  class="text-primary hover:text-primary/80"
                >
                  {{ role.name }}
                </Link>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">{{ role.guard_name }}</td>
              <td class="px-6 py-4 whitespace-nowrap">{{ role.permissions_count }}</td>
              <td class="px-6 py-4 whitespace-nowrap">{{ role.created_at }}</td>
              <td class="px-6 py-4 whitespace-nowrap">
                <Link 
                  :href="route('roles.edit', role.id)"
                  class="text-primary hover:text-primary/80 mr-4"
                >
                  Edit
                </Link>
                <Link 
                  :href="route('roles.permissions', role.id)"
                  class="text-primary hover:text-primary/80"
                >
                  Permissions
                </Link>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="mt-4 flex justify-between">
        <div v-for="link in roles.links" :key="link.label">
          <Link
            v-if="link.url"
            :href="link.url"
            class="px-3 py-1 rounded"
            :class="{ 'bg-primary text-primary-foreground': link.active, 'text-muted-foreground hover:text-primary': !link.active }"
            v-html="link.label"
          />
          <span v-else v-html="link.label" class="px-3 py-1 text-gray-400"></span>
        </div>
      </div>
    </div>
  </AppSidebarLayout>
</template>
