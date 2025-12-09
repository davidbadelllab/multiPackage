<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import type { User } from '../types/globals';
import AppSidebarLayout from '@/layouts/app/AppSidebarLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import {
  LineChart,
  BarChart,
  DoughnutChart,
} from '@/components/ui/charts';

interface Props {
  stats: {
    total_packages: number;
    delivered_packages: number;
    in_transit_packages: number;
    pending_packages: number;
    delivery_success_rate: number;
    average_delivery_time: string;
    total_companies: number;
    total_deliveries: number;
    total_branches: number;
  };
  delivery_trends: {
    labels: string[];
    datasets: {
      label: string;
      data: number[];
    }[];
  };
  company_performance: {
    labels: string[];
    datasets: {
      label: string;
      data: number[];
    }[];
  };
  delivery_by_region: {
    labels: string[];
    data: number[];
  };
  delivery_times: {
    labels: string[];
    datasets: {
      label: string;
      data: number[];
    }[];
  };
}

const props = defineProps<Props>();
const page = usePage<{ auth: { user: User } }>();
const user = computed(() => page.props.auth.user);

const getGreeting = () => {
  const hour = new Date().getHours();
  if (hour < 12) return 'Buenos días';
  if (hour < 19) return 'Buenas tardes';
  return 'Buenas noches';
};

const stats = [
  {
    name: 'Total Packages',
    value: props.stats.total_packages,
    change: '+4.75%',
    changeType: 'positive'
  },
  {
    name: 'Delivered',
    value: props.stats.delivered_packages,
    change: '+10.18%',
    changeType: 'positive'
  },
  {
    name: 'In Transit',
    value: props.stats.in_transit_packages,
    change: '-1.85%',
    changeType: 'negative'
  },
  {
    name: 'Pending',
    value: props.stats.pending_packages,
    change: '-0.75%',
    changeType: 'negative'
  },
  {
    name: 'Success Rate',
    value: `${props.stats.delivery_success_rate}%`,
    change: '+2.45%',
    changeType: 'positive'
  },
  {
    name: 'Avg Delivery Time',
    value: props.stats.average_delivery_time,
    change: '-12.5%',
    changeType: 'positive'
  },
  {
    name: 'Active Companies',
    value: props.stats.total_companies,
    change: '+8.24%',
    changeType: 'positive'
  },
  {
    name: 'Active Deliveries',
    value: props.stats.total_deliveries,
    change: '+6.35%',
    changeType: 'positive'
  }
];
</script>

<template>
  <AppSidebarLayout>
    <Head title="Dashboard" />

    <div class="container py-6">
      <!-- Welcome Message -->
      <div class="mb-8">
        <h1 class="text-2xl font-bold mb-2">{{ getGreeting() }}, {{ user.name }}</h1>
        <p class="text-muted-foreground">Bienvenido a tu panel de control</p>
      </div>
      <!-- Stats Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <Card v-for="stat in stats" :key="stat.name">
          <CardHeader>
            <CardTitle class="text-sm font-medium text-muted-foreground">
              {{ stat.name }}
            </CardTitle>
          </CardHeader>
          <CardContent>
            <div class="text-2xl font-bold">{{ stat.value }}</div>
            <p class="text-xs mt-2" :class="stat.changeType === 'positive' ? 'text-success' : 'text-destructive'">
              {{ stat.change }} from last month
            </p>
          </CardContent>
        </Card>
      </div>

      <!-- Charts Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Delivery Trends -->
        <Card>
          <CardHeader>
            <CardTitle>Delivery Trends</CardTitle>
          </CardHeader>
          <CardContent>
            <LineChart
              :data="delivery_trends"
              :options="{
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                  legend: {
                    position: 'top',
                    labels: {
                      usePointStyle: true,
                      padding: 20
                    }
                  }
                },
                scales: {
                  y: {
                    beginAtZero: true,
                    grid: {
                      display: true,
                      color: 'rgba(var(--muted), 0.1)'
                    },
                    ticks: {
                      color: 'rgb(var(--muted-foreground))'
                    }
                  },
                  x: {
                    grid: {
                      display: false
                    },
                    ticks: {
                      color: 'rgb(var(--muted-foreground))'
                    }
                  }
                },
                elements: {
                  line: {
                    tension: 0.4
                  },
                  point: {
                    radius: 4,
                    hoverRadius: 6
                  }
                }
              }"
              class="h-[300px]"
            />
          </CardContent>
        </Card>

        <!-- Company Performance -->
        <Card>
          <CardHeader>
            <CardTitle>Company Performance</CardTitle>
          </CardHeader>
          <CardContent>
            <BarChart
              :data="company_performance"
              :options="{
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                  legend: {
                    position: 'top',
                    labels: {
                      usePointStyle: true,
                      padding: 20
                    }
                  }
                },
                scales: {
                  y: {
                    beginAtZero: true,
                    grid: {
                      display: true,
                      color: 'rgba(var(--muted), 0.1)'
                    },
                    ticks: {
                      color: 'rgb(var(--muted-foreground))'
                    }
                  },
                  x: {
                    grid: {
                      display: false
                    },
                    ticks: {
                      color: 'rgb(var(--muted-foreground))'
                    }
                  }
                },
                animation: {
                  duration: 1000,
                  easing: 'easeInOutQuart'
                }
              }"
              class="h-[300px]"
            />
          </CardContent>
        </Card>

        <!-- Delivery by Region -->
        <Card>
          <CardHeader>
            <CardTitle>Delivery by Region</CardTitle>
          </CardHeader>
          <CardContent>
            <DoughnutChart
              :data="{
                labels: delivery_by_region.labels,
                datasets: [{
                  data: delivery_by_region.data,
                  backgroundColor: [
                    'rgba(var(--primary), 0.2)',
                    'rgba(var(--success), 0.2)',
                    'rgba(var(--warning), 0.2)',
                    'rgba(var(--info), 0.2)'
                  ],
                  borderColor: [
                    'rgb(var(--primary))',
                    'rgb(var(--success))',
                    'rgb(var(--warning))',
                    'rgb(var(--info))'
                  ]
                }]
              }"
              :options="{
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                  legend: {
                    position: 'right',
                    labels: {
                      usePointStyle: true,
                      padding: 20,
                      color: 'rgb(var(--muted-foreground))'
                    }
                  }
                },
                animation: {
                  animateRotate: true,
                  animateScale: true
                },
                cutout: '70%'
              }"
              class="h-[300px]"
            />
          </CardContent>
        </Card>

        <!-- Delivery Times -->
        <Card>
          <CardHeader>
            <CardTitle>Delivery Times</CardTitle>
          </CardHeader>
          <CardContent>
            <BarChart
              :data="delivery_times"
              :options="{
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                  legend: {
                    position: 'top',
                    labels: {
                      usePointStyle: true,
                      padding: 20
                    }
                  }
                },
                scales: {
                  y: {
                    beginAtZero: true,
                    grid: {
                      display: true,
                      color: 'rgba(var(--muted), 0.1)'
                    },
                    ticks: {
                      color: 'rgb(var(--muted-foreground))'
                    },
                    title: {
                      display: true,
                      text: 'Average Time (hours)',
                      color: 'rgb(var(--muted-foreground))',
                      padding: { top: 10, bottom: 10 }
                    }
                  },
                  x: {
                    grid: {
                      display: false
                    },
                    ticks: {
                      color: 'rgb(var(--muted-foreground))'
                    }
                  }
                },
                animation: {
                  duration: 1000,
                  easing: 'easeInOutQuart'
                }
              }"
              class="h-[300px]"
            />
          </CardContent>
        </Card>
      </div>
    </div>
  </AppSidebarLayout>
</template>
