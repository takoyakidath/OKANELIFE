import assert from "node:assert/strict";
import { test } from "node:test";

import { currentYearJST } from "../src/lib/format.ts";

test("uses the Japanese calendar year, not the server's UTC one", () => {
  assert.equal(currentYearJST(new Date("2026-12-31T14:59:59Z")), 2026);
  assert.equal(currentYearJST(new Date("2026-12-31T15:00:00Z")), 2027);
});
