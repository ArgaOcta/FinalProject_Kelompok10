window.tailwind.config = {
    darkMode: "class",

    theme: {
        extend: {
            colors: {
                "surface-variant": "#E2E8F0",
                "tertiary-fixed": "#FFEDD5",
                "error-container": "#FEE2E2",
                "secondary-container": "#FFF0DD",
                "on-primary-fixed-variant": "#085DAA",
                "surface-container": "#F1F5F9",
                "surface": "#F5F7FA",
                "on-secondary-container": "#9A4D00",
                "on-surface-variant": "#64748B",
                "primary-container": "#0B6DBB",
                "primary": "#085DAA",
                "outline-variant": "#E2E8F0",
                "on-error-container": "#991B1B",
                "on-secondary-fixed-variant": "#9A3412",
                "inverse-on-surface": "#F8FAFC",
                "on-tertiary-fixed": "#431407",
                "on-primary": "#FFFFFF",
                "inverse-surface": "#1E293B",
                "tertiary-container": "#F28C28",
                "error": "#B91C1C",
                "secondary": "#F28C28",
                "surface-container-low": "#FFFFFF",
                "on-error": "#FFFFFF",
                "secondary-fixed-dim": "#FED7AA",
                "on-tertiary-fixed-variant": "#9A3412",
                "primary-fixed": "#DBEAFE",
                "surface-container-highest": "#E2E8F0",
                "surface-container-high": "#E2E8F0",
                "on-tertiary": "#1E293B",
                "on-background": "#1E293B",
                "on-secondary-fixed": "#431407",
                "tertiary": "#F28C28",
                "surface-tint": "#085DAA",
                "inverse-primary": "#BFDBFE",
                "on-tertiary-container": "#1E293B",
                "secondary-fixed": "#FFEDD5",
                "primary-fixed-dim": "#BFDBFE",
                "on-primary-container": "#FFFFFF",
                "surface-bright": "#FFFFFF",
                "surface-container-lowest": "#FFFFFF",
                "surface-dim": "#E2E8F0",
                "on-surface": "#1E293B",
                "background": "#F5F7FA",
                "on-primary-fixed": "#082F49",
                "tertiary-fixed-dim": "#FED7AA",
                "outline": "#94A3B8",
                "on-secondary": "#1E293B"
            },

            borderRadius: {
                "DEFAULT": "1rem",
                "lg": "2rem",
                "xl": "3rem",
                "full": "9999px"
            },

            spacing: {
                "gutter-mobile": "1rem",
                "space-md": "1rem",
                "space-lg": "1.5rem",
                "margin": "3rem",
                "margin-mobile": "1.25rem",
                "gutter": "1.5rem",
                "space-sm": "0.5rem",
                "space-xs": "0.25rem",
                "space-xl": "2.5rem"
            },

            fontFamily: {
                "body-lg": ["Inter", "sans-serif"],
                "body-sm": ["Inter", "sans-serif"],
                "body-md": ["Inter", "sans-serif"],
                "label-md": ["Plus Jakarta Sans", "sans-serif"],
                "label-lg": ["Plus Jakarta Sans", "sans-serif"],
                "label-sm": ["Plus Jakarta Sans", "sans-serif"],
                "headline-lg": ["Plus Jakarta Sans", "sans-serif"],
                "headline-md": ["Plus Jakarta Sans", "sans-serif"],
                "headline-sm": ["Plus Jakarta Sans", "sans-serif"],
                "display-lg": ["Plus Jakarta Sans", "sans-serif"],
                "headline-lg-mobile": ["Plus Jakarta Sans", "sans-serif"]
            },

            fontSize: {
                "body-lg": ["1.125rem", { lineHeight: "1.6", letterSpacing: "-0.01em", fontWeight: "400" }],
                "body-sm": ["0.875rem", { lineHeight: "1.5", letterSpacing: "0.005em", fontWeight: "400" }],
                "label-md": ["0.875rem", { lineHeight: "1.4", letterSpacing: "0.015em", fontWeight: "600" }],
                "headline-lg": ["2rem", { lineHeight: "1.25", letterSpacing: "-0.02em", fontWeight: "700" }],
                "display-lg": ["3rem", { lineHeight: "1.15", letterSpacing: "-0.03em", fontWeight: "700" }],
                "headline-sm": ["1.25rem", { lineHeight: "1.4", letterSpacing: "0em", fontWeight: "600" }],
                "label-lg": ["1rem", { lineHeight: "1.4", letterSpacing: "0.01em", fontWeight: "600" }],
                "label-sm": ["0.75rem", { lineHeight: "1.4", letterSpacing: "0.02em", fontWeight: "600" }],
                "headline-md": ["1.5rem", { lineHeight: "1.35", letterSpacing: "-0.01em", fontWeight: "600" }],
                "body-md": ["1rem", { lineHeight: "1.5", letterSpacing: "0em", fontWeight: "400" }],
                "headline-lg-mobile": ["1.625rem", { lineHeight: "1.3", letterSpacing: "-0.015em", fontWeight: "700" }]
            }
        }
    }
};
