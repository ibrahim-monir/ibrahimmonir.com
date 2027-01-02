import type { Metadata } from "next";
import ProductLandingClient from "./ProductLandingClient";
import { API, FALLBACK_PRODUCTS, type Product } from "@/lib/products";

interface PageProps { params: Promise<{ slug: string }> }

// Pre-render landing pages for products known at build time (SEO).
// Products added later in the admin are served the same landing shell
// via the .htaccess fallback (products/view) and render from the API
// at runtime — so every admin product has a landing page immediately.
export async function generateStaticParams(): Promise<{ slug: string }[]> {
  try {
    const res = await fetch(`${API}/products?per_page=100`);
    if (res.ok) {
      const data = await res.json();
      const slugs = new Set<string>((data.data ?? []).map((p: Product) => p.slug));
      FALLBACK_PRODUCTS.forEach((p) => slugs.add(p.slug));
      if (slugs.size > 0) return Array.from(slugs).map((slug) => ({ slug }));
    }
  } catch { /* fall through to fallback slugs */ }
  return FALLBACK_PRODUCTS.map((p) => ({ slug: p.slug }));
}

export async function generateMetadata({ params }: PageProps): Promise<Metadata> {
  const { slug } = await params;
  try {
    const res = await fetch(`${API}/products/${slug}`);
    if (res.ok) {
      const product: Product | undefined = (await res.json()).product;
      if (product) {
        return {
          title: product.title,
          description: product.short_desc ?? undefined,
        };
      }
    }
  } catch { /* fallback below */ }
  const fallback = FALLBACK_PRODUCTS.find((p) => p.slug === slug);
  return {
    title: fallback?.title ?? "Product",
    description: fallback?.short_desc ?? undefined,
  };
}

export default async function ProductLandingPage({ params }: PageProps) {
  const { slug } = await params;
  return <ProductLandingClient slug={slug} />;
}
