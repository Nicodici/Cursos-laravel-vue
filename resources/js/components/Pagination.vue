<script setup>
import { Link } from "@inertiajs/vue3";

defineProps({
    paginator: {
        type: Object,
        required: true,
    },
    label: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <nav v-if="paginator.last_page > 1" :aria-label="label" class="mt-4 flex items-center gap-4">
        <Link v-if="paginator.prev_page_url" :href="paginator.prev_page_url" class="text-blue-600 hover:underline">
            Anterior
        </Link>
        <span class="text-sm text-gray-700">Página {{ paginator.current_page }} de {{ paginator.last_page }}</span>
        <Link v-if="paginator.next_page_url" :href="paginator.next_page_url" class="text-blue-600 hover:underline">
            Siguiente
        </Link>
    </nav>
</template>
