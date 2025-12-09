<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppSidebarLayout from '@/layouts/app/AppSidebarLayout.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';

interface PackageItem {
  id: number;
  tracking_number: string;
  status: string;
  sender_name: string;
  recipient_name: string;
  delivery_date: string;
  created_at: string;
}

interface Props {
  packages: {
    data: PackageItem[];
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
    <Head title="Packages" />

    <div class="container py-6">
      <div class="flex items-center justify-between mb-6">
        <Heading>Packages</Heading>
        <Link :href="route('packages.create')">
          <Button>Add Package</Button>
        </Link>
      </div>

      <div class="bg-card shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-border">
          <thead class="bg-muted/50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Tracking #</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Status</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Sender</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Recipient</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Delivery Date</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border">
            <tr v-for="pkg in packages.data" :key="pkg.id">
              <td class="px-6 py-4 whitespace-nowrap">
                <Link 
                  :href="route('packages.show', pkg.id)"
                  class="text-primary hover:text-primary/80"
                >
                  {{ pkg.tracking_number }}
                </Link>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                  :class="{
                    'bg-success/20 text-success': pkg.status === 'delivered',
                    'bg-warning/20 text-warning': pkg.status === 'in_transit',
                    'bg-info/20 text-info': pkg.status === 'pending'
                  }"
                >
                  {{ pkg.status }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">{{ pkg.sender_name }}</td>
              <td class="px-6 py-4 whitespace-nowrap">{{ pkg.recipient_name }}</td>
              <td class="px-6 py-4 whitespace-nowrap">{{ pkg.delivery_date }}</td>
              <td class="px-6 py-4 whitespace-nowrap">
                <Link 
                  :href="route('packages.edit', pkg.id)"
                  class="text-primary hover:text-primary/80 mr-4"
                >
                  Edit
                </Link>
                <Link 
                  :href="route('packages.track', pkg.id)"
                  class="text-primary hover:text-primary/80"
                >
                  Track
                </Link>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="mt-4 flex justify-between">
        <div v-for="link in packages.links" :key="link.label">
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
