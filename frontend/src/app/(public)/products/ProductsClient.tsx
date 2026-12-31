'use client';
import { useEffect, useState } from "react";
import Link from "next/link";
import { ArrowRight, Download } from "lucide-react";

const categories = ["All", "Android App", "WordPress", "WooCommerce"];

// Ibrahim's own plugins. `href` is the public repo; without one, "Get It"
// goes to the contact page.
// Product banners live in docroot/products-img/ (uploaded via cPanel).

const products: { title: string; category: string; price: string; desc: string; tags: string[]; href?: string; image: string }[] = [
  { title: "Amanat — Savings Challenge App (আমানত)", category: "Android App", price: "Free", desc: "365-day savings challenge: save ৳1 on day 1, ৳2 on day 2... ৳66,795 in a year. Fully offline Bangla UI, smart reminders, streaks, family profiles and optional Google Drive sync.", tags: ["Android", "Offline-first", "Bangla UI"], href: "/amanat", image: "/amanat/feature-graphic.png" },
  { title: "Smart Blogger Toolkit",      category: "WordPress",   price: "Free", desc: "Modular toolkit for bloggers: reading time, SEO basics, auto table of contents, related posts, Rank Math integration and a redirect manager.", tags: ["WordPress", "PHP"], href: "https://github.com/ibrahim-monir/smart-blogger-toolkit", image: "/products-img/smart-blogger-toolkit-banner.jpg" },
  { title: "Smart WP Migration",         category: "WordPress",   price: "Free", desc: "Back up, export and import a full WordPress site (database + files) as a single .wpress package.",                                            tags: ["WordPress", "PHP"], href: "https://github.com/ibrahim-monir/smart-wp-migration", image: "/products-img/smart-wp-migration-banner.jpg" },
  { title: "Ultra Addons for Side Cart", category: "WooCommerce", price: "Free", desc: "10+ add-ons for the WooCommerce side cart: extra cart features and upsells.",                                                                 tags: ["WooCommerce", "PHP", "JS"], href: "https://github.com/ibrahim-monir/Ultra-Addons-for-Side-Cart-Woocommerce", image: "/products-img/ultra-addons-side-cart-banner.jpg" },
  { title: "BOGO Offer with Badge",      category: "WooCommerce", price: "Free", desc: "Buy-one-get-one offers with product badges that highlight the deal on shop and product pages.",                                         tags: ["WooCommerce", "PHP"], href: "https://github.com/ibrahim-monir/bogo-offer-with-badge", image: "/products-img/bogo-offer-badge-banner.jpg" },
  { title: "Smart FSFSP",                category: "WooCommerce", price: "Ask",  desc: "Free-shipping rules for WooCommerce with an admin settings screen: set thresholds and conditions without code.",                        tags: ["WooCommerce", "PHP"], image: "/products-img/smart-fsfsp-banner.jpg" },
];

export default function ProductsClient() {
  const [active, setActive] = useState("All");
  const [amanatDownloads, setAmanatDownloads] = useState(0);

  useEffect(() => {
    fetch("https://ibrahimmonir.com/api/amanat/downloads")
      .then((r) => (r.ok ? r.json() : null))
      .then((d) => { if (d && typeof d.total === "number") setAmanatDownloads(d.total); })
      .catch(() => {});
  }, []);

  const bn = (n: number) => n.toLocaleString("bn-BD");

  const filtered = active === "All" ? products : products.filter(p => p.category === active);

  return (
    <>
      {/* Filter buttons */}
      <div className="flex flex-wrap gap-2 justify-center mb-12">
        {categories.map((c) => (
          <button
            key={c}
            onClick={() => setActive(c)}
            className="px-5 py-2 rounded-lg text-sm font-medium transition-all"
            style={{
              background: active === c ? "var(--primary)" : "transparent",
              color: active === c ? "#fff" : "var(--text-muted)",
              border: `1px solid ${active === c ? "var(--primary)" : "var(--border)"}`,
            }}
          >
            {c}
          </button>
        ))}
      </div>

      {/* Product grid */}
      <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        {filtered.map((p) => (
          <div key={p.title} className="card overflow-hidden hover:border-[var(--primary)]/50 transition-all group flex flex-col h-full">
            <div className="h-44 relative overflow-hidden" style={{ background: "var(--bg-muted)" }}>
              {/* eslint-disable-next-line @next/next/no-img-element */}
              <img src={p.image} alt={p.title} loading="lazy"
                className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
              <span className="absolute bottom-3 left-3 text-[11px] font-semibold uppercase tracking-wider px-2.5 py-1 rounded-md shadow-sm"
                style={{ background: "rgba(255,255,255,0.95)", color: "#111" }}>{p.category}</span>
            </div>
            <div className="p-6 flex flex-col flex-1">
              <div className="flex items-start justify-between gap-2 mb-2">
                <h3 className="font-bold text-lg">{p.title}</h3>
                <span className="font-bold text-sm shrink-0"
                  style={{ color: p.price === "Free" ? "var(--success)" : "var(--accent)" }}>
                  {p.price}
                </span>
              </div>
              <p className="text-sm mb-4 leading-relaxed" style={{ color: "var(--text-muted)" }}>{p.desc}</p>
              <div className="flex flex-wrap gap-2 mb-5">
                {p.tags.map((t) => (
                  <span key={t} className="text-xs px-2 py-1 rounded-md"
                    style={{ background: "rgba(237,28,36,0.1)", color: "#ED1C24" }}>
                    {t}
                  </span>
                ))}
              </div>
              {p.href === "/amanat" && amanatDownloads > 0 && (
                <p className="text-sm font-semibold mb-3" style={{ color: "#17614B" }}>
                  {bn(amanatDownloads)} বার ডাউনলোড হয়েছে
                </p>
              )}
              <div className="mt-auto pt-1">
                {p.href ? (
                  <a href={p.href} {...(p.href.startsWith("http") ? { target: "_blank", rel: "noopener noreferrer" } : {})}
                    className="flex items-center justify-center gap-2 w-full py-3 px-4 rounded-xl text-sm font-bold text-white transition-all hover:opacity-90 hover:-translate-y-px"
                    style={{ background: p.href === "/amanat" ? "#17614B" : "var(--primary)" }}>
                    <Download size={16} />
                    {p.href === "/amanat" ? "Download App" : "Get It"}
                    <span className="font-medium opacity-80">
                      · {p.href === "/amanat" ? "Free" : "On GitHub"}
                    </span>
                    <ArrowRight size={15} />
                  </a>
                ) : (
                  <Link href="/contact"
                    className="flex items-center justify-center gap-2 w-full py-3 px-4 rounded-xl text-sm font-bold transition-all hover:-translate-y-px"
                    style={{ border: "1.5px solid var(--primary)", color: "var(--primary)" }}>
                    <Download size={16} /> Get It
                    <span className="font-medium opacity-80">· On request</span>
                    <ArrowRight size={15} />
                  </Link>
                )}
              </div>
            </div>
          </div>
        ))}
      </div>

      {filtered.length === 0 && (
        <p className="text-center py-16" style={{ color: "var(--text-muted)" }}>
          No products in this category yet.
        </p>
      )}
    </>
  );
}
