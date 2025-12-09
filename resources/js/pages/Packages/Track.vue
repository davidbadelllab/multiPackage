<script setup lang="ts">
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLogo from '@/components/AppLogo.vue';

interface Location {
  latitude: number;
  longitude: number;
  recorded_at: string;
  address: string | null;
  status: string;
}

interface PackageResult {
  tracking_number: string;
  status: string;
  recipient_name: string;
  delivery_address: string;
  estimated_delivery: string | null;
  current_location: Location | null;
  location_history: Location[];
}

interface Props {
  package?: PackageResult;
  error?: string;
}

const props = defineProps<Props>();

const form = useForm({
  tracking_code: '',
});

const submit = () => {
  form.post(route('track.show'), {
    preserveScroll: true,
  });
};

const getStatusClass = (status: string) => {
  const classes: Record<string, string> = {
    delivered: 'bg-success/20 text-success border-success',
    in_transit: 'bg-warning/20 text-warning border-warning',
    pending: 'bg-info/20 text-info border-info',
    failed: 'bg-destructive/20 text-destructive border-destructive',
    returned: 'bg-muted text-muted-foreground border-muted',
  };
  return classes[status] || 'bg-muted text-muted-foreground border-muted';
};

const getStatusLabel = (status: string) => {
  const labels: Record<string, string> = {
    delivered: 'Delivered',
    in_transit: 'In Transit',
    pending: 'Pending',
    failed: 'Delivery Failed',
    returned: 'Returned',
  };
  return labels[status] || status;
};

const formatDateTime = (date: string) => {
  return new Date(date).toLocaleString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  });
};

const formatDate = (date: string) => {
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  });
};
</script>

<template>
  <div class="min-h-screen bg-background">
    <Head title="Track Your Package" />
    
    <!-- Header -->
    <header class="border-b bg-card">
      <div class="container mx-auto px-4 py-4">
        <div class="flex items-center justify-between">
          <AppLogo />
          <a href="/" class="text-sm text-muted-foreground hover:text-primary">
            Back to Home
          </a>
        </div>
      </div>
    </header>

    <main class="container mx-auto px-4 py-8">
      <!-- Search Form -->
      <div class="max-w-2xl mx-auto mb-8">
        <Card>
          <CardHeader class="text-center">
            <CardTitle class="text-2xl">Track Your Package</CardTitle>
            <CardDescription>
              Enter your tracking number to see the current status and location of your package
            </CardDescription>
          </CardHeader>
          <CardContent>
            <form @submit.prevent="submit" class="flex gap-4">
              <div class="flex-1">
                <Label for="tracking_code" class="sr-only">Tracking Number</Label>
                <Input
                  id="tracking_code"
                  v-model="form.tracking_code"
                  placeholder="Enter tracking number (e.g., ABC123XYZ456)"
                  class="w-full"
                  :disabled="form.processing"
                />
              </div>
              <Button type="submit" :disabled="form.processing || !form.tracking_code">
                <span v-if="form.processing">Searching...</span>
                <span v-else>Track</span>
              </Button>
            </form>
          </CardContent>
        </Card>
      </div>

      <!-- Error Message -->
      <div v-if="error" class="max-w-2xl mx-auto mb-8">
        <Card class="border-destructive">
          <CardContent class="pt-6">
            <div class="flex items-center gap-3 text-destructive">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
              </svg>
              <p>{{ error }}</p>
            </div>
          </CardContent>
        </Card>
      </div>

      <!-- Package Result -->
      <div v-if="package" class="max-w-4xl mx-auto space-y-6">
        <!-- Status Card -->
        <Card>
          <CardHeader>
            <div class="flex items-start justify-between">
              <div>
                <CardDescription>Tracking Number</CardDescription>
                <CardTitle class="text-xl font-mono">{{ package.tracking_number }}</CardTitle>
              </div>
              <span 
                class="px-3 py-1 text-sm font-semibold rounded-full border"
                :class="getStatusClass(package.status)"
              >
                {{ getStatusLabel(package.status) }}
              </span>
            </div>
          </CardHeader>
          <CardContent>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <p class="text-sm text-muted-foreground">Recipient</p>
                <p class="font-medium">{{ package.recipient_name }}</p>
              </div>
              <div>
                <p class="text-sm text-muted-foreground">Delivery Address</p>
                <p class="font-medium">{{ package.delivery_address }}</p>
              </div>
              <div v-if="package.estimated_delivery">
                <p class="text-sm text-muted-foreground">Estimated Delivery</p>
                <p class="font-medium">{{ formatDate(package.estimated_delivery) }}</p>
              </div>
              <div v-if="package.current_location">
                <p class="text-sm text-muted-foreground">Current Location</p>
                <p class="font-medium">{{ package.current_location.address || 'Location updating...' }}</p>
              </div>
            </div>
          </CardContent>
        </Card>

        <!-- Tracking Timeline -->
        <Card>
          <CardHeader>
            <CardTitle>Tracking History</CardTitle>
            <CardDescription>Complete journey of your package</CardDescription>
          </CardHeader>
          <CardContent>
            <div v-if="package.location_history && package.location_history.length > 0" class="relative">
              <!-- Timeline line -->
              <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-border"></div>
              
              <!-- Timeline items -->
              <div class="space-y-6">
                <div 
                  v-for="(location, index) in package.location_history" 
                  :key="index"
                  class="relative flex gap-4"
                >
                  <!-- Dot -->
                  <div 
                    class="relative z-10 w-8 h-8 rounded-full flex items-center justify-center"
                    :class="index === 0 ? 'bg-primary text-primary-foreground' : 'bg-muted'"
                  >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                  </div>
                  
                  <!-- Content -->
                  <div class="flex-1 pb-2">
                    <div class="flex items-start justify-between">
                      <div>
                        <p class="font-medium">{{ location.address || 'Location recorded' }}</p>
                        <p class="text-sm text-muted-foreground">
                          {{ getStatusLabel(location.status) }}
                        </p>
                      </div>
                      <p class="text-sm text-muted-foreground whitespace-nowrap">
                        {{ formatDateTime(location.recorded_at) }}
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <div v-else class="text-center py-8 text-muted-foreground">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
              </svg>
              <p>No tracking history available yet</p>
            </div>
          </CardContent>
        </Card>

        <!-- Help Section -->
        <Card>
          <CardContent class="pt-6">
            <div class="flex items-start gap-4">
              <div class="p-2 bg-primary/10 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <div>
                <h4 class="font-medium">Need Help?</h4>
                <p class="text-sm text-muted-foreground mt-1">
                  If you have questions about your delivery, please contact our support team or the sender for more information.
                </p>
              </div>
            </div>
          </CardContent>
        </Card>
      </div>

      <!-- No Search Yet -->
      <div v-if="!package && !error" class="max-w-2xl mx-auto text-center text-muted-foreground py-12">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto mb-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
        </svg>
        <h3 class="text-lg font-medium text-foreground mb-2">Track any package</h3>
        <p>Enter your tracking number above to get real-time updates on your delivery</p>
      </div>
    </main>

    <!-- Footer -->
    <footer class="border-t mt-auto py-6">
      <div class="container mx-auto px-4 text-center text-sm text-muted-foreground">
        <p>&copy; {{ new Date().getFullYear() }} MultiPackage. All rights reserved.</p>
      </div>
    </footer>
  </div>
</template>
