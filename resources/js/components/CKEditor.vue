<script setup lang="ts">
import { ref, watch } from 'vue';
import { Ckeditor } from '@ckeditor/ckeditor5-vue';
import {
    ClassicEditor,
    Essentials,
    Paragraph,
    Heading,
    Bold,
    Italic,
    Link,
    List,
    BlockQuote,
    Table,
    Image,
    ImageUpload,
    SimpleUploadAdapter,
    Undo,
    Indent,          // ← tambahkan
    IndentBlock,     // ← tambahkan
} from 'ckeditor5';

import 'ckeditor5/ckeditor5.css';
import "../../css/ckeditor.css";

const props = defineProps<{
    modelValue: string;
    placeholder?: string;
}>();

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

const editor = ref(ClassicEditor);
const editorData = ref(props.modelValue);

watch(() => props.modelValue, (newVal) => {
    if (newVal !== editorData.value) {
        editorData.value = newVal;
    }
});

watch(editorData, (newVal) => {
    emit('update:modelValue', newVal);
});

const editorConfig = {
    licenseKey: 'GPL',
    placeholder: props.placeholder ?? 'Tulis konten di sini...',
    plugins: [
        Essentials,
        Paragraph,
        Heading,
        Bold,
        Italic,
        Link,
        List,
        BlockQuote,
        Table,
        Image,
        ImageUpload,
        SimpleUploadAdapter,
        Undo,
        Indent,          // ← tambahkan
        IndentBlock,     // ← tambahkan
    ],
    simpleUpload: {
        uploadUrl: '/admin/upload/ckeditor',
        headers: {
            'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content || '',
        },
    },
    toolbar: [
        'heading', '|',
        'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|',
        'outdent', 'indent', '|',
        'imageUpload', 'blockQuote', 'insertTable', 'undo', 'redo',
    ],
};
</script>

<template>
    <Ckeditor
        v-model="editorData"
        :editor="editor"
        :config="editorConfig"
    />
</template>
