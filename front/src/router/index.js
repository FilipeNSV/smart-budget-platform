import { createRouter, createWebHistory } from "vue-router";
import { useAuthStore } from "../stores/auth";

import Login from "../views/Auth/Login.vue";
import Panel from "../components/layout/panel/Panel.vue";
import Home from "../views/Panel/Main/Home.vue";

import UserProfile from "../views/Panel/Main/Profile.vue";
import Users from "@/views/Panel/Users/Index.vue";
import UserCreate from "@/views/Panel/Users/Create.vue";
import UserEdit from "@/views/Panel/Users/Edit.vue";
import UserShow from "@/views/Panel/Users/Show.vue";

import Customers from "@/views/Panel/Customers/Index.vue";
import CustomerCreate from "@/views/Panel/Customers/Create.vue";
import CustomerEdit from "@/views/Panel/Customers/Edit.vue";
import CustomerShow from "@/views/Panel/Customers/Show.vue";

import Projects from "@/views/Panel/Projects/Index.vue";
import ProjectCreate from "@/views/Panel/Projects/Create.vue";
import ProjectEdit from "@/views/Panel/Projects/Edit.vue";
import ProjectShow from "@/views/Panel/Projects/Show.vue";

import Budgets from "@/views/Panel/Budgets/Index.vue";
import BudgetCreate from "@/views/Panel/Budgets/Create.vue";
import BudgetEdit from "@/views/Panel/Budgets/Edit.vue";
import BudgetShow from "@/views/Panel/Budgets/Show.vue";

import ProjectProposals from "@/views/Panel/ProjectProposals/Index.vue";
import ProjectProposalCreate from "@/views/Panel/ProjectProposals/Create.vue";
import ProjectProposalEdit from "@/views/Panel/ProjectProposals/Edit.vue";
import ProjectProposalShow from "@/views/Panel/ProjectProposals/Show.vue";

const routes = [
  {
    path: "/login",
    name: "Login",
    component: Login,
  },
  {
    path: "/",
    redirect: "/login",
  },
  {
    path: "/painel",
    component: Panel,
    meta: { requiresAuth: true },
    children: [
      {
        path: "",
        redirect: { name: "Home" },
      },
      {
        path: "inicio",
        name: "Home",
        component: Home,
      },
      {
        path: "perfil",
        name: "UserProfile",
        component: UserProfile,
      },
      {
        path: "users",
        name: "Users",
        component: Users,
      },
      {
        path: "users/create",
        name: "UserCreate",
        component: UserCreate,
      },
      {
        path: "users/edit/:uuid",
        name: "UserEdit",
        component: UserEdit,
      },
      {
        path: "users/show/:uuid",
        name: "UserShow",
        component: UserShow,
      },
      {
        path: "customers",
        name: "Customers",
        component: Customers,
      },
      {
        path: "customers/create",
        name: "CustomerCreate",
        component: CustomerCreate,
      },
      {
        path: "customers/edit/:uuid",
        name: "CustomerEdit",
        component: CustomerEdit,
      },
      {
        path: "customers/show/:uuid",
        name: "CustomerShow",
        component: CustomerShow,
      },
      {
        path: "projects",
        name: "Projects",
        component: Projects,
      },
      {
        path: "projects/create",
        name: "ProjectCreate",
        component: ProjectCreate,
      },
      {
        path: "projects/edit/:uuid",
        name: "ProjectEdit",
        component: ProjectEdit,
      },
      {
        path: "projects/show/:uuid",
        name: "ProjectShow",
        component: ProjectShow,
      },
      {
        path: "budgets",
        name: "Budgets",
        component: Budgets,
      },
      {
        path: "budgets/create",
        name: "BudgetCreate",
        component: BudgetCreate,
      },
      {
        path: "budgets/edit/:uuid",
        name: "BudgetEdit",
        component: BudgetEdit,
      },
      {
        path: "budgets/show/:uuid",
        name: "BudgetShow",
        component: BudgetShow,
      },
      {
        path: "project-proposals",
        name: "ProjectProposals",
        component: ProjectProposals,
      },
      {
        path: "project-proposals/create",
        name: "ProjectProposalCreate",
        component: ProjectProposalCreate,
      },
      {
        path: "project-proposals/edit/:uuid",
        name: "ProjectProposalEdit",
        component: ProjectProposalEdit,
      },
      {
        path: "project-proposals/show/:uuid",
        name: "ProjectProposalShow",
        component: ProjectProposalShow,
      },
    ],
  },
];

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
});

const isAuthenticated = () => {
  const authStore = useAuthStore();
  const token = authStore.getToken();

  if (!token) {
    authStore.clearAuthData();
    return false;
  }

  return true;
};

router.beforeEach((to, from, next) => {
  if (to.meta.requiresAuth && !isAuthenticated()) {
    next("/login");
    return;
  }

  next();
});

export default router;
