import { defineConfig } from "vite";
import react from "@vitejs/plugin-react";
import path from "node:path";

export default defineConfig({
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
    outDir: "assets/sparkles",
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
