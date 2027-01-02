'use client';
import { useEffect, useMemo, useState } from "react";
import { ArrowRight, Download } from "lucide-react";
import {
  API,
  FALLBACK_PRODUCTS,
  categoryLabel,
  ctaHref,
  productImg,
  type Product,
} from "@/lib/products";

// Product list renders from the admin (API) at runtime — adding a product
// in Filament Products shows it here and auto-creates its landing page at
// /products/{slug}, no redeploy needed. Fallback only if the API is down.

export default function ProductsClient() {
  const [active, setActive] = useState("All");
  const [products, setProducts] = useState<Product[]>(FALLBACK_PRODUCTS);
  const [amanatDownloads, setAmanatDownloads] = useState(0);

  useEffect(() => {
    fetch(`${API}/products?per_page=100`, { headers: { Accept: "application/json" } })
      .then((r) => (r.ok ? r.json() : null))
      .then((d) => {
        if (d && Array.isArray(d.data) && d.data.length > 0) setProducts(d.data);
      })
      .catch(() => {});

    fetch("https://ibrahimmonir.com/api/amanat/downloads")
      .then((r) => (r.ok ? r.json() : null))
      .then((d) => { if (d && typeof d.total === "number") setAmanatDownloads(d.total); })
      .catch(() => {});
  }, []);

  const bn = (n: number) => n.toLocaleString("bn-BD");

  const categories = useMemo(
    () => ["All", ...Array.from(new Set(products.map((p) => p.category)))],
    [products]
  );

  const filtered = active === "All" ? products : products.filter((p) => p.category === active);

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
            {c === "All" ? "All" : categoryLabel(c)}
          </button>
        ))}
      </div>

      {/* Product grid */}
      <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        {filtered.map((p) => {
          const image = productImg(p.image);
          const isAmanat = p.slug === "amanat-savings-challenge-app";
          return (
            <div key={p.slug} className="card overflow-hidden hover:border-[var(--primary)]/50 transition-all group flex flex-col h-full">
              {/* Plain <a>: landing pages for brand-new products are served
                  by the .htaccess shell fallback, which needs a document load. */}
              <a href={p.landing_url} className="block h-44 relative overflow-hidden" style={{ background: "var(--bg-muted)" }}>
                {image && (
                  // eslint-disable-next-line @next/next/no-img-element
                  <img src={image} alt={p.title} loading="lazy"
                    className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                )}
              </a>
              <div className="p-6 flex flex-col flex-1">
                <div className="flex items-start justify-between gap-2 mb-2">
                  <h3 className="font-bold text-lg">
                    <a href={p.landing_url} className="hover:underline">{p.title}</a>
                  </h3>
                  <span className="font-bold text-sm shrink-0"
                    style={{ color: p.price_label === "Free" ? "var(--success)" : "var(--accent)" }}>
                    {p.price_label}
                  </span>
                </div>
                <p className="text-sm mb-4 leading-relaxed" style={{ color: "var(--text-muted)" }}>{p.short_desc}</p>
                <div className="flex flex-wrap gap-2 mb-5">
                  {(p.tags ?? []).map((t) => (
                    <span key={t} className="text-xs px-2 py-1 rounded-md"
                      style={{ background: "rgba(237,28,36,0.1)", color: "#ED1C24" }}>
                      {t}
                    </span>
                  ))}
                </div>
                {isAmanat && amanatDownloads > 0 && (
                  <p className="text-sm font-semibold mb-3" style={{ color: "#17614B" }}>
                    {bn(amanatDownloads)} বার ডাউনলোড হয়েছে
                  </p>
                )}
                <div className="mt-auto pt-1 flex gap-2">
                  <a href={ctaHref(p)}
                    className="flex flex-1 items-center justify-center gap-2 py-3 px-4 rounded-xl text-sm font-bold text-white transition-all hover:opacity-90 hover:-translate-y-px"
                    style={{ background: isAmanat ? "#17614B" : "var(--primary)" }}>
                    <Download size={16} />
                    {p.cta_label ?? "Get It"}
                  </a>
                  <a href={p.landing_url}
                    className="flex items-center justify-center gap-1 py-3 px-4 rounded-xl text-sm font-bold transition-all hover:-translate-y-px"
                    style={{ border: "1.5px solid var(--border-strong)", color: "var(--text-muted)" }}>
                    Details <ArrowRight size={15} />
                  </a>
                </div>
              </div>
            </div>
          );
        })}
      </div>

      {filtered.length === 0 && (
        <p className="text-center py-16" style={{ color: "var(--text-muted)" }}>
          No products in this category yet.
        </p>
      )}
    </>
  );
}
