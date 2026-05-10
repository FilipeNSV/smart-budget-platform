<template>
  <div class="flex h-screen bg-gray-100 relative">
    <!-- Backdrop (apenas mobile) -->
    <div
      v-if="sidebarOpen"
      class="fixed inset-0 bg-black/40 backdrop-blur-[1px] z-40 md:hidden"
      @click="sidebarOpen = false"
    ></div>

    <!-- Sidebar -->
    <Sidebar
      :sidebarOpen="sidebarOpen"
      @toggleSidebar="toggleSidebar"
      @closeSidebar="sidebarOpen = false"
    />

    <!-- Main Content -->
    <div class="flex min-w-0 flex-col flex-1">
      <Header @toggleSidebar="toggleSidebar" />
      <main class="flex-1 overflow-y-auto transition-colors duration-300">
        <div class="mx-auto w-full max-w-[1600px] p-6">
          <RouterView />
        </div>
      </main>

      <!-- Footer fora do scroll -->
      <Footer />
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from "vue";
import Sidebar from "./partials/Siderbar.vue";
import Header from "./partials/Header.vue";
import Footer from "./partials/Footer.vue";

const sidebarOpen = ref(true);

const toggleSidebar = () => {
  sidebarOpen.value = !sidebarOpen.value;
};

onMounted(() => {
  if (window.innerWidth < 768) sidebarOpen.value = false;
});

// Opcional: trava o scroll do body quando sidebar estiver aberto no mobile
watch(sidebarOpen, (open) => {
  if (window.innerWidth < 768) {
    document.body.classList.toggle("overflow-hidden", open);
  }
});
</script>
