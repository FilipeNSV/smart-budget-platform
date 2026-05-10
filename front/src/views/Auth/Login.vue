<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-800 via-blue-700 to-blue-600 px-4">
    <div class="flex flex-col items-center w-full max-w-md space-y-6">
      <div class="w-full rounded-3xl border border-white/20 bg-white/10 px-6 py-5 text-center text-white shadow-2xl backdrop-blur">
        <p class="text-xs uppercase tracking-[0.28em] text-blue-100">Portfolio Demo</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight">Smart Budget Platform</h1>
        <p class="mt-2 text-sm text-blue-100">Authentication, permissions and project management demo.</p>
      </div>

      <div class="w-full rounded-2xl bg-white/95 p-8 space-y-6 shadow-2xl backdrop-blur">
        <div class="text-center space-y-1">
          <h2 class="text-2xl font-bold text-gray-800">
            Acessar painel
          </h2>
          <p class="text-sm text-gray-500">
            Use suas credenciais de demonstracao
          </p>
        </div>

        <form @submit.prevent="handleLogin" class="space-y-4">
          <div>
            <label class="block mb-1 text-sm font-medium text-gray-600">
              Email
            </label>
            <input
              type="email"
              v-model="email"
              placeholder="demo@example.com"
              class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                     focus:ring-2 focus:ring-blue-500
                     focus:border-blue-500
                     outline-none transition"
              required
            />
          </div>

          <div>
            <label class="block mb-1 text-sm font-medium text-gray-600">
              Senha
            </label>
            <input
              type="password"
              v-model="password"
              placeholder="********"
              class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                     focus:ring-2 focus:ring-blue-500
                     focus:border-blue-500
                     outline-none transition"
              required
            />
          </div>

          <button
            v-if="!isLoading"
            type="submit"
            class="w-full py-3 rounded-lg cursor-pointer
                   bg-blue-600 text-white font-semibold
                   hover:bg-blue-700 transition
                   focus:ring-2 focus:ring-blue-400"
          >
            Entrar
          </button>

          <button
            v-else
            disabled
            class="w-full py-3 rounded-lg
                   bg-blue-300 text-white
                   flex items-center justify-center gap-2"
          >
            <Loading />
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "../../stores/auth";
import { login } from "../../api/auth";
import Swal from "sweetalert2";

const router = useRouter();
const authStore = useAuthStore();
const email = ref("");
const password = ref("");
const isLoading = ref(false);

const handleLogin = async () => {
  isLoading.value = true;

  try {
    await authStore.clearAuthData();

    const response = await login({
      email: email.value,
      password: password.value,
    });

    localStorage.setItem("token", response.access_token);

    await Swal.fire({
      icon: "success",
      title: "Login realizado",
      text: "Redirecionando para o painel de demonstracao...",
      timer: 2000,
      showConfirmButton: false,
    });

    await authStore.fetchUserData();

    router.push("/painel/inicio");
  } catch (error) {
    const apiMessage = error?.response?.data?.message || "Conexao com o servidor instavel. Tente novamente em instantes.";

    Swal.fire({
      icon: "error",
      title: "Erro ao fazer login",
      text: apiMessage,
      confirmButtonText: "Ok",
    });
  }

  isLoading.value = false;
};
</script>
