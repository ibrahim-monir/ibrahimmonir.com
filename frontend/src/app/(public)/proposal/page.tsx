'use client';
import { useEffect, useState } from "react";
import Link from "next/link";

interface Proposal {
  business_name?: string;
  niche?: string;
  country?: string;
  suggested_service?: string;
  price_from?: string | number;
  currency?: string;
}

const API = process.env.NEXT_PUBLIC_API_URL ?? "http://localhost:8000/api";

export default function ProposalPage() {
  const [proposal, setProposal] = useState<Proposal | null>(null);
  const [loaded, setLoaded] = useState(false);

  useEffect(() => {
    const token = new URLSearchParams(window.location.search).get("t");
    if (!token) { setLoaded(true); return; }
    fetch(`${API}/proposal/${encodeURIComponent(token)}`, { headers: { Accept: "application/json" } })
      .then((r) => (r.ok ? r.json() : null))
      .then((data) => setProposal(data?.proposal ?? data ?? null))
      .catch(() => setProposal(null))
      .finally(() => setLoaded(true));
  }, []);

  const service = proposal?.suggested_service || "Full-Stack Web Development";
  const price = proposal?.price_from
    ? `${proposal.currency === "BDT" ? "৳" : "$"}${Number(proposal.price_from).toLocaleString()}`
    : null;

  return (
    <div className="py-16">
      <div className="container" style={{ maxWidth: 860 }}>
        <p className="text-xs font-semibold uppercase tracking-widest mb-3" style={{ color: "var(--primary)" }}>
          Proposal{proposal?.business_name ? ` for ${proposal.business_name}` : ""}
        </p>
        <h1 className="font-bold leading-tight mb-4" style={{ fontSize: "clamp(1.8rem, 4vw, 2.6rem)", color: "var(--text)" }}>
          {service}
        </h1>
        <p className="text-base leading-relaxed mb-8" style={{ color: "var(--text-muted)" }}>
          I&apos;m Ibrahim Monir, a full-stack developer based in Dhaka, Bangladesh. Since 2016 I have
          delivered 450+ projects — WordPress &amp; WooCommerce stores, Laravel and Next.js applications,
          SaaS platforms, APIs and custom business systems (ERP, CRM, POS, inventory).
          {proposal?.business_name
            ? ` Based on ${proposal.business_name}${proposal.niche ? ` (${proposal.niche})` : ""}, this is the service I recommend starting with.`
            : ""}
        </p>

        <div className="grid md:grid-cols-3 gap-5 mb-10">
          {[
            { title: "450+ Projects", text: "Delivered for clients in Bangladesh and abroad since 2016." },
            { title: "Full-Stack", text: "WordPress, WooCommerce, Laravel, Next.js, SaaS, API & business systems." },
            { title: price ? `From ${price}` : "Transparent Pricing", text: price ? "Starting price for this service. Exact quote after a short discussion." : "Fixed packages with clear scope — see the pricing page." },
          ].map((c) => (
            <div key={c.title} className="rounded-2xl p-5" style={{ background: "var(--bg-card)", border: "1px solid var(--border)" }}>
              <h2 className="font-bold mb-2" style={{ color: "var(--text)" }}>{c.title}</h2>
              <p className="text-sm leading-relaxed" style={{ color: "var(--text-muted)" }}>{c.text}</p>
            </div>
          ))}
        </div>

        <div className="flex flex-wrap gap-3">
          <a
            href="https://wa.me/8801928835756"
            target="_blank"
            rel="noopener noreferrer"
            className="text-sm font-semibold px-5 py-3 rounded-xl"
            style={{ background: "var(--primary)", color: "#fff" }}
          >
            Chat on WhatsApp
          </a>
          <Link
            href="/contact"
            className="text-sm font-medium px-5 py-3 rounded-xl transition-colors hover:border-[var(--primary)]"
            style={{ background: "var(--bg-card)", color: "var(--text)", border: "1px solid var(--border)" }}
          >
            Send a Message
          </Link>
          <Link
            href="/works"
            className="text-sm font-medium px-5 py-3 rounded-xl transition-colors hover:border-[var(--primary)]"
            style={{ background: "var(--bg-card)", color: "var(--text)", border: "1px solid var(--border)" }}
          >
            See My Work
          </Link>
        </div>
        {loaded && !proposal && (
          <p className="text-xs mt-6" style={{ color: "var(--text-muted)" }}>
            Showing the general proposal — open the personal link from your email for tailored details.
          </p>
        )}
      </div>
    </div>
  );
}
