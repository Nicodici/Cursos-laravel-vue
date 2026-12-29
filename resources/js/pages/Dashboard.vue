<script setup>
import AppLayout from "@/layouts/AppLayout.vue";
import { Link } from "@inertiajs/vue3";
import {
    ArrowRight,
    BookOpen,
    FolderOpen,
    ShieldCheck,
    Users,
} from "@lucide/vue";

defineProps({
    usersSummary: { type: Object, default: null },
    rolesSummary: { type: Object, default: null },
    categoriesSummary: { type: Object, default: null },
    coursesSummary: { type: Object, default: null },
});
</script>

<template>
    <AppLayout title="Panel de administración">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-8">
                <h2
                    class="mt-2 text-3xl font-bold tracking-tight text-gray-900"
                >
                    Tu panel de administración
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Consultá de un vistazo la información principal de tu
                    plataforma.
                </p>
            </div>

            <div
                v-if="
                    !usersSummary &&
                    !rolesSummary &&
                    !categoriesSummary &&
                    !coursesSummary
                "
                class="rounded-xl border border-gray-200 bg-white p-6 text-sm text-gray-600 shadow-sm"
            >
                No tenés permisos para consultar los resúmenes de
                administración.
            </div>

            <div v-else class="space-y-8">
                <section
                    v-if="usersSummary || rolesSummary"
                    aria-labelledby="people-heading"
                >
                    <div
                        class="mb-4 ml-1"
                        v-if="!$page.props.user.roles.includes('editor')"
                    >
                        <h3
                            id="people-heading"
                            class="text-lg font-semibold text-gray-900"
                        >
                            Usuarios y roles
                        </h3>
                        <p class="text-sm text-gray-500">
                            Personas y roles registrados en la plataforma.
                        </p>
                    </div>
                    <div
                        class="grid gap-4 md:grid-cols-2"
                        v-if="!$page.props.user.roles.includes('editor')"
                    >
                        <article
                            v-if="usersSummary"
                            class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
                        >
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p
                                        class="text-sm font-medium text-gray-500"
                                    >
                                        Usuarios registrados
                                    </p>
                                    <p
                                        class="mt-2 text-3xl font-bold text-gray-900"
                                    >
                                        {{ usersSummary.total }}
                                    </p>
                                </div>
                                <div
                                    class="rounded-lg bg-blue-50 p-3 text-blue-700"
                                >
                                    <Users class="h-5 w-5" aria-hidden="true" />
                                </div>
                            </div>
                            <h4
                                class="mt-6 text-xs font-semibold uppercase tracking-wide text-gray-500"
                            >
                                Últimos usuarios
                            </h4>
                            <ul
                                v-if="usersSummary.recent.length"
                                class="mt-2 divide-y divide-gray-100"
                            >
                                <li
                                    v-for="user in usersSummary.recent"
                                    :key="user.id"
                                    class="py-2 text-sm text-gray-700"
                                >
                                    {{ user.name }}
                                </li>
                            </ul>
                            <p v-else class="mt-3 text-sm text-gray-500">
                                Todavía no hay usuarios registrados.
                            </p>
                            <Link
                                :href="route('users.index')"
                                class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-blue-700 hover:text-blue-900"
                            >
                                Ver usuarios
                                <ArrowRight
                                    class="h-4 w-4"
                                    aria-hidden="true"
                                />
                            </Link>
                        </article>

                        <article
                            v-if="rolesSummary"
                            class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
                        >
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p
                                        class="text-sm font-medium text-gray-500"
                                    >
                                        Roles disponibles
                                    </p>
                                    <p
                                        class="mt-2 text-3xl font-bold text-gray-900"
                                    >
                                        {{ rolesSummary.total }}
                                    </p>
                                </div>
                                <div
                                    class="rounded-lg bg-violet-50 p-3 text-violet-700"
                                >
                                    <ShieldCheck
                                        class="h-5 w-5"
                                        aria-hidden="true"
                                    />
                                </div>
                            </div>
                            <h4
                                class="mt-6 text-xs font-semibold uppercase tracking-wide text-gray-500"
                            >
                                Últimos roles
                            </h4>
                            <ul
                                v-if="rolesSummary.recent.length"
                                class="mt-2 divide-y divide-gray-100"
                            >
                                <li
                                    v-for="role in rolesSummary.recent"
                                    :key="role.id"
                                    class="py-2 text-sm text-gray-700"
                                >
                                    {{ role.name }}
                                </li>
                            </ul>
                            <p v-else class="mt-3 text-sm text-gray-500">
                                Todavía no hay roles registrados.
                            </p>
                        </article>
                    </div>
                </section>

                <div class="grid gap-4 md:grid-cols-2">
                    <section
                        v-if="categoriesSummary"
                        aria-labelledby="categories-heading"
                    >
                        <div class="mb-4 ml-1">
                            <h3
                                id="categories-heading"
                                class="text-lg font-semibold text-gray-900"
                            >
                                Categorías
                            </h3>
                            <p class="text-sm text-gray-500">
                                Organización del contenido.
                            </p>
                        </div>
                        <article
                            class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
                        >
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p
                                        class="text-sm font-medium text-gray-500"
                                    >
                                        Categorías registradas
                                    </p>
                                    <p
                                        class="mt-2 text-3xl font-bold text-gray-900"
                                    >
                                        {{ categoriesSummary.total }}
                                    </p>
                                </div>
                                <div
                                    class="rounded-lg bg-amber-50 p-3 text-amber-700"
                                >
                                    <FolderOpen
                                        class="h-5 w-5"
                                        aria-hidden="true"
                                    />
                                </div>
                            </div>
                            <h4
                                class="mt-6 text-xs font-semibold uppercase tracking-wide text-gray-500"
                            >
                                Últimas categorías
                            </h4>
                            <ul
                                v-if="categoriesSummary.recent.length"
                                class="mt-2 divide-y divide-gray-100"
                            >
                                <li
                                    v-for="category in categoriesSummary.recent"
                                    :key="category.id"
                                    class="py-2 text-sm text-gray-700"
                                >
                                    {{ category.name }}
                                </li>
                            </ul>
                            <p v-else class="mt-3 text-sm text-gray-500">
                                Todavía no hay categorías registradas.
                            </p>
                            <Link
                                :href="route('categories.index')"
                                class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-blue-700 hover:text-blue-900"
                            >
                                Ver categorías
                                <ArrowRight
                                    class="h-4 w-4"
                                    aria-hidden="true"
                                />
                            </Link>
                        </article>
                    </section>

                    <section
                        v-if="coursesSummary"
                        aria-labelledby="courses-heading"
                    >
                        <div class="mb-4">
                            <h3
                                id="courses-heading"
                                class="text-lg font-semibold text-gray-900"
                            >
                                Cursos
                            </h3>
                            <p class="text-sm text-gray-500">
                                Contenido disponible en la plataforma.
                            </p>
                        </div>
                        <article
                            class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
                        >
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p
                                        class="text-sm font-medium text-gray-500"
                                    >
                                        Cursos registrados
                                    </p>
                                    <p
                                        class="mt-2 text-3xl font-bold text-gray-900"
                                    >
                                        {{ coursesSummary.total }}
                                    </p>
                                </div>
                                <div
                                    class="rounded-lg bg-emerald-50 p-3 text-emerald-700"
                                >
                                    <BookOpen
                                        class="h-5 w-5"
                                        aria-hidden="true"
                                    />
                                </div>
                            </div>
                            <h4
                                class="mt-6 text-xs font-semibold uppercase tracking-wide text-gray-500"
                            >
                                Últimos cursos
                            </h4>
                            <ul
                                v-if="coursesSummary.recent.length"
                                class="mt-2 divide-y divide-gray-100"
                            >
                                <li
                                    v-for="course in coursesSummary.recent"
                                    :key="course.id"
                                    class="py-2 text-sm text-gray-700"
                                >
                                    {{ course.name }}
                                </li>
                            </ul>
                            <p v-else class="mt-3 text-sm text-gray-500">
                                Todavía no hay cursos registrados.
                            </p>
                            <Link
                                :href="route('courses.index')"
                                class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-blue-700 hover:text-blue-900"
                            >
                                Ver cursos
                                <ArrowRight
                                    class="h-4 w-4"
                                    aria-hidden="true"
                                />
                            </Link>
                        </article>
                    </section>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
