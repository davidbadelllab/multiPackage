<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { Bell } from 'lucide-vue-next';
import { Button } from './ui/button';
import { DropdownMenu, DropdownMenuContent, DropdownMenuTrigger } from './ui/dropdown-menu';

interface Notification {
  id: number;
  title: string;
  message: string;
  category: string;
  data: any;
  read_at: string | null;
  created_at: string;
}

const notifications = ref<Notification[]>([]);
const unreadCount = ref(0);

const fetchNotifications = async () => {
  try {
    const response = await fetch('/api/notifications');
    const data = await response.json();
    notifications.value = data.notifications;
    unreadCount.value = data.unread_count;
  } catch (error) {
    console.error('Error fetching notifications:', error);
  }
};

const markAsRead = async (id: number) => {
  try {
    await fetch('/notifications/mark-as-read', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
      },
      body: JSON.stringify({ notifications: [id] }),
    });
    
    // Update local state
    const notification = notifications.value.find(n => n.id === id);
    if (notification && !notification.read_at) {
      notification.read_at = new Date().toISOString();
      unreadCount.value--;
    }
  } catch (error) {
    console.error('Error marking notification as read:', error);
  }
};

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

const page = usePage();

const viewAll = () => {
  router.visit('/notifications');
};

onMounted(() => {
  fetchNotifications();
  // Poll for new notifications every minute
  setInterval(fetchNotifications, 60000);
});
</script>

<template>
  <DropdownMenu>
    <DropdownMenuTrigger :as-child="true">
      <Button variant="ghost" size="icon" class="relative h-9 w-9">
        <Bell class="h-5 w-5" />
        <span
          v-if="unreadCount > 0"
          class="absolute -right-1 -top-1 flex h-5 min-w-[20px] items-center justify-center rounded-full bg-red-500 px-1 text-xs font-medium text-white"
        >
          {{ unreadCount }}
        </span>
      </Button>
    </DropdownMenuTrigger>
    <DropdownMenuContent align="end" class="w-80">
      <div class="flex items-center justify-between border-b px-4 py-3">
        <h2 class="font-semibold">Notificaciones</h2>
        <Button v-if="unreadCount > 0" variant="ghost" size="sm" @click="viewAll">
          Ver todas
        </Button>
      </div>
      <div class="max-h-96 overflow-y-auto">
        <div v-if="notifications.length === 0" class="p-4 text-center text-sm text-gray-500">
          No hay notificaciones
        </div>
        <div
          v-for="notification in notifications"
          :key="notification.id"
          class="border-b px-4 py-3 transition-colors hover:bg-accent"
          :class="{ 'bg-accent/50': !notification.read_at }"
          @click="markAsRead(notification.id)"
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
    </DropdownMenuContent>
  </DropdownMenu>
</template>
