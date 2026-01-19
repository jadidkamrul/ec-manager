<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
});

function handleImageError() {
    document.getElementById('screenshot-container')?.classList.add('!hidden');
    document.getElementById('docs-card')?.classList.add('!row-span-1');
    document.getElementById('docs-card-content')?.classList.add('!flex-row');
    document.getElementById('background')?.classList.add('!hidden');
}
</script>

<template>
    <Head title="Welcome" />
    <div class="bg-gray-50 text-black/50 dark:bg-black dark:text-white/50">
        <img
            id="background"
            class="absolute -left-20 top-0 max-w-[877px]"
            src="https://laravel.com/assets/img/welcome/background.svg"
        />
        <div
            class="relative min-h-screen justify-start selection:bg-[#FF2D20] selection:text-white"
        >
            <div class="relative w-full max-w-7xl mx-auto px-6">
                <header class="relative flex items-center justify-between py-10">
                    <!-- Logo -->
                    <div class="absolute left-1/2 -translate-x-1/2">
                        <svg
                            class="h-12 w-auto text-white lg:h-16 lg:text-[#FF2D20]"
                            viewBox="0 0 62 65"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <!-- paths unchanged -->
                        </svg>
                    </div>

                    <!-- Right menu -->
                    <nav v-if="canLogin" class="flex gap-2 ml-auto">
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('dashboard')"
                            class="rounded-md px-3 py-2 text-black transition hover:text-black/70 dark:text-white"
                        >
                            Dashboard
                        </Link>

                        <template v-else>
                            <Link
                                :href="route('login')"
                                class="rounded-md px-3 py-2 text-black transition hover:text-black/70 dark:text-white"
                            >
                                Log in
                            </Link>

                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="rounded-md px-3 py-2 text-black transition hover:text-black/70 dark:text-white"
                            >
                                Register
                            </Link>
                        </template>
                    </nav>
                </header>


                <main class="flex-1 mt-6">
                    <div class="relative w-full max-w-7xl mx-auto px-6 height-screen flex flex-col justify-center items-center text-center">
                        <h1 class="text-4xl font-bold">Welcome to Laravel</h1>
                        <p class="mt-4 text-lg">The PHP Framework for Web Artisans</p>
                    </div>
                </main>

                <footer class="py-16 text-center text-sm text-black dark:text-white/70 ">
                    Laravel v{{ laravelVersion }} (PHP v{{ phpVersion }})
                </footer>
            </div>
        </div>
    </div>
</template>
