<template>
    <AppLayout>
        <div class="py-6 px-4">
                <BackLink :href="route('courses.index')" />
            </div>
        <Form
            :action="route('courses.store')"
            method="post"
            class="mx-auto w-[calc(100%-2rem)] max-w-md py-6 px-4 mt-6 border rounded-lg"
            :transform="data => ({ ...data, level_ids: data.level_ids ?? [] })"
            :on-before="beforeCreateCourse"
            :on-finish="() => showCreateModal = false"
            :on-success="() => console.log('Curso creado correctamente')"
            :on-error="() => console.log('Error al crear el curso')"
            reset-on-success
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
                <p v-if="errors.name" class="mt-1 text-sm text-red-600">
                    {{ errors.name }}
                </p>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="description">
                    Descripción
                </label>
                <textarea
                    id="description"
                    name="description"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    maxlength="400"
                ></textarea>
                <p v-if="errors.description" class="mt-1 text-sm text-red-600">
                    {{ errors.description }}
                </p>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="category_id">
                    Categoría
                </label>
                <select
                    id="category_id"
                    name="category_id"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                >
                    <option value="">Sin categoría</option>
                    <option v-for="category in categories" :key="category.id" :value="category.id">
                        {{ category.name }}
                    </option>
                </select>
                <p v-if="errors.category_id" class="mt-1 text-sm text-red-600">
                    {{ errors.category_id }}
                </p>
            </div>
            <fieldset class="mb-4">
                <legend class="block text-gray-700 text-sm font-bold mb-2">Niveles</legend>
                <label v-for="level in levels" :key="level.id" class="block text-gray-700">
                    <input type="checkbox" name="level_ids[]" :value="level.id" />
                    {{ level.name }}
                </label>
                <template v-for="(error, field) in errors" :key="field">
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
                :disabled="processing || levels.length === 0"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
            >
                Crear
            </button>
            <BackLink :href="route('courses.index')" class="ml-3" />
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
                        @click="confirmCreateCourse(submit)"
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

import ConfirmationModal from "@/components/ConfirmationModal.vue";
import BackLink from "@/components/BackLink.vue";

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

let confirmed = false;

const beforeCreateCourse = () => {
    if (confirmed) {
        confirmed = false;
        return true;
    }

    showCreateModal.value = true;
    return false;
};

const confirmCreateCourse = (submit) => {
    confirmed = true;
    submit();
};
</script>

<style scoped></style>
