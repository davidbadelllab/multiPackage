<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppSidebarLayout from '@/layouts/app/AppSidebarLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';

interface Props {
  notifications: {
    data: Array<{
      id: number;
      title: string;
      message: string;
      category: string;
      data: any;
      read_at: string | null;
      created_at: string;
    }>;
    meta: {
      current_page: number;
      last_page: number;
      per_page: number;
      total: number;
    };
  };
  filters: {
    type?: string;
    category?: string;
    status?: string;
  };
}

const props = defineProps<Props>();

const formatTime = (date: string) => {
  const now = new Date();
  const notificationDate = new Date(date);
  const diffInHours = Math.floor((now.getTime() - notificationDate.getTime()) / (1000 * 60 * 60));
  
  if (diffInHours < 1) {
    const diffInMinutes = Math.floor((now.getTime() - notificationDate.getTime()) / (1000 * 60));
    return `Hace ${diffInMinutes} minutos`;
  } else if (diffInHours < 24) {
    return `Hace ${diffInHours} hora${diffInHours > 1 ? 's' : ''}`;
  } else {
    const diffInDays = Math.floor(diffInHours / 24);
    return `Hace ${diffInDays} día${diffInDays > 1 ? 's' : ''}`;
  }
};
</script>

<template>
  <AppSidebarLayout>
    <Head title="Notificaciones" />

    <div class="container py-6">
      <div class="mb-6">
        <h1 class="text-2xl font-bold">Notificaciones</h1>
        <p class="text-muted-foreground">Todas tus notificaciones en un solo lugar</p>
      </div>

      <Card>
        <CardHeader>
          <CardTitle>Historial de Notificaciones</CardTitle>
        </CardHeader>
        <CardContent>
          <div class="space-y-4">
            <div v-if="notifications.data.length === 0" class="p-4 text-center text-sm text-gray-500">
              No hay notificaciones
            </div>
            <div
              v-for="notification in notifications.data"
              :key="notification.id"
              class="border-b px-4 py-3 transition-colors hover:bg-accent"
              :class="{ 'bg-accent/50': !notification.read_at }"
            >
              <div class="flex items-start gap-3">
                <div class="flex-1">
                  <p class="text-sm font-medium" :class="{ 'text-primary': !notification.read_at }">
                    {{ notification.title }}
                  </p>
                  <p class="mt-1 text-sm text-muted-foreground">{{ notification.message }}</p>
                  <p class="mt-1 text-xs text-muted-foreground">{{ formatTime(notification.created_at) }}</p>
                </div>
              </div>
            </div>
          </div>
        </CardContent>
      </Card>
    </div>
  </AppSidebarLayout>
</template>
