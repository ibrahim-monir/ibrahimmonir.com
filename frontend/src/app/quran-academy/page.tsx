"use client";

import Link from "next/link";
import { useEffect, useState } from "react";
import {
  FALLBACK_COURSES,
  FALLBACK_TEACHERS,
  courseHoursLabel,
  fetchCourses,
  fetchTeachers,
  formatPrice,
  type BqCourse,
  type BqTeacher,
} from "@/lib/quran-academy";
import {
  BqCourseArt,
  BqHeroArt,
  IconAward,
  IconCalendar,
  IconCheck,
  IconChevron,
  IconClock,
  IconPlay,
  IconShield,
  IconStar,
  IconUsers,
  IconVideo,
} from "./components";

const STEPS = [
  {
    title: "কোর্স বেছে নিন",
    text: "আপনার বা আপনার সন্তানের প্রয়োজন অনুযায়ী তিলাওয়াত, হিফজ, কায়দা অথবা ইসলামিক স্টাডিজ কোর্সটি বেছে নিন।",
  },
  {
    title: "ভর্তি ফর্ম পূরণ করুন",
    text: "সহজ অনলাইন ফর্মে আপনার তথ্য দিন এবং বিকাশ, নগদ, রকেট বা ব্যাংকের মাধ্যমে পেমেন্ট সম্পন্ন করুন।",
  },
  {
    title: "লাইভ ক্লাসে যোগ দিন",
    text: "নির্ধারিত সময়ে অভিজ্ঞ শিক্ষকের সাথে সরাসরি লাইভ ক্লাসে অংশ নিন, প্রশ্ন করুন ও ভুল সংশোধন করুন।",
  },
  {
    title: "সনদ ও অগ্রগতি",
    text: "নিয়মিত মূল্যায়নের মাধ্যমে অগ্রগতি দেখুন এবং কোর্স শেষে সনদ অর্জন করুন।",
  },
];

const WHY_POINTS = [
  "অভিজ্ঞ ও যোগ্য হাফেজ-আলেম শিক্ষকমণ্ডলী",
  "একজন শিক্ষকের কাছে অল্প শিক্ষার্থী — ব্যক্তিগত যত্ন",
  "সুবিধাজনক সময়ে লাইভ ক্লাস, রেকর্ডিং দেখার সুবিধা",
  "শিশুদের জন্য ধৈর্যশীল ও শিশুবান্ধব পদ্ধতি",
  "নিয়মিত মূল্যায়ন ও অভিভাবকের কাছে অগ্রগতি রিপোর্ট",
  "সাশ্রয়ী ফি ও সহজ পেমেন্ট (বিকাশ / নগদ / রকেট)",
];

const TESTIMONIALS = [
  {
    quote:
      "আলহামদুলিল্লাহ! মাত্র তিন মাসে আমার তিলাওয়াতের ভুলগুলো অনেকটাই ঠিক হয়ে গেছে। শিক্ষক খুব যত্ন নিয়ে প্রতিটি হরফের মাখরাজ ধরিয়ে দেন।",
    name: "মোহাম্মদ রফিকুল ইসলাম",
    meta: "তিলাওয়াত ও তাজউইদ কোর্সের শিক্ষার্থী, ঢাকা",
    initial: "র",
  },
  {
    quote:
      "আমার ৬ বছরের মেয়ে এখন নিজে নিজে কায়দা পড়তে পারে, ছোট সূরাও মুখস্থ করেছে। উস্তাযা এত সুন্দরভাবে পড়ান যে মেয়ে নিজেই ক্লাসের জন্য অপেক্ষা করে।",
    name: "ফারহানা আক্তার",
    meta: "অভিভাবক, চট্টগ্রাম",
    initial: "ফ",
  },
  {
    quote:
      "প্রবাসে থেকে ছেলেকে হিফজ করানো নিয়ে চিন্তায় ছিলাম। কুরআন একাডেমিের নিয়মিত রিপোর্ট আর শিক্ষকের তত্ত্বাবধানে ছেলে এখন ৫ পারা শেষ করেছে।",
    name: "আব্দুল করিম",
    meta: "অভিভাবক, লন্ডন (যুক্তরাজ্য)",
    initial: "ক",
  },
];

const FAQS = [
  {
    q: "ক্লাসগুলো কীভাবে হয়?",
    a: "সব ক্লাস অনলাইনে লাইভ হয়। ভর্তির পর আপনার সুবিধাজনক সময় অনুযায়ী ক্লাসের সময় নির্ধারণ করা হয়। মোবাইল বা কম্পিউটার থেকেই ক্লাসে যোগ দিতে পারবেন, ক্লাসের রেকর্ডিংও পরে দেখা যাবে।",
  },
  {
    q: "কোন বয়স থেকে ভর্তি হওয়া যাবে?",
    a: "৪ বছর বয়সী শিশু থেকে শুরু করে যেকোনো বয়সের নারী-পুরুষ ভর্তি হতে পারবেন। শিশুদের জন্য আলাদা নূরানী কায়দা কোর্স এবং বড়দের জন্য তিলাওয়াত, হিফজ ও ইসলামিক স্টাডিজ কোর্স রয়েছে।",
  },
  {
    q: "ফ্রি ডেমো ক্লাস কীভাবে পাবো?",
    a: "ভর্তি ফর্মে কোর্স বেছে নিয়ে আবেদন করলেই আমাদের টিম যোগাযোগ করে একটি ফ্রি ডেমো ক্লাসের সময় ঠিক করে দেবে। ডেমো ক্লাসে সন্তুষ্ট হলেই কেবল পেমেন্ট করে ভর্তি সম্পন্ন করবেন।",
  },
  {
    q: "পেমেন্ট কীভাবে করব?",
    a: "বিকাশ, নগদ, রকেট, ব্যাংক ট্রান্সফার অথবা ক্যাশ অন ডেলিভারি (প্রযোজ্য ক্ষেত্রে) — যেকোনো মাধ্যমে পেমেন্ট করতে পারবেন। পেমেন্টের পর ট্রানজ্যাকশন আইডি ফর্মে দিলে যাচাই করে ভর্তি নিশ্চিত করা হবে।",
  },
  {
    q: "ক্লাস মিস হলে কী হবে?",
    a: "কোনো কারণে ক্লাস মিস হলে রেকর্ডিং দেখে নিতে পারবেন এবং শিক্ষকের সাথে আলোচনা করে মেকআপ ক্লাসের ব্যবস্থাও করা যায়। হিফজ শিক্ষার্থীদের জন্য প্রতিদিনের সবক পুনরাবৃত্তির বিশেষ ব্যবস্থা রয়েছে।",
  },
];

function CourseCard({ course, index }: { course: BqCourse; index: number }) {
  return (
    <article className="bq-course-card">
      <div className="bq-course-thumb" style={{ background: course.gradient ?? "linear-gradient(135deg,#075e46,#0a8a63)" }}>
        <BqCourseArt variant={index} />
        {course.category ? <span className="bq-course-cat">{course.category}</span> : null}
        {course.level ? <span className="bq-course-level">{course.level}</span> : null}
      </div>
      <div className="bq-course-body">
        <h3>{course.title}</h3>
        {course.subtitle ? <p className="bq-course-sub">{course.subtitle}</p> : null}
        <div className="bq-course-meta">
          <span>
            <IconVideo /> {course.videos_count ?? course.lessons_count ?? 0}টি ভিডিও লেসন
          </span>
          <span>
            <IconClock /> {courseHoursLabel(course)}
          </span>
          {course.rating ? (
            <span className="bq-rating">
              <IconStar /> {course.rating.toFixed(1)}
            </span>
          ) : null}
        </div>
        <div className="bq-course-price-row">
          <span className="bq-price">{formatPrice(course.price)}</span>
          {course.old_price && course.old_price > course.price ? (
            <span className="bq-price-old">{formatPrice(course.old_price)}</span>
          ) : null}
          <span className="bq-price-note">এককালীন ফি</span>
        </div>
        <div className="bq-course-actions">
          <Link href={`/quran-academy/enroll?course=${course.slug}`} className="bq-btn bq-btn-gold bq-btn-sm">
            ভর্তি হোন
          </Link>
          <Link href={`/quran-academy/courses/${course.slug}`} className="bq-btn bq-btn-outline-green bq-btn-sm">
            বিস্তারিত দেখুন
          </Link>
        </div>
      </div>
    </article>
  );
}

export default function QuranAcademyHome() {
  const [courses, setCourses] = useState<BqCourse[]>(FALLBACK_COURSES);
  const [teachers, setTeachers] = useState<BqTeacher[]>(FALLBACK_TEACHERS);
  const [openFaq, setOpenFaq] = useState<number>(0);
  const [nextBatch, setNextBatch] = useState<string>("নতুন ব্যাচে ভর্তি চলছে");

  useEffect(() => {
    let alive = true;
    void fetchCourses().then((list) => {
      if (alive && list.length > 0) setCourses(list);
    });
    void fetchTeachers().then((list) => {
      if (alive && list.length > 0) setTeachers(list);
    });
    const now = new Date();
    const next = new Date(now.getFullYear(), now.getMonth() + 1, 1);
    const label = next.toLocaleDateString("bn-BD", { day: "numeric", month: "long", year: "numeric" });
    setNextBatch(`পরবর্তী ব্যাচ শুরু: ${label}`);
    return () => {
      alive = false;
    };
  }, []);

  return (
    <>
      {/* ------------------------------- hero ------------------------------- */}
      <section className="bq-hero">
        <div className="bq-hero-pattern" aria-hidden="true" />
        <div className="bq-container bq-hero-inner">
          <div>
            <span className="bq-hero-badge">
              <IconCalendar style={{ width: 17, height: 17 }} /> {nextBatch}
            </span>
            <h1>
              সহজে এবং সঠিকভাবে <span className="bq-hero-gold">কোরআন শিখুন</span>
            </h1>
            <p className="bq-hero-sub">
              ঘরে বসেই অভিজ্ঞ হাফেজ ও আলেম শিক্ষকের তত্ত্বাবধানে লাইভ ক্লাসে তিলাওয়াত, তাজউইদ,
              হিফজ ও ইসলামিক শিক্ষা — শিশু থেকে বড়, সবার জন্য।
            </p>
            <div className="bq-hero-cta">
              <Link href="/quran-academy/enroll" className="bq-btn bq-btn-gold">
                এখনই ভর্তি হোন
              </Link>
              <Link href="/quran-academy/enroll" className="bq-btn bq-btn-outline">
                <IconPlay style={{ width: 18, height: 18 }} /> ফ্রি ডেমো ক্লাস
              </Link>
            </div>
            <div className="bq-hero-stats">
              <div className="bq-hero-stat">
                <span className="bq-hero-stat-icon"><IconUsers /></span>
                <span>
                  <strong>350+ শিক্ষার্থী</strong>
                  <span>দেশ ও প্রবাস থেকে</span>
                </span>
              </div>
              <div className="bq-hero-stat">
                <span className="bq-hero-stat-icon"><IconAward /></span>
                <span>
                  <strong>অভিজ্ঞ শিক্ষক</strong>
                  <span>হাফেজ ও আলেম মণ্ডলী</span>
                </span>
              </div>
              <div className="bq-hero-stat">
                <span className="bq-hero-stat-icon"><IconShield /></span>
                <span>
                  <strong>নিরাপদ পরিবেশ</strong>
                  <span>শিশু ও নারীদের জন্য উপযোগী</span>
                </span>
              </div>
            </div>
          </div>
          <BqHeroArt className="bq-hero-art" />
        </div>
        <svg className="bq-hero-wave" viewBox="0 0 1440 54" preserveAspectRatio="none" aria-hidden="true">
          <path d="M0 54 L0 30 Q240 0 480 22 T960 22 T1440 14 L1440 54 Z" fill="#fffaf0" />
        </svg>
      </section>

      {/* ------------------------------ courses ------------------------------ */}
      <section className="bq-section bq-section-cream" id="courses">
        <div className="bq-container">
          <div className="bq-section-head">
            <span className="bq-eyebrow">আমাদের কোর্সসমূহ</span>
            <h2>আপনার জন্য সঠিক কোর্সটি বেছে নিন</h2>
            <p>প্রতিটি কোর্সেই লাইভ ক্লাস, রেকর্ডিং, নিয়মিত মূল্যায়ন ও সনদের ব্যবস্থা রয়েছে।</p>
          </div>
          <div className="bq-course-grid">
            {courses.map((course, i) => (
              <CourseCard key={course.slug} course={course} index={i} />
            ))}
          </div>
        </div>
      </section>

      {/* ------------------------------- steps ------------------------------- */}
      <section className="bq-section">
        <div className="bq-container">
          <div className="bq-section-head">
            <span className="bq-eyebrow">শেখার ধাপসমূহ</span>
            <h2>মাত্র চারটি সহজ ধাপে শুরু করুন</h2>
            <p>ভর্তি থেকে সনদ পর্যন্ত পুরো যাত্রাটা আমরা সহজ করে দিয়েছি।</p>
          </div>
          <div className="bq-steps">
            {STEPS.map((step, i) => (
              <div className="bq-step" key={step.title}>
                <div className="bq-step-num">{["১", "২", "৩", "৪"][i]}</div>
                <h3>{step.title}</h3>
                <p>{step.text}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* -------------------------------- why -------------------------------- */}
      <section className="bq-section bq-section-mint">
        <div className="bq-container bq-why">
          <div>
            <span className="bq-eyebrow">কেন কুরআন একাডেমি</span>
            <h2>কেন আমাদের কোর্স সেরা?</h2>
            <p>
              শুধু পড়ানো নয় — সঠিক উচ্চারণ, নিয়মিত অনুশীলন আর ব্যক্তিগত যত্নের মাধ্যমে আমরা
              প্রতিটি শিক্ষার্থীকে কোরআনের সাথে গভীর সম্পর্ক গড়তে সাহায্য করি।
            </p>
            <ul className="bq-checklist">
              {WHY_POINTS.map((point) => (
                <li key={point}>
                  <span className="bq-check-icon"><IconCheck /></span>
                  {point}
                </li>
              ))}
            </ul>
          </div>
          <div className="bq-mint-card">
            <BqHeroArt className="bq-mint-art" />
            <h3>প্রথম ক্লাসটি সম্পূর্ণ ফ্রি!</h3>
            <p>
              ভর্তির আগে একটি ফ্রি ডেমো ক্লাস করে আমাদের পড়ানোর পদ্ধতি নিজে যাচাই করে নিন।
              সন্তুষ্ট হলেই কেবল ভর্তি হোন।
            </p>
            <Link href="/quran-academy/enroll" className="bq-btn bq-btn-green">
              ফ্রি ডেমো ক্লাস বুক করুন
            </Link>
          </div>
        </div>
      </section>

      {/* ------------------------------ teachers ----------------------------- */}
      <section className="bq-section" id="teachers">
        <div className="bq-container">
          <div className="bq-section-head">
            <span className="bq-eyebrow">আমাদের শিক্ষক</span>
            <h2>অভিজ্ঞ ও যত্নশীল শিক্ষকমণ্ডলী</h2>
            <p>যোগ্য হাফেজ, কারী ও আলেম শিক্ষকদের কাছ থেকে সরাসরি শিখুন।</p>
          </div>
          <div className="bq-teacher-grid">
            {teachers.slice(0, 3).map((teacher) => (
              <article className="bq-teacher-card" key={teacher.name}>
                <div className="bq-avatar" aria-hidden="true">{teacher.initials ?? teacher.name.charAt(0)}</div>
                <h3>{teacher.name}</h3>
                <p className="bq-teacher-title">{teacher.title}</p>
                {teacher.bio ? <p>{teacher.bio}</p> : null}
                <div className="bq-teacher-tags">
                  {teacher.experience ? <span className="bq-tag">{teacher.experience}</span> : null}
                  {teacher.students ? <span className="bq-tag">{teacher.students}</span> : null}
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>

      {/* ---------------------------- testimonials --------------------------- */}
      <section className="bq-section bq-section-cream">
        <div className="bq-container">
          <div className="bq-section-head">
            <span className="bq-eyebrow">শিক্ষার্থীদের মতামত</span>
            <h2>যাঁরা শিখছেন, তাঁরা যা বলছেন</h2>
            <p>350+ শিক্ষার্থী ও অভিভাবকের আস্থাই আমাদের সবচেয়ে বড় অর্জন।</p>
          </div>
          <div className="bq-testi-grid">
            {TESTIMONIALS.map((item) => (
              <article className="bq-testi-card" key={item.name}>
                <div className="bq-stars" aria-label="৫ তারকা রেটিং">
                  {[0, 1, 2, 3, 4].map((s) => (
                    <IconStar key={s} />
                  ))}
                </div>
                <blockquote>“{item.quote}”</blockquote>
                <div className="bq-testi-person">
                  <span className="bq-testi-avatar" aria-hidden="true">{item.initial}</span>
                  <span>
                    <strong>{item.name}</strong>
                    <span>{item.meta}</span>
                  </span>
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>

      {/* -------------------------------- FAQ -------------------------------- */}
      <section className="bq-section">
        <div className="bq-container">
          <div className="bq-section-head">
            <span className="bq-eyebrow">সাধারণ জিজ্ঞাসা</span>
            <h2>আপনার প্রশ্নের উত্তর</h2>
            <p>আরও কিছু জানার থাকলে ভর্তি ফর্মে লিখে পাঠান, আমরা যোগাযোগ করব।</p>
          </div>
          <div className="bq-faq">
            {FAQS.map((faq, i) => {
              const open = openFaq === i;
              return (
                <div className={`bq-faq-item${open ? " bq-open" : ""}`} key={faq.q}>
                  <button
                    type="button"
                    className="bq-faq-q"
                    aria-expanded={open}
                    onClick={() => setOpenFaq(open ? -1 : i)}
                  >
                    {faq.q}
                    <IconChevron />
                  </button>
                  {open ? <div className="bq-faq-a">{faq.a}</div> : null}
                </div>
              );
            })}
          </div>
        </div>
      </section>

      {/* ----------------------------- final CTA ----------------------------- */}
      <section className="bq-section" style={{ paddingTop: 0 }}>
        <div className="bq-container">
          <div className="bq-final-cta">
            <h2>আজই কোরআন শেখার যাত্রা শুরু করুন</h2>
            <p>
              {nextBatch}। আসন সীমিত — ফ্রি ডেমো ক্লাসের জন্য এখনই আবেদন করুন, বাকিটা আমাদের দায়িত্ব
              ইনশাআল্লাহ।
            </p>
            <div className="bq-hero-cta">
              <Link href="/quran-academy/enroll" className="bq-btn bq-btn-gold">
                এখনই ভর্তি হোন
              </Link>
              <Link href="/quran-academy#courses" className="bq-btn bq-btn-outline">
                কোর্সসমূহ দেখুন
              </Link>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
