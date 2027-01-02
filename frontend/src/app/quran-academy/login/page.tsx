"use client";

import Link from "next/link";
import { useRouter } from "next/navigation";
import { useEffect, useState, type FormEvent } from "react";
import {
  BQ_USER_KEY,
  BqApiError,
  apiPost,
  extractToken,
  getToken,
  setToken,
  unwrapObject,
  type BqUser,
} from "@/lib/quran-academy";
import { BqHeroArt } from "../components";

export default function LoginPage() {
  const router = useRouter();
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [error, setError] = useState<string | null>(null);
  const [submitting, setSubmitting] = useState(false);

  useEffect(() => {
    if (getToken()) router.replace("/quran-academy/dashboard");
  }, [router]);

  async function onSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    setError(null);
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.trim())) {
      setError("সঠিক ইমেইল ঠিকানা লিখুন।");
      return;
    }
    if (password.length < 1) {
      setError("পাসওয়ার্ড লিখুন।");
      return;
    }
    setSubmitting(true);
    try {
      const payload = await apiPost("/api/auth/login", {
        email: email.trim(),
        password,
      });
      const token = extractToken(payload);
      if (!token) {
        setError("লগইন সফল হলেও সেশন তৈরি হয়নি। আবার চেষ্টা করুন।");
        return;
      }
      setToken(token);
      const user = unwrapObject<BqUser>(payload, ["user"]);
      if (user && (user.name || user.email)) {
        try {
          window.localStorage.setItem(BQ_USER_KEY, JSON.stringify(user));
        } catch {
          /* storage unavailable */
        }
      }
      router.push("/quran-academy/dashboard");
    } catch (err) {
      setError(
        err instanceof BqApiError
          ? err.status === 401 || err.status === 422
            ? "ইমেইল অথবা পাসওয়ার্ড সঠিক নয়। আবার চেষ্টা করুন।"
            : err.message
          : "লগইন করা যায়নি। আবার চেষ্টা করুন।",
      );
    } finally {
      setSubmitting(false);
    }
  }

  return (
    <>
      <section className="bq-page-hero">
        <div className="bq-hero-pattern" aria-hidden="true" />
        <div className="bq-container">
          <h1>লগইন করুন</h1>
          <p>আপনার ড্যাশবোর্ডে কোর্স, লেসন ও অগ্রগতি দেখতে লগইন করুন।</p>
        </div>
      </section>

      <section className="bq-section bq-section-cream" style={{ paddingTop: 48 }}>
        <div className="bq-container">
          <div className="bq-auth-wrap">
            <BqHeroArt style={{ width: 170, margin: "0 auto 22px" }} />
            <form className="bq-form-card" onSubmit={onSubmit} noValidate>
              <h2 className="bq-form-title bq-center">স্বাগতম আবারও</h2>
              <p className="bq-form-subtitle bq-center">
                ভর্তির সময় দেওয়া ইমেইল ও পাসওয়ার্ড দিয়ে লগইন করুন।
              </p>

              {error ? (
                <div className="bq-alert bq-alert-error" role="alert">
                  {error}
                </div>
              ) : null}

              <div className="bq-field" style={{ marginBottom: 16 }}>
                <label htmlFor="bq-login-email">ইমেইল ঠিকানা</label>
                <input
                  id="bq-login-email"
                  className="bq-input"
                  type="email"
                  placeholder="you@example.com"
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                  autoComplete="email"
                  required
                />
              </div>

              <div className="bq-field" style={{ marginBottom: 24 }}>
                <label htmlFor="bq-login-password">পাসওয়ার্ড</label>
                <input
                  id="bq-login-password"
                  className="bq-input"
                  type="password"
                  placeholder="আপনার পাসওয়ার্ড"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  autoComplete="current-password"
                  required
                />
              </div>

              <button
                type="submit"
                className="bq-btn bq-btn-gold bq-btn-block"
                style={{ fontSize: 17.5, paddingBlock: 14 }}
                disabled={submitting}
              >
                {submitting ? "লগইন হচ্ছে…" : "লগইন করুন"}
              </button>

              <p className="bq-text-muted bq-center" style={{ marginTop: 20, fontSize: 15 }}>
                এখনো ভর্তি হননি?{" "}
                <Link href="/quran-academy/enroll" className="bq-link">
                  এখনই ভর্তি হোন
                </Link>
              </p>
            </form>

            <div className="bq-alert bq-alert-info" style={{ marginTop: 20 }}>
              <strong>ডেমো নোট:</strong> শিক্ষক বা অ্যাডমিন অ্যাকাউন্ট দিয়ে লগইন করলে ড্যাশবোর্ডে
              শিক্ষার্থীদের তালিকা, পরিসংখ্যান ও নতুন লেসন যোগ করার অপশন দেখা যাবে। সাধারণ
              শিক্ষার্থীরা নিজের কোর্স ও অগ্রগতি দেখতে পাবেন।
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
