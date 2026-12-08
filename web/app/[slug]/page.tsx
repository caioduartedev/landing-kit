import type { Metadata } from "next";
import { notFound } from "next/navigation";
import { getLanding, getLandings, type WPBlock } from "@/lib/wp";

// Every landing page is generated at build time from WordPress.
// Unknown slugs return 404 instead of hitting WordPress at request time.
export const dynamicParams = false;
// Block 1 deploys a prebuilt site while WordPress runs only on localhost,
// so pages must never fetch WordPress at request time.
export const dynamic = "force-static";

export async function generateStaticParams() {
  const landings = await getLandings();
  return landings.map((landing) => ({ slug: landing.slug }));
}

type Props = { params: Promise<{ slug: string }> };

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { slug } = await params;
  const landing = await getLanding(slug);
  return { title: landing ? stripTags(landing.title.rendered) : "Not found" };
}

export default async function LandingPage({ params }: Props) {
  const { slug } = await params;
  const landing = await getLanding(slug);
  if (!landing) notFound();

  return (
    <main>
      <h1>{stripTags(landing.title.rendered)}</h1>
      {/* Block 1: core blocks render from WordPress HTML.
          Block 2 maps each custom block (landing-kit/*) to its own React component. */}
      {landing.blocks?.map((block, i) => <Block key={i} block={block} />)}
    </main>
  );
}

function Block({ block }: { block: WPBlock }) {
  return <div data-block={block.name} dangerouslySetInnerHTML={{ __html: block.html }} />;
}

function stripTags(html: string): string {
  return html.replace(/<[^>]*>/g, "").replace(/&#8217;/g, "’").replace(/&amp;/g, "&");
}
