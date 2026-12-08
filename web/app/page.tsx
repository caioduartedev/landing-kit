import Link from "next/link";
import { getLandings, plainText } from "@/lib/wp";

export const dynamic = "force-static";

export default async function Home() {
  const landings = await getLandings();

  return (
    <main>
      <h1>Landing Kit</h1>
      <p>
        Landing pages edited in WordPress (block editor) and rendered by
        Next.js.
      </p>
      <ul>
        {landings.map((landing) => (
          <li key={landing.id}>
            <Link href={`/${landing.slug}`}>
              {plainText(landing.title.rendered)}
            </Link>
          </li>
        ))}
      </ul>
    </main>
  );
}
