<script setup>
import { Head, Link } from "@inertiajs/vue3";
import {
    ArrowRight,
    BookOpen,
    GraduationCap,
    Layers3,
    Sparkles,
} from "@lucide/vue";
import heroImage from "../../images/hero-academia.jpg";

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    isAuthenticated: Boolean,
    courses: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <Head title="Academia de cursos" />

    <div class="min-h-screen bg-slate-100 text-slate-900">
        <a
            href="#contenido"
            class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-white focus:p-4"
        >
            Ir al contenido
        </a>

        <header class="border-b border-slate-700 bg-slate-900 text-white">
            <nav
                aria-label="Navegación principal"
                class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-5 py-5 sm:px-8"
            >
                <a
                    href="/"
                    class="flex items-center gap-3 font-bold tracking-tight text-white"
                >
                    <span
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-amber-300"
                    >
                        <GraduationCap class="h-6 w-6" aria-hidden="true" />
                    </span>
                    <span
                        >Dici-Learning<span class="text-amber-300">.</span></span
                    >
                </a>

                <div
                    class="flex flex-wrap items-center gap-x-4 gap-y-3 text-sm font-semibold sm:gap-x-6"
                >
                    <a href="#cursos" class="text-white hover:text-amber-300"
                        >Cursos</a
                    >
                    <span aria-disabled="true" class="text-slate-300">
                        About Us
                        <span class="text-xs font-normal">(próximamente)</span>
                    </span>
                    <Link
                        v-if="isAuthenticated"
                        :href="route('dashboard')"
                        class="rounded-lg bg-amber-300 px-4 py-2.5 text-slate-950 hover:bg-amber-200"
                    >
                        Mi panel
                    </Link>
                    <template v-else>
                        <Link
                            v-if="canLogin"
                            :href="route('login')"
                            class="text-white hover:text-amber-300"
                        >
                            Log in
                        </Link>
                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="rounded-lg bg-amber-300 px-4 py-2.5 text-slate-950 hover:bg-amber-200 "
                        >
                            Registro
                        </Link>
                    </template>
                </div>
            </nav>
        </header>

        <main id="contenido">
            <section
                aria-labelledby="presentacion"
                class="relative isolate overflow-hidden bg-slate-900 text-white"
            >
                <img
                    :src="heroImage"
                    alt=""
                    class="absolute inset-y-0 right-0 -z-20 h-full w-full scale-105 object-cover object-right blur-[3px] lg:w-4/5"
                />
                <div
                    aria-hidden="true"
                    class="absolute inset-0 -z-10 bg-slate-900/75 lg:bg-transparent lg:bg-gradient-to-r lg:from-slate-900 lg:from-30% lg:via-slate-900/75 lg:via-55% lg:to-slate-900/10"
                ></div>
                <div
                    class="mx-auto flex min-h-[80vh] max-w-7xl items-center px-5 py-16 sm:px-8 sm:py-24"
                >
                    <div>
                        <p
                            class="mb-6 inline-flex items-center gap-2 rounded-full border border-amber-300/30 bg-amber-300/10 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-amber-200"
                        >
                            <Sparkles class="h-4 w-4" aria-hidden="true" />
                            Un espacio para aprender
                        </p>
                        <h1
                            id="presentacion"
                            class="max-w-2xl text-4xl font-bold leading-tight tracking-tight sm:text-5xl lg:text-6xl"
                        >
                            El próximo paso empieza con
                            <span class="text-amber-300">aprender.</span>
                        </h1>
                        <p
                            class="mt-6 max-w-xl text-lg leading-relaxed text-slate-300"
                        >
                            Explorá nuestra academia y descubrí cursos para
                            desarrollar tus conocimientos y seguir creciendo.
                        </p>
                        <div class="mt-8 flex flex-wrap items-center gap-4">
                            <a
                                href="#cursos"
                                class="inline-flex items-center gap-2 rounded-lg bg-amber-300 px-5 py-3 font-semibold text-slate-950 hover:bg-amber-200"
                            >
                                Explorar cursos
                                <ArrowRight
                                    class="h-4 w-4"
                                    aria-hidden="true"
                                />
                            </a>
                            <Link
                                v-if="!isAuthenticated && canRegister"
                                :href="route('register')"
                                class="rounded-lg border border-slate-500 px-5 py-3 font-semibold text-white hover:border-white"
                            >
                                Crear una cuenta
                            </Link>
                        </div>
                    </div>

                </div>
            </section>

            <section
                id="cursos"
                aria-labelledby="titulo-cursos"
                class="mx-auto max-w-7xl scroll-mt-6 px-5 py-16 sm:px-8 sm:py-20"
            >
                <div
                    class="mb-10 flex flex-wrap items-end justify-between gap-5"
                >
                    <div>
                        <p
                            class="text-xs font-bold uppercase tracking-widest text-blue-700"
                        >
                            Explorá el catálogo
                        </p>
                        <h2
                            id="titulo-cursos"
                            class="mt-3 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl"
                        >
                            Cursos disponibles
                        </h2>
                        <p class="mt-3 max-w-xl text-slate-600">
                            Encontrá un tema que te interese y descubrí por
                            dónde empezar.
                        </p>
                    </div>
                    <span class="text-sm font-medium text-slate-500">
                        {{ courses.length }}
                        {{ courses.length === 1 ? "curso" : "cursos" }}
                    </span>
                </div>

                <div
                    v-if="courses.length"
                    class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4"
                >
                    <article
                        v-for="course in courses"
                        :key="course.id"
                        class="flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
                    >
                        <div
                            class="flex h-20 items-center bg-slate-800 px-6 text-blue-200"
                        >
                            <BookOpen class="h-9 w-9 mr-2" aria-hidden="true" />
                            <span
                                class="text-xs font-semibold uppercase tracking-widest"
                                >{{ course.category }}</span
                            >
                        </div>
                        <div class="flex flex-1 flex-col p-6">
                            <h3
                                class="mt-3 break-words text-xl font-bold leading-snug text-slate-950"
                            >
                                {{ course.name }}
                            </h3>
                            <p
                                v-if="course.description"
                                class="mt-3 break-words text-sm leading-relaxed text-slate-600"
                            >
                                {{ course.description }}
                            </p>
                            <div
                                v-if="course.levels.length"
                                class="mt-auto flex items-start gap-2 pt-6 text-sm text-slate-500"
                            >
                                <Layers3
                                    class="mt-0.5 h-4 w-4 shrink-0"
                                    aria-hidden="true"
                                />
                                <span>{{ course.levels.join(", ") }}</span>
                            </div>
                        </div>
                    </article>
                </div>
                <div
                    v-else
                    class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center"
                >
                    <BookOpen
                        class="mx-auto h-8 w-8 text-slate-400"
                        aria-hidden="true"
                    />
                    <p class="mt-4 font-semibold text-slate-800">
                        Todavía no hay cursos disponibles.
                    </p>
                    <p class="mt-2 text-sm text-slate-500">
                        Volvé pronto para descubrir novedades.
                    </p>
                </div>
            </section>
        </main>

        <footer class="border-t border-slate-200 bg-white">
            <div
                class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-5 py-6 text-sm text-slate-500 sm:px-8"
            >
                <span class="font-semibold text-slate-800"
                    >academia<span class="text-blue-700">.</span></span
                >
                <span>Un espacio para seguir aprendiendo.</span>
            </div>
        </footer>
    </div>
</template>
