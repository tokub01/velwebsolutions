// Health check for Laravel Cloud startup and readiness probes (Settings → Health checks → /up).
export default defineEventHandler(() => "OK");
