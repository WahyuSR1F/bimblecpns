---
paths:
  - "resources/views/**/*.blade.php"
  - "resources/css/**/*.css"
  - "resources/js/**/*.js"
  - "app/Livewire/**/*.php"
---

# Design System (Google Stitch)

The UI must follow `design/DESIGN.md` and the exports in `design/screens/`.

Before creating or editing any UI:

1. Read `design/DESIGN.md` and the matching screen in `design/screens/`.
2. If `design/DESIGN.md` still contains the `<!-- STITCH_TEMPLATE -->` marker, the real Stitch
   export has not been added yet. Do not invent colors, fonts, radii, or spacing — ask the user
   to paste the export first.
3. If a screen has no matching export, ask instead of guessing.

Implementation rules:

- Token values live in `resources/css/design-tokens.css` and must match `design/DESIGN.md`.
- Use existing Flux components and Tailwind utilities. Do not hardcode hex values, font stacks,
  or pixel radii when a token exists.
- A value that is not in `DESIGN.md` must be added to `DESIGN.md` and `design-tokens.css` before
  it is used in a view.
- After CSS changes, run `npm run build` so Vite picks up the new styles.
