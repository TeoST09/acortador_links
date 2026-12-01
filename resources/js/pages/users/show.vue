<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';

type UserItem = {
    id: number;
    name: string;
    email: string;
    role: number;
    email_verified_at: string | null;
    created_at: string | null;
};

const props = defineProps<{
    user: UserItem;
}>();

const user = props.user;
</script>

<template>
    <Head :title="user.name" />

    <div class="mx-auto max-w-3xl space-y-6 p-4 md:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold">{{ user.name }}</h1>
                <p class="text-sm text-muted-foreground">
                    Detalles de la cuenta.
                </p>
            </div>
            <Button variant="outline" as-child>
                <Link :href="`/users/${user.id}/edit`">Editar usuario</Link>
            </Button>
        </div>

        <dl class="divide-y rounded-lg border">
            <div class="grid gap-1 p-4 sm:grid-cols-[12rem_1fr] sm:gap-4">
                <dt class="text-sm font-medium text-muted-foreground">Correo</dt>
                <dd class="break-all">{{ user.email }}</dd>
            </div>
            <div class="grid gap-1 p-4 sm:grid-cols-[12rem_1fr] sm:gap-4">
                <dt class="text-sm font-medium text-muted-foreground">Rol</dt>
                <dd>{{ user.role === 2 ? 'Administrador' : 'Usuario' }}</dd>
            </div>
            <div class="grid gap-1 p-4 sm:grid-cols-[12rem_1fr] sm:gap-4">
                <dt class="text-sm font-medium text-muted-foreground">
                    Verificación
                </dt>
                <dd>
                    {{
                        user.email_verified_at
                            ? 'Correo verificado'
                            : 'Pendiente de verificación'
                    }}
                </dd>
            </div>
            <div class="grid gap-1 p-4 sm:grid-cols-[12rem_1fr] sm:gap-4">
                <dt class="text-sm font-medium text-muted-foreground">
                    Fecha de creación
                </dt>
                <dd>
                    {{
                        user.created_at
                            ? new Date(user.created_at).toLocaleString('es')
                            : '—'
                    }}
                </dd>
            </div>
        </dl>

        <Button variant="outline" as-child>
            <Link href="/users">Volver a usuarios</Link>
        </Button>
    </div>
</template>
