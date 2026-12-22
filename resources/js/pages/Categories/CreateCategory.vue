<template>
    <AppLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-gray-900">Crear Categoría</h1>
        </template>
        <form
            class="mx-auto max-w-lg py-6 px-4 mt-6 border rounded-lg"
            @submit.prevent="createCategory"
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
                <label class="block text-gray-700 text-sm font-bold mb-2" for="description">
                    Descripción
                </label>
                <textarea
                    id="description"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    maxlength="400"
                    v-model="form.description"
                ></textarea>
                <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">
                    {{ form.errors.description }}
                </p>
            </div>
            <button @click="createCategory"
                type="submit"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
            >
                Crear
            </button>
        </form>
        <ConfirmationModal :show="showCreateModal" @close="showCreateModal = false">
            <template #title> Confirmar creación </template>
            <template #content> ¿Estás seguro de que deseas crear este curso? </template>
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
                    @click="confirmCreateCategory"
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

const showCreateModal = ref(false);

const form = useForm({
    name: "",
    description: ""
});

const createCategory = () => {
    showCreateModal.value = true;
};

const confirmCreateCategory = () => {
    form.post(route("categories.store"), {
        onFinish: () => {
            showCreateModal.value = false;
        },
    });
};
</script>

<style scoped></style>
