<template>
    <AppLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-gray-900">Crear Curso</h1>
        </template>
        <form
            class="mx-auto max-w-lg py-6 px-4 mt-6 border rounded-lg"
            @submit.prevent="createCourse"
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
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="category_id">
                    Categoría
                </label>
                <select
                    id="category_id"
                    v-model="form.category_id"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                >
                    <option value="">Sin categoría</option>
                    <option v-for="category in categories" :key="category.id" :value="category.id">
                        {{ category.name }}
                    </option>
                </select>
                <p v-if="form.errors.category_id" class="mt-1 text-sm text-red-600">
                    {{ form.errors.category_id }}
                </p>
            </div>
            <fieldset class="mb-4">
                <legend class="block text-gray-700 text-sm font-bold mb-2">Niveles</legend>
                <label v-for="level in levels" :key="level.id" class="block text-gray-700">
                    <input type="checkbox" v-model="form.level_ids" :value="level.id" />
                    {{ level.name }}
                </label>
                <template v-for="(error, field) in form.errors" :key="field">
                    <p
                        v-if="field === 'level_ids' || field.startsWith('level_ids.')"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ error }}
                    </p>
                </template>
                <p v-if="levels.length === 0" class="mt-1 text-sm text-red-600">
                    No hay niveles disponibles.
                </p>
            </fieldset>
            <button
                type="submit"
                :disabled="form.processing || levels.length === 0"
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
                    @click="confirmCreateCourse"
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
    levels: {
        type: Array,
        required: true,
    },
    categories: {
        type: Array,
        required: true,
    },
});

const showCreateModal = ref(false);

const form = useForm({
    name: "",
    description: "",
    category_id: "",
    level_ids: [],
});

const createCourse = () => {
    showCreateModal.value = true;
};

const confirmCreateCourse = () => {
    form.post(route("courses.store"), {
        onFinish: () => {
            showCreateModal.value = false;
        },
    });
};
</script>

<style scoped></style>
