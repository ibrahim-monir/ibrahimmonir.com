// Products come from the admin (Filament Products) via the API, so a new
// product added there appears in the list and gets its landing page at
// /products/{slug} automatically. The fallback below only renders if the
// API is unreachable at runtime.

export const API = process.env.NEXT_PUBLIC_API_URL ?? "https://ibrahimmonir.com/api";
const STORAGE = API.replace(/\/api\/?$/, "") + "/storage";

export interface Product {
  id: number;
  title: string;
  slug: string;
  category: string;
  short_desc: string | null;
  description?: string | null;
  image: string | null;
  logo: string | null;
  price: string | number | null;
  price_label: string;
  cta_label: string | null;
  cta_url: string | null;
  cta_type: string | null;
  tags: string[];
  features?: string[];
  faqs?: { q: string; a: string }[];
  is_featured: boolean;
  downloads: number;
  landing_url: string;
}

export const CATEGORY_LABELS: Record<string, string> = {
  "android-app": "Android App",
  wordpress: "WordPress",
  woocommerce: "WooCommerce",
  theme: "Theme",
  plugin: "Plugin",
  system: "System",
  script: "Script",
};

export function categoryLabel(category: string): string {
  return CATEGORY_LABELS[category] ?? category;
}

/** Admin media paths are storage-relative; seeded banners are site paths. */
export function productImg(path: string | null): string | null {
  if (!path) return null;
  if (path.startsWith("http") || path.startsWith("/")) return path;
  return `${STORAGE}/${path}`;
}

/** Tracked CTA — counts the click/download, then redirects to the target. */
export function ctaHref(product: Product): string {
  return `${API}/products/${product.slug}/go`;
}

export const FALLBACK_PRODUCTS: Product[] = [
  { id: 7, title: "Quran Academy — Online Quran Learning Platform", slug: "quran-academy", category: "system", short_desc: "Complete online Quran learning platform: Bangla landing page, courses, lessons, student & teacher dashboards, enrollment with bKash/Nagad/COD, payments and admin reports.", image: "/quran-academy/banner.svg", logo: "/quran-academy/logo.svg", price: 0, price_label: "Live Demo", cta_label: "Live Demo দেখুন", cta_url: "/quran-academy", cta_type: "demo", tags: ["Laravel", "Next.js", "LMS"], is_featured: true, downloads: 0, landing_url: "/products/quran-academy" },
  { id: 1, title: "Amanat — Savings Challenge App (আমানত)", slug: "amanat-savings-challenge-app", category: "android-app", short_desc: "365-day savings challenge: save ৳1 on day 1, ৳2 on day 2... ৳66,795 in a year. Fully offline Bangla UI, smart reminders, streaks, family profiles and optional Google Drive sync.", image: "/amanat/feature-graphic.png", logo: "/amanat/amanat-logo.png", price: 0, price_label: "Free", cta_label: "Download App · Free", cta_url: "/amanat", cta_type: "demo", tags: ["Android", "Offline-first", "Bangla UI"], is_featured: true, downloads: 0, landing_url: "/products/amanat-savings-challenge-app" },
  { id: 2, title: "Smart Blogger Toolkit", slug: "smart-blogger-toolkit", category: "wordpress", short_desc: "Modular toolkit for bloggers: reading time, SEO basics, auto table of contents, related posts, Rank Math integration and a redirect manager.", image: "/products-img/smart-blogger-toolkit-banner.svg", logo: null, price: 0, price_label: "Free", cta_label: "Get It · On GitHub", cta_url: "https://github.com/ibrahim-monir/smart-blogger-toolkit", cta_type: "github", tags: ["WordPress", "PHP"], is_featured: true, downloads: 0, landing_url: "/products/smart-blogger-toolkit" },
  { id: 3, title: "Smart WP Migration", slug: "smart-wp-migration", category: "wordpress", short_desc: "Back up, export and import a full WordPress site (database + files) as a single .wpress package.", image: "/products-img/smart-wp-migration-banner.svg", logo: null, price: 0, price_label: "Free", cta_label: "Get It · On GitHub", cta_url: "https://github.com/ibrahim-monir/smart-wp-migration", cta_type: "github", tags: ["WordPress", "PHP"], is_featured: false, downloads: 0, landing_url: "/products/smart-wp-migration" },
  { id: 4, title: "Ultra Addons for Side Cart", slug: "ultra-addons-for-side-cart", category: "woocommerce", short_desc: "10+ add-ons for the WooCommerce side cart: extra cart features and upsells.", image: "/products-img/ultra-addons-side-cart-banner.svg", logo: null, price: 0, price_label: "Free", cta_label: "Get It · On GitHub", cta_url: "https://github.com/ibrahim-monir/Ultra-Addons-for-Side-Cart-Woocommerce", cta_type: "github", tags: ["WooCommerce", "PHP", "JS"], is_featured: false, downloads: 0, landing_url: "/products/ultra-addons-for-side-cart" },
  { id: 5, title: "BOGO Offer with Badge", slug: "bogo-offer-with-badge", category: "woocommerce", short_desc: "Buy-one-get-one offers with product badges that highlight the deal on shop and product pages.", image: "/products-img/bogo-offer-badge-banner.svg", logo: null, price: 0, price_label: "Free", cta_label: "Get It · On GitHub", cta_url: "https://github.com/ibrahim-monir/bogo-offer-with-badge", cta_type: "github", tags: ["WooCommerce", "PHP"], is_featured: false, downloads: 0, landing_url: "/products/bogo-offer-with-badge" },
  { id: 6, title: "Smart FSFSP", slug: "smart-fsfsp", category: "woocommerce", short_desc: "Free-shipping rules for WooCommerce with an admin settings screen: set thresholds and conditions without code.", image: "/products-img/smart-fsfsp-banner.svg", logo: null, price: 0, price_label: "Ask", cta_label: "Get It · On request", cta_url: "/contact", cta_type: "request", tags: ["WooCommerce", "PHP"], is_featured: false, downloads: 0, landing_url: "/products/smart-fsfsp" },
];
