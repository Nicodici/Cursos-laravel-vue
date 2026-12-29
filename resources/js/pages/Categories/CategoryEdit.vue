<template>
    <AppLayout>
        <div class="py-6 px-4">
            <BackLink :href="route('categories.index')" />
        </div>
        <div class="w-full">
            <form
                class="mx-auto w-[calc(100%-2rem)] max-w-md py-6 px-4 mt-6 border rounded-lg"
                @submit.prevent="submit"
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
                        type="text"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        v-model="form.name"
                        minlength="5"
                        maxlength="100"
                        required
                    />
                    <p
                        v-if="form.errors.name"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ form.errors.name }}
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
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        v-model="form.description"
                        maxlength="400"
                    ></textarea>
                    <p
                        v-if="form.errors.description"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ form.errors.description }}
                    </p>
                </div>
                <button
                    type="submit"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                    :disabled="form.processing"
                >
                    Guardar
                </button>
                <BackLink :href="route('categories.index')" class="ml-3" />
            </form>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from "@/layouts/AppLayout.vue";
import BackLink from "@/components/BackLink.vue";
import { useForm } from "@inertiajs/vue3";

const props = defineProps({
    category: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    name: props.category.name,
    description: props.category.description ?? "",
});

const submit = () => {
    form.put(route("categories.update", { category: props.category.id }));
};
</script>

<style scoped></style>
