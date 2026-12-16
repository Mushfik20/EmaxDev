import { createRoot } from "react-dom/client";
import { SparklesCore } from "../components/ui/sparkles";

/**
 * Keeps the particle count close to the original SparklesPreview density
 * while allowing the effect to cover a full viewport responsively.
 */
function getParticleDensity() {
  if (typeof window === "undefined") return 120;

  const area = Math.max(window.innerWidth * window.innerHeight, 1);
  const targetCount =
    window.innerWidth < 640 ? 900 : window.innerWidth < 1024 ? 1400 : 2000;
  const density = Math.round((targetCount * 160000) / area);

  return Math.min(1200, Math.max(60, density));
}

function SparklesBackground() {
  return (
    <SparklesCore
      id="tsparticlesfullpage"
      background="transparent"
      minSize={0.4}
      maxSize={1}
      particleDensity={getParticleDensity()}
      className="h-full w-full"
      particleColor="#FFFFFF"
    />
  );
}

const container = document.getElementById("sparkles-bg");

if (container) {
  createRoot(container).render(<SparklesBackground />);
}
