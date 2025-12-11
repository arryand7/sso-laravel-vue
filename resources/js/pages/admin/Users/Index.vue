<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import AppLayout from '@/layouts/AppLayout.vue';
import { Form, Head, useForm, usePage } from '@inertiajs/vue3';
import { computed, reactive, ref } from 'vue';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';

type User = {
    id: number;
    uuid: string | null;
    name: string;
    username: string;
    email: string | null;
    type: string;
    status: string;
    nis: string | null;
    nip: string | null;
    last_login_at: string | null;
    roles: { id: number; name: string }[];
};

const props = defineProps<{
    users: User[];
    roles: string[];
}>();

const flashStatus = computed(() => usePage().props.flash?.status as string | undefined);

const createForm = useForm({
    name: '',
    username: '',
    email: '',
    type: 'student',
    status: 'active',
    nis: '',
    nip: '',
    roles: [] as string[],
});

const editForms = reactive(
    Object.fromEntries(
        props.users.map((u) => [
            u.id,
            useForm({
                name: u.name,
                username: u.username,
                email: u.email ?? '',
                type: u.type,
                status: u.status,
                nis: u.nis ?? '',
                nip: u.nip ?? '',
                roles: u.roles.map((r) => r.name),
            }),
        ]),
    ),
);

const editModalOpen = ref(false);
const activeEditId = ref<number | null>(null);
const isEditing = (id: number) => activeEditId.value === id && editModalOpen.value;
const startEdit = (id: number) => {
    activeEditId.value = id;
    editModalOpen.value = true;
};
const stopEdit = () => {
    activeEditId.value = null;
    editModalOpen.value = false;
};
const createModalOpen = ref(false);

const typeOptions = ['student', 'teacher', 'parent', 'staff', 'admin'];
const statusOptions = ['active', 'suspended', 'pending'];
</script>

<template>
    <Head title="Admin - Users" />
    <AppLayout :breadcrumbs="[{ title: 'Admin', href: '#' }, { title: 'Users', href: '#' }]">
        <div class="space-y-6">
            <div class="rounded-lg border bg-card p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold">Users</h2>
                        <p class="text-sm text-muted-foreground">Kelola akun, status, dan roles.</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <Badge variant="secondary">{{ users.length }} users</Badge>
                        <Button @click="createModalOpen = true">Tambah user</Button>
                    </div>
                </div>
            </div>

            <div v-if="flashStatus" class="rounded-lg border border-green-500/50 bg-green-50 p-4 text-sm text-green-800">
                {{ flashStatus }}
            </div>

            <div class="grid gap-4 lg:grid-cols-2">
                <div v-for="user in users" :key="user.id" class="rounded-lg border bg-card p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs uppercase tracking-[0.16em] text-muted-foreground">{{ user.type }}</p>
                            <h3 class="text-lg font-semibold leading-tight">{{ user.name }}</h3>
                            <p class="text-xs text-muted-foreground">{{ user.username }} · {{ user.email || 'no email' }}</p>
                            <p class="text-xs text-muted-foreground">Status: {{ user.status }}</p>
                            <p class="text-xs text-muted-foreground">
                                Last login: {{ user.last_login_at || 'never' }}
                            </p>
                        </div>
                        <Badge :variant="user.status === 'active' ? 'default' : 'secondary'">{{ user.status }}</Badge>
                    </div>

                    <div class="mt-2 flex flex-wrap gap-2 text-xs text-muted-foreground">
                        <span class="font-semibold text-foreground">Roles:</span>
                        <span v-for="r in user.roles" :key="r.id" class="rounded bg-muted px-2 py-0.5">{{ r.name }}</span>
                    </div>

                    <div class="mt-3 flex flex-wrap gap-2">
                        <Button size="sm" variant="outline" @click="startEdit(user.id)" v-if="!isEditing(user.id)">Edit</Button>
                        <Form
                            v-bind="{}"
                            method="post"
                            class="inline"
                            @submit.prevent="
                                () =>
                                    $inertia.post(`/admin/users/${user.id}/reset-password`, {
                                        onBefore: () => confirm('Reset password untuk user ini?'),
                                    })
                            "
                        >
                            <Button size="sm" variant="outline">Reset password</Button>
                        </Form>
                        <Form
                            v-bind="{}"
                            method="post"
                            class="inline"
                            @submit.prevent="
                                () =>
                                    $inertia.delete(`/admin/users/${user.id}`, {
                                        onBefore: () => confirm('Delete user ini?'),
                                    })
                            "
                        >
                            <Button size="sm" variant="destructive">Delete</Button>
                        </Form>
                    </div>

                    <div v-if="isEditing(user.id)" class="mt-4 rounded-lg border bg-muted/30 p-4">
                        <Form
                            @submit.prevent="
                                editForms[user.id].put(`/admin/users/${user.id}`, {
                                    onSuccess: stopEdit,
                                })
                            "
                            class="grid gap-3"
                        >
                            <div class="grid gap-2">
                                <Label>Name</Label>
                                <Input v-model="editForms[user.id].name" />
                                <InputError :message="editForms[user.id].errors.name" />
                            </div>
                            <div class="grid gap-2">
                                <Label>Username</Label>
                                <Input v-model="editForms[user.id].username" />
                                <InputError :message="editForms[user.id].errors.username" />
                            </div>
                            <div class="grid gap-2">
                                <Label>Email</Label>
                                <Input v-model="editForms[user.id].email" />
                                <InputError :message="editForms[user.id].errors.email" />
                            </div>
                            <div class="grid gap-2">
                                <Label>Type</Label>
                                <select v-model="editForms[user.id].type" class="rounded border bg-background px-3 py-2 text-sm">
                                    <option v-for="t in typeOptions" :key="t" :value="t">{{ t }}</option>
                                </select>
                            </div>
                            <div class="grid gap-2">
                                <Label>Status</Label>
                                <select v-model="editForms[user.id].status" class="rounded border bg-background px-3 py-2 text-sm">
                                    <option v-for="s in statusOptions" :key="s" :value="s">{{ s }}</option>
                                </select>
                            </div>
                            <div class="grid gap-2">
                                <Label>NIS</Label>
                                <Input v-model="editForms[user.id].nis" />
                            </div>
                            <div class="grid gap-2">
                                <Label>NIP</Label>
                                <Input v-model="editForms[user.id].nip" />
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
                                            v-model="editForms[user.id].roles"
                                            class="rounded border-muted-foreground"
                                        />
                                        <span>{{ role }}</span>
                                    </label>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <Button type="submit" :disabled="editForms[user.id].processing">Save</Button>
                                <Button type="button" variant="ghost" @click="stopEdit">Cancel</Button>
                            </div>
                        </Form>
                    </div>
                </div>
            </div>
        </div>

        <Dialog :open="createModalOpen" @update:open="createModalOpen = $event">
            <DialogContent class="sm:max-w-xl">
                <DialogHeader>
                    <DialogTitle>Tambah user</DialogTitle>
                    <DialogDescription>Buat akun baru, password akan dibuat otomatis.</DialogDescription>
                </DialogHeader>
                <Form
                    class="grid gap-4 md:grid-cols-2"
                    @submit.prevent="
                        createForm.post('/admin/users', {
                            onSuccess: () => {
                                createForm.reset('name', 'username', 'email', 'nis', 'nip');
                                createModalOpen = false;
                            },
                        })
                    "
                >
                    <div class="grid gap-2">
                        <Label>Name</Label>
                        <Input v-model="createForm.name" required />
                        <InputError :message="createForm.errors.name" />
                    </div>
                    <div class="grid gap-2">
                        <Label>Username</Label>
                        <Input v-model="createForm.username" required />
                        <InputError :message="createForm.errors.username" />
                    </div>
                    <div class="grid gap-2">
                        <Label>Email</Label>
                        <Input v-model="createForm.email" type="email" placeholder="optional" />
                        <InputError :message="createForm.errors.email" />
                    </div>
                    <div class="grid gap-2">
                        <Label>Type</Label>
                        <select v-model="createForm.type" class="rounded border bg-background px-3 py-2 text-sm">
                            <option v-for="t in typeOptions" :key="t" :value="t">{{ t }}</option>
                        </select>
                    </div>
                    <div class="grid gap-2">
                        <Label>Status</Label>
                        <select v-model="createForm.status" class="rounded border bg-background px-3 py-2 text-sm">
                            <option v-for="s in statusOptions" :key="s" :value="s">{{ s }}</option>
                        </select>
                    </div>
                    <div class="grid gap-2">
                        <Label>NIS</Label>
                        <Input v-model="createForm.nis" />
                    </div>
                    <div class="grid gap-2">
                        <Label>NIP</Label>
                        <Input v-model="createForm.nip" />
                    </div>
                    <div class="md:col-span-2">
                        <Label>Roles</Label>
                        <div class="mt-2 flex flex-wrap gap-2">
                            <label
                                v-for="role in roles"
                                :key="role"
                                class="flex cursor-pointer items-center gap-2 rounded border px-3 py-1 text-sm"
                            >
                                <input type="checkbox" :value="role" v-model="createForm.roles" class="rounded border-muted-foreground" />
                                <span>{{ role }}</span>
                            </label>
                        </div>
                    </div>
                    <DialogFooter class="md:col-span-2 flex items-center gap-3">
                        <Button type="submit" :disabled="createForm.processing">Simpan</Button>
                        <Button type="button" variant="ghost" @click="createModalOpen = false">Batal</Button>
                    </DialogFooter>
                </Form>
            </DialogContent>
        </Dialog>

        <Dialog :open="editModalOpen" @update:open="editModalOpen = $event">
            <DialogContent class="sm:max-w-xl" v-if="activeEditId && editForms[activeEditId]">
                <DialogHeader>
                    <DialogTitle>Edit user</DialogTitle>
                    <DialogDescription>Perbarui data user dan roles.</DialogDescription>
                </DialogHeader>
                <Form
                    @submit.prevent="
                        editForms[activeEditId].put(`/admin/users/${activeEditId}`, {
                            onSuccess: stopEdit,
                        })
                    "
                    class="grid gap-4 md:grid-cols-2"
                >
                    <div class="grid gap-2">
                        <Label>Name</Label>
                        <Input v-model="editForms[activeEditId].name" />
                        <InputError :message="editForms[activeEditId].errors.name" />
                    </div>
                    <div class="grid gap-2">
                        <Label>Username</Label>
                        <Input v-model="editForms[activeEditId].username" />
                        <InputError :message="editForms[activeEditId].errors.username" />
                    </div>
                    <div class="grid gap-2">
                        <Label>Email</Label>
                        <Input v-model="editForms[activeEditId].email" />
                        <InputError :message="editForms[activeEditId].errors.email" />
                    </div>
                    <div class="grid gap-2">
                        <Label>Type</Label>
                        <select v-model="editForms[activeEditId].type" class="rounded border bg-background px-3 py-2 text-sm">
                            <option v-for="t in typeOptions" :key="t" :value="t">{{ t }}</option>
                        </select>
                    </div>
                    <div class="grid gap-2">
                        <Label>Status</Label>
                        <select v-model="editForms[activeEditId].status" class="rounded border bg-background px-3 py-2 text-sm">
                            <option v-for="s in statusOptions" :key="s" :value="s">{{ s }}</option>
                        </select>
                    </div>
                    <div class="grid gap-2">
                        <Label>NIS</Label>
                        <Input v-model="editForms[activeEditId].nis" />
                    </div>
                    <div class="grid gap-2">
                        <Label>NIP</Label>
                        <Input v-model="editForms[activeEditId].nip" />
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
                                    v-model="editForms[activeEditId].roles"
                                    class="rounded border-muted-foreground"
                                />
                                <span>{{ role }}</span>
                            </label>
                        </div>
                    </div>
                    <DialogFooter class="md:col-span-2 flex items-center gap-3">
                        <Button type="submit" :disabled="editForms[activeEditId].processing">Simpan</Button>
                        <Button type="button" variant="ghost" @click="stopEdit">Batal</Button>
                    </DialogFooter>
                </Form>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
