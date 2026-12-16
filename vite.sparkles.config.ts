import { defineConfig } from "vite";
import react from "@vitejs/plugin-react";
import path from "node:path";

/**
 * Sparkles-only library build.
 * Emits `public/assets/sparkles/sparkles.js`, which the main website build then
 * copies to `dist/assets/sparkles/sparkles.js` at the exact URL the site uses.
 */
export default defineConfig({
  // The library is emitted directly into public/assets/sparkles, so Vite must
  // not copy the public directory into that output folder.
  publicDir: false,
  plugins: [react()],
  define: {
    "process.env.NODE_ENV": JSON.stringify("production"),
  },
  resolve: {
    alias: {
      "@": path.resolve(__dirname, "."),
    },
  },
  build: {
    outDir: "public/assets/sparkles",
    emptyOutDir: false,
    target: "es2019",
    minify: "esbuild",
    lib: {
      entry: path.resolve(__dirname, "src/sparkles-entry.tsx"),
      name: "EmaxSparkles",
      formats: ["iife"],
      fileName: () => "sparkles.js",
    },
    rollupOptions: {
      output: {
        inlineDynamicImports: true,
      },
    },
  },
});
