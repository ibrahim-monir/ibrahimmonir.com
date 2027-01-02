"use client";

import Link from "next/link";
import { Suspense, useEffect, useMemo, useState, type FormEvent } from "react";
import { useSearchParams } from "next/navigation";
import {
  BqApiError,
  FALLBACK_COURSES,
  apiPost,
  courseHoursLabel,
  extractToken,
  fetchCourses,
  formatPrice,
  setToken,
  type BqCourse,
} from "@/lib/quran-academy";
import { IconCheck, IconShield } from "../components";

type PaymentMethod = "bkash" | "nagad" | "rocket" | "cod" | "bank";

const PAYMENT_METHODS: Array<{ value: PaymentMethod; label: string; sub: string; cls: string }> = [
  { value: "bkash", label: "বিকাশ", sub: "bKash", cls: "bq-pay-bkash" },
  { value: "nagad", label: "নগদ", sub: "Nagad", cls: "bq-pay-nagad" },
  { value: "rocket", label: "রকেট", sub: "Rocket", cls: "bq-pay-rocket" },
  { value: "bank", label: "ব্যাংক", sub: "Bank Transfer", cls: "" },
  { value: "cod", label: "ক্যাশ", sub: "Cash on Delivery", cls: "" },
];

const SCHEDULES = [
  "সকাল (৭টা – ১০টা)",
  "দুপুর (১২টা – ৩টা)",
  "বিকাল (৪টা – ৭টা)",
  "রাত (৮টা – ১১টা)",
  "যেকোনো সময় চলবে",
];

interface FormState {
  course: string;
  name: string;
  email: string;
  password: string;
  phone: string;
  guardian: string;
  age: string;
  address: string;
  schedule: string;
  payment_method: PaymentMethod;
  transaction_id: string;
}

const INITIAL: FormState = {
  course: FALLBACK_COURSES[0].slug,
  name: "",
  email: "",
  password: "",
  phone: "",
  guardian: "",
  age: "",
  address: "",
  schedule: SCHEDULES[3],
  payment_method: "bkash",
  transaction_id: "",
};

function EnrollForm() {
  const searchParams = useSearchParams();
  const [courses, setCourses] = useState<BqCourse[]>(FALLBACK_COURSES);
  const [form, setForm] = useState<FormState>(INITIAL);
  const [errors, setErrors] = useState<Partial<Record<keyof FormState, string>>>({});
  const [serverError, setServerError] = useState<string | null>(null);
  const [submitting, setSubmitting] = useState(false);
  const [success, setSuccess] = useState<{ hasToken: boolean } | null>(null);

  useEffect(() => {
    const preselected = searchParams.get("course");
    if (preselected) {
      setForm((prev) => ({ ...prev, course: preselected }));
    }
  }, [searchParams]);

  useEffect(() => {
    let alive = true;
    void fetchCourses().then((list) => {
      if (alive && list.length > 0) setCourses(list);
    });
    return () => {
      alive = false;
    };
  }, []);

  const selectedCourse = useMemo<BqCourse>(
    () => courses.find((c) => c.slug === form.course) ?? courses[0] ?? FALLBACK_COURSES[0],
    [courses, form.course],
  );

  const needsTxn = form.payment_method !== "cod";

  function update<K extends keyof FormState>(key: K, value: FormState[K]) {
    setForm((prev) => ({ ...prev, [key]: value }));
    setErrors((prev) => ({ ...prev, [key]: undefined }));
  }

  function validate(): boolean {
    const next: Partial<Record<keyof FormState, string>> = {};
    if (!form.course) next.course = "একটি কোর্স বেছে নিন।";
    if (form.name.trim().length < 3) next.name = "শিক্ষার্থীর পুরো নাম লিখুন।";
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.trim()))
      next.email = "সঠিক ইমেইল ঠিকানা লিখুন।";
    if (form.password.length < 8) next.password = "পাসওয়ার্ড কমপক্ষে ৮ অক্ষরের হতে হবে।";
    if (!/^(\+?880)?01[3-9]\d{8}$/.test(form.phone.replace(/[\s-]/g, "")))
      next.phone = "সঠিক মোবাইল নম্বর লিখুন (যেমন: 01XXXXXXXXX)।";
    if (form.age) {
      const age = Number(form.age);
      if (!Number.isFinite(age) || age < 3 || age > 100)
        next.age = "সঠিক বয়স লিখুন।";
    }
    if (needsTxn && form.transaction_id.trim().length < 4)
      next.transaction_id = "পেমেন্টের ট্রানজ্যাকশন আইডি লিখুন।";
    setErrors(next);
    return Object.keys(next).length === 0;
  }

  async function onSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    setServerError(null);
    if (!validate()) {
      setServerError("ফর্মে কিছু তথ্য ঠিকমতো দেওয়া হয়নি। লাল চিহ্নিত ঘরগুলো ঠিক করে আবার চেষ্টা করুন।");
      return;
    }
    setSubmitting(true);
    try {
      const payload = await apiPost("/api/quran-academy/enroll", {
        course_slug: form.course,
        course: form.course,
        name: form.name.trim(),
        email: form.email.trim(),
        password: form.password,
        phone: form.phone.trim(),
        guardian_name: form.guardian.trim() || null,
        age: form.age ? Number(form.age) : null,
        address: form.address.trim() || null,
        schedule: form.schedule,
        payment_method: form.payment_method,
        txn_id: needsTxn ? form.transaction_id.trim() : null,
        transaction_id: needsTxn ? form.transaction_id.trim() : null,
        amount: selectedCourse.price,
      });
      const token = extractToken(payload);
      if (token) setToken(token);
      setSuccess({ hasToken: Boolean(token) });
      window.scrollTo({ top: 0, behavior: "smooth" });
    } catch (error) {
      setServerError(
        error instanceof BqApiError
          ? error.message
          : "ভর্তি সম্পন্ন করা যায়নি। আবার চেষ্টা করুন।",
      );
    } finally {
      setSubmitting(false);
    }
  }

  if (success) {
    return (
      <section className="bq-section bq-section-cream">
        <div className="bq-container">
          <div className="bq-form-card bq-center" style={{ maxWidth: 640, marginInline: "auto" }}>
            <div className="bq-success-icon">
              <IconCheck />
            </div>
            <h1 className="bq-form-title" style={{ fontSize: 28 }}>
              আলহামদুলিল্লাহ! ভর্তির আবেদন সফল হয়েছে
            </h1>
            <p className="bq-text-muted" style={{ marginBottom: 14 }}>
              <strong>{selectedCourse.title}</strong> কোর্সে আপনার ভর্তির আবেদন আমরা পেয়েছি।
              পেমেন্ট যাচাই শেষে আমাদের টিম ফোনে যোগাযোগ করে ক্লাসের সময় নিশ্চিত করবে ইনশাআল্লাহ।
            </p>
            <p className="bq-text-muted" style={{ marginBottom: 28 }}>
              {success.hasToken
                ? "আপনার অ্যাকাউন্ট তৈরি হয়ে গেছে — এখনই ড্যাশবোর্ডে গিয়ে কোর্সের তথ্য দেখতে পারবেন।"
                : "আপনার ইমেইল ও পাসওয়ার্ড দিয়ে লগইন করে ড্যাশবোর্ডে কোর্সের তথ্য দেখতে পারবেন।"}
            </p>
            <div style={{ display: "flex", gap: 12, justifyContent: "center", flexWrap: "wrap" }}>
              <Link
                href={success.hasToken ? "/quran-academy/dashboard" : "/quran-academy/login"}
                className="bq-btn bq-btn-gold"
              >
                {success.hasToken ? "ড্যাশবোর্ডে যান" : "লগইন করুন"}
              </Link>
              <Link href="/quran-academy" className="bq-btn bq-btn-outline-green">
                হোমে ফিরুন
              </Link>
            </div>
          </div>
        </div>
      </section>
    );
  }

  return (
    <>
      <section className="bq-page-hero">
        <div className="bq-hero-pattern" aria-hidden="true" />
        <div className="bq-container">
          <h1>ভর্তি ফর্ম</h1>
          <p>তথ্য দিয়ে ফর্মটি পূরণ করুন। প্রথম ক্লাসটি ফ্রি ডেমো — সন্তুষ্ট হলেই পেমেন্ট নিশ্চিত করবেন।</p>
        </div>
      </section>

      <section className="bq-section bq-section-cream" style={{ paddingTop: 48 }}>
        <div className="bq-container bq-two-col">
          <form className="bq-form-card" onSubmit={onSubmit} noValidate>
            <h2 className="bq-form-title">শিক্ষার্থীর তথ্য</h2>
            <p className="bq-form-subtitle">তারকা (*) চিহ্নিত ঘরগুলো অবশ্যই পূরণ করতে হবে।</p>

            {serverError ? (
              <div className="bq-alert bq-alert-error" role="alert">
                {serverError}
              </div>
            ) : null}

            <div className="bq-form-grid">
              <div className="bq-field bq-field-full">
                <label htmlFor="bq-course">
                  কোর্স বেছে নিন <span className="bq-req">*</span>
                </label>
                <select
                  id="bq-course"
                  className={`bq-select${errors.course ? " bq-invalid" : ""}`}
                  value={form.course}
                  onChange={(e) => update("course", e.target.value)}
                >
                  {courses.map((course) => (
                    <option key={course.slug} value={course.slug}>
                      {course.title} — {formatPrice(course.price)}
                    </option>
                  ))}
                </select>
                {errors.course ? <span className="bq-field-error">{errors.course}</span> : null}
              </div>

              <div className="bq-field">
                <label htmlFor="bq-name">
                  শিক্ষার্থীর নাম <span className="bq-req">*</span>
                </label>
                <input
                  id="bq-name"
                  className={`bq-input${errors.name ? " bq-invalid" : ""}`}
                  type="text"
                  placeholder="যেমন: মোহাম্মদ আব্দুল্লাহ"
                  value={form.name}
                  onChange={(e) => update("name", e.target.value)}
                  autoComplete="name"
                />
                {errors.name ? <span className="bq-field-error">{errors.name}</span> : null}
              </div>

              <div className="bq-field">
                <label htmlFor="bq-phone">
                  মোবাইল নম্বর <span className="bq-req">*</span>
                </label>
                <input
                  id="bq-phone"
                  className={`bq-input${errors.phone ? " bq-invalid" : ""}`}
                  type="tel"
                  placeholder="01XXXXXXXXX"
                  value={form.phone}
                  onChange={(e) => update("phone", e.target.value)}
                  autoComplete="tel"
                />
                {errors.phone ? <span className="bq-field-error">{errors.phone}</span> : null}
              </div>

              <div className="bq-field">
                <label htmlFor="bq-email">
                  ইমেইল ঠিকানা <span className="bq-req">*</span>
                </label>
                <input
                  id="bq-email"
                  className={`bq-input${errors.email ? " bq-invalid" : ""}`}
                  type="email"
                  placeholder="you@example.com"
                  value={form.email}
                  onChange={(e) => update("email", e.target.value)}
                  autoComplete="email"
                />
                {errors.email ? <span className="bq-field-error">{errors.email}</span> : null}
              </div>

              <div className="bq-field">
                <label htmlFor="bq-password">
                  পাসওয়ার্ড তৈরি করুন <span className="bq-req">*</span>
                </label>
                <input
                  id="bq-password"
                  className={`bq-input${errors.password ? " bq-invalid" : ""}`}
                  type="password"
                  placeholder="কমপক্ষে ৮ অক্ষর"
                  value={form.password}
                  onChange={(e) => update("password", e.target.value)}
                  autoComplete="new-password"
                />
                {errors.password ? (
                  <span className="bq-field-error">{errors.password}</span>
                ) : (
                  <span className="bq-field-hint">এই পাসওয়ার্ড দিয়ে ড্যাশবোর্ডে লগইন করবেন।</span>
                )}
              </div>

              <div className="bq-field">
                <label htmlFor="bq-guardian">অভিভাবকের নাম (শিশুদের ক্ষেত্রে)</label>
                <input
                  id="bq-guardian"
                  className="bq-input"
                  type="text"
                  placeholder="অভিভাবকের পুরো নাম"
                  value={form.guardian}
                  onChange={(e) => update("guardian", e.target.value)}
                />
              </div>

              <div className="bq-field">
                <label htmlFor="bq-age">শিক্ষার্থীর বয়স</label>
                <input
                  id="bq-age"
                  className={`bq-input${errors.age ? " bq-invalid" : ""}`}
                  type="number"
                  min={3}
                  max={100}
                  placeholder="যেমন: ৮"
                  value={form.age}
                  onChange={(e) => update("age", e.target.value)}
                />
                {errors.age ? <span className="bq-field-error">{errors.age}</span> : null}
              </div>

              <div className="bq-field bq-field-full">
                <label htmlFor="bq-address">ঠিকানা</label>
                <input
                  id="bq-address"
                  className="bq-input"
                  type="text"
                  placeholder="বাসা/হোল্ডিং, এলাকা, জেলা"
                  value={form.address}
                  onChange={(e) => update("address", e.target.value)}
                  autoComplete="street-address"
                />
              </div>

              <div className="bq-field bq-field-full">
                <label htmlFor="bq-schedule">পছন্দের ক্লাসের সময়</label>
                <select
                  id="bq-schedule"
                  className="bq-select"
                  value={form.schedule}
                  onChange={(e) => update("schedule", e.target.value)}
                >
                  {SCHEDULES.map((schedule) => (
                    <option key={schedule} value={schedule}>
                      {schedule}
                    </option>
                  ))}
                </select>
              </div>
            </div>

            <h2 className="bq-form-title" style={{ marginTop: 34 }}>
              পেমেন্ট পদ্ধতি
            </h2>
            <p className="bq-form-subtitle">
              পছন্দের মাধ্যমে {formatPrice(selectedCourse.price)} পাঠিয়ে ট্রানজ্যাকশন আইডিটি লিখুন।
              ফ্রি ডেমো ক্লাসের পর পেমেন্ট করতে চাইলে ক্যাশ অপশনটি বেছে নিন — আমরাই যোগাযোগ করব।
            </p>

            <div className="bq-pay-grid" role="radiogroup" aria-label="পেমেন্ট পদ্ধতি">
              {PAYMENT_METHODS.map((method) => (
                <label className="bq-pay-option" key={method.value}>
                  <input
                    type="radio"
                    name="bq-payment-method"
                    value={method.value}
                    checked={form.payment_method === method.value}
                    onChange={() => update("payment_method", method.value)}
                  />
                  <span className="bq-pay-card">
                    <span className={method.cls}>{method.label}</span>
                    <small>{method.sub}</small>
                  </span>
                </label>
              ))}
            </div>

            {needsTxn ? (
              <div className="bq-field" style={{ marginTop: 18 }}>
                <label htmlFor="bq-txn">
                  ট্রানজ্যাকশন আইডি <span className="bq-req">*</span>
                </label>
                <input
                  id="bq-txn"
                  className={`bq-input${errors.transaction_id ? " bq-invalid" : ""}`}
                  type="text"
                  placeholder="যেমন: 9HX7K2LMNP"
                  value={form.transaction_id}
                  onChange={(e) => update("transaction_id", e.target.value)}
                />
                {errors.transaction_id ? (
                  <span className="bq-field-error">{errors.transaction_id}</span>
                ) : (
                  <span className="bq-field-hint">
                    পেমেন্টের পর SMS-এ পাওয়া ট্রানজ্যাকশন আইডিটি হুবহু লিখুন।
                  </span>
                )}
              </div>
            ) : (
              <div className="bq-alert bq-alert-info" style={{ marginTop: 18, marginBottom: 0 }}>
                ক্যাশ অপশনে এখনই পেমেন্ট লাগবে না। ফ্রি ডেমো ক্লাসের পর আমাদের টিম পেমেন্টের
                ব্যবস্থা বুঝিয়ে দেবে।
              </div>
            )}

            <button
              type="submit"
              className="bq-btn bq-btn-gold bq-btn-block"
              style={{ marginTop: 28, fontSize: 18, paddingBlock: 15 }}
              disabled={submitting}
            >
              {submitting ? "অপেক্ষা করুন…" : `ভর্তি নিশ্চিত করুন — ${formatPrice(selectedCourse.price)}`}
            </button>
            <p className="bq-field-hint bq-center" style={{ marginTop: 14 }}>
              <IconShield style={{ width: 16, height: 16, display: "inline-block", verticalAlign: -3 }} />{" "}
              আপনার তথ্য সম্পূর্ণ নিরাপদ। ইতিমধ্যে অ্যাকাউন্ট থাকলে{" "}
              <Link href="/quran-academy/login" className="bq-link">
                লগইন করুন
              </Link>
              ।
            </p>
          </form>

          <aside className="bq-summary">
            <h3>অর্ডারের সারসংক্ষেপ</h3>
            <div className="bq-summary-row">
              <span>কোর্স</span>
              <strong>{selectedCourse.title}</strong>
            </div>
            <div className="bq-summary-row">
              <span>লেসন</span>
              <strong>{selectedCourse.videos_count ?? selectedCourse.lessons_count ?? 0}টি ভিডিও লেসন</strong>
            </div>
            <div className="bq-summary-row">
              <span>সময়কাল</span>
              <strong>{courseHoursLabel(selectedCourse)}</strong>
            </div>
            <div className="bq-summary-row">
              <span>কোর্স ফি</span>
              <strong>{formatPrice(selectedCourse.price)}</strong>
            </div>
            {selectedCourse.old_price && selectedCourse.old_price > selectedCourse.price ? (
              <div className="bq-summary-row">
                <span>ছাড়</span>
                <strong>−{formatPrice(selectedCourse.old_price - selectedCourse.price)}</strong>
              </div>
            ) : null}
            <div className="bq-summary-total">
              <span>সর্বমোট</span>
              <span className="bq-price">{formatPrice(selectedCourse.price)}</span>
            </div>
            <p className="bq-summary-note">
              প্রথম ক্লাসটি ফ্রি ডেমো। পেমেন্ট যাচাইয়ের পর ভর্তি চূড়ান্ত হবে এবং ড্যাশবোর্ডে
              কোর্সটি দেখতে পাবেন।
            </p>
          </aside>
        </div>
      </section>
    </>
  );
}

export default function EnrollPage() {
  return (
    <Suspense
      fallback={
        <section className="bq-section">
          <div className="bq-container bq-loading">
            <div className="bq-spinner" />
            ভর্তি ফর্ম লোড হচ্ছে…
          </div>
        </section>
      }
    >
      <EnrollForm />
    </Suspense>
  );
}
