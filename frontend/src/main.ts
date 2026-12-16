import { createApp } from "vue";
import PrimeVue from "primevue/config";
import "@fontsource-variable/inter";
import "primeicons/primeicons.css";
import "./style.css";
import Inventory from "./equipment-inventory/presentation/Inventory.vue";
import { httpCatalog } from "./equipment-inventory/infrastructure/httpCatalog";
createApp(Inventory, { catalog: httpCatalog })
  .use(PrimeVue, { unstyled: true })
  .mount("#app");
