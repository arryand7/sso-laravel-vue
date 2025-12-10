<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];

defineProps<{
    applications: {
        id: number;
        name: string;
        slug: string;
        base_url: string;
        category?: string | null;
        icon?: string | null;
        description?: string | null;
    }[];
}>();

const colorPalette = ['#1d4ed8', '#9333ea', '#2563eb', '#f59e0b', '#10b981', '#f97316'];
const cardColor = (index: number) => colorPalette[index % colorPalette.length];
const hasImage = (icon?: string | null) => icon && (icon.startsWith('http://') || icon.startsWith('https://'));
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <section class="flex h-full flex-1 flex-col gap-6 rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-muted-foreground">
                        Aplikasi tersedia sesuai role Anda.
                    </p>
                </div>
            </div>

            <div
                v-if="applications.length === 0"
                class="rounded-lg border border-dashed border-muted-foreground/40 bg-muted/40 p-6 text-sm text-muted-foreground"
            >
                Belum ada aplikasi untuk role Anda. Hubungi admin untuk menambahkan akses.
            </div>

            <div
                v-else
                class="grid gap-4 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
            >
                <a
                    v-for="app in applications"
                    :key="app.id"
                    :href="app.base_url"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="group relative flex h-full flex-col gap-3 rounded-xl border border-border bg-card p-4 shadow-sm transition hover:-translate-y-1 hover:border-primary/60 hover:shadow-md"
                >
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-xs uppercase tracking-[0.18em] text-muted-foreground">
                                {{ app.category || 'Aplikasi' }}
                            </p>
                            <h3 class="text-lg font-semibold leading-tight">
                                {{ app.name }}
                            </h3>
                            <p class="text-xs text-muted-foreground">Slug: {{ app.slug }}</p>
                        </div>
                        <div
                            class="flex size-12 items-center justify-center rounded-full text-sm font-semibold text-white shadow-inner"
                            :style="{ background: cardColor(app.id) }"
                        >
                            <template v-if="hasImage(app.icon)">
                                <img :src="app.icon" alt="icon" class="h-12 w-12 rounded-full object-cover" />
                            </template>
                            <template v-else>
                                {{ app.name.slice(0, 2).toUpperCase() }}
                            </template>
                        </div>
                    </div>

                    <p class="line-clamp-3 text-sm text-muted-foreground">
                        {{ app.description || 'SSO integrated application' }}
                    </p>

                    <div class="mt-auto flex items-center justify-between gap-2 text-sm">
                        <a
                            :href="app.base_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-md bg-primary px-3 py-2 text-white transition hover:-translate-y-0.5 hover:bg-primary/90"
                        >
                            Buka aplikasi
                        </a>
                        <a
                            :href="app.base_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="rounded-md border border-border px-3 py-2 text-xs text-muted-foreground transition hover:-translate-y-0.5 hover:border-primary/60 hover:text-primary"
                        >
                            Lihat detail
                        </a>
                    </div>
                </a>
            </div>
        </section>
    </AppLayout>
</template>
