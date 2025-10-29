<template>
  <div class="container py-5">
    <div class="form-wrapper mx-auto">
      <div class="card border-0 shadow-lg rounded-4">
        <div class="card-body p-5">
          <h2 class="card-title text-center mb-5 fw-bold text-primary">
            Create Advertisement
          </h2>

          <!-- SUCCESS MESSAGE -->
          <transition name="fade">
            <div
              v-if="successMessage"
              class="alert alert-success d-flex align-items-center mb-5"
              role="alert"
            >
              <i class="bi bi-check-circle-fill me-2 fs-5"></i>
              <span>{{ successMessage }}</span>
            </div>
          </transition>

          <!-- FORM -->
          <form @submit.prevent="submitForm" class="form-layout">
            <div>
              <label class="form-label fw-semibold mb-2">Title</label>
              <input
                v-model="title"
                type="text"
                class="form-control form-control-lg"
                placeholder="Enter title..."
                required
              />
            </div>

            <div>
              <label class="form-label fw-semibold mb-2">Image</label>
              <input
                ref="fileInputRef"
                type="file"
                @change="onFileChange"
                accept="image/*"
                class="form-control form-control-lg"
                required
              />
              <div
                v-if="previewUrl"
                class="preview-box mt-3 border rounded-3 overflow-hidden"
              >
                <img :src="previewUrl" alt="Preview" class="img-fluid" />
              </div>
            </div>

            <div class="mt-4">
              <button
                type="submit"
                class="btn btn-primary btn-lg rounded-pill py-3 w-100"
                :disabled="isSubmitting"
              >
                <i class="bi bi-magic me-2"></i>
                <span v-if="!isSubmitting">Generate Advertisement</span>
                <span v-else>
                  <span class="spinner-border spinner-border-sm me-2"></span>
                  Generating...
                </span>
              </button>
            </div>
          </form>

          <!-- RESULT SECTION -->
          <transition name="fade">
            <div v-if="result" class="mt-5 pt-4 border-top">
              <h3 class="h5 fw-semibold mb-3 text-secondary">
                Generated Files
              </h3>

              <div class="result-box alert alert-light border rounded-3 p-3">
                <div class="file-block">
                  <strong class="text-primary">index.html</strong>
                  <pre class="code-preview">{{ result.code.index }}</pre>
                </div>
                <div class="file-block mt-3">
                  <strong class="text-primary">scripts.js</strong>
                  <pre class="code-preview">{{ result.code.script }}</pre>
                </div>
              </div>
            </div>
          </transition>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from "vue";
import axios from "axios";

const title = ref("");
const image = ref<File | null>(null);
const previewUrl = ref<string | null>(null);
const result = ref<any>(null);
const successMessage = ref<string | null>(null);
const isSubmitting = ref(false);
const fileInputRef = ref<HTMLInputElement | null>(null);

const onFileChange = (e: Event) => {
  const files = (e.target as HTMLInputElement).files;
  if (files && files[0]) {
    image.value = files[0];
    previewUrl.value = URL.createObjectURL(files[0]);
  } else {
    previewUrl.value = null;
  }
};

const submitForm = async () => {
  if (isSubmitting.value) return;

  isSubmitting.value = true;
  result.value = null;
  successMessage.value = null;

  const formData = new FormData();
  formData.append("title", title.value);
  if (image.value) formData.append("image", image.value);

  try {
    const { data } = await axios.post("http://localhost:8083/api/ads", formData);
    result.value = data;
    successMessage.value = "Advertisement created successfully! 🎉";

    // Reset form
    title.value = "";
    image.value = null;
    previewUrl.value = null;
    if (fileInputRef.value) fileInputRef.value.value = "";
  } catch (error: any) {
    console.error("❌ Error while posting ad:", error);
    alert("An error occurred while creating the advertisement.");
  } finally {
    isSubmitting.value = false;
  }
};
</script>

<style scoped>
/* --- Layout --- */
.form-wrapper {
  max-width: 650px;
  width: 100%;
}

.form-layout {
  display: flex;
  flex-direction: column;
  gap: 2rem; /* <-- większy odstęp między polami */
}

/* --- Card --- */
.card {
  transition: all 0.3s ease-in-out;
}
.card:hover {
  transform: translateY(-3px);
  box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.15);
}

/* --- Image preview --- */
.preview-box {
  max-height: 250px;
  background-color: #f8f9fa;
  display: flex;
  align-items: center;
  justify-content: center;
}
.preview-box img {
  max-height: 250px;
  object-fit: contain;
}

/* --- Code result --- */
.code-preview {
  background-color: #f8f9fa;
  font-family: monospace;
  font-size: 0.85rem;
  white-space: pre-wrap;
  word-break: break-word;
  padding: 0.75rem;
  border-radius: 0.5rem;
  max-height: 200px;
  overflow-y: auto;
}

/* --- Fade animation --- */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
