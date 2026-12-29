<template>
    <AppLayout>
        <div class="w-full">
            <div class="py-6 px-4">
                <BackLink :href="route('courses.index')" />
            </div>
            <form
                class="mx-auto w-[calc(100%-2rem)] max-w-md py-6 px-4 mt-6 border rounded-lg bg-white"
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
                        maxlength="150"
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
                <div class="mb-4">
                    <label
                        class="block text-gray-700 text-sm font-bold mb-2"
                        for="category_id"
                        >Categoría</label
                    >
                    <select
                        id="category_id"
                        v-model="form.category_id"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    >
                        <option value="">Sin categoría</option>
                        <option
                            v-for="category in categories"
                            :key="category.id"
                            :value="category.id"
                        >
                            {{ category.name }}
                        </option>
                    </select>
                    <p
                        v-if="form.errors.category_id"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ form.errors.category_id }}
                    </p>
                </div>
                <fieldset class="mb-4">
                    <legend class="block text-gray-700 text-sm font-bold mb-2">
                        Niveles
                    </legend>
                    <label
                        v-for="level in levels"
                        :key="level.id"
                        class="block text-gray-700"
                    >
                        <input
                            type="checkbox"
                            v-model="form.level_ids"
                            :value="level.id"
                        />
                        {{ level.name }}
                    </label>
                    <template
                        v-for="(error, field) in form.errors"
                        :key="field"
                    >
                        <p
                            v-if="
                                field === 'level_ids' ||
                                field.startsWith('level_ids.')
                            "
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ error }}
                        </p>
                    </template>
                    <p
                        v-if="levels.length === 0"
                        class="mt-1 text-sm text-red-600"
                    >
                        No hay niveles disponibles.
                    </p>
                </fieldset>
                <button
                    type="submit"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                    :disabled="form.processing"
                >
                    Guardar
                </button>
                <BackLink :href="route('courses.index')" class="ml-3" />
            </form>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from "@/layouts/AppLayout.vue";
import BackLink from "@/components/BackLink.vue";
import { useForm } from "@inertiajs/vue3";

const props = defineProps({
    course: {
        type: Object,
        required: true,
    },
    levels: {
        type: Array,
        required: true,
    },
    categories: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    name: props.course.name,
    description: props.course.description ?? "",
    category_id: props.course.category_id ?? "",
    level_ids: props.course.levels.map((level) => level.id),
});

const submit = () => {
    form.put(route("courses.update", { course: props.course.id }));
};
</script>

<style scoped></style>
