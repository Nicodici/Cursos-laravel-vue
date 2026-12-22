<template>
    <AppLayout title="Editar usuario">
        <template #header>
            <h1 class="text-xl font-semibold text-gray-900">Editar usuario</h1>
        </template>

        <form
            class="mx-auto mt-6 max-w-lg rounded-lg border bg-white px-4 py-6"
            @submit.prevent="submit"
        >
            <div class="mb-4">
                <label
                    for="name"
                    class="mb-2 block text-sm font-bold text-gray-700"
                    >Nombre</label
                >
                <input
                    id="name"
                    v-model="form.name"
                    type="text"
                    maxlength="255"
                    required
                    class="w-full rounded border px-3 py-2 text-gray-700"
                />
                <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">
                    {{ form.errors.name }}
                </p>
            </div>
            <div class="mb-4">
                <label
                    for="email"
                    class="mb-2 block text-sm font-bold text-gray-700"
                    >Email</label
                >
                <input
                    id="email"
                    v-model="form.email"
                    type="email"
                    maxlength="150"
                    required
                    class="w-full rounded border px-3 py-2 text-gray-700"
                />
                <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">
                    {{ form.errors.email }}
                </p>
            </div>
            <div class="flex gap-3">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700 disabled:opacity-50"
                >
                    Guardar
                </button>
                <Link
                    :href="route('users.index')"
                    class="rounded-lg bg-gray-200 px-4 py-2 font-semibold text-gray-800 hover:bg-gray-300"
                    >Cancelar</Link
                >
            </div>
        </form>
    </AppLayout>
</template>

<script setup>
import AppLayout from "@/layouts/AppLayout.vue";
import { Link, useForm } from "@inertiajs/vue3";

const props = defineProps({
    user: { type: Object, required: true },
});

const form = useForm({ name: props.user.name, email: props.user.email });
const submit = () => form.put(route("users.update", props.user.id));
</script>
