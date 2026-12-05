<template>
  <div>
    <label v-if="label" class="block text-xs font-medium text-[#726161] mb-1.5">
      {{ label }} <span v-if="required" class="text-[#DC5656]">*</span>
    </label>

    <div
      class="relative flex flex-col items-center justify-center rounded-xl border-2 border-dashed transition-colors cursor-pointer overflow-hidden group"
      :class="dragActive ? 'border-[#C77D87] bg-[#FDF5F3]' : 'border-[#E6D6D3] bg-white hover:border-[#C77D87]/50'"
      @click="openFilePicker"
      @dragover.prevent="dragActive = true"
      @dragleave.prevent="dragActive = false"
      @drop.prevent="onDrop"
    >
      <!-- Preview -->
      <img
        v-if="modelValue && !previewFailed"
        :src="modelValue"
        :alt="label || 'Image preview'"
        class="max-h-48 w-auto object-contain p-4"
        @error="previewFailed = true"
      />
      <div v-else-if="!uploading" class="flex flex-col items-center justify-center py-10 px-4 text-center">
        <div class="w-12 h-12 rounded-full bg-[#F9F2F0] text-[#C77D87] flex items-center justify-center mb-3">
          <CloudUpload class="w-5 h-5" />
        </div>
        <p class="text-sm font-semibold text-[#292323]">
          {{ previewFailed ? 'Image could not be loaded' : 'Click or drag an image here to upload' }}
        </p>
        <p class="text-xs text-[#9A8989] mt-1">JPG, PNG, WEBP or SVG — up to 5 MB</p>
      </div>

      <!-- Uploading overlay -->
      <div
        v-if="uploading"
        class="absolute inset-0 bg-white/85 backdrop-blur-xs flex flex-col items-center justify-center gap-3"
      >
        <div class="w-10 h-10 rounded-full border-[3px] border-[#EBD7D4] border-t-[#C77D87] animate-spin"></div>
        <p class="text-sm font-semibold text-[#292323] tabular-nums">{{ progress }}%</p>
        <div class="w-40 h-1.5 rounded-full bg-[#F5E8E6] overflow-hidden">
          <div class="h-full bg-[#C77D87] transition-all duration-200" :style="{ width: progress + '%' }"></div>
        </div>
      </div>

      <input
        ref="fileInput"
        type="file"
        class="hidden"
        accept="image/jpeg,image/png,image/jpg,image/webp,image/svg+xml"
        @change="onFileChange"
      />
    </div>

    <!-- Current image value + actions -->
    <div v-if="modelValue" class="flex items-center justify-between gap-3 mt-2">
      <p class="text-xs text-[#9A8989] font-mono truncate">{{ modelValue }}</p>
      <button
        type="button"
        class="text-xs font-medium text-[#DC5656] hover:bg-[#FCEEEE] px-2.5 py-1 rounded-lg transition-colors shrink-0 cursor-pointer"
        @click.stop="clearValue"
      >
        Remove
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { CloudUpload } from 'lucide-vue-next';
import adminService from '@/services/adminService';
import { useToastStore } from '@/stores/toastStore';

const props = defineProps({
  modelValue: { type: String, default: '' },
  type: { type: String, required: true },
  label: { type: String, default: '' },
  required: { type: Boolean, default: false },
});

const emit = defineEmits(['update:modelValue']);

const toast = useToastStore();
const fileInput = ref(null);
const uploading = ref(false);
const dragActive = ref(false);
const progress = ref(0);
const previewFailed = ref(false);

const MAX_SIZE_BYTES = 5 * 1024 * 1024;
const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp', 'image/svg+xml'];

function openFilePicker() {
  if (!uploading.value) fileInput.value.click();
}

function onDrop(e) {
  dragActive.value = false;
  const file = e.dataTransfer?.files?.[0];
  if (file) uploadFile(file);
}

function onFileChange(e) {
  const file = e.target.files?.[0];
  if (file) uploadFile(file);
  e.target.value = '';
}

async function uploadFile(file) {
  if (!ALLOWED_TYPES.includes(file.type)) {
    toast.error('Invalid file type. Allowed: JPG, PNG, WEBP, SVG.');
    return;
  }
  if (file.size > MAX_SIZE_BYTES) {
    toast.error('Image is too large. Maximum size is 5 MB.');
    return;
  }

  previewFailed.value = false;
  uploading.value = true;
  progress.value = 0;

  const formData = new FormData();
  formData.append('image', file);
  formData.append('type', props.type);

  try {
    const res = await adminService.uploadImage(formData, (e) => {
      if (e.total) progress.value = Math.round((e.loaded / e.total) * 100);
    });
    if (res.success && res.data?.url) {
      emit('update:modelValue', res.data.url);
      toast.success('Image uploaded successfully!');
    } else {
      toast.error(res.message || 'Image upload failed.');
    }
  } catch (err) {
    const message = err.response?.data?.message || 'Image upload failed. Please try again.';
    toast.error(message);
  } finally {
    uploading.value = false;
    progress.value = 0;
  }
}

function clearValue() {
  previewFailed.value = false;
  emit('update:modelValue', '');
}
</script>
