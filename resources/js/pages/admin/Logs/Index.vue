<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

type LogItem = {
    id: number;
    user_id: number;
    user?: { id: number; name: string; username: string };
    ip_address: string | null;
    user_agent: string | null;
    client_app: string;
    login_at: string;
};

const props = defineProps<{
    logs: LogItem[];
}>();
</script>

<template>
    <Head title="Admin - Login Logs" />
    <AppLayout :breadcrumbs="[{ title: 'Admin', href: '#' }, { title: 'Login Logs', href: '#' }]">
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">Login Logs</h2>
                    <p class="text-sm text-muted-foreground">Rekaman 200 login terakhir (portal & oauth authorize).</p>
                </div>
                <Badge variant="secondary">{{ logs.length }} entries</Badge>
            </div>

            <div class="overflow-hidden rounded-lg border bg-card">
                <div class="grid grid-cols-6 gap-2 border-b bg-muted px-3 py-2 text-xs font-semibold uppercase tracking-wide text-muted-foreground">
                    <span>User</span>
                    <span>Client</span>
                    <span>IP</span>
                    <span>User Agent</span>
                    <span>Time</span>
                    <span>ID</span>
                </div>
                <div v-for="log in logs" :key="log.id" class="grid grid-cols-6 gap-2 border-b px-3 py-2 text-xs">
                    <div>
                        <div class="font-semibold text-foreground">
                            {{ log.user?.name || 'Unknown' }}
                        </div>
                        <div class="text-muted-foreground">{{ log.user?.username || '-' }}</div>
                    </div>
                    <div class="text-muted-foreground">{{ log.client_app }}</div>
                    <div class="text-muted-foreground">{{ log.ip_address || '-' }}</div>
                    <div class="truncate text-muted-foreground" :title="log.user_agent || ''">
                        {{ log.user_agent || '-' }}
                    </div>
                    <div class="text-muted-foreground">
                        {{ new Date(log.login_at).toLocaleString() }}
                    </div>
                    <div class="text-muted-foreground">#{{ log.id }}</div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
