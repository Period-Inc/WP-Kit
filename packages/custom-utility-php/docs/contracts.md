# Candidate contracts — PHP realization

These describe the current implementation, not yet a universal specification.

| Capability | Observed behavior / boundary |
| --- | --- |
| Resolve arguments | Deep merge associative arrays only, replace lists/scalars; shallow mode uses PHP array_merge; unknown modes currently fall back to deep. Empty arrays are not associative. |
| Collection lookup | Distinguish missing key from key present with null. |
| Flatten nested arrays | Depth-first values, discard keys; empty arrays contribute no values. Cyclic references unsupported. |
| List / map classification | PHP contiguous zero-based numeric keys are a list; empty array is a list. |
| Empty values / fallback | PHP empty() semantics; Value::fallback preserves integer zero by default but not necessarily other zero representations. Do not infer cross-language truthiness. |
| Image orientation | Positive dimensions classify landscape, portrait or square; non-positive dimensions yield unknown. Aspect ratio yields reduced width:height or empty for invalid dimensions. |
| Template formatting | Replace {{ key }} with scalar value; missing/null/array/object becomes empty text, dots are literal key characters, trim final output. No escaping. |

Existing tests are retained; smoke tests provide a dependency-free first verification. Further independent review must confirm semantics, failure modes, numeric/Unicode boundaries and conformance vectors before promoting each operation.
