<template>
    <AppLayout>
        <!-- Seccion de boton para crear un curso -->
        <div class="py-6 px-4 d-flex items-center gap-3">
            <BackLink :href="route('dashboard')" class="mr-3" />
            <!-- Boton que llama al coursecontroller, function create -->
            <Link
                :href="route('courses.create')"
                class="inline-block px-6 py-2 bg-slate-800 hover:bg-blue-900 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition duration-200 ease-in-out"
            >
                Crear curso
            </Link>
        </div>

        <!-- Seccion para listar los cursos -->
        <div class="py-6 px-4">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                Cursos Creados
            </h2>

            <div class="overflow-x-auto shadow-md rounded-lg">
                <table class="min-w-full bg-white border-collapse">
                    <thead class="bg-gray-800 border-b-2 border-gray-200">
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
                            v-for="course in courses.data"
                            :key="course.id"
                            class="border-b border-gray-200 hover:bg-gray-50 transition"
                        >
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ course.id }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ course.name }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ course.description || "-" }}
                            </td>
                            <td class="px-6 py-4 text-sm space-x-2 flex">
                                <Link
                                    :href="
                                        route('courses.edit', {
                                            course: course.id,
                                        })
                                    "
                                    class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-lg transition"
                                >
                                    Editar
                                </Link>
                                <button
                                    @click.prevent="confirmDelete(course.id)"
                                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition"
                                >
                                    Eliminar
                                </button>

                            </td>
                        </tr>
                        <tr v-if="!courses.data || courses.data.length === 0">
                            <td
                                colspan="4"
                                class="px-6 py-8 text-center text-gray-500"
                            >
                                No hay cursos creados aún.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <Pagination :paginator="courses" label="Paginación de cursos" />
        </div>
        <ConfirmationModal :show="showDeleteModal" @close="showDeleteModal = false">
            <template #title>Confirmar eliminación</template>
            <template #content>
                ¿Estás seguro de que deseas eliminar este curso?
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
                    @click="deleteCourse"
                >
                    Eliminar
                </button>
            </template>
        </ConfirmationModal>
    </AppLayout>
</template>

<script setup>
import ConfirmationModal from "@/components/ConfirmationModal.vue";
import BackLink from "@/components/BackLink.vue";
import Pagination from "@/components/Pagination.vue";
import AppLayout from "@/layouts/AppLayout.vue";
import { Link, router } from "@inertiajs/vue3";
import SecondaryButton from "@/components/SecondaryButton.vue";
defineOptions({
    name: "CoursesIndex",
});
import { ref } from "vue";

defineProps({
    courses: {
        type: Object,
        required: true,
    },
});

const showDeleteModal = ref(false);
const courseToDelete = ref(null);

const confirmDelete = (courseId) => {
    courseToDelete.value = courseId;
    showDeleteModal.value = true;
};

const deleteCourse = () => {
    if (courseToDelete.value === null) return;

    router.delete(route("courses.destroy", { course: courseToDelete.value }), {
        onFinish: () => {
            showDeleteModal.value = false;
            courseToDelete.value = null;
        },
    });
};
</script>
<style scoped></style>
