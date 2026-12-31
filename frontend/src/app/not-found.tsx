import Link from "next/link";

export default function NotFound() {
  return (
    <div className="py-24">
      <div className="container" style={{ maxWidth: 720, textAlign: "center" }}>
        <p className="text-sm font-semibold uppercase tracking-widest mb-3" style={{ color: "var(--primary)" }}>
          404
        </p>
        <h1 className="font-bold leading-tight mb-4" style={{ fontSize: "clamp(1.8rem, 4vw, 2.6rem)", color: "var(--text)" }}>
          Page not found
        </h1>
        <p className="text-base leading-relaxed mb-8" style={{ color: "var(--text-muted)" }}>
          The page you are looking for may have moved or no longer exists.
        </p>
        <div className="flex flex-wrap justify-center gap-3">
          {[
            { href: "/", label: "Home" },
            { href: "/services", label: "Services" },
            { href: "/works", label: "Works" },
            { href: "/blog", label: "Blog" },
            { href: "/contact", label: "Contact" },
          ].map((l) => (
            <Link
              key={l.href}
              href={l.href}
              className="text-sm font-medium px-4 py-2 rounded-xl transition-colors hover:border-[var(--primary)]"
              style={{ background: "var(--bg-card)", color: "var(--text)", border: "1px solid var(--border)" }}
            >
              {l.label}
            </Link>
          ))}
        </div>
      </div>
    </div>
  );
}
