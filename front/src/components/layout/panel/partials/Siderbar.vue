<script setup>
import { ref, computed } from "vue";
import { useRoute } from "vue-router";
import { useI18n } from "vue-i18n";
import { getFilteredMenuSections } from "@/config/menu.js";

defineProps(["sidebarOpen"]);

const route = useRoute();
const { t } = useI18n();

const openDropdowns = ref([]);

const toggleDropdown = (name) => {
  if (openDropdowns.value.includes(name)) {
    openDropdowns.value = openDropdowns.value.filter((id) => id !== name);
    return;
  }

  openDropdowns.value.push(name);
};

const isDropdownOpen = (name) => openDropdowns.value.includes(name);
const isActive = (path) => route.path === path;
const filteredSections = computed(() => getFilteredMenuSections());
</script>

<template>
  <aside
    :class="[
      'h-full overflow-hidden border-r border-white/10 bg-gradient-to-b from-blue-600 via-blue-500 to-blue-400 shadow-lg transition-all duration-300',
      sidebarOpen ? 'w-64' : 'w-0',
      'md:static fixed top-0 left-0 z-50',
    ]"
  >
    <div v-if="sidebarOpen" class="flex h-full flex-col">
      <div
        class="flex h-16 items-center justify-between border-b border-white/10 px-18 text-center"
      >
        <a
          href="/painel/inicio"
          class="flex flex-col leading-tight text-white"
        >
          <span class="text-xl font-bold tracking-wide">Smart Budget</span>
          <span class="text-[11px] text-blue-100">Portfolio demo panel</span>
        </a>

        <button
          class="text-white/90 transition hover:text-white md:hidden"
          @click="$emit('toggleSidebar')"
        >
          <fa-icon icon="fa-times" class="text-base" />
        </button>
      </div>

      <nav class="flex-1 overflow-y-auto px-3 py-4">
        <div
          v-for="section in filteredSections"
          :key="section.section"
          class="mb-5"
        >
          <div
            class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-[0.12em] text-blue-100/80"
          >
            {{ t(`menus.${section.section}`) }}
          </div>

          <ul class="space-y-1">
            <template v-for="item in section.items" :key="item.name">
              <li v-if="item.type === 'main_menu'">
                <router-link
                  :to="item.path"
                  :class="[
                    'group flex items-center rounded-xl px-3 py-2.5 text-sm text-white/95 transition-all duration-200',
                    'hover:bg-white/10 hover:text-white',
                    isActive(item.path)
                      ? 'bg-white/15 font-semibold shadow-sm ring-1 ring-white/10'
                      : '',
                  ]"
                >
                  <fa-icon
                    :icon="`fa-${item.icon}`"
                    class="mr-3 w-5 text-center text-sm text-white/90 transition group-hover:text-white"
                  />
                  <span class="truncate">{{ t(`menus.${item.name}`) }}</span>
                </router-link>
              </li>

              <li v-else-if="item.type === 'parent_menu'">
                <button
                  type="button"
                  class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-sm text-white/95 transition-all duration-200 hover:bg-white/10 hover:text-white"
                  @click="toggleDropdown(item.name)"
                >
                  <div class="flex items-center">
                    <fa-icon
                      :icon="`fa-${item.icon}`"
                      class="mr-3 w-5 text-center text-sm text-white/90"
                    />
                    <span>{{ t(`menus.${item.name}`) }}</span>
                  </div>

                  <fa-icon
                    :icon="
                      isDropdownOpen(item.name)
                        ? 'fa-chevron-up'
                        : 'fa-chevron-down'
                    "
                    class="text-xs text-white/80"
                  />
                </button>

                <transition name="fade">
                  <ul
                    v-if="isDropdownOpen(item.name)"
                    class="mt-1 space-y-1 pl-3"
                  >
                    <li v-for="child in item.children" :key="child.name">
                      <router-link
                        :to="child.path"
                        :class="[
                          'group flex items-center rounded-xl px-3 py-2 text-sm text-white/85 transition-all duration-200',
                          'hover:bg-white/10 hover:text-white',
                          isActive(child.path)
                            ? 'bg-white/15 font-medium ring-1 ring-white/10'
                            : '',
                        ]"
                      >
                        <fa-icon
                          :icon="`fa-${child.icon}`"
                          class="mr-3 w-5 text-center text-xs text-white/80 transition group-hover:text-white"
                        />
                        <span class="truncate">
                          {{ t(`menus.${child.name}`) }}
                        </span>
                      </router-link>
                    </li>
                  </ul>
                </transition>
              </li>
            </template>
          </ul>
        </div>
      </nav>
    </div>
  </aside>
</template>
