<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type UserItem = {
    id: number;
    name: string;
    email: string;
    role: number;
    email_verified: boolean;
};

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Usuarios', href: '/users' },
            { title: 'Editar usuario', href: '#' },
        ],
    },
});

const props = defineProps<{
    user: UserItem;
}>();

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    password: '',
    password_confirmation: '',
    role: props.user.role,
    email_verified: props.user.email_verified,
});

function submit(): void {
    form.put(`/users/${props.user.id}`);
}
</script>

<template>
    <Head title="Editar usuario" />

    <div class="mx-auto max-w-2xl space-y-6 p-4 md:p-8">
        <div>
            <h1 class="text-2xl font-semibold">Editar usuario</h1>
            <p class="text-sm text-muted-foreground">
                Actualiza los datos y permisos de la cuenta.
            </p>
        </div>

        <form class="space-y-6" @submit.prevent="submit">
            <div class="grid gap-2">
                <Label for="name">Nombre</Label>
                <Input id="name" v-model="form.name" required maxlength="255" />
                <InputError :message="form.errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="email">Correo electrónico</Label>
                <Input
                    id="email"
                    v-model="form.email"
                    type="email"
                    required
                    maxlength="255"
                />
                <InputError :message="form.errors.email" />
            </div>

            <div class="grid gap-2">
                <Label for="role">Rol</Label>
                <select
                    id="role"
                    v-model="form.role"
                    class="h-9 w-full rounded-md border border-input bg-background px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                >
                    <option :value="1">Usuario</option>
                    <option :value="2">Administrador</option>
                </select>
                <InputError :message="form.errors.role" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Cambiar contraseña (opcional)</Label>
                <Input
                    id="password"
                    v-model="form.password"
                    type="password"
                    autocomplete="new-password"
                />
                <p class="text-sm text-muted-foreground">
                    Déjalo vacío para conservar la contraseña actual.
                </p>
                <InputError :message="form.errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">Confirmar contraseña nueva</Label>
                <Input
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    type="password"
                    autocomplete="new-password"
                />
            </div>

            <div class="flex items-start gap-3">
                <input
                    id="email_verified"
                    v-model="form.email_verified"
                    type="checkbox"
                    class="mt-1 size-4 rounded border-input"
                />
                <Label for="email_verified">
                    Marcar correo como verificado
                </Label>
                <InputError :message="form.errors.email_verified" />
            </div>

            <div class="flex flex-wrap gap-3">
                <Button type="submit" :disabled="form.processing">
                    {{ form.processing ? 'Guardando…' : 'Guardar cambios' }}
                </Button>
                <Button variant="outline" as-child>
                    <Link href="/users">Cancelar</Link>
                </Button>
            </div>
        </form>
    </div>
</template>
