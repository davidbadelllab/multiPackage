<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AppSidebarLayout from '@/layouts/app/AppSidebarLayout.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';

interface Location {
  latitude: number;
  longitude: number;
  recorded_at: string;
  address: string | null;
}

interface Package {
  id: number;
  tracking_number: string;
  status: string;
  recipient_name: string;
  delivery_address: string;
  delivery_latitude: number;
  delivery_longitude: number;
}

interface DeliveryPerson {
  id: number;
  name: string;
  email: string;
  phone: string;
  photo: string | null;
  vehicle_type: string;
  vehicle_plate: string;
  license_number: string;
  license_expiry: string;
  status: 'available' | 'busy' | 'offline';
  active: boolean;
  current_latitude: number | null;
  current_longitude: number | null;
  last_location_update: string | null;
  created_at: string;
}

interface Company {
  id: number;
  name: string;
}

interface Props {
  company: Company;
  delivery: DeliveryPerson;
  packages: Package[];
  locationHistory: Location[];
  stats: {
    total_deliveries: number;
    completed_today: number;
    in_progress: number;
    success_rate: number;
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

const getPackageStatusClass = (status: string) => {
  const classes: Record<string, string> = {
    delivered: 'bg-success/20 text-success',
    in_transit: 'bg-warning/20 text-warning',
    pending: 'bg-info/20 text-info',
    failed: 'bg-destructive/20 text-destructive',
  };
  return classes[status] || 'bg-muted text-muted-foreground';
};

const formatDate = (date: string) => {
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  });
};

const formatTime = (date: string) => {
  return new Date(date).toLocaleTimeString('en-US', {
    hour: '2-digit',
    minute: '2-digit',
  });
};
</script>

<template>
  <AppSidebarLayout>
    <Head :title="`Delivery - ${delivery.name}`" />

    <div class="container py-6">
      <!-- Header -->
      <div class="flex items-start justify-between mb-6">
        <div class="flex items-center gap-4">
          <div class="h-16 w-16 flex-shrink-0">
            <img 
              v-if="delivery.photo" 
              :src="delivery.photo" 
              :alt="delivery.name"
              class="h-16 w-16 rounded-full object-cover"
            />
            <div 
              v-else 
              class="h-16 w-16 rounded-full bg-primary/10 flex items-center justify-center"
            >
              <span class="text-primary font-bold text-xl">
                {{ delivery.name.charAt(0).toUpperCase() }}
              </span>
            </div>
          </div>
          <div>
            <Heading>{{ delivery.name }}</Heading>
            <p class="text-muted-foreground">{{ delivery.email }}</p>
            <span 
              class="px-2 mt-1 inline-flex text-xs leading-5 font-semibold rounded-full"
              :class="getStatusClass(delivery.status)"
            >
              {{ getStatusLabel(delivery.status) }}
            </span>
          </div>
        </div>
        <div class="flex gap-2">
          <Link :href="route('companies.deliveries.edit', [company.id, delivery.id])">
            <Button variant="outline">Edit</Button>
          </Link>
          <Link :href="route('companies.deliveries.dashboard', [company.id, delivery.id])">
            <Button>View Dashboard</Button>
          </Link>
        </div>
      </div>

      <!-- Stats -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <Card>
          <CardHeader class="pb-2">
            <CardDescription>Total Deliveries</CardDescription>
            <CardTitle class="text-2xl">{{ stats.total_deliveries }}</CardTitle>
          </CardHeader>
        </Card>
        <Card>
          <CardHeader class="pb-2">
            <CardDescription>Completed Today</CardDescription>
            <CardTitle class="text-2xl text-success">{{ stats.completed_today }}</CardTitle>
          </CardHeader>
        </Card>
        <Card>
          <CardHeader class="pb-2">
            <CardDescription>In Progress</CardDescription>
            <CardTitle class="text-2xl text-warning">{{ stats.in_progress }}</CardTitle>
          </CardHeader>
        </Card>
        <Card>
          <CardHeader class="pb-2">
            <CardDescription>Success Rate</CardDescription>
            <CardTitle class="text-2xl">{{ stats.success_rate }}%</CardTitle>
          </CardHeader>
        </Card>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Info Card -->
        <Card>
          <CardHeader>
            <CardTitle>Personal Information</CardTitle>
          </CardHeader>
          <CardContent class="space-y-4">
            <div>
              <p class="text-sm text-muted-foreground">Phone</p>
              <p class="font-medium">{{ delivery.phone }}</p>
            </div>
            <div>
              <p class="text-sm text-muted-foreground">Vehicle</p>
              <p class="font-medium">{{ delivery.vehicle_type }}</p>
              <p class="text-sm text-muted-foreground">{{ delivery.vehicle_plate }}</p>
            </div>
            <div>
              <p class="text-sm text-muted-foreground">License</p>
              <p class="font-medium">{{ delivery.license_number }}</p>
              <p class="text-sm text-muted-foreground">Expires: {{ formatDate(delivery.license_expiry) }}</p>
            </div>
            <div>
              <p class="text-sm text-muted-foreground">Member Since</p>
              <p class="font-medium">{{ formatDate(delivery.created_at) }}</p>
            </div>
          </CardContent>
        </Card>

        <!-- Current Location -->
        <Card>
          <CardHeader>
            <CardTitle>Current Location</CardTitle>
            <CardDescription v-if="delivery.last_location_update">
              Last updated: {{ formatTime(delivery.last_location_update) }}
            </CardDescription>
          </CardHeader>
          <CardContent>
            <div v-if="delivery.current_latitude && delivery.current_longitude" class="space-y-4">
              <div class="bg-muted rounded-lg h-48 flex items-center justify-center">
                <p class="text-muted-foreground text-sm">
                  Map placeholder<br/>
                  Lat: {{ delivery.current_latitude }}<br/>
                  Lng: {{ delivery.current_longitude }}
                </p>
              </div>
            </div>
            <div v-else class="text-center py-8 text-muted-foreground">
              No location data available
            </div>
          </CardContent>
        </Card>

        <!-- Recent Activity -->
        <Card>
          <CardHeader>
            <CardTitle>Location History</CardTitle>
          </CardHeader>
          <CardContent>
            <div v-if="locationHistory.length > 0" class="space-y-3">
              <div 
                v-for="(location, index) in locationHistory.slice(0, 5)" 
                :key="index"
                class="flex items-start gap-3 pb-3 border-b border-border last:border-0"
              >
                <div class="w-2 h-2 rounded-full bg-primary mt-2"></div>
                <div class="flex-1">
                  <p class="text-sm font-medium">
                    {{ location.address || `${location.latitude}, ${location.longitude}` }}
                  </p>
                  <p class="text-xs text-muted-foreground">
                    {{ formatTime(location.recorded_at) }}
                  </p>
                </div>
              </div>
            </div>
            <div v-else class="text-center py-8 text-muted-foreground">
              No location history available
            </div>
          </CardContent>
        </Card>
      </div>

      <!-- Active Packages -->
      <Card class="mt-6">
        <CardHeader>
          <CardTitle>Assigned Packages</CardTitle>
          <CardDescription>Packages currently assigned to this delivery person</CardDescription>
        </CardHeader>
        <CardContent>
          <div v-if="packages.length > 0" class="overflow-x-auto">
            <table class="min-w-full divide-y divide-border">
              <thead class="bg-muted/50">
                <tr>
                  <th class="px-4 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Tracking #</th>
                  <th class="px-4 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Status</th>
                  <th class="px-4 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Recipient</th>
                  <th class="px-4 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Address</th>
                  <th class="px-4 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-border">
                <tr v-for="pkg in packages" :key="pkg.id">
                  <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                    {{ pkg.tracking_number }}
                  </td>
                  <td class="px-4 py-4 whitespace-nowrap">
                    <span 
                      class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                      :class="getPackageStatusClass(pkg.status)"
                    >
                      {{ pkg.status }}
                    </span>
                  </td>
                  <td class="px-4 py-4 whitespace-nowrap text-sm">{{ pkg.recipient_name }}</td>
                  <td class="px-4 py-4 text-sm max-w-xs truncate">{{ pkg.delivery_address }}</td>
                  <td class="px-4 py-4 whitespace-nowrap text-sm">
                    <Button 
                      v-if="pkg.status === 'in_transit'"
                      size="sm" 
                      variant="outline"
                      @click="router.post(route('companies.deliveries.packages.delivered', [company.id, delivery.id, pkg.id]))"
                    >
                      Mark Delivered
                    </Button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div v-else class="text-center py-8 text-muted-foreground">
            No packages currently assigned
          </div>
        </CardContent>
      </Card>
    </div>
  </AppSidebarLayout>
</template>
