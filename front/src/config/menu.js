import { useAuthStore } from "../stores/auth";

export const menuSections = [
  {
    section: "dashboard",
    items: [
      {
        type: "main_menu",
        name: "home",
        path: "/painel/inicio",
        icon: "home",
      },
    ],
  },
  {
    section: "registrations",
    items: [
      {
        type: "main_menu",
        name: "users",
        path: "/painel/users",
        icon: "users-gear",
        requiredPermission: "users",
      },
      {
        type: "main_menu",
        name: "customers",
        path: "/painel/customers",
        icon: "people-group",
        requiredPermission: "customers",
      },
    ],
  },
  {
    section: "projectsManagement",
    items: [
      {
        type: "main_menu",
        name: "projects",
        path: "/painel/projects",
        icon: "folder-open",
        requiredPermission: "projects",
      },
      {
        type: "main_menu",
        name: "budgets",
        path: "/painel/budgets",
        icon: "calculator",
        requiredPermission: "budgets",
      },
      {
        type: "main_menu",
        name: "projectProposals",
        path: "/painel/project-proposals",
        icon: "file-lines",
        requiredPermission: "project_proposals",
      },
    ],
  },
];

function filterItemsByPermission(items, permissions, isAdmin) {
  return items
    .filter((item) => {
      if (isAdmin) {
        return true;
      }

      if (!item.requiredPermission) {
        return true;
      }

      return permissions.includes(item.requiredPermission);
    })
    .map((item) => ({
      ...item,
      children: item.children
        ? filterItemsByPermission(item.children, permissions, isAdmin)
        : [],
    }));
}

export function getFilteredMenuSections() {
  const authStore = useAuthStore();

  const isAdmin = authStore.isAdmin === true;
  const permissions = Array.isArray(authStore.userMenus)
    ? authStore.userMenus
    : [];

  return menuSections
    .map((section) => ({
      ...section,
      items: filterItemsByPermission(section.items, permissions, isAdmin),
    }))
    .filter((section) => section.items.length > 0);
}
