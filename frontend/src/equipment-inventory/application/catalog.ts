import type { Equipment } from "../domain/equipment";
import { parseCodes } from "../domain/equipment";
export interface Catalog {
  add(item: Omit<Equipment, "id">): Promise<void>;
  list(): Promise<Equipment[]>;
  missing(codes: string[]): Promise<string[]>;
}
export async function checkBatch(
  catalog: Pick<Catalog, "missing">,
  text: string,
) {
  const codes = parseCodes(text);
  if (
    !codes.length ||
    codes.length > 1000 ||
    codes.some((code) => Array.from(code).length > 64)
  )
    throw new RangeError();
  return { codes, missing: await catalog.missing(codes) };
}
