// Minimal client for the WordPress REST API (headless).
// The "blocks" field comes from the Landing Kit plugin (wordpress/plugins/landing-kit).

export type WPBlock = {
  name: string;
  attrs: Record<string, unknown>;
  html: string;
  innerBlocks: WPBlock[];
};

export type Landing = {
  id: number;
  slug: string;
  title: { rendered: string };
  excerpt?: { rendered: string };
  blocks?: WPBlock[];
};

const WP_URL = process.env.WP_URL ?? "http://localhost:8888";

async function wp<T>(path: string): Promise<T> {
  const res = await fetch(`${WP_URL}/wp-json/wp/v2/${path}`);
  if (!res.ok) {
    throw new Error(`WordPress returned ${res.status} for /wp/v2/${path}`);
  }
  return (await res.json()) as T;
}

export function getLandings(): Promise<Landing[]> {
  return wp<Landing[]>("landing?per_page=100&_fields=id,slug,title,excerpt");
}

export async function getLanding(slug: string): Promise<Landing | null> {
  const list = await wp<Landing[]>(
    `landing?slug=${encodeURIComponent(
      slug
    )}&_fields=id,slug,title,excerpt,blocks`
  );
  return list[0] ?? null;
}

// WordPress sends titles as HTML (wptexturize + convert_chars): "’" arrives as "&#8217;" and "&" as "&#038;".
// Strips tags and decodes entities so the title works as plain text (link, <h1>, <title>).
export function plainText(html: string): string {
  return html
    .replace(/<[^>]*>/g, "")
    .replace(/&#(\d+);/g, (_, code: string) =>
      String.fromCodePoint(Number(code))
    )
    .replace(/&nbsp;/g, "\u00a0")
    .replace(/&quot;/g, '"')
    .replace(/&lt;/g, "<")
    .replace(/&gt;/g, ">")
    .replace(/&amp;/g, "&"); // Last, so "&amp;#8217;" stays as the literal text "&#8217;".
}
