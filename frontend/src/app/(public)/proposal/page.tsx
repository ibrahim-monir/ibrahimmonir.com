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
const WA = "8801928835756";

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

  const name = proposal?.business_name;
  const isBd = !proposal?.country || proposal.country === "Bangladesh";
  const isSchool = /school|kindergarten|academy|madrasa|college/i.test(
    `${proposal?.niche ?? ""} ${proposal?.suggested_service ?? ""} ${name ?? ""}`
  );
  const waText = encodeURIComponent(
    isBd
      ? `আসসালামু আলাইকুম, আমি ${name ?? "আমাদের প্রতিষ্ঠান"} থেকে বলছি। আপনার প্রস্তাবটি দেখেছি, বিস্তারিত জানতে চাই।`
      : `Hi Ibrahim, I saw your proposal for ${name ?? "our business"} and would like to discuss it.`
  );
  const waLink = `https://wa.me/${WA}?text=${waText}`;

  const benefits = isSchool
    ? [
        ["🎓 অনলাইন ভর্তি (Online Admission)", "অভিভাবক বাসা থেকে ভর্তির ফর্ম পূরণ ও ফি জমা দিতে পারবেন — অফিসে ভিড় ও কাগজের ঝামেলা কমবে।"],
        ["📋 রেজাল্ট ও নোটিশ পোর্টাল", "পরীক্ষার রেজাল্ট, ক্লাস রুটিন, ছুটি ও জরুরি নোটিশ এক জায়গায় — অভিভাবক মোবাইলেই দেখবেন।"],
        ["💬 অভিভাবক যোগাযোগ", "WhatsApp বাটন ও নোটিশের মাধ্যমে অভিভাবকের সাথে সরাসরি, দ্রুত যোগাযোগ।"],
        ["🖼️ প্রতিষ্ঠানের পরিচিতি", "শিক্ষক পরিচিতি, গ্যালারি, সাফল্য ও ক্যাম্পাসের ছবি — নতুন অভিভাবকের আস্থা বাড়বে।"],
        ["📱 মোবাইল-ফ্রেন্ডলি ও দ্রুত", "বেশিরভাগ অভিভাবক মোবাইলে দেখেন — সাইট হবে দ্রুত, পরিষ্কার ও সহজ।"],
        ["🔍 Google-এ খুঁজে পাওয়া", "এলাকার অভিভাবক Google-এ স্কুল খুঁজলে আপনাদের প্রতিষ্ঠান আগে আসবে (SEO)।"],
      ]
    : [
        ["🌐 প্রফেশনাল ওয়েবসাইট", "মোবাইল-ফ্রেন্ডলি, দ্রুত ও আস্থা তৈরি করে এমন ডিজাইন।"],
        ["💬 WhatsApp অর্ডার/যোগাযোগ", "কাস্টমার এক ক্লিকেই সরাসরি মেসেজ করতে পারবেন।"],
        ["🔍 Google SEO", "কাস্টমার খুঁজলেই আপনাদের ব্যবসা আগে আসবে।"],
        ["🛒 অনলাইন অর্ডার সিস্টেম", "প্রোডাক্ট ক্যাটালগ, bKash/COD ও অর্ডার ম্যানেজমেন্ট।"],
        ["⚙️ কাস্টম বিজনেস সিস্টেম", "POS, ইনভেন্টরি, CRM — আপনার কাজের ধরন অনুযায়ী।"],
        ["🛡️ সাপোর্ট ও রক্ষণাবেক্ষণ", "লঞ্চের পরেও পাশে থাকি — আপডেট ও সাহায্য যখন দরকার।"],
      ];

  const packages = isBd
    ? [
        { name: isSchool ? "স্কুল ওয়েবসাইট" : "ওয়েবসাইট স্টার্টার", price: "৳২৫,০০০ থেকে", popular: false,
          items: ["প্রফেশনাল ডিজাইন (মোবাইল-ফ্রেন্ডলি)", isSchool ? "ভর্তি তথ্য, শিক্ষক পরিচিতি, গ্যালারি" : "সার্ভিস/প্রোডাক্ট পেজ", "WhatsApp বাটন + Google Map", "বেসিক SEO সেটআপ", "নিজে আপডেট করার সহজ প্যানেল"] },
        { name: isSchool ? "ওয়েবসাইট + অনলাইন ভর্তি" : "ওয়েবসাইট + অর্ডার সিস্টেম", price: "৳৪৫,০০০ থেকে", popular: true,
          items: ["স্টার্টারের সবকিছু", isSchool ? "অনলাইন ভর্তি ফর্ম + আবেদন ম্যানেজমেন্ট" : "অনলাইন অর্ডার + bKash/COD", isSchool ? "রেজাল্ট ও নোটিশ পোর্টাল" : "অর্ডার ট্র্যাকিং ও রিপোর্ট", "অভিভাবক/কাস্টমার নোটিফিকেশন", "১ মাস ফ্রি সাপোর্ট"] },
        { name: isSchool ? "সম্পূর্ণ স্কুল ম্যানেজমেন্ট" : "কাস্টম বিজনেস সিস্টেম", price: "আলোচনা সাপেক্ষে", popular: false,
          items: [isSchool ? "ছাত্র, ফি, উপস্থিতি, পরীক্ষা ম্যানেজমেন্ট" : "POS, ইনভেন্টরি, হিসাব সিস্টেম", "স্টাফ লগইন ও পারমিশন", "রিপোর্ট ও ড্যাশবোর্ড", "ধাপে ধাপে তৈরি — বাজেট অনুযায়ী", "ট্রেনিংসহ হস্তান্তর"] },
      ]
    : [
        { name: "Website Starter", price: "From $499", popular: false, items: ["Professional mobile-friendly design", "Service/product pages", "WhatsApp/contact integration", "Basic SEO setup", "Easy admin panel"] },
        { name: "Website + System", price: "From $999", popular: true, items: ["Everything in Starter", "Online orders/admission system", "Payments & notifications", "Reports dashboard", "1 month free support"] },
        { name: "Custom Software", price: "Let's discuss", popular: false, items: ["Laravel/Next.js custom build", "SaaS, POS, CRM, APIs", "Staff roles & permissions", "Phased delivery", "Training & handover"] },
      ];

  const faqs = isBd
    ? [
        ["কতদিনে তৈরি হবে?", "সাধারণ ওয়েবসাইট ৭–১৪ দিনে। অনলাইন ভর্তি/সিস্টেমসহ হলে ৩–৫ সপ্তাহ। কাজ শুরুর আগেই নির্দিষ্ট সময় জানিয়ে দিই।"],
        ["আমি কি নিজে আপডেট করতে পারব?", "হ্যাঁ — সহজ বাংলা/ইংরেজি অ্যাডমিন প্যানেল থাকবে, নোটিশ/ছবি/তথ্য নিজেই বদলাতে পারবেন। ট্রেনিংও দিয়ে দিই।"],
        ["পেমেন্ট কীভাবে?", "ধাপে ধাপে — শুরুতে অগ্রিম, বাকিটা কাজ দেখে সন্তুষ্ট হয়ে। বিকাশ/ব্যাংক ট্রান্সফার দুটোই চলবে।"],
        ["ডোমেইন ও হোস্টিং কি আপনারাই দেবেন?", "চাইলে সব সেটআপ করে দিই, মালিকানা থাকবে সম্পূর্ণ আপনাদের নামে।"],
        ["পরে সাহায্য লাগলে?", "WhatsApp-এ মেসেজ করলেই পাবেন। মাসিক রক্ষণাবেক্ষণ প্যাকেজও আছে।"],
      ]
    : [
        ["How long does it take?", "A standard website takes 7–14 days; systems with online admission/orders take 3–5 weeks. You get a firm timeline before we start."],
        ["Can we update it ourselves?", "Yes — a simple admin panel plus training, so your team can update notices, photos and content."],
        ["How does payment work?", "In milestones — a deposit to start, the rest as you approve each stage."],
        ["Domain and hosting?", "I can set everything up, registered fully in your name."],
        ["Support after launch?", "Message me on WhatsApp anytime. Monthly maintenance plans are available."],
      ];

  return (
    <div className="py-14">
      <div className="container" style={{ maxWidth: 920 }}>
        <p className="text-xs font-semibold uppercase tracking-widest mb-3" style={{ color: "var(--primary)" }}>
          {isBd ? "প্রস্তাবনা" : "Proposal"}{name ? ` — ${name}` : ""}
        </p>
        <h1 className="font-bold leading-tight mb-4" style={{ fontSize: "clamp(1.9rem, 4.5vw, 2.8rem)", color: "var(--text)" }}>
          {isSchool
            ? (isBd ? `${name ?? "আপনার প্রতিষ্ঠান"}-এর জন্য ওয়েবসাইট ও অনলাইন ভর্তি সিস্টেম` : `Website & Online Admission for ${name ?? "Your School"}`)
            : (proposal?.suggested_service || (isBd ? "আপনার ব্যবসার জন্য প্রফেশনাল ওয়েবসাইট" : "A Professional Website for Your Business"))}
        </h1>
        <p className="text-base leading-relaxed mb-6" style={{ color: "var(--text-muted)" }}>
          {isBd
            ? "আমি Ibrahim Monir, ঢাকার ফুল-স্ট্যাক ডেভেলপার — ২০১৬ সাল থেকে ৪৫০+ প্রজেক্ট সম্পন্ন করেছি। WordPress, WooCommerce, Laravel ও Next.js দিয়ে ওয়েবসাইট, ই-কমার্স এবং কাস্টম বিজনেস সিস্টেম তৈরি করি।"
            : "I'm Ibrahim Monir, a full-stack developer in Dhaka — 450+ projects since 2016 across WordPress, WooCommerce, Laravel and Next.js."}
          {isSchool && isBd
            ? " এখন অভিভাবকরা ভর্তির আগে সবার আগে অনলাইনে খোঁজেন — একটি ভালো ওয়েবসাইট আর অনলাইন ভর্তির ব্যবস্থা থাকলে ভর্তি বাড়ে, অফিসের কাজও কমে।"
            : ""}
        </p>

        <div className="flex flex-wrap gap-3 mb-12">
          <a href={waLink} target="_blank" rel="noopener noreferrer" className="text-sm font-semibold px-6 py-3.5 rounded-xl" style={{ background: "#15803d", color: "#fff" }}>
            {isBd ? "💬 WhatsApp-এ কথা বলুন" : "💬 Chat on WhatsApp"}
          </a>
          <a href={`tel:+${WA}`} className="text-sm font-semibold px-6 py-3.5 rounded-xl" style={{ background: "var(--primary)", color: "#fff" }}>
            {isBd ? "📞 কল করুন: +880 1928-835756" : "📞 +880 1928-835756"}
          </a>
          <Link href="/works" className="text-sm font-medium px-6 py-3.5 rounded-xl" style={{ background: "var(--bg-card)", color: "var(--text)", border: "1px solid var(--border)" }}>
            {isBd ? "আমার কাজ দেখুন" : "See My Work"}
          </Link>
        </div>

        <h2 className="font-bold text-2xl mb-5" style={{ color: "var(--text)" }}>
          {isBd ? (isSchool ? "আপনার প্রতিষ্ঠান যা পাবে" : "আপনি যা পাবেন") : "What You Get"}
        </h2>
        <div className="grid md:grid-cols-3 gap-5 mb-12">
          {benefits.map(([title, text]) => (
            <div key={title} className="rounded-2xl p-5" style={{ background: "var(--bg-card)", border: "1px solid var(--border)" }}>
              <h3 className="font-bold mb-2" style={{ color: "var(--text)" }}>{title}</h3>
              <p className="text-sm leading-relaxed" style={{ color: "var(--text-muted)" }}>{text}</p>
            </div>
          ))}
        </div>

        <h2 className="font-bold text-2xl mb-2" style={{ color: "var(--text)" }}>{isBd ? "প্যাকেজ ও মূল্য" : "Packages & Pricing"}</h2>
        <p className="text-sm mb-5" style={{ color: "var(--text-muted)" }}>
          {isBd ? "স্বচ্ছ মূল্য — লুকানো খরচ নেই। প্রতিষ্ঠানের প্রয়োজন অনুযায়ী প্যাকেজ সাজিয়ে দেওয়া যাবে।" : "Transparent pricing, no hidden costs. Packages can be tailored to your needs."}
        </p>
        <div className="grid md:grid-cols-3 gap-5 mb-12">
          {packages.map((p) => (
            <div key={p.name} className="rounded-2xl p-6 flex flex-col" style={{ background: "var(--bg-card)", border: p.popular ? "2px solid var(--primary)" : "1px solid var(--border)" }}>
              {p.popular && <span className="text-xs font-bold uppercase tracking-wide mb-2" style={{ color: "var(--primary)" }}>{isBd ? "★ সবচেয়ে জনপ্রিয়" : "★ Most Popular"}</span>}
              <h3 className="font-bold text-lg mb-1" style={{ color: "var(--text)" }}>{p.name}</h3>
              <p className="font-bold text-xl mb-4" style={{ color: "var(--primary)" }}>{p.price}</p>
              <ul className="text-sm leading-relaxed mb-6" style={{ color: "var(--text-muted)", paddingLeft: 0, listStyle: "none" }}>
                {p.items.map((i) => <li key={i} className="mb-2">✓&nbsp; {i}</li>)}
              </ul>
              <a href={waLink} target="_blank" rel="noopener noreferrer" className="text-sm font-semibold px-5 py-3 rounded-xl text-center mt-auto" style={{ background: p.popular ? "#15803d" : "var(--bg)", color: p.popular ? "#fff" : "var(--text)", border: "1px solid var(--border)" }}>
                {isBd ? "এই প্যাকেজ নিয়ে কথা বলি" : "Discuss This Package"}
              </a>
            </div>
          ))}
        </div>

        <div className="grid md:grid-cols-4 gap-5 mb-12">
          {[
            [isBd ? "৪৫০+ প্রজেক্ট" : "450+ Projects", isBd ? "২০১৬ সাল থেকে দেশে-বিদেশে ডেলিভারি" : "Delivered since 2016"],
            [isBd ? "ফুল-স্ট্যাক দক্ষতা" : "Full-Stack", "WordPress · Laravel · Next.js · SaaS"],
            [isBd ? "নিজের প্রতিষ্ঠান" : "Founder & CEO", "Ibrahim IT Institute"],
            [isBd ? "সরাসরি যোগাযোগ" : "Direct Access", isBd ? "মাঝখানে কেউ নেই — সরাসরি আমার সাথে কথা" : "Talk directly with me, no middleman"],
          ].map(([t, s]) => (
            <div key={t} className="rounded-2xl p-5 text-center" style={{ background: "var(--bg-card)", border: "1px solid var(--border)" }}>
              <p className="font-bold mb-1" style={{ color: "var(--text)" }}>{t}</p>
              <p className="text-sm" style={{ color: "var(--text-muted)" }}>{s}</p>
            </div>
          ))}
        </div>

        <h2 className="font-bold text-2xl mb-5" style={{ color: "var(--text)" }}>{isBd ? "সাধারণ প্রশ্ন" : "Common Questions"}</h2>
        <div className="mb-12">
          {faqs.map(([q, a]) => (
            <details key={q} className="rounded-2xl p-5 mb-3" style={{ background: "var(--bg-card)", border: "1px solid var(--border)" }}>
              <summary className="font-bold cursor-pointer" style={{ color: "var(--text)" }}>{q}</summary>
              <p className="text-sm leading-relaxed mt-3" style={{ color: "var(--text-muted)" }}>{a}</p>
            </details>
          ))}
        </div>

        <div className="rounded-2xl p-8 text-center" style={{ background: "var(--bg-card)", border: "1px solid var(--border)" }}>
          <h2 className="font-bold text-2xl mb-3" style={{ color: "var(--text)" }}>
            {isBd ? "১০ মিনিটের একটি কলেই সব পরিষ্কার হয়ে যাবে" : "A 10-minute call clears everything up"}
          </h2>
          <p className="text-sm leading-relaxed mb-6" style={{ color: "var(--text-muted)" }}>
            {isBd ? "কোনো চাপ নেই — আপনার প্রয়োজন শুনে সঠিক পরামর্শটাই দেব, কাজ আমাকে দিতেই হবে এমন নয়।" : "No pressure — I'll listen first and give honest advice, whether you hire me or not."}
          </p>
          <a href={waLink} target="_blank" rel="noopener noreferrer" className="inline-block text-sm font-semibold px-8 py-4 rounded-xl" style={{ background: "#15803d", color: "#fff" }}>
            {isBd ? "💬 WhatsApp-এ মেসেজ করুন" : "💬 Message on WhatsApp"}
          </a>
          <p className="text-sm mt-4" style={{ color: "var(--text-muted)" }}>
            Ibrahim Monir · Full-Stack Developer · Dhaka · <a href="mailto:hello@ibrahimmonir.com" style={{ color: "var(--primary)" }}>hello@ibrahimmonir.com</a>
          </p>
        </div>
        {!loaded && <p className="text-sm mt-6" style={{ color: "var(--text-muted)" }}>Loading…</p>}
      </div>
    </div>
  );
}
