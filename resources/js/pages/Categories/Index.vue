<template>
    <AppLayout>
        <!-- Seccion de boton para crear una categoria -->
        <div class="py-6 px-4 d-flex items-center gap-3">
            <BackLink :href="route('dashboard')" class="mr-3" />
            <!-- Boton que llama al categorycontroller, function create -->
            <Link
                :href="route('categories.create')"
                class="inline-block px-6 py-2 bg-slate-800 hover:bg-blue-800 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition duration-200 ease-in-out"
            >
                Crear Categoría
            </Link>
        </div>

        <!-- Seccion para listar las categorias -->
        <div class="py-6 px-4">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                Categorías Creadas
            </h2>

            <div class="overflow-x-auto shadow-md rounded-lg">
                <table class="min-w-full bg-white border-collapse">
                    <thead class="bg-gray-800 border-b-2 border-gray-00">
                        <tr>
                            <th
                                class="px-6 py-3 text-left text-sm font-semibold text-white"
                            >
                                ID
                            </th>
                            <th
                                class="px-6 py-3 text-left text-sm font-semibold text-white"
                            >
                                Nombre
                            </th>
                            <th
                                class="px-6 py-3 text-left text-sm font-semibold text-white"
                            >
                                Descripción
                            </th>
                            <th
                                class="w-px whitespace-nowrap px-6 text-left text-sm font-semibold text-white"
                            >
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="category in categories.data"
                            :key="category.id"
                            class="border-b border-gray-200 hover:bg-gray-50 transition"
                        >
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ category.id }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ category.name }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ category.description || "-" }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div
                                    class="flex justify-end gap-2 whitespace-nowrap"
                                >
                                    <Link
                                        :href="
                                            route('categories.edit', {
                                                category: category.id,
                                            })
                                        "
                                        class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-lg transition"
                                    >
                                        Editar
                                    </Link>
                                    <button
                                        @click.prevent="
                                            confirmDelete(category.id)
                                        "
                                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition"
                                    >
                                        Eliminar
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr
                            v-if="
                                !categories.data || categories.data.length === 0
                            "
                        >
                            <td
                                colspan="4"
                                class="px-6 py-8 text-center text-gray-500"
                            >
                                No hay categorías creadas aún.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <Pagination
                :paginator="categories"
                label="Paginación de categorías"
            />
        </div>
        <ConfirmationModal
            :show="showDeleteModal"
            @close="showDeleteModal = false"
        >
            <template #title>Confirmar eliminación</template>
            <template #content>
                ¿Estás seguro de que deseas eliminar esta categoría?
            </template>
            <template #footer>
                <button
                    type="button"
                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-lg transition"
                    @click="showDeleteModal = false"
                >
                    Cancelar
                </button>
                <button
                    type="button"
                    class="ml-3 px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition"
                    @click="deleteCategory"
                >
                    Eliminar
                </button>
            </template>
        </ConfirmationModal>
    </AppLayout>
</template>

<script setup>
import AppLayout from "@/layouts/AppLayout.vue";
import BackLink from "@/components/BackLink.vue";
import ConfirmationModal from "@/components/ConfirmationModal.vue";
import Pagination from "@/components/Pagination.vue";

import { ref } from "vue";
defineOptions({
    name: "CategoriesIndex",
});
import { Link, router } from "@inertiajs/vue3";

defineProps({
    categories: {
        type: Object,
        default: () => ({
            data: [],
        }),
    },
});

const showDeleteModal = ref(false);
const categoryToDelete = ref(null);

const confirmDelete = (categoryId) => {
    categoryToDelete.value = categoryId;
    showDeleteModal.value = true;
};

const deleteCategory = () => {
    if (categoryToDelete.value === null) return;

    router.delete(
        route("categories.destroy", { category: categoryToDelete.value }),
        {
            onFinish: () => {
                showDeleteModal.value = false;
                categoryToDelete.value = null;
            },
        },
    );
};
</script>
<style scoped></style>
