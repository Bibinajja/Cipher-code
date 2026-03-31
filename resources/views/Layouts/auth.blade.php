<!DOCTYPE html>
<html class="dark" lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>CRYPTA NEON - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700;900&family=Manrope:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary-container":        "#ff719b",
                        "background":               "#080042",
                        "on-surface":               "#e6e2ff",
                        "surface-container-high":   "#190c65",
                        "surface-container-highest":"#1e1271",
                        "surface-container-low":    "#0d014e",
                        "surface-container-lowest": "#000000",
                        "surface-container":        "#13065a",
                        "primary-dim":              "#e4006c",
                        "outline-variant":          "#44407e",
                        "on-secondary-container":   "#f9d3ff",
                        "outline":                  "#726eaf",
                        "primary":                  "#ff8aa9",
                        "secondary-container":      "#8407ac",
                        "surface-variant":          "#1e1271",
                        "secondary-dim":            "#db71ff",
                        "surface-bright":           "#24187d",
                        "secondary":                "#db71ff",
                        "tertiary":                 "#ff6db0",
                        "tertiary-dim":             "#ff67ae",
                        "tertiary-container":       "#ff4da6",
                        "surface":                  "#080042",
                        "surface-dim":              "#080042",
                        "on-background":            "#e6e2ff",
                        "on-surface-variant":       "#a8a4e9",
                        "on-primary":               "#62002b",
                        "on-primary-fixed":         "#000000",
                        "on-secondary":             "#ffffff",
                        "on-tertiary-container":    "#2f0018",
                    },
                    fontFamily: {
                        "headline": ["Space Grotesk"],
                        "body":     ["Manrope"],
                        "label":    ["Space Grotesk"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg":      "0.5rem",
                        "xl":      "0.75rem",
                        "full":    "9999px"
                    },
                },
            },
        }
    </script>
    <style>
        body {
            background-color: #080042;
            color: #e6e2ff;
            font-family: 'Manrope', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .filled {
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        /* Glass card untuk auth form */
        .glass-card {
            background: rgba(30, 18, 113, 0.4);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
        }

        .glass-panel {
            background: rgba(30, 18, 113, 0.4);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
        }

        .neon-glow-hover:hover {
            box-shadow: 0 0 20px rgba(228, 0, 108, 0.6);
        }

        .glow-text {
            text-shadow: 0 0 10px rgba(255, 138, 169, 0.5);
        }

        /* Mesh gradient untuk register page */
        .mesh-gradient {
            background-image:
                radial-gradient(at 0% 0%, rgba(228, 0, 108, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(132, 7, 172, 0.15) 0px, transparent 50%);
        }
    </style>

    @stack('styles')
</head>

<body class="bg-background font-body text-on-background min-h-screen">
    @yield('content')
    @stack('scripts')
</body>

</html>