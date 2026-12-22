<template>
    <AppLayout title="Usuarios y roles">
        <template #header>
            <h1 class="text-xl font-semibold text-gray-900">Usuarios y roles</h1>
        </template>

        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <div v-if="canCreateUser" class="mb-4 flex justify-end">
                <Link :href="route('users.create')" class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700 mb-4">
                    Crear usuario
                </Link>
            </div>

            <div class="overflow-x-auto rounded-lg shadow-md">
                <table class="min-w-full border-collapse bg-white">
                    <thead class="border-b-2 border-gray-300 bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">ID</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Nombre</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Email</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Roles</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="user in users.data" :key="user.id" class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-700">{{ user.id }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ user.name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ user.email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ user.roles.map((role) => role.name).join(', ') || 'Sin rol' }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex gap-2">
                                    <Link v-if="user.can_edit" :href="route('users.edit', user.id)" class="rounded-lg bg-yellow-500 px-4 py-2 font-semibold text-white transition hover:bg-yellow-600">
                                        Editar
                                    </Link>
                                    <button v-if="user.can_delete" type="button" @click="confirmDelete(user)" class="rounded-lg bg-red-600 px-4 py-2 font-semibold text-white transition hover:bg-red-700">
                                        Eliminar
                                    </button>
                                    <span v-if="!user.can_edit && !user.can_delete" class="text-gray-500">Sin acciones disponibles</span>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="users.data.length === 0">
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                No hay usuarios creados aún.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <nav v-if="users.last_page > 1" aria-label="Paginación de usuarios" class="mt-4 flex items-center gap-4">
                <Link v-if="users.prev_page_url" :href="users.prev_page_url" class="text-blue-600 hover:underline">Anterior</Link>
                <span class="text-sm text-gray-700">Página {{ users.current_page }} de {{ users.last_page }}</span>
                <Link v-if="users.next_page_url" :href="users.next_page_url" class="text-blue-600 hover:underline">Siguiente</Link>
            </nav>
        </div>
        <ConfirmationModal :show="showDeleteModal" @close="showDeleteModal = false">
            <template #title>Confirmar eliminación de usuario</template>
            <template #content>¿Estás seguro de que deseas eliminar a {{ userToDelete?.name }}?</template>
            <template #footer>
                <button type="button" class="rounded-lg bg-gray-200 px-4 py-2 font-semibold text-gray-800 hover:bg-gray-300" @click="showDeleteModal = false">
                    Cancelar
                </button>
                <button type="button" class="ml-3 rounded-lg bg-red-600 px-4 py-2 font-semibold text-white hover:bg-red-700 disabled:opacity-50" :disabled="deleting" @click="deleteUser">
                    Eliminar
                </button>
            </template>
        </ConfirmationModal>
    </AppLayout>
</template>

<script setup>
import AppLayout from "@/layouts/AppLayout.vue";
import ConfirmationModal from "@/components/ConfirmationModal.vue";
import { Link, router } from "@inertiajs/vue3";
import { ref } from "vue";

defineProps({
    users: {
        type: Object,
        required: true,
    },
    canCreateUser: {
        type: Boolean,
        required: true,
    },
});

const showDeleteModal = ref(false);
const userToDelete = ref(null);
const deleting = ref(false);

const confirmDelete = (user) => {
    userToDelete.value = user;
    showDeleteModal.value = true;
};

const deleteUser = () => {
    if (!userToDelete.value || deleting.value) return;

    deleting.value = true;
    router.delete(route('users.destroy', userToDelete.value.id), {
        onSuccess: () => { showDeleteModal.value = false; },
        onFinish: () => { deleting.value = false; },
    });
};
</script>
