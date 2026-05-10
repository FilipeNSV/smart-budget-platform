<!-- ✅ UPDATED: src/views/Panel/Users/Show.vue (new standard layout) -->
<template>
  <div class="space-y-4">
    <PageHeader
      title="Visualizar Usuário"
      description="Visualize os dados do usuário, status e informações adicionais."
      :badge="headerBadge"
    />

    <ErrorState
      v-if="error"
      title="Não foi possível carregar o usuário."
      :message="error"
    >
      <template #actions>
        <Button variant="secondary" label="Voltar" size="sm" @click="goBack" />
        <Button
          variant="primary"
          label="Tentar novamente"
          size="sm"
          @click="loadUser"
        />
      </template>
    </ErrorState>

    <ListCard
      v-else
      title="Detalhes"
      subtitle="Confira as informações cadastradas para este usuário."
    >
      <template #actions>
        <div class="flex items-center gap-2">
          <!-- Status -->
          <div
            class="flex items-center gap-2 px-3 py-1.5 rounded-lg border text-sm"
            :class="
              user?.is_active ?? false
                ? 'bg-green-50 text-green-700 border-green-200'
                : 'bg-red-50 text-red-700 border-red-200'
            "
          >
            <span
              class="h-2.5 w-2.5 rounded-full"
              :class="user?.is_active ?? false ? 'bg-green-500' : 'bg-red-500'"
            ></span>
            <span class="font-medium">
              {{ user?.is_active ?? false ? "Ativo" : "Desativado" }}
            </span>
          </div>

          <Button
            v-if="canEdit"
            variant="primary"
            label="Editar"
            icon="pencil"
            size="sm"
            :disabled="isLoading"
            @click="goToEdit"
          />

          <Button
            variant="secondary"
            label="Voltar"
            icon="arrow-left"
            size="sm"
            :disabled="isLoading"
            @click="goBack"
          />
        </div>
      </template>

      <LoadingCard v-if="isLoading" :lines="10" />

      <div v-else class="space-y-6">
        <!-- Main info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- Card -->
          <div class="rounded-2xl border border-gray-200 bg-white p-4">
            <p class="text-xs font-semibold text-gray-500">
              {{ labelOf("name", "Nome") }}
            </p>
            <p class="mt-1 text-sm font-semibold text-gray-900">
              {{ user?.name || "-" }}
            </p>
          </div>

          <div class="rounded-2xl border border-gray-200 bg-white p-4">
            <p class="text-xs font-semibold text-gray-500">
              {{ labelOf("email", "E-mail") }}
            </p>
            <p class="mt-1 text-sm font-semibold text-gray-900">
              {{ user?.email || "-" }}
            </p>
          </div>

          <div class="rounded-2xl border border-gray-200 bg-white p-4">
            <p class="text-xs font-semibold text-gray-500">
              {{ labelOf("role", "Função") }}
            </p>
            <p class="mt-1 text-sm font-semibold text-gray-900">
              {{
                user?.role_label || mapOptionLabel("role", user?.role) || "-"
              }}
            </p>
          </div>

          <div class="rounded-2xl border border-gray-200 bg-white p-4">
            <p class="text-xs font-semibold text-gray-500">
              {{ labelOf("phone", "Telefone") }}
            </p>
            <p class="mt-1 text-sm font-semibold text-gray-900">
              {{ user?.phone || "-" }}
            </p>
          </div>

          <div class="rounded-2xl border border-gray-200 bg-white p-4">
            <p class="text-xs font-semibold text-gray-500">
              {{ labelOf("cpf", "CPF") }}
            </p>
            <p class="mt-1 text-sm font-semibold text-gray-900">
              {{ formatCpf(user?.cpf) }}
            </p>
          </div>

          <div class="rounded-2xl border border-gray-200 bg-white p-4">
            <p class="text-xs font-semibold text-gray-500">
              {{ labelOf("created_at", "Criado em") }}
            </p>
            <p class="mt-1 text-sm font-semibold text-gray-900">
              {{ formatDateTime(user?.created_at) }}
            </p>
          </div>
        </div>

        <!-- Contacts -->
        <div class="rounded-2xl border border-gray-200 bg-white p-4">
          <div class="flex items-center justify-between gap-3">
            <div>
              <h3 class="text-sm font-bold text-gray-900">Contatos</h3>
              <p class="mt-0.5 text-xs text-gray-500">
                Informações de contato do usuário.
              </p>
            </div>
          </div>

          <div v-if="contacts.length === 0" class="mt-4 text-sm text-gray-600">
            Nenhum contato cadastrado.
          </div>

          <div v-else class="mt-4 space-y-2">
            <div
              v-for="(c, idx) in contacts"
              :key="c?.uuid || idx"
              class="flex items-center justify-between rounded-xl border border-gray-200 px-4 py-3"
            >
              <div>
                <p class="text-xs font-semibold text-gray-500">Tipo</p>
                <p class="text-sm font-semibold text-gray-900">
                  {{
                    mapRepeaterOptionLabel("contacts", "field", c?.field) || "-"
                  }}
                </p>
              </div>

              <div class="text-right">
                <p class="text-xs font-semibold text-gray-500">Valor</p>
                <p class="text-sm font-semibold text-gray-900">
                  {{ c?.value || "-" }}
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Addresses -->
        <div class="rounded-2xl border border-gray-200 bg-white p-4">
          <div class="flex items-center justify-between gap-3">
            <div>
              <h3 class="text-sm font-bold text-gray-900">Endereços</h3>
              <p class="mt-0.5 text-xs text-gray-500">
                Endereços vinculados ao usuário.
              </p>
            </div>
          </div>

          <div v-if="addresses.length === 0" class="mt-4 text-sm text-gray-600">
            Nenhum endereço cadastrado.
          </div>

          <div v-else class="mt-4 space-y-2">
            <div
              v-for="(a, idx) in addresses"
              :key="a?.uuid || idx"
              class="rounded-xl border border-gray-200 px-4 py-3"
            >
              <p class="text-sm font-semibold text-gray-900">
                {{ formatAddress(a) }}
              </p>
            </div>
          </div>
        </div>

        <!-- Permissions -->
        <div class="rounded-2xl border border-gray-200 bg-white p-4">
          <div class="flex items-center justify-between gap-3">
            <div>
              <h3 class="text-sm font-bold text-gray-900">Permissões</h3>
              <p class="mt-0.5 text-xs text-gray-500">
                Permissões do usuário por recurso.
              </p>
            </div>
          </div>

          <div
            v-if="permissions.length === 0"
            class="mt-4 text-sm text-gray-600"
          >
            Nenhuma permissão cadastrada.
          </div>

          <div
            v-else
            class="mt-4 rounded-2xl border border-gray-200 overflow-hidden"
          >
            <table class="min-w-full text-sm">
              <thead class="bg-gray-50 text-gray-600">
                <tr>
                  <th class="text-left font-semibold px-4 py-3">Recurso</th>
                  <th class="text-center font-semibold px-3 py-3">Criar</th>
                  <th class="text-center font-semibold px-3 py-3">Listar</th>
                  <th class="text-center font-semibold px-3 py-3">
                    Visualizar
                  </th>
                  <th class="text-center font-semibold px-3 py-3">Editar</th>
                  <th class="text-center font-semibold px-3 py-3">Excluir</th>
                </tr>
              </thead>

              <tbody class="divide-y divide-gray-100 bg-white">
                <tr v-for="(p, idx) in permissions" :key="p?.uuid || idx">
                  <td class="px-4 py-3 font-semibold text-gray-900">
                    {{
                      mapRepeaterOptionLabel(
                        "permissions",
                        "resource",
                        p?.resource
                      ) ||
                      p?.resource ||
                      "-"
                    }}
                  </td>

                  <td class="px-3 py-3 text-center">
                    <span
                      class="inline-flex items-center justify-center rounded-full px-2.5 py-1 text-xs font-semibold border"
                      :class="
                        p?.can_create
                          ? 'bg-green-50 text-green-700 border-green-200'
                          : 'bg-gray-50 text-gray-500 border-gray-200'
                      "
                    >
                      {{ p?.can_create ? "Sim" : "Não" }}
                    </span>
                  </td>

                  <td class="px-3 py-3 text-center">
                    <span
                      class="inline-flex items-center justify-center rounded-full px-2.5 py-1 text-xs font-semibold border"
                      :class="
                        p?.can_index
                          ? 'bg-green-50 text-green-700 border-green-200'
                          : 'bg-gray-50 text-gray-500 border-gray-200'
                      "
                    >
                      {{ p?.can_index ? "Sim" : "Não" }}
                    </span>
                  </td>

                  <td class="px-3 py-3 text-center">
                    <span
                      class="inline-flex items-center justify-center rounded-full px-2.5 py-1 text-xs font-semibold border"
                      :class="
                        p?.can_show
                          ? 'bg-green-50 text-green-700 border-green-200'
                          : 'bg-gray-50 text-gray-500 border-gray-200'
                      "
                    >
                      {{ p?.can_show ? "Sim" : "Não" }}
                    </span>
                  </td>

                  <td class="px-3 py-3 text-center">
                    <span
                      class="inline-flex items-center justify-center rounded-full px-2.5 py-1 text-xs font-semibold border"
                      :class="
                        p?.can_edit
                          ? 'bg-green-50 text-green-700 border-green-200'
                          : 'bg-gray-50 text-gray-500 border-gray-200'
                      "
                    >
                      {{ p?.can_edit ? "Sim" : "Não" }}
                    </span>
                  </td>

                  <td class="px-3 py-3 text-center">
                    <span
                      class="inline-flex items-center justify-center rounded-full px-2.5 py-1 text-xs font-semibold border"
                      :class="
                        p?.can_delete
                          ? 'bg-green-50 text-green-700 border-green-200'
                          : 'bg-gray-50 text-gray-500 border-gray-200'
                      "
                    >
                      {{ p?.can_delete ? "Sim" : "Não" }}
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Logs -->
        <div class="rounded-2xl border border-gray-200 bg-white p-4">
          <div class="flex items-center justify-between gap-3">
            <div>
              <h3 class="text-sm font-bold text-gray-900">Histórico</h3>
              <p class="mt-0.5 text-xs text-gray-500">
                Registro de alterações e ações relacionadas ao usuário.
              </p>
            </div>

            <div class="flex items-center gap-2">
              <Button
                v-if="!logsLoaded"
                variant="secondary"
                size="sm"
                icon="clock-rotate-left"
                :label="logsLoading ? 'Carregando...' : 'Carregar histórico'"
                :disabled="logsLoading"
                @click="loadLogs(true)"
              />

              <Button
                v-else
                variant="secondary"
                size="sm"
                icon="rotate"
                :label="logsLoading ? 'Atualizando...' : 'Atualizar'"
                :disabled="logsLoading"
                @click="loadLogs(false)"
              />
            </div>
          </div>

          <!-- Loading -->
          <div v-if="logsLoading" class="mt-4 text-sm text-gray-600">
            Carregando histórico...
          </div>

          <!-- Error -->
          <div v-else-if="logsError" class="mt-4 text-sm text-red-600">
            {{ logsError }}
          </div>

          <!-- Not loaded -->
          <div v-else-if="!logsLoaded" class="mt-4 text-sm text-gray-600">
            Clique em <span class="font-semibold">Carregar histórico</span> para
            exibir os registros.
          </div>

          <!-- Empty -->
          <div v-else-if="logs.length === 0" class="mt-4 text-sm text-gray-600">
            Nenhum registro no histórico.
          </div>

          <!-- List -->
          <div v-else class="mt-4 space-y-2">
            <div
              v-for="(l, idx) in logs"
              :key="l?.uuid || idx"
              class="rounded-xl border border-gray-200 px-4 py-3"
            >
              <div class="flex items-start justify-between gap-3">
                <div>
                  <p class="text-sm font-semibold text-gray-900">
                    {{ l?.title || "-" }}
                  </p>
                  <p class="mt-0.5 text-xs text-gray-500">
                    {{ formatDateTime(l?.created_at) }} · {{ l?.actor || "-" }}
                  </p>
                </div>

                <span
                  v-if="l?.event_label"
                  class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold border"
                  :class="
                    l?.event_tone || 'bg-gray-50 text-gray-600 border-gray-200'
                  "
                >
                  {{ l?.event_label }}
                </span>
              </div>

              <p class="mt-2 text-sm text-gray-700 whitespace-pre-line">
                {{ l?.description || "-" }}
              </p>
            </div>

            <!-- ✅ Pagination -->
            <div class="pt-3">
              <Pagination
                :currentPage="logsPage"
                :totalPages="logsTotalPages"
                :totalCount="logsTotalCount"
                @update:page="onLogsPageChange"
              />
            </div>
          </div>
        </div>
      </div>
    </ListCard>
  </div>

  <div class="h-14"></div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";

import { showUser } from "@/api/users";
import { showLog } from "@/api/logs";
import { formatDateTime } from '@/utils/date';

const route = useRoute();
const router = useRouter();

const userUuid = route.params.uuid;

const isLoading = ref(false);
const error = ref(null);

const user = ref(null);
const contacts = ref([]);
const addresses = ref([]);
const permissions = ref([]);

const logs = ref([]);
const logsLoaded = ref(false);
const logsLoading = ref(false);
const logsError = ref(null);

const logsPage = ref(1);
const logsLimit = ref(5); // ou 10
const logsTotalCount = ref(0);

const logsTotalPages = computed(() => {
  const total = Number(logsTotalCount.value || 0);
  const limit = Number(logsLimit.value || 1);
  return Math.max(1, Math.ceil(total / limit));
});

const fieldsSchema = ref({});
const actionsMeta = ref(null);

const headerBadge = computed(() => {
  if (isLoading.value) return { text: "Carregando", tone: "info" };
  if (error.value) return { text: "Erro", tone: "danger" };
  return { text: "Detalhes", tone: "neutral" };
});

const canEdit = computed(() => {
  const apiCanEdit = actionsMeta.value?.can_edit;
  if (typeof apiCanEdit === "boolean") return apiCanEdit;
  return true;
});

function goBack() {
  router.push({ name: "Users", query: route.query });
}

function goToEdit() {
  router.push({
    name: "UserEdit",
    params: { uuid: userUuid },
    query: route.query,
  });
}

function labelOf(fieldName, fallback) {
  return fieldsSchema.value?.[fieldName]?.label || fallback;
}

function mapOptionLabel(fieldName, value) {
  const options = fieldsSchema.value?.[fieldName]?.options || [];
  const found = options.find((o) => String(o.value) === String(value));
  return found?.label || null;
}

function mapRepeaterOptionLabel(repeaterName, fieldName, value) {
  const options =
    fieldsSchema.value?.[repeaterName]?.fields?.[fieldName]?.options || [];
  const found = options.find((o) => String(o.value) === String(value));
  return found?.label || null;
}

function formatCpf(value) {
  if (!value) return "-";
  const digits = String(value).replace(/\D/g, "");
  if (digits.length !== 11) return value;
  return digits.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, "$1.$2.$3-$4");
}

function formatAddress(a) {
  if (!a) return "-";

  const parts = [
    a?.street,
    a?.number,
    a?.district,
    a?.city,
    a?.state,
    a?.zip_code,
  ].filter(Boolean);

  return parts.length ? parts.join(", ") : "-";
}

async function loadUser() {
  isLoading.value = true;
  error.value = null;

  try {
    const response = await showUser(userUuid);

    fieldsSchema.value = response?.fields || {};
    actionsMeta.value = response?.metadata?.actions || null;

    user.value = response?.result || null;

    contacts.value = Array.isArray(user.value?.contacts)
      ? user.value.contacts
      : [];
    addresses.value = Array.isArray(user.value?.addresses)
      ? user.value.addresses
      : [];
    permissions.value = Array.isArray(user.value?.permissions)
      ? user.value.permissions
      : [];
  } catch (err) {
    console.error("Erro ao carregar usuário:", err);
    error.value = "Erro ao carregar dados do usuário.";
  } finally {
    isLoading.value = false;
  }
}

onMounted(loadUser);

async function loadLogs(reset = false) {
  if (logsLoading.value) return;

  logsLoading.value = true;
  logsError.value = null;

  try {
    if (reset) logsPage.value = 1;

    const response = await showLog("user", userUuid, {
      page: logsPage.value,
      limit: logsLimit.value,
    });

    logs.value = Array.isArray(response?.result?.logs)
      ? response.result.logs
      : [];

    logsTotalCount.value = Number(response?.count ?? 0);

    logsLoaded.value = true;
  } catch (err) {
    console.error("Erro ao carregar histórico:", err);
    logsError.value = "Erro ao carregar histórico.";
  } finally {
    logsLoading.value = false;
  }
}

async function onLogsPageChange(newPage) {
  logsPage.value = newPage;
  await loadLogs(false);
}
</script>
