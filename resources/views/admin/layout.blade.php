<!DOCTYPE html>
<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>ATELIER | Admin Console</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Manrope:wght@200;300;400;500;700;800&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "tertiary-fixed": "#ffecc8",
                        "primary-dim": "#535252",
                        "tertiary-container": "#ffecc8",
                        "secondary": "#5e605c",
                        "outline": "#7b7b7a",
                        "surface-container-high": "#eae8e7",
                        "on-tertiary": "#fff8f0",
                        "on-primary-container": "#525151",
                        "error": "#9f403d",
                        "surface-dim": "#dbdad9",
                        "on-secondary-fixed": "#3e403d",
                        "on-tertiary-fixed": "#51452b",
                        "secondary-container": "#e3e3de",
                        "secondary-fixed": "#e3e3de",
                        "secondary-fixed-dim": "#d4d5d0",
                        "primary-fixed-dim": "#d6d4d3",
                        "on-surface": "#323233",
                        "on-tertiary-fixed-variant": "#6e6145",
                        "primary-container": "#e5e2e1",
                        "on-primary": "#faf7f6",
                        "inverse-surface": "#0e0e0e",
                        "surface-container-lowest": "#ffffff",
                        "on-secondary-container": "#51524f",
                        "tertiary-fixed-dim": "#f0debb",
                        "on-secondary-fixed-variant": "#5a5c58",
                        "primary": "#5f5e5e",
                        "surface-variant": "#e4e2e2",
                        "on-primary-fixed-variant": "#5c5b5b",
                        "inverse-on-surface": "#9e9c9c",
                        "surface": "#fcf9f8",
                        "secondary-dim": "#525450",
                        "on-surface-variant": "#5f5f5f",
                        "surface-container-low": "#f6f3f2",
                        "on-primary-fixed": "#403f3f",
                        "surface-container-highest": "#e4e2e2",
                        "tertiary": "#6b5e42",
                        "surface-container": "#f0eded",
                        "on-error": "#fff7f6",
                        "error-container": "#fe8983",
                        "background": "#fcf9f8",
                        "on-error-container": "#752121",
                        "on-secondary": "#f9f9f4",
                        "surface-bright": "#fcf9f8",
                        "error-dim": "#4e0309",
                        "tertiary-dim": "#5e5237",
                        "on-background": "#323233",
                        "inverse-primary": "#ffffff",
                        "primary-fixed": "#e5e2e1",
                        "surface-tint": "#5f5e5e",
                        "outline-variant": "#b2b2b1",
                        "on-tertiary-container": "#64573c"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "fontFamily": {
                        "headline": ["Manrope"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                    }
                },
            },
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 20;
        }
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .brand-font { font-family: 'Manrope', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
    </style>
</head>
<body class="bg-surface text-on-surface flex min-h-screen">
  @include('admin.partials.sidebar')
  <main class="flex-1 flex flex-col min-w-0 bg-[#fcf9f8] dark:bg-stone-950">
    @include('admin.partials.topbar')
    <div class="px-8 py-12 space-y-12 max-w-6xl w-full mx-auto">
      @yield('content')
    </div>
  </main>
</body>
</html>
