import { defineConfig } from "vite";

/**
 * Main website build.
 * The HTML entry point (index.html) is bundled into the static `dist` folder,
 * while everything in `public/` (images, favicon, downloads, Sparkles bundle)
 * is copied to `dist/` unchanged.
 */
export default defineConfig({
  publicDir: "public",
  build: {
    outDir: "dist",
    emptyOutDir: true,
  },
});
