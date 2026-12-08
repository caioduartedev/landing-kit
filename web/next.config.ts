import type { NextConfig } from "next";

const nextConfig: NextConfig = {
  /* The project root already contains a package-lock.json (from wp-env), and web/ its own. This explicitly sets the Turbopack root to /web to avoid incorrect workspace root detection. */
  turbopack: { root: __dirname },
};

export default nextConfig;
