<script setup lang="ts">
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Form } from '@/components/ui/form';

interface Props {
  company: {
    id: number;
    name: string;
  };
}

const props = defineProps<Props>();

const form = useForm({
  name: '',
  address: '',
  phone: '',
  email: '',
  latitude: '',
  longitude: '',
  manager_name: '',
  manager_phone: '',
  opening_time: '',
  closing_time: '',
});

const submit = () => {
  form.post(route('companies.branches.store', props.company.id));
};
</script>

<template>
  <AppLayout>
    <Head title="Create Branch" />

    <div class="container py-6">
      <div class="flex items-center justify-between mb-6">
        <Heading>Create New Branch</Heading>
      </div>

      <div class="max-w-2xl bg-white shadow rounded-lg p-6">
        <Form @submit.prevent="submit" class="space-y-6">
          <div>
            <Label for="name">Branch Name</Label>
            <Input 
              id="name"
              v-model="form.name" 
              type="text" 
              placeholder="Enter branch name" 
              :error="form.errors.name"
            />
          </div>

          <div>
            <Label for="address">Address</Label>
            <Input 
              id="address"
              v-model="form.address" 
              type="text" 
              placeholder="Enter branch address"
              :error="form.errors.address"
            />
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <Label for="phone">Phone</Label>
              <Input 
                id="phone"
                v-model="form.phone" 
                type="tel" 
                placeholder="Enter phone number"
                :error="form.errors.phone"
              />
            </div>

            <div>
              <Label for="email">Email</Label>
              <Input 
                id="email"
                v-model="form.email" 
                type="email" 
                placeholder="Enter email address"
                :error="form.errors.email"
              />
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <Label for="latitude">Latitude</Label>
              <Input 
                id="latitude"
                v-model="form.latitude" 
                type="number" 
                step="any" 
                placeholder="Enter latitude"
                :error="form.errors.latitude"
              />
            </div>

            <div>
              <Label for="longitude">Longitude</Label>
              <Input 
                id="longitude"
                v-model="form.longitude" 
                type="number" 
                step="any" 
                placeholder="Enter longitude"
                :error="form.errors.longitude"
              />
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <Label for="manager_name">Manager Name</Label>
              <Input 
                id="manager_name"
                v-model="form.manager_name" 
                type="text" 
                placeholder="Enter manager name"
                :error="form.errors.manager_name"
              />
            </div>

            <div>
              <Label for="manager_phone">Manager Phone</Label>
              <Input 
                id="manager_phone"
                v-model="form.manager_phone" 
                type="tel" 
                placeholder="Enter manager phone"
                :error="form.errors.manager_phone"
              />
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <Label for="opening_time">Opening Time</Label>
              <Input 
                id="opening_time"
                v-model="form.opening_time" 
                type="time"
                :error="form.errors.opening_time"
              />
            </div>

            <div>
              <Label for="closing_time">Closing Time</Label>
              <Input 
                id="closing_time"
                v-model="form.closing_time" 
                type="time"
                :error="form.errors.closing_time"
              />
            </div>
          </div>

          <div class="flex justify-end">
            <Button type="submit" :disabled="form.processing">
              Create Branch
            </Button>
          </div>
        </Form>
      </div>
    </div>
  </AppLayout>
</template>
