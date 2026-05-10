import { defineStore } from "pinia";
import { ref } from "vue";
import { me } from "../api/auth";

export const useAuthStore = defineStore("auth", () => {
    // Estados principais
    const userUuid = ref(null);
    const userName = ref(null);
    const isAdmin = ref(null);
    const userMenus = ref([]);

    // Helper seguro para parse do localStorage
    const safeParse = (key, fallback) => {
        try {
            const item = localStorage.getItem(key);
            return item ? JSON.parse(item) : fallback;
        } catch {
            return fallback;
        }
    };

    // Recupera os dados do localStorage ao carregar a store
    const loadFromStorage = () => {
        userUuid.value = safeParse("userUuid", null);
        userName.value = safeParse("userName", null);
        isAdmin.value = safeParse("isAdmin", null);
        userMenus.value = safeParse("userMenus", {});
    };

    // Carrega os dados ao inicializar a store
    loadFromStorage();

    // Função para buscar os dados do usuário (e salvar no localStorage)
    const fetchUserData = async () => {
        try {
            const response = await me();
            userUuid.value = response.uuid;
            userName.value = response.name;
            userMenus.value = response.menus;
            isAdmin.value = response.is_admin === true;

            // Salva os dados no localStorage
            localStorage.setItem("userUuid", JSON.stringify(userUuid.value));
            localStorage.setItem("userName", JSON.stringify(userName.value));
            localStorage.setItem("userMenus", JSON.stringify(userMenus.value));

            if (isAdmin.value) {
                localStorage.setItem("isAdmin", "true");
            } else {
                localStorage.removeItem("isAdmin");
            }
        } catch (error) {
            console.error("Erro ao carregar dados do usuário:", error);
        }
    };

    // Limpa os dados no localStorage e no estado
    const clearAuthData = () => {
        userUuid.value = null;
        userName.value = null;
        isAdmin.value = null;
        userMenus.value = [];

        localStorage.clear();
    };

    // Função para obter o token do localStorage
    const getToken = () => {
        let token = null;
        try {
            token = localStorage.getItem("token");
        } catch {
            localStorage.removeItem("token");
        }
        return token;
    }

    return { userUuid, userName, isAdmin, userMenus, fetchUserData, clearAuthData, getToken };
});
