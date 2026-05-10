<template>
  <header
    class="flex z-50 items-center justify-between h-16 px-6 shadow-md relative transition-colors bg-gradient-to-br from-blue-800 via-blue-700 to-blue-600"
  >
    <button @click="$emit('toggleSidebar')" class="cursor-pointer">
      <fa-icon icon="fa-bars" class="text-lg text-white" />
    </button>

    <div class="relative flex items-center gap-4">
      <div class="relative" ref="dropdownContainerRef">
        <button
          @click="toggleDropdown"
          class="p-2 rounded-full transition hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/30 cursor-pointer"
          aria-label="Menu do usuario"
        >
          <fa-icon icon="fa-user-circle" class="text-xl text-white" />
        </button>

        <transition
          enter-active-class="transition ease-out duration-120"
          enter-from-class="opacity-0 translate-y-1 scale-95"
          enter-to-class="opacity-100 translate-y-0 scale-100"
          leave-active-class="transition ease-in duration-100"
          leave-from-class="opacity-100 translate-y-0 scale-100"
          leave-to-class="opacity-0 translate-y-1 scale-95"
        >
          <div
            v-if="dropdownOpen"
            ref="dropdownRef"
            class="absolute right-0 mt-3 w-64 origin-top-right overflow-hidden rounded-2xl border border-gray-200/70 bg-white shadow-xl ring-1 ring-black/5 backdrop-blur dark:border-gray-700/60 dark:bg-gray-900 dark:ring-white/5"
          >
            <div class="px-4 py-3">
              <p class="text-xs text-gray-500 dark:text-gray-400">Conta</p>
              <p
                class="mt-0.5 text-sm font-semibold text-gray-900 dark:text-gray-100"
              >
                Ola, {{ displayName }}.
              </p>
            </div>

            <div class="h-px bg-gray-100 dark:bg-gray-800"></div>

            <div class="p-2">
              <button
                @click="goToProfile"
                class="group flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-gray-700 transition hover:bg-gray-50 hover:text-gray-900 dark:text-gray-200 dark:hover:bg-gray-800 dark:hover:text-white cursor-pointer"
              >
                <span
                  class="flex h-9 w-9 items-center justify-center rounded-xl bg-gray-100 text-gray-700 transition group-hover:bg-white dark:bg-gray-800 dark:text-gray-200 dark:group-hover:bg-gray-700"
                >
                  <fa-icon icon="fa-user" class="text-sm" />
                </span>
                <span class="flex-1 text-left">
                  <span class="block font-medium">Meu perfil</span>
                  <span class="block text-xs text-gray-500 dark:text-gray-400">
                    Dados e preferencias
                  </span>
                </span>
              </button>

              <button
                @click="logout"
                class="group mt-1 flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-gray-700 transition hover:bg-red-50 hover:text-red-700 dark:text-gray-200 dark:hover:bg-red-500/10 dark:hover:text-red-300 cursor-pointer"
              >
                <span
                  class="flex h-9 w-9 items-center justify-center rounded-xl bg-gray-100 text-gray-700 transition group-hover:bg-red-100 group-hover:text-red-700 dark:bg-gray-800 dark:text-gray-200 dark:group-hover:bg-red-500/10 dark:group-hover:text-red-300"
                >
                  <fa-icon icon="fa-power-off" class="text-sm" />
                </span>
                <span class="flex-1 text-left">
                  <span class="block font-medium">Sair</span>
                  <span class="block text-xs text-gray-500 dark:text-gray-400">
                    Encerrar sessao
                  </span>
                </span>
              </button>
            </div>
          </div>
        </transition>
      </div>
    </div>
  </header>
</template>

<script setup>
import { ref, computed, onBeforeUnmount, onMounted } from "vue";
import Swal from "sweetalert2";
import { useRouter } from "vue-router";
import { useAuthStore } from "@/stores/auth";

const router = useRouter();
const authStore = useAuthStore();

defineEmits(["toggleSidebar"]);

const displayName = computed(() => {
  const name = authStore.userName?.trim();
  if (!name) return "";

  const parts = name.split(/\s+/);
  return parts.length === 1
    ? parts[0]
    : `${parts[0]} ${parts[parts.length - 1]}`;
});

const dropdownOpen = ref(false);
const dropdownContainerRef = ref(null);

const toggleDropdown = () => {
  dropdownOpen.value = !dropdownOpen.value;
};

const closeDropdown = () => {
  dropdownOpen.value = false;
};

const onClickOutside = (event) => {
  if (!dropdownOpen.value) return;

  const container = dropdownContainerRef.value;
  if (!container) return;

  if (!container.contains(event.target)) {
    closeDropdown();
  }
};

const onEscape = (event) => {
  if (event.key === "Escape") closeDropdown();
};

onMounted(() => {
  document.addEventListener("mousedown", onClickOutside);
  document.addEventListener("keydown", onEscape);
});

onBeforeUnmount(() => {
  document.removeEventListener("mousedown", onClickOutside);
  document.removeEventListener("keydown", onEscape);
});

const goToProfile = () => {
  closeDropdown();
  router.push("/painel/perfil");
};

const logout = async () => {
  const result = await Swal.fire({
    title: "Deseja sair?",
    text: "Voce sera desconectado.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Sim, sair",
    cancelButtonText: "Cancelar",
  });

  if (result.isConfirmed) {
    closeDropdown();
    authStore.clearAuthData();
    router.push("/login");
  }
};
</script>
