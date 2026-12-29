<script setup>
import { Link } from "@inertiajs/vue3";
import { ChevronLeft } from "@lucide/vue";

defineProps({
    href: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <Link
        :href="href"
        class="inline-flex items-center gap-1 px-4 py-2 font-semibold text-gray-800 hover:bg-gray-200 rounded-lg"
    >
        <ChevronLeft class="h-4 w-4" aria-hidden="true" />
        Volver
    </Link>
</template>
