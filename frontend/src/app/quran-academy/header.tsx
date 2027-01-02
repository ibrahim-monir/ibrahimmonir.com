"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { useEffect, useState } from "react";
import { getToken } from "@/lib/quran-academy";
import { BqLogoMark } from "./components";

const NAV = [
  { href: "/quran-academy", label: "হোম" },
  { href: "/quran-academy#courses", label: "কোর্সসমূহ" },
  { href: "/quran-academy#teachers", label: "শিক্ষক" },
  { href: "/quran-academy#contact", label: "যোগাযোগ" },
];

export default function BqHeader() {
  const pathname = usePathname();
  const [open, setOpen] = useState(false);
  const [loggedIn, setLoggedIn] = useState(false);

  useEffect(() => {
    setLoggedIn(Boolean(getToken()));
    setOpen(false);
  }, [pathname]);

  return (
    <header className="bq-header">
      <div className="bq-container bq-header-inner">
        <Link href="/quran-academy" className="bq-brand" aria-label="কুরআন একাডেমি হোম">
          <BqLogoMark className="bq-brand-logo" />
          <span className="bq-brand-text">
            <span className="bq-brand-name">কুরআন একাডেমি</span>
            <span className="bq-brand-tag">QURAN ACADEMY</span>
          </span>
        </Link>

        <nav className={`bq-nav${open ? " bq-nav-open" : ""}`} aria-label="প্রধান মেনু">
          {NAV.map((item) => (
            <Link
              key={item.href}
              href={item.href}
              className={item.href === "/quran-academy" && pathname === "/quran-academy" ? "bq-nav-active" : undefined}
              onClick={() => setOpen(false)}
            >
              {item.label}
            </Link>
          ))}
        </nav>

        <div className="bq-header-actions">
          {loggedIn ? (
            <Link href="/quran-academy/dashboard" className="bq-btn bq-btn-green bq-btn-sm">
              ড্যাশবোর্ড
            </Link>
          ) : (
            <Link href="/quran-academy/login" className="bq-btn bq-btn-outline-green bq-btn-sm">
              লগইন
            </Link>
          )}
          <Link href="/quran-academy/enroll" className="bq-btn bq-btn-gold bq-btn-sm">
            এখনই ভর্তি হোন
          </Link>
          <button
            type="button"
            className="bq-menu-btn"
            aria-label={open ? "মেনু বন্ধ করুন" : "মেনু খুলুন"}
            aria-expanded={open}
            onClick={() => setOpen((v) => !v)}
          >
            {open ? "✕" : "☰"}
          </button>
        </div>
      </div>
    </header>
  );
}
