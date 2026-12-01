<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Usuarios', href: '/users' },
            { title: 'Crear usuario', href: '/users/create' },
        ],
    },
});

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: 1,
    email_verified: false,
});

function submit(): void {
    form.post('/users');
}
</script>

<template>
    <Head title="Crear usuario" />

    <div class="mx-auto max-w-2xl space-y-6 p-4 md:p-8">
        <div>
            <h1 class="text-2xl font-semibold">Crear usuario</h1>
            <p class="text-sm text-muted-foreground">
                Completa los datos de la cuenta.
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
                <Label for="password">Contraseña inicial</Label>
                <Input
                    id="password"
                    v-model="form.password"
                    type="password"
                    autocomplete="new-password"
                    required
                />
                <InputError :message="form.errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">Confirmar contraseña</Label>
                <Input
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    required
                />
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

            <div class="flex items-start gap-3">
                <input
                    id="email_verified"
                    v-model="form.email_verified"
                    type="checkbox"
                    class="mt-1 size-4 rounded border-input"
                />
                <div class="grid gap-1">
                    <Label for="email_verified">Marcar correo como verificado</Label>
                    <p class="text-sm text-muted-foreground">
                        Si no lo marcas, el usuario deberá verificar su correo
                        antes de entrar al panel.
                    </p>
                </div>
                <InputError :message="form.errors.email_verified" />
            </div>

            <div class="flex flex-wrap gap-3">
                <Button type="submit" :disabled="form.processing">
                    {{ form.processing ? 'Guardando…' : 'Crear usuario' }}
                </Button>
                <Button variant="outline" as-child>
                    <Link href="/users">Cancelar</Link>
                </Button>
            </div>
        </form>
    </div>
</template>
