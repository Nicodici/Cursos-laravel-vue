<template>
    <AppLayout>
        <div class="py-6 px-4">
            <BackLink :href="route('categories.index')" />
        </div>
        <Form
            :action="route('categories.store')"
            method="post"
            class="mx-auto w-[calc(100%-2rem)] max-w-md py-6 px-4 mt-6 border rounded-lg"
            :on-before="beforeCreateCategory"
            :on-finish="() => (showCreateModal = false)"
            :on-success="() => console.log('Categoría creada correctamente')"
            :on-error="() => console.log('Error al crear la categoría')"
            reset-on-success
            v-slot="{ errors, processing, submit }"
        >
            <div class="mb-4">
                <label
                    class="block text-gray-700 text-sm font-bold mb-2"
                    for="name"
                >
                    Nombre
                </label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    minlength="5"
                    maxlength="100"
                    required
                />
                <p v-if="errors.name" class="mt-1 text-sm text-red-600">
                    {{ errors.name }}
                </p>
            </div>
            <div class="mb-4">
                <label
                    class="block text-gray-700 text-sm font-bold mb-2"
                    for="description"
                >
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
            <button
                type="submit"
                :disabled="processing"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
            >
                Crear
            </button>
            <BackLink :href="route('categories.index')" class="ml-3" />
            <ConfirmationModal
                :show="showCreateModal"
                @close="showCreateModal = false"
            >
                <template #title> Confirmar creación </template>
                <template #content>
                    ¿Estás seguro de que deseas crear esta categoría?
                </template>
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
                        @click="confirmCreateCategory(submit)"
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

const showCreateModal = ref(false);

let confirmed = false;

const beforeCreateCategory = () => {
    if (confirmed) {
        confirmed = false;
        return true;
    }

    showCreateModal.value = true;
    return false;
};

const confirmCreateCategory = (submit) => {
    confirmed = true;
    submit();
};
</script>

<style scoped></style>
