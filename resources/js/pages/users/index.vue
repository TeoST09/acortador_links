<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';

type UserItem = {
    id: number;
    name: string;
    email: string;
    role: number;
    email_verified_at: string | null;
    is_current_user: boolean;
    can_delete: boolean;
};

const props = defineProps<{
    users: UserItem[];
}>();

const deleteForm = useForm({});
const searchTerm = ref('');
const roleFilter = ref<'all' | '1' | '2'>('all');

const filteredUsers = computed(() => {
    const query = searchTerm.value.trim().toLowerCase();

    return props.users.filter(
        (user) =>
            `${user.name} ${user.email}`.toLowerCase().includes(query) &&
            (roleFilter.value === 'all' ||
                user.role === Number(roleFilter.value)),
    );
});

function roleName(role: number): string {
    return role === 2 ? 'Administrador' : 'Usuario';
}

function deleteUser(user: UserItem): void {
    if (
        user.can_delete &&
        window.confirm(
            `¿Eliminar a ${user.name}? También se borrarán los enlaces de esta cuenta.`,
        )
    ) {
        deleteForm.delete(`/users/${user.id}`);
    }
}
</script>

<template>
    <Head title="Usuarios" />

    <div class="mx-auto max-w-5xl space-y-6 p-4 md:p-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold">Usuarios</h1>
                <p class="text-sm text-muted-foreground">
                    Administra las cuentas y sus permisos.
                </p>
            </div>
            <Button as-child>
                <Link href="/users/create">Crear usuario</Link>
            </Button>
        </div>

        <div
            v-if="users.length === 0"
            class="rounded-lg border border-dashed p-8 text-center"
        >
            <p class="font-medium">Todavía no hay usuarios.</p>
            <p class="mt-1 text-sm text-muted-foreground">
                Crea una cuenta para empezar.
            </p>
        </div>

        <div v-else class="space-y-4">
            <div class="grid gap-4 sm:grid-cols-[minmax(0,1fr)_12rem]">
                <label class="grid gap-2 text-sm font-medium">
                    Buscar usuario
                    <Input
                        v-model="searchTerm"
                        type="search"
                        placeholder="Nombre o correo"
                    />
                </label>
                <label class="grid gap-2 text-sm font-medium">
                    Rol
                    <select
                        v-model="roleFilter"
                        class="h-9 w-full rounded-md border border-input bg-background px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                    >
                        <option value="all">Todos</option>
                        <option value="1">Usuarios</option>
                        <option value="2">Administradores</option>
                    </select>
                </label>
            </div>

            <div
                v-if="filteredUsers.length === 0"
                class="rounded-lg border border-dashed p-8 text-center text-sm text-muted-foreground"
            >
                No hay usuarios que coincidan con la búsqueda y el filtro.
            </div>

            <div v-else class="overflow-hidden rounded-lg border">
                <div
                    v-for="user in filteredUsers"
                    :key="user.id"
                    class="flex flex-col gap-4 border-b p-4 last:border-b-0 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div class="min-w-0 space-y-1">
                        <Link
                            :href="`/users/${user.id}`"
                            class="font-medium hover:underline"
                        >
                            {{ user.name }}
                        </Link>
                        <p class="truncate text-sm text-muted-foreground">
                            {{ user.email }}
                        </p>
                        <div class="flex flex-wrap gap-2 text-xs">
                            <span class="rounded-full bg-muted px-2 py-1">
                                {{ roleName(user.role) }}
                            </span>
                            <span
                                class="rounded-full px-2 py-1"
                                :class="
                                    user.email_verified_at
                                        ? 'bg-emerald-100 text-emerald-700'
                                        : 'bg-muted text-muted-foreground'
                                "
                            >
                                {{
                                    user.email_verified_at
                                        ? 'Correo verificado'
                                        : 'Pendiente de verificación'
                                }}
                            </span>
                        </div>
                        <p
                            v-if="!user.can_delete"
                            class="text-xs text-muted-foreground"
                        >
                            {{
                                user.is_current_user
                                    ? 'No puedes eliminar tu propia cuenta.'
                                    : 'Debe quedar al menos un administrador.'
                            }}
                        </p>
                    </div>

                    <div class="flex shrink-0 gap-2">
                        <Button variant="outline" size="sm" as-child>
                            <Link :href="`/users/${user.id}`">Ver</Link>
                        </Button>
                        <Button variant="outline" size="sm" as-child>
                            <Link :href="`/users/${user.id}/edit`">
                                Editar
                            </Link>
                        </Button>
                        <Button
                            variant="destructive"
                            size="sm"
                            :disabled="deleteForm.processing || !user.can_delete"
                            @click="deleteUser(user)"
                        >
                            {{
                                deleteForm.processing
                                    ? 'Eliminando…'
                                    : 'Eliminar'
                            }}
                        </Button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>