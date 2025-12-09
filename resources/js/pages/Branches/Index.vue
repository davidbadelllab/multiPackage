<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import type { RouteParams } from 'ziggy-js';
import AppSidebarLayout from "@/layouts/app/AppSidebarLayout.vue";
import Heading from "@/components/Heading.vue";
import { Button } from "@/components/ui/button";

interface Branch {
  id: number;
  name: string;
  address: string;
  phone: string;
  email: string;
  packages_count: number;
}

interface PaginationLink {
  url: string | null;
  label: string;
  active: boolean;
}

interface Props {
  company: {
    id: number;
    name: string;
  };
  branches: {
    data: Branch[];
    links: PaginationLink[];
  };
}

const props = defineProps<Props>();
</script>

<template>
  <AppSidebarLayout>
    <Head title="Branches" />

    <div class="container py-6">
      <div class="flex items-center justify-between mb-6">
        <Heading>{{ company.name }} - Branches</Heading>
        <Link :href="route('companies.branches.create', company.id)">
          <Button>Add Branch</Button>
        </Link>
      </div>

      <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Address</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Packages</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="branch in branches.data" :key="branch.id">
              <td class="px-6 py-4 whitespace-nowrap">
                <Link 
                  :href="route('companies.branches.show', [company.id, branch.id])"
                  class="text-blue-600 hover:text-blue-900"
                >
                  {{ branch.name }}
                </Link>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">{{ branch.address }}</td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div>{{ branch.phone }}</div>
                <div class="text-sm text-gray-500">{{ branch.email }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">{{ branch.packages_count }}</td>
              <td class="px-6 py-4 whitespace-nowrap">
                <Link 
                  :href="route('companies.branches.edit', [company.id, branch.id])"
                  class="text-indigo-600 hover:text-indigo-900 mr-4"
                >
                  Edit
                </Link>
                <Link 
                  :href="route('companies.branches.dashboard', [company.id, branch.id])"
                  class="text-green-600 hover:text-green-900"
                >
                  Dashboard
                </Link>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="mt-4 flex justify-between">
        <div v-for="link in branches.links" :key="link.label">
          <Link
            v-if="link.url"
            :href="link.url"
            class="px-3 py-1 rounded"
            :class="{ 'bg-blue-500 text-white': link.active, 'text-gray-600 hover:text-blue-500': !link.active }"
            v-html="link.label"
          />
          <span v-else v-html="link.label" class="px-3 py-1 text-gray-400"></span>
        </div>
      </div>
    </div>
  </AppSidebarLayout>
</template>
