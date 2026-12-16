import { expect, it, vi } from "vitest";
import { parseCodes, filterEquipment } from "./equipment";
import { checkBatch } from "../application/catalog";
const rows = ["EQ001", "EQ-A12", "LT204"].map((code, id) => ({
  id,
  code,
  client: "Nova",
  type: "Monitor",
  status: "Disponible",
  deliveryDate: "01/02/2026",
}));
it("reads Excel cells and preserves leading zeros", () =>
  expect(parseCodes(" 001\r\n\t002\n001")).toEqual(["001", "002"]));
it("combines substring filters across columns and alternatives within a batch", () => {
  expect(
    filterEquipment(
      rows,
      {
        code: "eq",
        client: "ov",
        type: "oni",
        status: "pon",
        deliveryDate: "/02",
      },
      ["a1", "204"],
    ),
  ).toEqual([rows[1]]);
});
it("keeps empty results for unknown codes", () =>
  expect(filterEquipment(rows, {}, ["%"])).toEqual([]));
it("validates before requesting missing codes", async () => {
  const catalog = { list: vi.fn(), missing: vi.fn().mockResolvedValue(["X"]) };
  await expect(checkBatch(catalog, " ")).rejects.toThrow(RangeError);
  expect(catalog.missing).not.toHaveBeenCalled();
  expect(await checkBatch(catalog, "eq\nX")).toEqual({
    codes: ["eq", "X"],
    missing: ["X"],
  });
});

it("matches client initials independently of other fields", () => {
  const clients = [
    "Example Corp",
    "Andes Digital",
    "Nova Labs",
    "Pacific Group",
  ].map((client) => ({ ...rows[0], client }));
  expect(filterEquipment(clients, { client: "E" }, [])).toEqual([clients[0]]);
  expect(filterEquipment(clients, { client: "a" }, [])).toEqual([clients[1]]);
  expect(filterEquipment(clients, { client: "ab" }, [])).toEqual([clients[2]]);
});
