<script setup lang="ts">
import { ref, computed, onMounted } from "vue";
import DataTable from "primevue/datatable";
import Column from "primevue/column";
import { checkBatch, type Catalog } from "../application/catalog";
import {
  filterEquipment,
  parseCodes,
  type Equipment,
  type Field,
  type Filters,
} from "../domain/equipment";
const props = defineProps<{ catalog: Catalog }>();
const columns: Record<Field, string> = {
  code: "Código",
  client: "Cliente",
  type: "Tipo",
  status: "Estado",
  deliveryDate: "Fecha de entrega",
};
const rows = ref<Equipment[]>([]);
const filters = ref<Filters>({});
const draft = ref("");
const applied = ref<string[]>([]);
const missing = ref<string[]>([]);
const loading = ref(false);
const checking = ref(false);
const error = ref("");
const count = computed(() => parseCodes(draft.value).length);
const visible = computed(() =>
  filterEquipment(rows.value, filters.value, applied.value),
);
function reset() {
  filters.value = {};
  draft.value = "";
  applied.value = [];
  missing.value = [];
  error.value = "";
}
async function load() {
  loading.value = true;
  reset();
  try {
    rows.value = await props.catalog.list();
  } catch {
    error.value =
      "No se pudo cargar el inventario. Pulsa Actualizar para reintentar.";
  } finally {
    loading.value = false;
  }
}
async function apply() {
  checking.value = true;
  error.value = "";
  try {
    const result = await checkBatch(props.catalog, draft.value);
    applied.value = result.codes;
    missing.value = result.missing;
  } catch (e) {
    error.value =
      e instanceof RangeError
        ? "Ingresa hasta 1000 códigos de 64 caracteres como máximo."
        : "No se pudieron validar los códigos. Inténtalo nuevamente.";
  } finally {
    checking.value = false;
  }
}
const dialog = ref<HTMLDialogElement>();
const saving = ref(false);
const saveError = ref("");
const emptyItem = () => ({
  code: "",
  client: "",
  type: "",
  status: "Available",
  deliveryDate: "",
});
const item = ref(emptyItem());
async function save() {
  saving.value = true;
  saveError.value = "";
  try {
    await props.catalog.add(item.value);
    dialog.value?.close();
    item.value = emptyItem();
    await load();
  } catch (e) {
    saveError.value =
      e instanceof RangeError
        ? "El código ya existe o no es válido."
        : "No se pudo guardar el equipo. Revisa los datos.";
  } finally {
    saving.value = false;
  }
}
onMounted(load);
</script>
<template>
  <header>
    <nav>
      <b>Inventario</b
      ><a href="/docs" target="_blank" rel="noopener"
        ><i class="pi pi-code"></i> Swagger API
        <i class="pi pi-arrow-up-right"></i
      ></a>
    </nav>
  </header>
  <main>
    <div class="heading">
      <div>
        <h1>Inventario de equipos</h1>
        <p>Consulta el catálogo y valida códigos copiados desde Excel.</p>
      </div>
      <div class="actions">
        <button
          class="primary"
          :disabled="loading || checking"
          @click="
            saveError = '';
            dialog?.showModal();
          "
        >
          <i class="pi pi-plus"></i>Añadir equipo
        </button>
        <button :disabled="loading || checking" @click="load">
          <i class="pi pi-refresh"></i> Actualizar
        </button>
      </div>
    </div>
    <dialog
      ref="dialog"
      aria-labelledby="new-title"
      @cancel="saving && $event.preventDefault()"
    >
      <form @submit.prevent="save">
        <h2 id="new-title">Añadir equipo</h2>
        <label
          >Código<input
            autofocus
            v-model.trim="item.code"
            required
            maxlength="64"
            pattern=".*\S.*"
        /></label>
        <label
          >Tipo<input
            v-model.trim="item.type"
            required
            maxlength="255"
            pattern=".*\S.*"
        /></label>
        <label
          >Cliente<input v-model.trim="item.client" maxlength="255"
        /></label>
        <label
          >Estado<select v-model="item.status">
            <option value="Available">Disponible</option>
            <option value="Rented">Alquilado</option>
            <option value="Maintenance">Mantenimiento</option>
          </select></label
        >
        <label
          >Fecha de entrega<input type="date" v-model="item.deliveryDate"
        /></label>
        <p role="alert" v-if="saveError">{{ saveError }}</p>
        <div class="actions">
          <button type="button" :disabled="saving" @click="dialog?.close()">
            Cancelar</button
          ><button class="primary" :disabled="saving">Guardar equipo</button>
        </div>
      </form>
    </dialog>
    <p role="alert" v-if="error">{{ error }}</p>
    <div class="layout">
      <form @submit.prevent="apply">
        <h2><i class="pi pi-clipboard"></i> Filtro por códigos</h2>
        <label for="codes">Pega un código por línea.</label>
        <textarea
          id="codes"
          v-model="draft"
          :disabled="checking"
          placeholder="EQ001"
        ></textarea>
        <div class="meta">
          <span>{{ count }} / 1000</span
          ><button
            type="button"
            class="link"
            @click="reset"
            :disabled="checking"
          >
            <i class="pi pi-trash" aria-hidden="true"></i> Limpiar filtros
          </button>
        </div>
        <button class="primary" :disabled="!count || loading || checking">
          <i class="pi pi-filter"></i
          >{{ checking ? "Validando…" : "Filtrar por códigos pegados" }}
        </button>
        <div v-if="missing.length" role="alert">
          <b>No encontrados ({{ missing.length }})</b><br />{{
            missing.join(", ")
          }}
        </div>
        <p v-else-if="applied.length" role="status">
          Todos los códigos tienen coincidencias.
        </p>
      </form>
      <section>
        <div class="toolbar">
          <h2>
            Equipos <small>{{ visible.length }} de {{ rows.length }}</small>
          </h2>
          <button
            v-if="applied.length"
            class="link"
            :disabled="checking"
            @click="
              applied = [];
              missing = [];
            "
          >
            {{ applied.length }} códigos activos ×
          </button>
        </div>
        <DataTable
          :value="visible"
          dataKey="id"
          :tableStyle="{ minWidth: '760px' }"
        >
          <Column v-for="(label, key) in columns" :key="key" :field="key">
            <template #header
              ><div class="field">
                {{ label }}
                <div>
                  <i class="pi pi-search"></i
                  ><input
                    v-model="filters[key]"
                    type="search"
                    :aria-label="'Filtrar por ' + label"
                    :placeholder="label"
                    title="Una letra busca por inicial. Un texto más largo busca en cualquier posición."
                  />
                </div></div
            ></template>
            <template #body="{ data }">
              <b v-if="key === 'code'">{{ data.code }}</b>
              <span
                v-else-if="key === 'status'"
                class="badge"
                :data-status="data.status"
                >{{ data.status }}</span
              >
              <span v-else>{{ data[key] }}</span>
            </template>
          </Column>
          <template #empty
            ><div class="empty">
              {{
                loading
                  ? "Cargando inventario…"
                  : "No hay equipos para mostrar."
              }}
            </div></template
          >
        </DataTable>
      </section>
    </div>
  </main>
</template>
