<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppSidebarLayout from '@/layouts/app/AppSidebarLayout.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';

interface Company {
  id: number;
  name: string;
  address: string;
  phone: string;
  email: string;
  branches_count: number;
}

interface Props {
  companies: {
    data: Company[];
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
    <Head title="Companies" />

    <div class="container py-6">
      <div class="flex items-center justify-between mb-6">
        <Heading>Companies</Heading>
        <Link :href="route('companies.create')">
          <Button>Add Company</Button>
        </Link>
      </div>

      <div class="bg-card shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-border">
          <thead class="bg-muted/50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Name</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Address</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Contact</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Branches</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border">
            <tr v-for="company in companies.data" :key="company.id">
              <td class="px-6 py-4 whitespace-nowrap">
                <Link 
                  :href="route('companies.show', company.id)"
                  class="text-primary hover:text-primary/80"
                >
                  {{ company.name }}
                </Link>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">{{ company.address }}</td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div>{{ company.phone }}</div>
                <div class="text-sm text-muted-foreground">{{ company.email }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">{{ company.branches_count }}</td>
              <td class="px-6 py-4 whitespace-nowrap">
                <Link 
                  :href="route('companies.edit', company.id)"
                  class="text-primary hover:text-primary/80 mr-4"
                >
                  Edit
                </Link>
                <Link 
                  :href="route('companies.branches.index', company.id)"
                  class="text-primary hover:text-primary/80"
                >
                  Branches
                </Link>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="mt-4 flex justify-between">
        <div v-for="link in companies.links" :key="link.label">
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
