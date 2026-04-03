<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&family=Inter:wght@100..900&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        colors: {
          "secondary-fixed": "#e3e3de",
          "on-secondary-fixed-variant": "#5a5c58",
          "on-primary-fixed": "#403f3f",
          "surface-bright": "#fcf9f8",
          "surface-container-low": "#f6f3f2",
          "surface-container-lowest": "#ffffff",
          "surface-tint": "#5f5e5e",
          "surface-container-high": "#eae8e7",
          "on-secondary-fixed": "#3e403d",
          "on-tertiary-container": "#64573c",
          "primary-fixed-dim": "#d6d4d3",
          "secondary-container": "#e3e3de",
          "primary-fixed": "#e5e2e1",
          "on-primary-fixed-variant": "#5c5b5b",
          "tertiary-fixed-dim": "#f0debb",
          "on-tertiary": "#fff8f0",
          "primary-container": "#e5e2e1",
          "on-secondary-container": "#51524f",
          "secondary-dim": "#525450",
          "inverse-primary": "#ffffff",
          "background": "#fcf9f8",
          "tertiary-container": "#ffecc8",
          "error-dim": "#4e0309",
          "secondary-fixed-dim": "#d4d5d0",
          "surface-dim": "#dbdad9",
          "outline": "#7b7b7a",
          "surface-container": "#f0eded",
          "on-surface": "#323233",
          "tertiary-fixed": "#ffecc8",
          "inverse-on-surface": "#9e9c9c",
          "on-primary-container": "#525151",
          "surface-variant": "#e4e2e2",
          "surface-container-highest": "#e4e2e2",
          "on-tertiary-fixed": "#51452b",
          "on-error": "#fff7f6",
          "on-secondary": "#f9f9f4",
          "secondary": "#5e605c",
          "error": "#9f403d",
          "error-container": "#fe8983",
          "on-primary": "#faf7f6",
          "surface": "#fcf9f8",
          "tertiary-dim": "#5e5237",
          "tertiary": "#6b5e42",
          "primary": "#5f5e5e",
          "on-background": "#323233",
          "on-tertiary-fixed-variant": "#6e6145",
          "inverse-surface": "#0e0e0e",
          "primary-dim": "#535252",
          "on-surface-variant": "#5f5f5f",
          "outline-variant": "#b2b2b1",
          "on-error-container": "#752121"
        },
        borderRadius: { DEFAULT: "0.125rem", lg: "0.25rem", xl: "0.5rem", full: "0.75rem" },
        fontFamily: { headline: ["Manrope"], body: ["Inter"], label: ["Inter"] }
      }
    }
  }
</script>
<style>
.material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
body { background-color: #fcf9f8; font-family: 'Inter', sans-serif; }
.editorial-input { border: none; border-bottom: 1px solid rgba(178, 178, 177, 0.3); background: transparent; padding: 0.75rem 0; width: 100%; font-family: 'Inter', sans-serif; transition: border-color 0.3s ease; }
.editorial-input:focus { outline: none; border-color: #6b5e42; }
</style>
