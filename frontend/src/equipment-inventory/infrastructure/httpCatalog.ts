import axios from "axios";
import type { Catalog } from "../application/catalog";
interface RecordDto {
  id: number;
  codigo: string;
  cliente: string | null;
  tipo: string;
  estado: string;
  fecha_entrega: string | null;
}
const api = axios.create({ baseURL: "/api", timeout: 15000 });
const labels: Record<string, string> = {
  Rented: "Alquilado",
  Available: "Disponible",
  Maintenance: "Mantenimiento",
};
export const httpCatalog: Catalog = {
  async add(item) {
    try {
      await api.post("/equipos", {
        codigo: item.code,
        tipo: item.type,
        cliente: item.client || null,
        estado: item.status,
        fecha_entrega: item.deliveryDate || null,
      });
    } catch (error) {
      if (axios.isAxiosError(error) && error.response?.data.errors?.codigo)
        throw new RangeError();
      throw error;
    }
  },
  async list() {
    const { data } = await api.get<RecordDto[]>("/equipos");
    return data.map((item) => ({
      id: item.id,
      code: item.codigo,
      client: item.cliente ?? "—",
      type: item.tipo,
      status: labels[item.estado] ?? item.estado,
      deliveryDate: item.fecha_entrega?.split("-").reverse().join("/") ?? "—",
    }));
  },
  async missing(codes) {
    const { data } = await api.post<{ no_encontrados: string[] }>(
      "/validar-equipos",
      { codigos: codes, partial: true },
    );
    return data.no_encontrados;
  },
};
