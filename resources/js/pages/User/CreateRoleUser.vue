<template>
    <AppLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-gray-900">Crear un usuario y asignar su rol</h1>
        </template>
        <form
            class="mx-auto max-w-lg py-6 px-4 mt-6 border rounded-lg"
            @submit.prevent="createUser"
        >
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="name">
                    Nombre
                </label>
                <input
                    id="name"
                    type="text"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    maxlength="150"
                    required
                    v-model="form.name"
                />
                <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">
                    {{ form.errors.name }}
                </p>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                    Email
                </label>
                <input
                    id="email"
                    type="email"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    maxlength="150"
                    required
                    v-model="form.email"
                />
                <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">
                    {{ form.errors.email }}
                </p>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="password">
                    Contraseña inicial
                </label>
                <input
                    id="password"
                    v-model="form.password"
                    type="password"
                    autocomplete="new-password"
                    required
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                />
                <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">
                    {{ form.errors.password }}
                </p>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="password_confirmation">
                    Confirmar contraseña
                </label>
                <input
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    required
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                />
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="role_id">
                    Rol asignado
                </label>
                <select
                    id="role_id"
                    v-model="form.role_id"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                >
                    <option value="">Sin rol</option>
                    <option v-for="role in roles" :key="role.id" :value="role.id">
                        {{ role.name }}
                    </option>
                </select>
                <p v-if="form.errors.role_id" class="mt-1 text-sm text-red-600">
                    {{ form.errors.role_id }}
                </p>
            </div>
            <button
                type="submit"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
            >
                Crear
            </button>
        </form>
        <ConfirmationModal :show="showCreateModal" @close="showCreateModal = false">
            <template #title> Confirmar creación </template>
            <template #content> ¿Estás seguro de que deseas crear este usuario? </template>
            <template #footer>
                <button
                    type="button"
                    @click="showCreateModal = false"
                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                >
                    Cancelar
                </button>
                <button
                    type="button"
                    @click="confirmCreateUser"
                    :disabled="form.processing"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                >
                    Confirmar
                </button>
            </template>
        </ConfirmationModal>
    </AppLayout>
</template>

<script setup>
import AppLayout from "@/layouts/AppLayout.vue";
import { ref } from "vue";
import { useForm } from "@inertiajs/vue3";

import ConfirmationModal from "@/components/ConfirmationModal.vue";

defineProps({
    roles: {
        type: Array,
        required: true,
    },
});

const showCreateModal = ref(false);

const form = useForm({
    name: "",
    email: "",
    role_id: "",
    password: "",
    password_confirmation: "",
});

const createUser = () => {
    showCreateModal.value = true;
};

const confirmCreateUser = () => {
    form.post(route("users.store"), {
        onFinish: () => {
            showCreateModal.value = false;
            form.reset("password", "password_confirmation");
        },
    });
};
</script>

<style scoped></style>

