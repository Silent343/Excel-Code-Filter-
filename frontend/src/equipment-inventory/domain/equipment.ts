export interface Equipment {
  id: number;
  code: string;
  client: string;
  type: string;
  status: string;
  deliveryDate: string;
}
export type Field = Exclude<keyof Equipment, "id">;
export type Filters = Partial<Record<Field, string>>;
export function parseCodes(text: string) {
  return [
    ...new Set(
      text
        .split(/[\r\n\t]+/)
        .map((code) => code.trim())
        .filter(Boolean),
    ),
  ];
}
function contains(value: string, query: string) {
  return value.toLowerCase().includes(query.trim().toLowerCase());
}
export function filterEquipment(
  rows: Equipment[],
  filters: Filters,
  terms: string[],
) {
  return rows.filter(
    (row) =>
      (!terms.length || terms.some((term) => contains(row.code, term))) &&
      (Object.keys(filters) as Field[]).every((field) =>
        contains(row[field], filters[field] ?? ""),
      ),
  );
}
