<template>
  <div class="w-full">
    <!-- Header opcional (se você quiser usar em outras telas) -->
    <div v-if="title || description" class="mb-4">
      <h1 v-if="title" class="text-xl font-bold text-gray-900">
        {{ title }}
      </h1>
      <p v-if="description" class="text-sm text-gray-600 mt-1">
        {{ description }}
      </p>
    </div>

    <form @submit.prevent="onSubmit" class="space-y-6">
      <!-- ✅ Standard fields grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
        <div v-for="field in standardFields" :key="field.name" class="w-full">
          <!-- Label -->
          <label
            v-if="field.label && field.name !== 'created_at'"
            :for="field.name"
            class="block text-sm font-medium text-gray-700 mb-1"
          >
            {{ field.label }}
            <span v-if="field.required" class="text-red-500">*</span>
          </label>

          <!-- SELECT -->
          <template v-if="field.type === 'select'">
            <SelectField
              :field="field"
              v-model="form[field.name]"
              :disabled="isFieldDisabled(field)"
              placeholder="Selecione..."
            />
          </template>

          <!-- BOOLEAN -->
          <template v-else-if="field.type === 'boolean'">
            <div class="flex items-center gap-3">
              <label
                class="relative inline-flex items-center cursor-pointer select-none"
              >
                <input
                  :id="field.name"
                  type="checkbox"
                  class="sr-only peer"
                  v-model="form[field.name]"
                  :disabled="isFieldDisabled(field)"
                />
                <div
                  class="w-11 h-6 bg-gray-300 rounded-full peer peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:h-5 after:w-5 after:bg-white after:rounded-full after:transition-all peer-checked:after:translate-x-full"
                />
              </label>

              <span class="text-sm text-gray-600">
                {{ form[field.name] ? "Ativo" : "Inativo" }}
              </span>
            </div>
          </template>

          <!-- DATE / DATETIME -->
          <template
            v-else-if="field.type === 'datetime' || field.type === 'date'"
          >
            <input
              :id="field.name"
              type="date"
              v-model="form[field.name]"
              :required="field.required"
              :disabled="isFieldDisabled(field)"
              class="w-full h-10 rounded-xl border border-gray-200 bg-white px-4 text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100 disabled:bg-gray-50 disabled:text-gray-500"
            />
          </template>

          <!-- ASYNC SELECT -->
          <template v-else-if="field.type === 'async-select'">
            <AsyncSelectField
              :field="field"
              v-model="form[field.name]"
              :disabled="isFieldDisabled(field)"
              :initial-label="form?.[`${field.name}_label`]"
            />
          </template>

          <!-- MULTISELECT -->
          <template v-else-if="field.type === 'multiselect'">
            <MultiSelectField
              :field="field"
              v-model="form[field.name]"
              :disabled="isFieldDisabled(field)"
              placeholder="Selecione..."
            />
          </template>

          <!-- MONEY -->
          <template v-else-if="field.type === 'decimal' || field.type === 'money'">
            <DecimalField
              :field="field"
              :modelValue="resolveFieldValue(field)"
              @update:modelValue="
                (v) => {
                  if (specialField && field.name === specialField) return;
                  form[field.name] = v;
                }
              "
              :disabled="isFieldDisabled(field)"
              :decimals="field.decimals ?? 2"
              placeholder="0,00"
            />
          </template>

          <!-- NUMERIC -->
          <template v-else-if="field.type === 'numeric'">
            <NumericField
              :field="field"
              :modelValue="resolveFieldValue(field)"
              @update:modelValue="
                (v) => {
                  if (specialField && field.name === specialField) return;
                  form[field.name] = v;
                }
              "
              :disabled="isFieldDisabled(field)"
              :decimals="field.decimals ?? 2"
              :allowNegative="field.allow_negative ?? false"
              :maxIntegerDigits="field.max_integer_digits ?? 12"
              :placeholder="field.placeholder ?? '0'"
            />
          </template>

          <template v-else-if="field.type === 'cpf'">
            <CpfField
              :field="field"
              v-model="form[field.name]"
              :disabled="isFieldDisabled(field)"
            />
          </template>

          <template v-else-if="field.type === 'cnpj'">
            <CnpjField
              :field="field"
              v-model="form[field.name]"
              :disabled="isFieldDisabled(field)"
            />
          </template>

          <template v-else-if="field.type === 'password'">
            <PasswordField
              :field="field"
              v-model="form[field.name]"
              :disabled="isFieldDisabled(field)"
              :placeholder="field.placeholder ?? 'Digite a senha'"
            />
          </template>

          <template v-else-if="field.type === 'textarea'">
            <textarea
              :id="field.name"
              v-model="form[field.name]"
              :required="field.required"
              :disabled="isFieldDisabled(field)"
              rows="4"
              class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100 disabled:bg-gray-50 disabled:text-gray-500 resize-y min-h-[110px]"
            />
          </template>

          <template v-else-if="field.type === 'file'">
            <FileField
              :field="field"
              v-model="form[field.name]"
              :disabled="isFieldDisabled(field)"
            />
          </template>

          <!-- DEFAULT -->
          <template v-else>
            <input
              :id="field.name"
              :type="field.type || 'text'"
              v-model="form[field.name]"
              :required="field.required"
              :disabled="isFieldDisabled(field)"
              class="w-full h-10 rounded-xl border border-gray-200 bg-white px-4 text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100 disabled:bg-gray-50 disabled:text-gray-500"
            />
          </template>

          <!-- ERROR (simple fields) -->
          <div v-if="getError(field.name)" class="mt-1 text-sm text-red-600">
            {{ getError(field.name) }}
          </div>
        </div>
      </div>

      <!-- ✅ Repeaters in separated boxes -->
      <div
        v-for="field in repeaterFields"
        :key="field.name"
        class="rounded-2xl border border-gray-200 bg-white shadow-sm"
      >
        <!-- Box header -->
        <div
          class="flex items-center justify-between gap-4 px-5 py-4 border-b border-gray-100"
        >
          <div>
            <h3 class="text-base font-semibold text-gray-900">
              {{ field.label || "Itens" }}
            </h3>
            <p class="text-sm text-gray-500">
              {{
                field.item_label
                  ? `Gerenciar ${field.item_label.toLowerCase()}s.`
                  : "Adicione, edite ou remova itens."
              }}
            </p>
          </div>

          <Button
            variant="secondary"
            size="sm"
            icon="plus"
            :label="
              field.item_label ? `Adicionar ${field.item_label}` : 'Adicionar'
            "
            type="button"
            :disabled="isLoading"
            @click="addRepeaterItem(field)"
          />
        </div>

        <!-- Box content -->
        <div class="p-5">
          <div class="space-y-3">
            <div
              v-for="(item, index) in form[field.name]"
              :key="item.uuid || index"
              class="rounded-xl border border-gray-200 bg-gray-50 p-4"
            >
              <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <template
                  v-for="inner in getRepeaterFields(field)"
                  :key="`${field.name}-${index}-${inner.name}`"
                >
                  <!-- hidden -->
                  <input
                    v-if="inner.type === 'hidden'"
                    type="hidden"
                    v-model="item[inner.name]"
                  />

                  <!-- select -->
                  <div v-else-if="inner.type === 'select'" class="w-full">
                    <label
                      v-if="inner.label"
                      class="block text-sm font-medium text-gray-700 mb-1"
                    >
                      {{ inner.label }}
                      <span v-if="inner.required" class="text-red-500">*</span>
                    </label>

                    <SelectField
                      :field="inner"
                      v-model="item[inner.name]"
                      :disabled="isLoading || inner.disabled || inner.disable"
                      placeholder="Selecione..."
                    />

                    <div
                      v-if="getError(`${field.name}.${index}.${inner.name}`)"
                      class="mt-1 text-sm text-red-600"
                    >
                      {{ getError(`${field.name}.${index}.${inner.name}`) }}
                    </div>
                  </div>

                  <!-- BOOLEAN (repeater) -->
                  <div v-else-if="inner.type === 'boolean'" class="w-full">
                    <label
                      v-if="inner.label"
                      class="block text-sm font-medium text-gray-700 mb-1"
                    >
                      {{ inner.label }}
                      <span v-if="inner.required" class="text-red-500">*</span>
                    </label>

                    <div class="flex items-center gap-3">
                      <label
                        class="relative inline-flex items-center cursor-pointer select-none"
                      >
                        <input
                          type="checkbox"
                          class="sr-only peer"
                          v-model="item[inner.name]"
                          :disabled="
                            isLoading || inner.disabled || inner.disable
                          "
                        />
                        <div
                          class="w-11 h-6 bg-gray-300 rounded-full peer peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:h-5 after:w-5 after:bg-white after:rounded-full after:transition-all peer-checked:after:translate-x-full"
                        />
                      </label>

                      <span class="text-sm text-gray-600">
                        {{ item[inner.name] ? "Sim" : "Não" }}
                      </span>
                    </div>

                    <div
                      v-if="getError(`${field.name}.${index}.${inner.name}`)"
                      class="mt-1 text-sm text-red-600"
                    >
                      {{ getError(`${field.name}.${index}.${inner.name}`) }}
                    </div>
                  </div>

                  <!-- multiselect (repeater) -->
                  <div v-else-if="inner.type === 'multiselect'" class="w-full">
                    <label
                      v-if="inner.label"
                      class="block text-sm font-medium text-gray-700 mb-1"
                    >
                      {{ inner.label }}
                      <span v-if="inner.required" class="text-red-500">*</span>
                    </label>

                    <MultiSelectField
                      :field="inner"
                      v-model="item[inner.name]"
                      :disabled="isLoading || inner.disabled || inner.disable"
                      placeholder="Selecione..."
                    />

                    <div
                      v-if="getError(`${field.name}.${index}.${inner.name}`)"
                      class="mt-1 text-sm text-red-600"
                    >
                      {{ getError(`${field.name}.${index}.${inner.name}`) }}
                    </div>
                  </div>

                  <!-- decimal (repeater) -->
                  <div v-else-if="inner.type === 'decimal' || inner.type === 'money'" class="w-full">
                    <label
                      v-if="inner.label"
                      class="block text-sm font-medium text-gray-700 mb-1"
                    >
                      {{ inner.label }}
                      <span v-if="inner.required" class="text-red-500">*</span>
                    </label>

                    <DecimalField
                      :field="inner"
                      v-model="item[inner.name]"
                      :disabled="isLoading || inner.disabled || inner.disable"
                      placeholder="0,00"
                      :decimals="inner.decimals ?? 2"
                    />

                    <div
                      v-if="getError(`${field.name}.${index}.${inner.name}`)"
                      class="mt-1 text-sm text-red-600"
                    >
                      {{ getError(`${field.name}.${index}.${inner.name}`) }}
                    </div>
                  </div>

                  <!-- numeric (repeater) -->
                  <div v-else-if="inner.type === 'numeric'" class="w-full">
                    <label
                      v-if="inner.label"
                      class="block text-sm font-medium text-gray-700 mb-1"
                    >
                      {{ inner.label }}
                      <span v-if="inner.required" class="text-red-500">*</span>
                    </label>

                    <NumericField
                      :field="inner"
                      v-model="item[inner.name]"
                      :disabled="isLoading || inner.disabled || inner.disable"
                      :placeholder="inner.placeholder ?? '0'"
                      :decimals="inner.decimals ?? 2"
                      :allowNegative="inner.allow_negative ?? false"
                      :maxIntegerDigits="inner.max_integer_digits ?? 12"
                    />

                    <div
                      v-if="getError(`${field.name}.${index}.${inner.name}`)"
                      class="mt-1 text-sm text-red-600"
                    >
                      {{ getError(`${field.name}.${index}.${inner.name}`) }}
                    </div>
                  </div>

                  <!-- cpf (repeater) -->
                  <div v-else-if="inner.type === 'cpf'" class="w-full">
                    <label
                      v-if="inner.label"
                      class="block text-sm font-medium text-gray-700 mb-1"
                    >
                      {{ inner.label }}
                      <span v-if="inner.required" class="text-red-500">*</span>
                    </label>

                    <CpfField
                      :field="inner"
                      v-model="item[inner.name]"
                      :disabled="isLoading || inner.disabled || inner.disable"
                    />

                    <div
                      v-if="getError(`${field.name}.${index}.${inner.name}`)"
                      class="mt-1 text-sm text-red-600"
                    >
                      {{ getError(`${field.name}.${index}.${inner.name}`) }}
                    </div>
                  </div>

                  <!-- cnpj (repeater) -->
                  <div v-else-if="inner.type === 'cnpj'" class="w-full">
                    <label
                      v-if="inner.label"
                      class="block text-sm font-medium text-gray-700 mb-1"
                    >
                      {{ inner.label }}
                      <span v-if="inner.required" class="text-red-500">*</span>
                    </label>

                    <CnpjField
                      :field="inner"
                      v-model="item[inner.name]"
                      :disabled="isLoading || inner.disabled || inner.disable"
                    />

                    <div
                      v-if="getError(`${field.name}.${index}.${inner.name}`)"
                      class="mt-1 text-sm text-red-600"
                    >
                      {{ getError(`${field.name}.${index}.${inner.name}`) }}
                    </div>
                  </div>

                  <div v-else-if="inner.type === 'password'" class="w-full">
                    <label
                      v-if="inner.label"
                      class="block text-sm font-medium text-gray-700 mb-1"
                    >
                      {{ inner.label }}
                      <span v-if="inner.required" class="text-red-500">*</span>
                    </label>

                    <PasswordField
                      :field="inner"
                      v-model="item[inner.name]"
                      :disabled="isLoading || inner.disabled || inner.disable"
                    />

                    <div
                      v-if="getError(`${field.name}.${index}.${inner.name}`)"
                      class="mt-1 text-sm text-red-600"
                    >
                      {{ getError(`${field.name}.${index}.${inner.name}`) }}
                    </div>
                  </div>

                  <!-- textarea input -->
                  <div v-else-if="inner.type === 'textarea'" class="w-full md:col-span-2">
                    <label
                      v-if="inner.label"
                      class="block text-sm font-medium text-gray-700 mb-1"
                    >
                      {{ inner.label }}
                      <span v-if="inner.required" class="text-red-500">*</span>
                    </label>

                    <textarea
                      v-model="item[inner.name]"
                      :required="inner.required"
                      :disabled="isLoading || inner.disabled || inner.disable"
                      rows="4"
                      class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100 disabled:bg-gray-50 disabled:text-gray-500 resize-y min-h-[110px]"
                    />

                    <div
                      v-if="getError(`${field.name}.${index}.${inner.name}`)"
                      class="mt-1 text-sm text-red-600"
                    >
                      {{ getError(`${field.name}.${index}.${inner.name}`) }}
                    </div>
                  </div>

                  <!-- file input -->
                  <div v-else-if="inner.type === 'file'" class="w-full md:col-span-2">
                    <label
                      v-if="inner.label"
                      class="block text-sm font-medium text-gray-700 mb-1"
                    >
                      {{ inner.label }}
                      <span v-if="inner.required" class="text-red-500">*</span>
                    </label>

                    <FileField
                      :field="inner"
                      v-model="item[inner.name]"
                      :disabled="isLoading || inner.disabled || inner.disable"
                    />

                    <div
                      v-if="getError(`${field.name}.${index}.${inner.name}`)"
                      class="mt-1 text-sm text-red-600"
                    >
                      {{ getError(`${field.name}.${index}.${inner.name}`) }}
                    </div>
                  </div>

                  <!-- default input -->
                  <div v-else class="w-full">
                    <label
                      v-if="inner.label"
                      class="block text-sm font-medium text-gray-700 mb-1"
                    >
                      {{ inner.label }}
                      <span v-if="inner.required" class="text-red-500">*</span>
                    </label>

                    <input
                      :type="
                        inner.type === 'numeric' ? 'text' : inner.type || 'text'
                      "
                      v-model="item[inner.name]"
                      :required="inner.required"
                      :disabled="isLoading || inner.disabled || inner.disable"
                      class="w-full h-10 rounded-xl border border-gray-200 bg-white px-4 text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100 disabled:bg-gray-50 disabled:text-gray-500"
                    />

                    <div
                      v-if="getError(`${field.name}.${index}.${inner.name}`)"
                      class="mt-1 text-sm text-red-600"
                    >
                      {{ getError(`${field.name}.${index}.${inner.name}`) }}
                    </div>
                  </div>
                </template>
              </div>

              <div class="flex items-center justify-end mt-3">
                <Button
                  variant="danger"
                  size="xs"
                  icon="trash"
                  type="button"
                  :disabled="isLoading"
                  @click="form[field.name].splice(index, 1)"
                />
              </div>
            </div>

            <div v-if="!form[field.name]?.length" class="text-sm text-gray-500">
              Nenhum item adicionado ainda.
            </div>
          </div>
        </div>
      </div>

      <!-- ✅ Sticky Save Bar (Profile style) -->
      <transition name="fade">
        <div class="fixed left-0 right-0 bottom-17 md:bottom-12 z-30 md:z-50">
          <div class="flex justify-end px-6">
            <div
              class="flex items-center justify-between gap-3 rounded-2xl border border-gray-200 bg-white/95 px-4 py-3 shadow-lg backdrop-blur"
            >
              <div class="text-xs text-gray-600">
                <fa-icon
                  icon="fa-pencil"
                  class="font-semibold text-green-600"
                />
                <span class="font-semibold"> Modo Edição</span>
                <p class="text-gray-500">
                  Lembre-se de salvar suas alterações.
                </p>
              </div>

              <div class="flex items-center gap-2">
                <Button
                  variant="secondary"
                  :label="cancelLabel"
                  size="sm"
                  type="button"
                  :disabled="isLoading"
                  @click="onCancel"
                />

                <Button
                  variant="primary"
                  :label="isLoading ? submitLoadingLabel : submitLabel"
                  size="sm"
                  type="button"
                  :disabled="isLoading"
                  @click="onSubmit"
                />
              </div>
            </div>
          </div>
        </div>
      </transition>
    </form>
  </div>
</template>

<script setup>
import { computed } from "vue";

import AsyncSelectField from "@/components/elements/fields/AsyncSelectField.vue";
import MultiSelectField from "@/components/elements/fields/MultiSelectField.vue";
import NumericField from "@/components/elements/fields/NumericField.vue";
import SelectField from "@/components/elements/fields/SelectField.vue";
import DecimalField from "@/components/elements/fields/DecimalField.vue";
import CpfField from "@/components/elements/fields/CpfField.vue";
import CnpjField from "@/components/elements/fields/CnpjField.vue";
import PasswordField from "@/components/elements/fields/PasswordField.vue";
import FileField from "@/components/elements/fields/FileField.vue";

const props = defineProps({
  title: { type: String, default: "" },
  description: { type: String, default: "" },

  fields: { type: Array, required: true },
  form: { type: Object, required: true },

  fieldErrors: { type: Object, default: () => ({}) },
  isLoading: { type: Boolean, default: false },

  onSubmit: { type: Function, required: true },
  onCancel: { type: Function, required: true },

  submitLabel: { type: String, default: "Salvar" },
  submitLoadingLabel: { type: String, default: "Salvando..." },
  cancelLabel: { type: String, default: "Cancelar" },

  // [CHANGED] Special field override (optional)
  specialField: { type: String, default: "" },
  specialFieldValue: { type: [String, Number, null], default: "" },
});

// ✅ ADDED: normalize repeater inner fields
function getRepeaterFields(repeaterField) {
  const inner = repeaterField?.fields || {};
  return Object.values(inner).filter((f) => f?.name);
}

const baseFields = computed(() =>
  (props.fields || []).filter((f) => f?.name && f.name !== "created_at")
);

// ✅ ADDED: standard fields (non repeater)
const standardFields = computed(() =>
  baseFields.value.filter((f) => f.type !== "repeater")
);

// ✅ ADDED: repeaters rendered as separated boxes
const repeaterFields = computed(() =>
  baseFields.value.filter((f) => f.type === "repeater")
);

// [CHANGED] Accept both "disabled" (API) and "disable" (legacy)
function isFieldDisabled(field) {
  return Boolean(props.isLoading || field?.disabled || field?.disable);
}

// [CHANGED] Override value for a specific field when specialField is provided
function resolveFieldValue(field) {
  if (props.specialField && field?.name === props.specialField) {
    return props.specialFieldValue ?? "";
  }

  return props.form?.[field?.name] ?? "";
}

// ✅ ADDED: create a new repeater item from schema
function addRepeaterItem(repeaterField) {
  const item = {};

  getRepeaterFields(repeaterField).forEach((inner) => {
    if (inner.type === "boolean") item[inner.name] = false;
    else item[inner.name] = "";
  });

  // ✅ ADDED: ensure uuid exists for backend compatibility (even if empty)
  if ("uuid" in item && !item.uuid) item.uuid = "";

  props.form[repeaterField.name].push(item);
}

function getError(path) {
  const err = props.fieldErrors?.[path];
  return Array.isArray(err) ? err[0] : "";
}
</script>
