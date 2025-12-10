<script setup lang="ts">
import TextLink from '@/components/TextLink.vue';
import AuthBase from '@/layouts/AuthLayout.vue';
import { login } from '@/routes';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <AuthBase
        title="Registration disabled"
        description="Akun dibuat oleh admin. Silakan login atau hubungi admin."
    >
        <Head title="Register" />

        <div class="flex flex-col gap-6 text-center text-sm text-muted-foreground">
            <p>
                Pendaftaran pengguna publik tidak tersedia. Jika Anda membutuhkan akses,
                silakan hubungi admin untuk dibuatkan akun.
            </p>
            <TextLink :href="login()" class="underline underline-offset-4">Kembali ke login</TextLink>
        </div>
    </AuthBase>
</template>
