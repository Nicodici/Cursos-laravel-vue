<template>
    <AppLayout>
        <Form
            ref="userForm"
            :action="route('users.store')"
            method="post"
            class="mx-auto max-w-lg py-6 px-4 mt-6 border rounded-lg"
            :on-before="beforeCreateUser"
            :on-finish="finishCreateUser"
            :on-success="() => console.log('Usuario creado correctamente')"
            :on-error="() => console.log('Error al crear el usuario')"
            v-slot="{ errors, processing, submit }"
        >
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="name">
                    Nombre
                </label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    maxlength="150"
                    required
                />
                <InputError class="mt-1" :message="errors.name" />
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                    Email
                </label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    maxlength="150"
                    required
                />
                <InputError class="mt-1" :message="errors.email" />
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="password">
                    Contraseña inicial
                </label>
                <div class="relative">
                    <input
                        id="password"
                        name="password"
                        :type="showPassword ? 'text' : 'password'"
                        autocomplete="new-password"
                        required
                        class="shadow appearance-none border rounded w-full py-2 pl-3 pr-10 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    />
                    <button
                        type="button"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-500"
                        :aria-label="showPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                        aria-controls="password"
                        @click="showPassword = !showPassword"
                    >
                        <EyeOff v-if="showPassword" class="size-4" aria-hidden="true" />
                        <Eye v-else class="size-4" aria-hidden="true" />
                    </button>
                </div>
                <InputError class="mt-1" :message="errors.password" />
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="password_confirmation">
                    Confirmar contraseña
                </label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    required
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                />
                <InputError class="mt-1" :message="errors.password_confirmation" />
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="role_id">
                    Rol asignado
                </label>
                <select
                    id="role_id"
                    name="role_id"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                >
                    <option value="">Sin rol</option>
                    <option v-for="role in roles" :key="role.id" :value="role.id">
                        {{ role.name }}
                    </option>
                </select>
                <InputError class="mt-1" :message="errors.role_id" />
            </div>
            <button
                type="submit"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
            >
                Crear
            </button>
            <BackLink :href="route('users.index')" class="ml-3" />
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
                        @click="confirmCreateUser(submit)"
                        :disabled="processing"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                    >
                        Confirmar
                    </button>
                </template>
            </ConfirmationModal>
        </Form>
    </AppLayout>
</template>

<script setup>
import AppLayout from "@/layouts/AppLayout.vue";
import { ref } from "vue";
import { Form } from "@inertiajs/vue3";
import { Eye, EyeOff } from "@lucide/vue";

import ConfirmationModal from "@/components/ConfirmationModal.vue";
import BackLink from "@/components/BackLink.vue";
import InputError from "@/components/InputError.vue";

defineProps({
    roles: {
        type: Array,
        required: true,
    },
});

const showCreateModal = ref(false);
const showPassword = ref(false);
const userForm = ref(null);

let confirmed = false;

const beforeCreateUser = () => {
    if (confirmed) {
        confirmed = false;
        return true;
    }

    showCreateModal.value = true;
    return false;
};

const confirmCreateUser = (submit) => {
    confirmed = true;
    submit();
};

const finishCreateUser = () => {
    showCreateModal.value = false;
    userForm.value?.reset("password", "password_confirmation");
};
</script>

<style scoped></style>

