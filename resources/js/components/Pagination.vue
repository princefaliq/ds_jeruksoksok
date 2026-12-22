<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <div v-if="links.length > 3" class="flex flex-wrap justify-center gap-1 mt-6">
        <template v-for="(link, i) in links" :key="i">
            <!-- Jika link aktif / bisa diklik -->
            <Link
                v-if="link.url"
                :href="link.url"
                class="flex h-9 min-w-[36px] items-center justify-center rounded-lg px-3 text-sm font-medium transition-colors"
                :class="link.active 
                    ? 'bg-blue-600 text-white shadow-sm' 
                    : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700'"
                preserve-scroll
            >
                <!-- Logika Terjemahan -->
                <span v-if="link.label.includes('Previous')">&laquo; Sebelumnya</span>
                <span v-else-if="link.label.includes('Next')">Berikutnya &raquo;</span>
                <span v-else v-html="link.label"></span>
            </Link>
            
            <!-- Jika link tidak aktif (disabled) -->
            <span
                v-else
                class="flex h-9 min-w-[36px] items-center justify-center rounded-lg px-3 text-sm font-medium bg-gray-50 dark:bg-gray-800 text-gray-400 dark:text-gray-600 border border-gray-200 dark:border-gray-700 cursor-not-allowed"
            >
                <span v-if="link.label.includes('Previous')">&laquo; Sebelumnya</span>
                <span v-else-if="link.label.includes('Next')">Berikutnya &raquo;</span>
                <span v-else v-html="link.label"></span>
            </span>
        </template>
    </div>
</template>