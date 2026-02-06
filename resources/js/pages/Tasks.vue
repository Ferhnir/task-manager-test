<script setup lang="ts">
import {Head, Link} from "@inertiajs/vue3";

defineProps<{
    tasks: {
        id: number
        name: string
        order: number
    }[]
}>()
</script>

<template>
    <Head title="Project Tasks">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>
    <div class="min-h-screen grid place-items-center">
        <Link href="/">
            Back to home
        </Link>
        <div class="space-y-2">
            <div
                v-for="task in tasks"
                :key="task.id"
                class="border rounded p-3"
            >
                <div class="font-medium">
                    {{ task.name }}
                </div>

                <div class="text-sm text-gray-500">
                    Order: {{ task.order }}
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
