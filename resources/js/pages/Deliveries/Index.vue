<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppSidebarLayout from '@/layouts/app/AppSidebarLayout.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';

interface DeliveryPerson {
  id: number;
  name: string;
  email: string;
  phone: string;
  photo: string | null;
  vehicle_type: string;
  vehicle_plate: string;
  status: 'available' | 'busy' | 'offline';
  active: boolean;
  current_latitude: number | null;
  current_longitude: number | null;
  last_location_update: string | null;
  packages_count: number;
  completed_today: number;
}

interface Company {
  id: number;
  name: string;
}

interface Props {
  company: Company;
  deliveries: {
    data: DeliveryPerson[];
    links: {
      url: string | null;
      label: string;
      active: boolean;
    }[];
  };
}

const props = defineProps<Props>();

const getStatusClass = (status: string) => {
  const classes: Record<string, string> = {
    available: 'bg-success/20 text-success',
    busy: 'bg-warning/20 text-warning',
    offline: 'bg-muted text-muted-foreground',
  };
  return classes[status] || 'bg-muted text-muted-foreground';
};

const getStatusLabel = (status: string) => {
  const labels: Record<string, string> = {
    available: 'Available',
    busy: 'On Delivery',
    offline: 'Offline',
  };
  return labels[status] || status;
};
</script>

<template>
  <AppSidebarLayout>
    <Head title="Deliveries" />

    <div class="container py-6">
      <div class="flex items-center justify-between mb-6">
        <div>
          <Heading>Delivery Personnel</Heading>
          <p class="text-muted-foreground mt-1">Manage delivery team for {{ company.name }}</p>
        </div>
        <Link :href="route('companies.deliveries.create', company.id)">
          <Button>Add Delivery Person</Button>
        </Link>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <Card>
          <CardHeader class="pb-2">
            <CardDescription>Total Personnel</CardDescription>
            <CardTitle class="text-2xl">{{ deliveries.data.length }}</CardTitle>
          </CardHeader>
        </Card>
        <Card>
          <CardHeader class="pb-2">
            <CardDescription>Available</CardDescription>
            <CardTitle class="text-2xl text-success">
              {{ deliveries.data.filter(d => d.status === 'available').length }}
            </CardTitle>
          </CardHeader>
        </Card>
        <Card>
          <CardHeader class="pb-2">
            <CardDescription>On Delivery</CardDescription>
            <CardTitle class="text-2xl text-warning">
              {{ deliveries.data.filter(d => d.status === 'busy').length }}
            </CardTitle>
          </CardHeader>
        </Card>
        <Card>
          <CardHeader class="pb-2">
            <CardDescription>Offline</CardDescription>
            <CardTitle class="text-2xl text-muted-foreground">
              {{ deliveries.data.filter(d => d.status === 'offline').length }}
            </CardTitle>
          </CardHeader>
        </Card>
      </div>

      <!-- Deliveries Table -->
      <div class="bg-card shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-border">
          <thead class="bg-muted/50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Name</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Status</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Vehicle</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Phone</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Active Packages</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Completed Today</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border">
            <tr v-for="delivery in deliveries.data" :key="delivery.id">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="h-10 w-10 flex-shrink-0">
                    <img 
                      v-if="delivery.photo" 
                      :src="delivery.photo" 
                      :alt="delivery.name"
                      class="h-10 w-10 rounded-full object-cover"
                    />
                    <div 
                      v-else 
                      class="h-10 w-10 rounded-full bg-primary/10 flex items-center justify-center"
                    >
                      <span class="text-primary font-medium">
                        {{ delivery.name.charAt(0).toUpperCase() }}
                      </span>
                    </div>
                  </div>
                  <div class="ml-4">
                    <Link 
                      :href="route('companies.deliveries.show', [company.id, delivery.id])"
                      class="text-sm font-medium text-primary hover:text-primary/80"
                    >
                      {{ delivery.name }}
                    </Link>
                    <div class="text-sm text-muted-foreground">{{ delivery.email }}</div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span 
                  class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                  :class="getStatusClass(delivery.status)"
                >
                  {{ getStatusLabel(delivery.status) }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm">
                <div>{{ delivery.vehicle_type }}</div>
                <div class="text-muted-foreground">{{ delivery.vehicle_plate }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm">{{ delivery.phone }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-center">{{ delivery.packages_count }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-center">{{ delivery.completed_today }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm">
                <Link 
                  :href="route('companies.deliveries.dashboard', [company.id, delivery.id])"
                  class="text-primary hover:text-primary/80 mr-3"
                >
                  Dashboard
                </Link>
                <Link 
                  :href="route('companies.deliveries.edit', [company.id, delivery.id])"
                  class="text-primary hover:text-primary/80 mr-3"
                >
                  Edit
                </Link>
                <Link 
                  :href="route('companies.deliveries.packages', [company.id, delivery.id])"
                  class="text-primary hover:text-primary/80"
                >
                  Packages
                </Link>
              </td>
            </tr>
            <tr v-if="deliveries.data.length === 0">
              <td colspan="7" class="px-6 py-10 text-center text-muted-foreground">
                No delivery personnel found. Add one to get started.
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="deliveries.links.length > 3" class="mt-4 flex justify-center gap-1">
        <template v-for="link in deliveries.links" :key="link.label">
          <Link
            v-if="link.url"
            :href="link.url"
            class="px-3 py-1 rounded text-sm"
            :class="{ 
              'bg-primary text-primary-foreground': link.active, 
              'text-muted-foreground hover:text-primary hover:bg-muted': !link.active 
            }"
            v-html="link.label"
          />
          <span v-else v-html="link.label" class="px-3 py-1 text-muted-foreground text-sm"></span>
        </template>
      </div>
    </div>
  </AppSidebarLayout>
</template>
