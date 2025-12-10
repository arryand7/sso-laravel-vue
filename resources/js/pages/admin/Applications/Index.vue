<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { Form, Head, useForm, usePage } from '@inertiajs/vue3';
import { computed, reactive, ref } from 'vue';

type Application = {
    id: number;
    name: string;
    slug: string;
    base_url: string;
    redirect_uri: string;
    category?: string | null;
    icon?: string | null;
    description?: string | null;
    is_active: boolean;
    roles: { id: number; name: string }[];
};

const props = defineProps<{
    applications: Application[];
    roles: string[];
}>();

const page = usePage();
const flashStatus = computed(() => page.props.flash?.status as string | undefined);

const createForm = useForm({
    name: '',
    slug: '',
    base_url: '',
    redirect_uri: '',
    category: '',
    icon: '',
    description: '',
    is_active: true,
    roles: [] as string[],
});

const editingId = ref<number | null>(null);
const editForms = reactive(
    Object.fromEntries(
        props.applications.map((app) => [
            app.id,
            useForm({
                name: app.name,
                slug: app.slug,
                base_url: app.base_url,
                redirect_uri: app.redirect_uri,
                category: app.category ?? '',
                icon: app.icon ?? '',
                description: app.description ?? '',
                is_active: app.is_active,
                roles: app.roles.map((r) => r.name),
            }),
        ]),
    ),
);

const isEditing = (id: number) => editingId.value === id;
const startEdit = (id: number) => (editingId.value = id);
const stopEdit = () => (editingId.value = null);
</script>

<template>
    <Head title="Admin - Applications" />
    <AppLayout :breadcrumbs="[{ title: 'Admin', href: '#' }, { title: 'Applications', href: '#' }]">
        <div class="space-y-6">
            <div class="rounded-lg border bg-card p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold">Applications</h2>
                        <p class="text-sm text-muted-foreground">
                            Kelola aplikasi client SSO dan mapping role.
                        </p>
                    </div>
                    <Badge variant="secondary">{{ applications.length }} apps</Badge>
                </div>
                <Form
                    class="mt-6 grid gap-4 md:grid-cols-2"
                    @submit.prevent="createForm.post('/admin/applications', { onSuccess: () => createForm.reset() })"
                >
                    <div class="grid gap-2">
                        <Label>Name</Label>
                        <Input v-model="createForm.name" required placeholder="Smart School System" />
                        <InputError :message="createForm.errors.name" />
                    </div>
                    <div class="grid gap-2">
                        <Label>Slug</Label>
                        <Input v-model="createForm.slug" required placeholder="sss" />
                        <InputError :message="createForm.errors.slug" />
                    </div>
                    <div class="grid gap-2">
                        <Label>Base URL</Label>
                        <Input v-model="createForm.base_url" required placeholder="https://sss.sabira-iibs.id" />
                        <InputError :message="createForm.errors.base_url" />
                    </div>
                    <div class="grid gap-2">
                        <Label>Redirect URI</Label>
                        <Input v-model="createForm.redirect_uri" required placeholder="https://.../callback" />
                        <InputError :message="createForm.errors.redirect_uri" />
                    </div>
                    <div class="grid gap-2">
                        <Label>Category</Label>
                        <Input v-model="createForm.category" placeholder="Akademik" />
                    </div>
                    <div class="grid gap-2">
                        <Label>Icon</Label>
                        <Input v-model="createForm.icon" placeholder="heroicon-academic-cap" />
                    </div>
                    <div class="md:col-span-2 grid gap-2">
                        <Label>Description</Label>
                        <Input v-model="createForm.description" placeholder="Portal akademik & kesiswaan" />
                    </div>
                    <div class="md:col-span-2">
                        <Label>Roles</Label>
                        <div class="mt-2 flex flex-wrap gap-2">
                            <label
                                v-for="role in roles"
                                :key="role"
                                class="flex cursor-pointer items-center gap-2 rounded border px-3 py-1 text-sm"
                            >
                                <input
                                    type="checkbox"
                                    :value="role"
                                    v-model="createForm.roles"
                                    class="rounded border-muted-foreground"
                                />
                                <span>{{ role }}</span>
                            </label>
                        </div>
                    </div>
                    <div class="md:col-span-2 flex items-center gap-3">
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" v-model="createForm.is_active" class="rounded border-muted-foreground" />
                            <span>Active</span>
                        </label>
                        <Button type="submit" :disabled="createForm.processing">Create application</Button>
                    </div>
                </Form>
            </div>

            <div v-if="flashStatus" class="rounded-lg border border-green-500/50 bg-green-50 p-4 text-sm text-green-800">
                {{ flashStatus }}
            </div>

            <div class="grid gap-4 lg:grid-cols-2">
                <div
                    v-for="app in applications"
                    :key="app.id"
                    class="rounded-lg border bg-card p-4 shadow-sm"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs uppercase tracking-[0.18em] text-muted-foreground">
                                {{ app.category || 'Aplikasi' }}
                            </p>
                            <h3 class="text-lg font-semibold leading-tight">{{ app.name }}</h3>
                            <p class="text-xs text-muted-foreground">Slug: {{ app.slug }}</p>
                            <p class="text-xs text-muted-foreground break-all">Redirect: {{ app.redirect_uri }}</p>
                        </div>
                        <Badge :variant="app.is_active ? 'default' : 'secondary'">
                            {{ app.is_active ? 'Active' : 'Inactive' }}
                        </Badge>
                    </div>

                    <div class="mt-3 flex flex-wrap gap-2 text-xs text-muted-foreground">
                        <span class="font-semibold text-foreground">Roles:</span>
                        <span v-for="r in app.roles" :key="r.id" class="rounded bg-muted px-2 py-0.5">{{ r.name }}</span>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-2">
                        <Button size="sm" variant="outline" @click="startEdit(app.id)" v-if="!isEditing(app.id)">Edit</Button>
                        <Form
                            v-bind="{}"
                            method="post"
                            class="inline"
                            @submit.prevent="() => {}"
                        >
                            <Button
                                size="sm"
                                variant="outline"
                                @click.prevent="() => $inertia.post(`/admin/applications/${app.id}/rotate-secret`)"
                            >
                                Rotate secret
                            </Button>
                        </Form>
                        <Form
                            v-bind="{}"
                            method="post"
                            class="inline"
                            @submit.prevent="() => {}"
                        >
                            <Button
                                size="sm"
                                variant="destructive"
                                @click.prevent="
                                    () =>
                                        $inertia.delete(`/admin/applications/${app.id}`, {
                                            onBefore: () => confirm('Delete this application?'),
                                        })
                                "
                            >
                                Delete
                            </Button>
                        </Form>
                    </div>

                    <div v-if="isEditing(app.id)" class="mt-4 rounded-lg border bg-muted/30 p-4">
                        <Form
                            @submit.prevent="
                                editForms[app.id].put(`/admin/applications/${app.id}`, {
                                    onSuccess: stopEdit,
                                })
                            "
                            class="grid gap-3"
                        >
                            <div class="grid gap-2">
                                <Label>Name</Label>
                                <Input v-model="editForms[app.id].name" />
                                <InputError :message="editForms[app.id].errors.name" />
                            </div>
                            <div class="grid gap-2">
                                <Label>Slug</Label>
                                <Input v-model="editForms[app.id].slug" />
                                <InputError :message="editForms[app.id].errors.slug" />
                            </div>
                            <div class="grid gap-2">
                                <Label>Base URL</Label>
                                <Input v-model="editForms[app.id].base_url" />
                                <InputError :message="editForms[app.id].errors.base_url" />
                            </div>
                            <div class="grid gap-2">
                                <Label>Redirect URI</Label>
                                <Input v-model="editForms[app.id].redirect_uri" />
                                <InputError :message="editForms[app.id].errors.redirect_uri" />
                            </div>
                            <div class="grid gap-2">
                                <Label>Category</Label>
                                <Input v-model="editForms[app.id].category" />
                            </div>
                            <div class="grid gap-2">
                                <Label>Icon</Label>
                                <Input v-model="editForms[app.id].icon" />
                            </div>
                            <div class="grid gap-2">
                                <Label>Description</Label>
                                <Input v-model="editForms[app.id].description" />
                            </div>
                            <div>
                                <Label>Roles</Label>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    <label
                                        v-for="role in roles"
                                        :key="role"
                                        class="flex cursor-pointer items-center gap-2 rounded border px-3 py-1 text-sm"
                                    >
                                        <input
                                            type="checkbox"
                                            :value="role"
                                            v-model="editForms[app.id].roles"
                                            class="rounded border-muted-foreground"
                                        />
                                        <span>{{ role }}</span>
                                    </label>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <label class="flex items-center gap-2 text-sm">
                                    <input
                                        type="checkbox"
                                        v-model="editForms[app.id].is_active"
                                        class="rounded border-muted-foreground"
                                    />
                                    <span>Active</span>
                                </label>
                                <Button type="submit" :disabled="editForms[app.id].processing">Save</Button>
                                <Button type="button" variant="ghost" @click="stopEdit">Cancel</Button>
                            </div>
                        </Form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
