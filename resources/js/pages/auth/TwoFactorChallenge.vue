<script setup lang="ts">
import AuthLayout from '@/layouts/AuthLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <AuthLayout title="Two-Factor Authentication" description="Two-factor authentication is not enabled on this environment.">
        <Head title="Two-Factor Authentication" />

        <div class="space-y-4 rounded-md bg-muted/40 p-6 text-sm text-muted-foreground">
            <p>
                Two-factor challenge tidak tersedia karena fitur 2FA dinonaktifkan. Jika Anda melihat halaman ini, hubungi admin untuk meninjau pengaturan Fortify.
            </p>
        </div>
    </AuthLayout>
</template>
