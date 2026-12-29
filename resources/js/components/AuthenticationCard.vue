<script setup>
defineProps({
    academyTheme: {
        type: Boolean,
        default: false,
    },
});
</script>

<template>
    <div
        class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-slate-900"
        :class="{ 'px-4 pb-6': academyTheme }"
    >
        <div>
            <slot name="logo" />
        </div>

        <div
            class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white overflow-hidden sm:rounded-lg bg-slate-100"
            :class="
                academyTheme
                    ? 'rounded-lg border border-slate-300 shadow-sm'
                    : 'shadow-md'
            "
        >
            <slot />
        </div>
    </div>
</template>
