<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-start justify-between gap-4">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Meu perfil</h1>
        <p class="mt-1 text-sm text-gray-500">
          Visualize e edite seus dados cadastrados no sistema.
        </p>
      </div>

      <!-- Status -->
      <div class="flex items-center gap-2">
        <span
          v-if="user?.is_active !== undefined"
          class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold"
          :class="
            user.is_active
              ? 'bg-green-100 text-green-700'
              : 'bg-red-100 text-red-700'
          "
        >
          <span
            class="mr-2 h-2 w-2 rounded-full"
            :class="user.is_active ? 'bg-green-600' : 'bg-red-600'"
          ></span>
          {{ user.is_active ? "Ativo" : "Inativo" }}
        </span>
      </div>
    </div>

    <!-- Loading -->
    <div
      v-if="loading"
      class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm"
    >
      <div class="animate-pulse space-y-4">
        <div class="h-5 w-48 rounded bg-gray-200"></div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
          <div
            v-for="i in 6"
            :key="i"
            class="h-16 rounded-xl bg-gray-100"
          ></div>
        </div>
      </div>
    </div>

    <!-- Error -->
    <div
      v-else-if="error"
      class="rounded-2xl border border-red-200 bg-red-50 p-6 text-red-700"
    >
      <p class="font-semibold">Não foi possível carregar seu perfil.</p>
      <p class="mt-1 text-sm opacity-90">{{ error }}</p>

      <button
        class="mt-4 inline-flex items-center rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700"
        @click="fetchProfile"
      >
        Tentar novamente
      </button>
    </div>

    <!-- ===================== -->
    <!-- CARD 1: Dados usuário  -->
    <!-- ===================== -->
    <div
      v-else
      class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden"
    >
      <!-- Card header -->
      <div
        class="flex items-center justify-between gap-4 px-6 py-4 bg-gray-50 border-b border-gray-200"
      >
        <div>
          <p class="text-sm font-semibold text-gray-900">Dados do usuário</p>
          <p class="text-xs text-gray-500">Informações básicas da sua conta</p>
        </div>

        <div class="flex items-center gap-2">
          <button
            v-if="!isEditing"
            class="inline-flex items-center rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
            @click="startEdit"
          >
            Editar
          </button>

          <button
            v-if="!isEditing"
            class="inline-flex items-center rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
            @click="fetchProfile"
          >
            Atualizar
          </button>          
        </div>
      </div>

      <!-- Fields grid -->
      <div class="p-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
          <div
            v-for="field in baseFields"
            :key="field.name"
            class="rounded-2xl border border-gray-200 bg-white p-4"
          >
            <div class="flex items-start justify-between gap-2">
              <div class="w-full">
                <p
                  class="text-xs font-semibold uppercase tracking-wide text-gray-500"
                >
                  {{ field.label }}
                </p>

                <!-- VIEW -->
                <p
                  v-if="!isEditing || isDisabled(field)"
                  class="mt-1 text-sm font-semibold text-gray-900 break-words"
                  :class="isDisabled(field) ? 'opacity-70' : ''"
                >
                  {{ formatValue(field, user?.[field.name]) }}
                </p>

                <!-- EDIT -->
                <div v-else class="mt-2">
                  <input
                    v-if="field.type === 'text' || field.type === 'email'"
                    v-model="form[field.name]"
                    :type="field.type === 'email' ? 'email' : 'text'"
                    class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100"
                    :class="
                      fieldErrors[field.name]
                        ? 'border-red-300 focus:border-red-400 focus:ring-red-100'
                        : ''
                    "
                  />

                  <select
                    v-else-if="field.type === 'select'"
                    v-model="form[field.name]"
                    class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100"
                    :class="
                      fieldErrors[field.name]
                        ? 'border-red-300 focus:border-red-400 focus:ring-red-100'
                        : ''
                    "
                  >
                    <option value="" disabled>Selecione</option>
                    <option
                      v-for="opt in field.options || []"
                      :key="opt.value"
                      :value="opt.value"
                    >
                      {{ opt.label }}
                    </option>
                  </select>

                  <div
                    v-else-if="field.type === 'boolean'"
                    class="mt-1 flex items-center gap-3"
                  >
                    <label
                      class="inline-flex items-center gap-2 text-sm text-gray-700"
                    >
                      <input
                        type="checkbox"
                        v-model="form[field.name]"
                        class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-200"
                      />
                      {{ form[field.name] ? "Sim" : "Não" }}
                    </label>
                  </div>

                  <input
                    v-else
                    v-model="form[field.name]"
                    type="text"
                    class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100"
                    :class="
                      fieldErrors[field.name]
                        ? 'border-red-300 focus:border-red-400 focus:ring-red-100'
                        : ''
                    "
                  />

                  <p
                    v-if="fieldErrors[field.name]"
                    class="mt-1 text-xs text-red-600"
                  >
                    {{ fieldErrors[field.name] }}
                  </p>
                </div>

                <p v-if="isDisabled(field)" class="mt-2 text-xs text-gray-400">
                  Campo protegido
                </p>
              </div>

              <span
                v-if="field.required"
                class="inline-flex rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-700"
              >
                Obrigatório
              </span>
            </div>
          </div>
        </div>

        <!-- Errors / Success -->
        <div
          v-if="saveError"
          class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"
        >
          {{ saveError }}
        </div>

        <div
          v-if="saveSuccess"
          class="mt-4 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700"
        >
          Dados atualizados com sucesso.
        </div>
      </div>
    </div>

    <!-- ===================== -->
    <!-- CARD 2: Contatos      -->
    <!-- ===================== -->
    <div
      v-if="contactsField"
      class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden"
    >
      <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
        <p class="text-sm font-semibold text-gray-900">Contatos</p>
        <p class="text-xs text-gray-500">WhatsApp, website, e-mail, etc.</p>
      </div>

      <div class="p-6">
        <!-- VIEW -->
        <div v-if="!isEditing" class="space-y-3">
          <template
            v-if="Array.isArray(user?.contacts) && user.contacts.length"
          >
            <div
              v-for="(row, idx) in user.contacts"
              :key="row.uuid || idx"
              class="rounded-2xl border border-gray-200 bg-white p-4"
            >
              <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div>
                  <p
                    class="text-xs font-semibold uppercase tracking-wide text-gray-500"
                  >
                    Tipo
                  </p>
                  <p class="mt-1 text-sm font-semibold text-gray-900">
                    {{
                      formatRepeaterValue(contactsSubField("field"), row.field)
                    }}
                  </p>
                </div>

                <div>
                  <p
                    class="text-xs font-semibold uppercase tracking-wide text-gray-500"
                  >
                    Valor
                  </p>
                  <p
                    class="mt-1 text-sm font-semibold text-gray-900 break-words"
                  >
                    {{ row.value || "—" }}
                  </p>
                </div>
              </div>
            </div>
          </template>

          <p v-else class="text-sm text-gray-400">Nenhum contato cadastrado.</p>
        </div>

        <!-- EDIT -->
        <div v-else class="space-y-3">
          <div class="flex items-center justify-between">
            <p class="text-sm font-semibold text-gray-700">
              Gerenciar contatos
            </p>

            <button
              type="button"
              class="inline-flex items-center rounded-xl border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 disabled:opacity-60"
              @click="addRepeaterItem(contactsField)"
              :disabled="saving"
            >
              + Adicionar contato
            </button>
          </div>

          <div
            v-for="(row, idx) in form.contacts"
            :key="row.uuid || idx"
            class="rounded-2xl border border-gray-200 bg-gray-50 p-4"
          >
            <div class="flex items-start justify-between gap-3">
              <div class="w-full grid grid-cols-1 gap-3 sm:grid-cols-2">
                <!-- Tipo -->
                <div>
                  <p
                    class="text-xs font-semibold uppercase tracking-wide text-gray-500"
                  >
                    Tipo
                  </p>
                  <select
                    v-model="form.contacts[idx].field"
                    class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100"
                    :class="
                      getFieldError(`contacts.${idx}.field`)
                        ? 'border-red-300 focus:border-red-400 focus:ring-red-100'
                        : ''
                    "
                  >
                    <option value="" disabled>Selecione</option>
                    <option
                      v-for="opt in contactsSubField('field')?.options || []"
                      :key="opt.value"
                      :value="opt.value"
                    >
                      {{ opt.label }}
                    </option>
                  </select>
                  <p
                    v-if="getFieldError(`contacts.${idx}.field`)"
                    class="mt-1 text-xs text-red-600"
                  >
                    {{ getFieldError(`contacts.${idx}.field`) }}
                  </p>
                </div>

                <!-- Valor -->
                <div>
                  <p
                    class="text-xs font-semibold uppercase tracking-wide text-gray-500"
                  >
                    Valor
                  </p>
                  <input
                    v-model="form.contacts[idx].value"
                    type="text"
                    class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100"
                    :class="
                      getFieldError(`contacts.${idx}.value`)
                        ? 'border-red-300 focus:border-red-400 focus:ring-red-100'
                        : ''
                    "
                  />
                  <p
                    v-if="getFieldError(`contacts.${idx}.value`)"
                    class="mt-1 text-xs text-red-600"
                  >
                    {{ getFieldError(`contacts.${idx}.value`) }}
                  </p>
                </div>

                <!-- hidden uuid -->
                <input v-model="form.contacts[idx].uuid" type="hidden" />
              </div>

              <div class="flex items-center justify-end">
                <Button
                  variant="danger"
                  size="xs"
                  icon="trash"
                  type="button"
                  :disabled="saving"
                  @click="removeRepeaterItem(contactsField, idx)"
                />
              </div>
            </div>
          </div>

          <p v-if="fieldErrors['contacts']" class="text-xs text-red-600">
            {{ fieldErrors["contacts"] }}
          </p>
        </div>
      </div>
    </div>

    <!-- ===================== -->
    <!-- CARD 3: Endereços     -->
    <!-- ===================== -->
    <div
      v-if="addressesField"
      class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden"
    >
      <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
        <p class="text-sm font-semibold text-gray-900">Endereços</p>
        <p class="text-xs text-gray-500">
          Informações de localização e entrega.
        </p>
      </div>

      <div class="p-6">
        <!-- VIEW -->
        <div v-if="!isEditing" class="space-y-3">
          <template
            v-if="Array.isArray(user?.addresses) && user.addresses.length"
          >
            <div
              v-for="(row, idx) in user.addresses"
              :key="row.uuid || idx"
              class="rounded-2xl border border-gray-200 bg-white p-4"
            >
              <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <div v-for="sub in addressViewFields" :key="sub">
                  <p
                    class="text-[10px] font-semibold uppercase tracking-wide text-gray-500"
                  >
                    {{ addressesSubField(sub)?.label }}
                  </p>
                  <p
                    class="mt-1 text-sm font-semibold text-gray-900 break-words"
                  >
                    {{ row?.[sub] ?? "—" }}
                  </p>
                </div>
              </div>
            </div>
          </template>

          <p v-else class="text-sm text-gray-400">
            Nenhum endereço cadastrado.
          </p>
        </div>

        <!-- EDIT -->
        <div v-else class="space-y-3">
          <div class="flex items-center justify-between">
            <p class="text-sm font-semibold text-gray-700">
              Gerenciar endereços
            </p>

            <button
              type="button"
              class="inline-flex items-center rounded-xl border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 disabled:opacity-60"
              @click="addRepeaterItem(addressesField)"
              :disabled="saving"
            >
              + Adicionar endereço
            </button>
          </div>

          <div
            v-for="(row, idx) in form.addresses"
            :key="row.uuid || idx"
            class="rounded-2xl border border-gray-200 bg-gray-50 p-4"
          >
            <div class="flex items-start justify-between gap-3">
              <div
                class="w-full grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3"
              >
                <template
                  v-for="subField in getRepeaterFields(addressesField)"
                  :key="subField.name"
                >
                  <div v-show="subField.type !== 'hidden'">
                    <p
                      class="text-xs font-semibold uppercase tracking-wide text-gray-500"
                    >
                      {{ subField.label }}
                    </p>

                    <input
                      v-model="form.addresses[idx][subField.name]"
                      type="text"
                      class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100"
                      :class="
                        getFieldError(`addresses.${idx}.${subField.name}`)
                          ? 'border-red-300 focus:border-red-400 focus:ring-red-100'
                          : ''
                      "
                    />
                    <p
                      v-if="getFieldError(`addresses.${idx}.${subField.name}`)"
                      class="mt-1 text-xs text-red-600"
                    >
                      {{ getFieldError(`addresses.${idx}.${subField.name}`) }}
                    </p>
                  </div>
                </template>

                <!-- hidden uuid -->
                <input v-model="form.addresses[idx].uuid" type="hidden" />
              </div>

              <div class="flex items-center justify-end">
                <Button
                  variant="danger"
                  size="xs"
                  icon="trash"
                  type="button"
                  :disabled="saving"
                  @click="removeRepeaterItem(addressesField, idx)"
                />
              </div>
            </div>
          </div>

          <p v-if="fieldErrors['addresses']" class="text-xs text-red-600">
            {{ fieldErrors["addresses"] }}
          </p>
        </div>
      </div>
    </div>

    <transition name="fade">
      <div
        v-if="isEditing"
        class="sticky bottom-4 z-50"
      >
        <div
          class="flex items-center justify-between gap-3 rounded-2xl border border-gray-200 bg-white/95 px-4 py-3 shadow-lg backdrop-blur"
        >
          <div class="text-xs text-gray-600">
            <fa-icon icon="fa-pencil" class="font-semibold text-green-600" /> <span class="font-semibold">Modo Edição</span>
            <p class="text-gray-500">Lembre-se de salvar suas alterações.</p>
          </div>

          <div class="flex items-center gap-2">
            <button
              class="inline-flex items-center rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 disabled:opacity-60"
              @click="cancelEdit"
              :disabled="saving"
              type="button"
            >
              Cancelar
            </button>

            <button
              class="inline-flex items-center rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700 disabled:opacity-60"
              @click="saveProfile"
              :disabled="saving"
              type="button"
            >
              {{ saving ? "Salvando..." : "Salvar" }}
            </button>
          </div>
        </div>
      </div>
    </transition>

    <!-- spacer para não cobrir conteúdo -->
    <!-- <div v-if="isEditing" class="h-24"></div> -->
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import { useAuthStore } from "@/stores/auth";
import { profileUser, updateUser } from "@/api/users";
import { formatDateTime } from '@/utils/date';

const loading = ref(false);
const error = ref("");

const fields = ref({});
const user = ref(null);

const isEditing = ref(false);
const saving = ref(false);

const form = ref({});
const fieldErrors = ref({});
const saveError = ref("");
const saveSuccess = ref(false);

const orderedFields = computed(() => Object.values(fields.value || {}));
const baseFields = computed(() =>
  orderedFields.value.filter(
    (f) =>
      f?.type !== "repeater" &&
      f?.name !== "contacts" &&
      f?.name !== "addresses" &&
      f?.name !== "is_active"
  )
);

const contactsField = computed(() => fields.value?.contacts || null);
const addressesField = computed(() => fields.value?.addresses || null);

const addressViewFields = [
  "country",
  "zip_code",
  "state",
  "city",
  "district",
  "street",
  "number",
  "complement",
];

const isDisabled = (field) =>
  Boolean(field?.disable ?? field?.disabled ?? false);

const fetchProfile = async () => {
  loading.value = true;
  error.value = "";

  try {
    const authStore = useAuthStore();
    const uuid = authStore.userUuid;

    // Se seu axios NÃO retorna direto o payload, troque para:
    // const { data } = await profileUser(uuid);
    // const response = data;
    const response = await profileUser(uuid);

    fields.value = response?.fields ?? {};
    user.value = response?.result ?? null;

    if (!isEditing.value) buildForm();
  } catch (e) {
    error.value =
      e?.response?.data?.message ||
      e?.message ||
      "Erro inesperado ao buscar dados.";
  } finally {
    loading.value = false;
  }
};

const getRepeaterFields = (field) => Object.values(field?.fields || {});

const createEmptyRepeaterItem = (field) => {
  const item = {};
  for (const sub of getRepeaterFields(field)) {
    if (!sub?.name) continue;
    item[sub.name] = "";
  }
  return item;
};

const addRepeaterItem = (field) => {
  if (!field?.name) return;
  if (!form.value[field.name]) form.value[field.name] = [];
  form.value[field.name].push(createEmptyRepeaterItem(field));
};

const removeRepeaterItem = (field, idx) => {
  if (!field?.name) return;
  if (!Array.isArray(form.value[field.name])) return;
  form.value[field.name].splice(idx, 1);
};

const getFieldError = (path) => fieldErrors.value?.[path] || "";

/** helpers p/ achar subfields específicos */
const contactsSubField = (name) => {
  const f = contactsField.value;
  if (!f) return null;
  return getRepeaterFields(f).find((x) => x?.name === name) || null;
};

const addressesSubField = (name) => {
  const f = addressesField.value;
  if (!f) return null;
  return getRepeaterFields(f).find((x) => x?.name === name) || null;
};

const buildForm = () => {
  const next = {};

  for (const f of orderedFields.value) {
    const name = f?.name;
    if (!name) continue;

    if (f.type === "repeater") {
      const arr = Array.isArray(user.value?.[name]) ? user.value[name] : [];
      next[name] = arr.map((row) => ({ ...row }));
      continue;
    }

    if (f.type === "boolean") {
      next[name] = Boolean(user.value?.[name]);
      continue;
    }

    next[name] = user.value?.[name] ?? "";
  }

  // garante arrays mesmo se vier null
  next.contacts = Array.isArray(next.contacts) ? next.contacts : [];
  next.addresses = Array.isArray(next.addresses) ? next.addresses : [];

  form.value = next;
  fieldErrors.value = {};
  saveError.value = "";
  saveSuccess.value = false;
};

const startEdit = () => {
  isEditing.value = true;
  buildForm();
};

const cancelEdit = () => {
  isEditing.value = false;
  buildForm();
};

const saveProfile = async () => {
  saving.value = true;
  fieldErrors.value = {};
  saveError.value = "";
  saveSuccess.value = false;

  try {
    const authStore = useAuthStore();
    const uuid = authStore.userUuid;

    const payload = {};

    for (const f of orderedFields.value) {
      if (!f?.name) continue;
      if (isDisabled(f)) continue;
      if (f.type === "datetime") continue;

      if (f.type === "repeater") {
        payload[f.name] = Array.isArray(form.value[f.name])
          ? form.value[f.name]
          : [];
        continue;
      }

      payload[f.name] = form.value[f.name];
    }

    await updateUser(uuid, payload);

    saveSuccess.value = true;
    isEditing.value = false;

    await fetchProfile();
  } catch (e) {
    if (e?.response?.status === 422 && e?.response?.data?.errors) {
      const errors = e.response.data.errors;
      const mapped = {};

      Object.keys(errors).forEach((key) => {
        mapped[key] = Array.isArray(errors[key])
          ? errors[key][0]
          : String(errors[key]);
      });

      fieldErrors.value = mapped;
      saveError.value = "Verifique os campos destacados.";
    } else {
      saveError.value =
        e?.response?.data?.message ||
        e?.message ||
        "Não foi possível salvar as alterações.";
    }
  } finally {
    saving.value = false;
  }
};

const formatBoolean = (value) =>
  value === true ? "Sim" : value === false ? "Não" : "—";

const formatSelect = (field, value) => {
  if (!value) return "—";
  const options = field?.options || [];
  const found = options.find((o) => o?.value === value);
  return found?.label ?? String(value);
};

const formatRepeaterValue = (subField, value) => {
  if (subField?.type === "select") {
    const options = subField?.options || [];
    const found = options.find((o) => o?.value === value);
    return found?.label ?? (value || "—");
  }
  return value ? String(value) : "—";
};

const formatValue = (field, value) => {
  if (!field) return value ?? "—";
  if (field.type === "boolean") return formatBoolean(value);
  if (field.type === "datetime") return formatDateTime(value);
  if (field.type === "select") return formatSelect(field, value);
  return value ? String(value) : "—";
};

onMounted(fetchProfile);
</script>
