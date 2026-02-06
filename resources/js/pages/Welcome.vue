<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import {ref, watch} from 'vue'
import { router } from '@inertiajs/vue3'

defineProps<{
    projects: {
        id: number
        name: string
    }[]
}>()

const selectedProject = ref<number | null>(null)

watch(selectedProject, (id) => {
    if (id) {
        router.visit(`/projects/${id}/tasks`)
    }
})

</script>

<template>
    <Head title="Welcome">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>

    <div class="min-h-screen grid place-items-center">
        <div>
            <label class="block mb-2 text-sm font-medium text-center">
                Select project
            </label>

            <select
                v-model="selectedProject"
                class="border rounded px-3 py-2 w-64"
            >
                <option :value="null" disabled>
                    -- choose a project --
                </option>

                <option
                    v-for="project in projects"
                    :key="project.id"
                    :value="project.id"
                >
                    {{ project.name }}
                </option>
            </select>
        </div>
    </div>
</template>
