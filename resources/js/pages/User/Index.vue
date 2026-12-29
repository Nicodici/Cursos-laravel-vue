<template>
    <AppLayout title="Usuarios y roles">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <div class="mb-4 flex gap-3">
                <BackLink :href="route('dashboard')" />
                <Link v-if="canCreateUser" :href="route('users.create')" class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">
                    Agregar usuario
                </Link>
            </div>

            <div class="overflow-x-auto rounded-lg shadow-md">
                <table class="min-w-full border-collapse bg-white">
                    <thead class="border-b-2 border-gray-200 bg-gray-800">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-white">ID</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-white">Nombre</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-white">Email</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-white">Roles</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-white">Acciones</th>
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

            <Pagination :paginator="users" label="Paginación de usuarios" />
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
import BackLink from "@/components/BackLink.vue";
import ConfirmationModal from "@/components/ConfirmationModal.vue";
import Pagination from "@/components/Pagination.vue";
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
