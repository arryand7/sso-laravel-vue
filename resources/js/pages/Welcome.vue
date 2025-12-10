<script setup lang="ts">
import { dashboard, login } from '@/routes';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Sabira Connect">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>
    <div class="flex min-h-screen flex-col bg-gradient-to-b from-[#f6f7fb] to-[#eef1f7] text-[#0f172a]">
        <header class="mx-auto flex w-full max-w-6xl items-center justify-between px-6 py-6">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#1d4ed8] text-white font-semibold">
                    SC
                </div>
                <div>
                    <p class="text-sm font-semibold leading-tight">Sabira Connect</p>
                    <p class="text-xs text-slate-500">SSO • Identity Provider</p>
                </div>
            </div>
            <nav class="flex flex-wrap items-center gap-3 text-sm">
                <Link
                    v-if="$page.props.auth.user"
                    :href="dashboard()"
                    class="rounded-lg border border-slate-200 bg-white px-4 py-2 font-medium text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                >
                    Dashboard
                </Link>
                <template v-else>
                    <Link
                        :href="login()"
                        class="rounded-lg border border-slate-200 bg-white px-4 py-2 font-medium text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                    >
                        Login
                    </Link>
                    <a
                        href="mailto:it@sabira-iibs.id"
                        class="rounded-lg border border-transparent bg-[#1d4ed8] px-4 py-2 font-medium text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-[#153ea5]"
                    >
                        Hubungi Admin
                    </a>
                </template>
            </nav>
        </header>

        <main class="mx-auto flex w-full max-w-6xl flex-1 flex-col gap-10 px-6 pb-12">
            <section class="grid gap-8 lg:grid-cols-2 lg:items-center">
                <div class="space-y-6">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1 text-xs font-medium text-[#1d4ed8] shadow-sm ring-1 ring-slate-200">
                        SSO pusat ekosistem Sabira
                    </div>
                    <h1 class="text-3xl font-bold leading-tight text-slate-900 lg:text-4xl">
                        Satu pintu login untuk SSS, Laptop, LMS, Smart, dan ekosistem Sabira lainnya.
                    </h1>
                    <p class="max-w-2xl text-base text-slate-600">
                        Sabira Connect adalah Identity Provider (OAuth2/OIDC) yang memudahkan integrasi aplikasi sekolah.
                        Login sekali, akses semua layanan sesuai role Anda.
                    </p>
                    <div class="flex flex-wrap items-center gap-3">
                        <Link
                            :href="login()"
                            class="rounded-lg bg-[#1d4ed8] px-5 py-3 text-sm font-semibold text-white shadow-md transition hover:-translate-y-0.5 hover:bg-[#153ea5]"
                        >
                            Masuk ke Sabira Connect
                        </Link>
                        <Link
                            :href="dashboard()"
                            class="rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                        >
                            Lihat Dashboard
                        </Link>
                        <a
                            href="mailto:it@sabira-iibs.id"
                            class="rounded-lg border border-transparent bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-black"
                        >
                            Konsultasi Integrasi
                        </a>
                    </div>
                </div>

                <div class="relative">
                    <div class="absolute -top-6 -left-6 h-24 w-24 rounded-full bg-[#dbeafe] blur-2xl"></div>
                    <div class="absolute -bottom-10 -right-4 h-24 w-24 rounded-full bg-[#e0f2fe] blur-2xl"></div>
                    <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs uppercase text-slate-400">Status</p>
                                <p class="text-lg font-semibold text-slate-900">Identity Provider</p>
                            </div>
                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">Online</span>
                        </div>
                        <div class="mt-6 grid gap-4 md:grid-cols-2">
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <p class="text-xs uppercase text-slate-400">Protocols</p>
                                <p class="text-base font-semibold text-slate-800">OAuth2 + OpenID Connect</p>
                                <p class="text-sm text-slate-500">Auth Code Flow, discovery, JWKS</p>
                            </div>
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <p class="text-xs uppercase text-slate-400">Aplikasi</p>
                                <p class="text-base font-semibold text-slate-800">SSS, Laptop, LMS, Smart</p>
                                <p class="text-sm text-slate-500">Tambah mudah via admin panel</p>
                            </div>
                        </div>
                        <div class="mt-4 rounded-xl border border-dashed border-slate-200 p-4 text-sm text-slate-600">
                            Endpoint penting:
                            <div class="mt-2 space-y-1 font-mono text-xs text-slate-700">
                                <div>/oauth/authorize</div>
                                <div>/oauth/token</div>
                                <div>/.well-known/openid-configuration</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</template>
