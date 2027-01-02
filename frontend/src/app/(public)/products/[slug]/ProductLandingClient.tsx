'use client';
import { useEffect, useState } from "react";
import { ArrowLeft, ArrowRight, Check, Download, HelpCircle } from "lucide-react";
import {
  API,
  FALLBACK_PRODUCTS,
  categoryLabel,
  ctaHref,
  productImg,
  type Product,
} from "@/lib/products";

// Landing page for every admin product. Content is fetched from the API at
// runtime (slug read from the URL), so a product added in the admin gets a
// working landing page immediately — known slugs are also pre-rendered at
// build time for SEO, new slugs are served this shell via .htaccess.

export default function ProductLandingClient({ slug: slugProp }: { slug?: string }) {
  const [product, setProduct] = useState<Product | null>(null);
  const [others, setOthers] = useState<Product[]>([]);
  const [notFoundState, setNotFoundState] = useState(false);
  const [amanatDownloads, setAmanatDownloads] = useState(0);

  useEffect(() => {
    const slug =
      slugProp ??
      window.location.pathname.replace(/\/+$/, "").split("/").pop() ??
      "";

    const fallback = FALLBACK_PRODUCTS.find((p) => p.slug === slug);
    if (fallback) setProduct(fallback);

    fetch(`${API}/products/${slug}`, { headers: { Accept: "application/json" } })
      .then(async (r) => {
        if (r.status === 404) { if (!fallback) setNotFoundState(true); return null; }
        return r.ok ? r.json() : null;
      })
      .then((d) => {
        if (d?.product) setProduct(d.product);
        if (Array.isArray(d?.others)) setOthers(d.others);
      })
      .catch(() => {});

    // Visit tracking — once per browser session per product.
    try {
      const key = `product-visit-${slug}`;
      if (!sessionStorage.getItem(key)) {
        sessionStorage.setItem(key, "1");
        fetch(`${API}/products/${slug}/visit`, { method: "POST", keepalive: true }).catch(() => {});
      }
    } catch { /* private mode */ }

    if (slug === "amanat-savings-challenge-app") {
      fetch("https://ibrahimmonir.com/api/amanat/downloads")
        .then((r) => (r.ok ? r.json() : null))
        .then((d) => { if (d && typeof d.total === "number") setAmanatDownloads(d.total); })
        .catch(() => {});
    }
  }, [slugProp]);

  useEffect(() => {
    if (product) document.title = `${product.title} | Ibrahim Monir`;
  }, [product]);

  if (notFoundState) {
    return (
      <div className="py-24 text-center">
        <h1 className="section-title mb-4">Product Not Found</h1>
        <p className="section-subtitle mx-auto mb-8">This product may have been removed.</p>
        <a href="/products" className="font-bold" style={{ color: "var(--primary)" }}>← All Products</a>
      </div>
    );
  }

  if (!product) {
    return <div className="py-24 text-center" style={{ color: "var(--text-muted)" }}>Loading…</div>;
  }

  const banner = productImg(product.image);
  const logo = productImg(product.logo);
  const isAmanat = product.slug === "amanat-savings-challenge-app";
  const bn = (n: number) => n.toLocaleString("bn-BD");

  return (
    <div className="py-14">
      <div className="container" style={{ maxWidth: 980 }}>
        <a href="/products" className="inline-flex items-center gap-1 text-sm font-semibold mb-8"
          style={{ color: "var(--text-muted)" }}>
          <ArrowLeft size={15} /> All Products
        </a>

        {/* Hero */}
        <div className="card overflow-hidden mb-10">
          {banner && (
            <div className="relative overflow-hidden" style={{ background: "var(--bg-muted)" }}>
              {/* eslint-disable-next-line @next/next/no-img-element */}
              <img src={banner} alt={product.title} className="w-full object-cover" style={{ maxHeight: 420 }} />
            </div>
          )}
          <div className="p-6 md:p-10">
            <div className="flex flex-wrap items-start gap-4 mb-4">
              {logo && (
                // eslint-disable-next-line @next/next/no-img-element
                <img src={logo} alt="" className="rounded-2xl object-cover"
                  style={{ width: 72, height: 72, border: "1px solid var(--border)" }} />
              )}
              <div className="flex-1" style={{ minWidth: 240 }}>
                <span className="badge mb-2 inline-flex">{categoryLabel(product.category)}</span>
                <h1 className="font-extrabold" style={{ fontSize: "clamp(26px,4vw,40px)", lineHeight: 1.15 }}>
                  {product.title}
                </h1>
              </div>
              <div className="text-right">
                <div className="font-extrabold text-2xl"
                  style={{ color: product.price_label === "Free" ? "var(--success)" : "var(--accent)" }}>
                  {product.price_label}
                </div>
                {isAmanat && amanatDownloads > 0 && (
                  <div className="text-sm font-semibold" style={{ color: "#17614B" }}>
                    {bn(amanatDownloads)} বার ডাউনলোড হয়েছে
                  </div>
                )}
                {!isAmanat && product.downloads > 0 && (
                  <div className="text-sm" style={{ color: "var(--text-muted)" }}>
                    {product.downloads.toLocaleString()} downloads
                  </div>
                )}
              </div>
            </div>

            {product.short_desc && (
              <p className="text-base leading-relaxed mb-6" style={{ color: "var(--text-muted)" }}>
                {product.short_desc}
              </p>
            )}

            {(product.tags ?? []).length > 0 && (
              <div className="flex flex-wrap gap-2 mb-7">
                {product.tags.map((t) => (
                  <span key={t} className="text-xs px-2 py-1 rounded-md"
                    style={{ background: "rgba(237,28,36,0.1)", color: "#ED1C24" }}>
                    {t}
                  </span>
                ))}
              </div>
            )}

            <div className="flex flex-wrap gap-3">
              <a href={ctaHref(product)}
                className="inline-flex items-center justify-center gap-2 py-3.5 px-7 rounded-xl text-base font-bold text-white transition-all hover:opacity-90 hover:-translate-y-px"
                style={{ background: isAmanat ? "#17614B" : "var(--primary)" }}>
                <Download size={18} /> {product.cta_label ?? "Get It"} <ArrowRight size={16} />
              </a>
              <a href="/contact"
                className="inline-flex items-center justify-center gap-2 py-3.5 px-6 rounded-xl text-base font-bold transition-all hover:-translate-y-px"
                style={{ border: "1.5px solid var(--border-strong)", color: "var(--text-muted)" }}>
                Ask a Question
              </a>
            </div>
            <p className="text-xs mt-4" style={{ color: "var(--text-muted)" }}>
              by Ibrahim Monir · Full-Stack Developer since 2016 · 450+ projects
            </p>
          </div>
        </div>

        {/* Features */}
        {(product.features ?? []).length > 0 && (
          <section className="mb-10">
            <h2 className="font-extrabold text-2xl mb-5">Features</h2>
            <div className="grid md:grid-cols-2 gap-3">
              {product.features!.map((f) => (
                <div key={f} className="card flex items-start gap-3 p-4">
                  <span className="shrink-0 rounded-full flex items-center justify-center"
                    style={{ width: 24, height: 24, background: "var(--primary-soft)", color: "var(--primary)" }}>
                    <Check size={14} />
                  </span>
                  <span className="text-sm leading-relaxed">{f}</span>
                </div>
              ))}
            </div>
          </section>
        )}

        {/* Description */}
        {product.description && (
          <section className="card p-6 md:p-10 mb-10">
            <h2 className="font-extrabold text-2xl mb-4">About {product.title.split("—")[0].trim()}</h2>
            <div className="text-base leading-relaxed" style={{ color: "var(--text-muted)" }}
              dangerouslySetInnerHTML={{ __html: product.description }} />
          </section>
        )}

        {/* FAQ */}
        {(product.faqs ?? []).length > 0 && (
          <section className="mb-10">
            <h2 className="font-extrabold text-2xl mb-5 inline-flex items-center gap-2">
              <HelpCircle size={22} /> Frequently Asked Questions
            </h2>
            <div className="grid gap-3">
              {product.faqs!.map((f) => (
                <div key={f.q} className="card p-5">
                  <h3 className="font-bold mb-1.5">{f.q}</h3>
                  <p className="text-sm leading-relaxed" style={{ color: "var(--text-muted)" }}>{f.a}</p>
                </div>
              ))}
            </div>
          </section>
        )}

        {/* Bottom CTA */}
        <section className="card p-8 text-center mb-12"
          style={{ background: "linear-gradient(135deg, var(--primary-soft), transparent)" }}>
          <h2 className="font-extrabold text-2xl mb-2">Ready to try {product.title.split("—")[0].trim()}?</h2>
          <p className="text-sm mb-6" style={{ color: "var(--text-muted)" }}>
            {product.price_label === "Free" ? "Completely free — get it now." : "Get in touch and I will share the details."}
          </p>
          <a href={ctaHref(product)}
            className="inline-flex items-center justify-center gap-2 py-3.5 px-8 rounded-xl text-base font-bold text-white transition-all hover:opacity-90 hover:-translate-y-px"
            style={{ background: isAmanat ? "#17614B" : "var(--primary)" }}>
            <Download size={18} /> {product.cta_label ?? "Get It"}
          </a>
        </section>

        {/* Other products */}
        {others.length > 0 && (
          <section>
            <h2 className="font-extrabold text-2xl mb-5">More Products</h2>
            <div className="grid md:grid-cols-3 gap-5">
              {others.map((p) => {
                const img = productImg(p.image);
                return (
                  <a key={p.slug} href={p.landing_url} className="card overflow-hidden block group">
                    {img && (
                      <div className="h-32 overflow-hidden" style={{ background: "var(--bg-muted)" }}>
                        {/* eslint-disable-next-line @next/next/no-img-element */}
                        <img src={img} alt={p.title} loading="lazy"
                          className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                      </div>
                    )}
                    <div className="p-4">
                      <h3 className="font-bold">{p.title}</h3>
                      <span className="text-sm font-bold"
                        style={{ color: p.price_label === "Free" ? "var(--success)" : "var(--accent)" }}>
                        {p.price_label}
                      </span>
                    </div>
                  </a>
                );
              })}
            </div>
          </section>
        )}
      </div>
    </div>
  );
}
