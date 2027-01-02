"use client";

import Link from "next/link";
import { useEffect, useState } from "react";
import {
  FALLBACK_COURSES,
  courseHoursLabel,
  fetchCourse,
  formatPrice,
  lessonDurationLabel,
  type BqCourse,
} from "@/lib/quran-academy";
import {
  BqCourseArt,
  IconAward,
  IconCheck,
  IconClock,
  IconPlay,
  IconShield,
  IconStar,
  IconUsers,
  IconVideo,
} from "../../components";

const BN_DIGITS = ["০", "১", "২", "৩", "৪", "৫", "৬", "৭", "৮", "৯"];
function toBn(n: number): string {
  return String(n).replace(/\d/g, (d) => BN_DIGITS[Number(d)]);
}

export default function CourseDetail({ slug }: { slug: string }) {
  const [course, setCourse] = useState<BqCourse | null>(
    () => FALLBACK_COURSES.find((c) => c.slug === slug) ?? null,
  );
  const [loading, setLoading] = useState<boolean>(!course);

  useEffect(() => {
    let alive = true;
    void fetchCourse(slug).then((found) => {
      if (!alive) return;
      if (found) setCourse(found);
      setLoading(false);
    });
    return () => {
      alive = false;
    };
  }, [slug]);

  if (loading && !course) {
    return (
      <section className="bq-section">
        <div className="bq-container bq-loading">
          <div className="bq-spinner" />
          কোর্সের তথ্য লোড হচ্ছে…
        </div>
      </section>
    );
  }

  if (!course) {
    return (
      <section className="bq-section">
        <div className="bq-container bq-empty">
          <h3>দুঃখিত, এই কোর্সটি পাওয়া যায়নি</h3>
          <p>হয়তো লিংকটি ভুল অথবা কোর্সটি আর চালু নেই।</p>
          <p className="bq-mt">
            <Link href="/quran-academy#courses" className="bq-btn bq-btn-green">
              সকল কোর্স দেখুন
            </Link>
          </p>
        </div>
      </section>
    );
  }

  const variant = Math.max(
    0,
    FALLBACK_COURSES.findIndex((c) => c.slug === course.slug),
  );
  const lessons = course.lessons ?? [];

  return (
    <>
      <section className="bq-page-hero">
        <div className="bq-hero-pattern" aria-hidden="true" />
        <div className="bq-container">
          <span className="bq-hero-badge">
            {course.category ?? "কোর্স"} • {course.level ?? "সকল স্তর"}
          </span>
          <h1 style={{ marginTop: 16 }}>{course.title}</h1>
          {course.subtitle ? <p>{course.subtitle}</p> : null}
        </div>
      </section>

      <section className="bq-section" style={{ paddingTop: 48 }}>
        <div className="bq-container bq-detail-grid">
          <div>
            <div
              className="bq-detail-thumb"
              style={{ background: course.gradient ?? "linear-gradient(135deg,#075e46,#0a8a63)" }}
            >
              <BqCourseArt variant={variant} />
            </div>

            <div className="bq-detail-block">
              <h2>কোর্স সম্পর্কে</h2>
              <p>{course.description}</p>
              <div className="bq-course-meta" style={{ marginTop: 18 }}>
                <span>
                  <IconVideo /> {course.videos_count ?? course.lessons_count ?? 0}টি ভিডিও লেসন
                </span>
                <span>
                  <IconClock /> মোট {courseHoursLabel(course)}
                </span>
                {course.students_count ? (
                  <span>
                    <IconUsers /> {course.students_count}+ শিক্ষার্থী
                  </span>
                ) : null}
                {course.rating ? (
                  <span className="bq-rating">
                    <IconStar /> {course.rating.toFixed(1)} রেটিং
                  </span>
                ) : null}
              </div>
            </div>

            {course.outcomes && course.outcomes.length > 0 ? (
              <div className="bq-detail-block">
                <h2>এই কোর্সে যা শিখবেন</h2>
                <ul className="bq-checklist">
                  {course.outcomes.map((outcome) => (
                    <li key={outcome}>
                      <span className="bq-check-icon">
                        <IconCheck />
                      </span>
                      {outcome}
                    </li>
                  ))}
                </ul>
              </div>
            ) : null}

            <div className="bq-detail-block">
              <h2>কারিকুলাম (লেসনসমূহ)</h2>
              {lessons.length > 0 ? (
                <ol className="bq-lesson-list">
                  {lessons.map((lesson, i) => (
                    <li className="bq-lesson-item" key={lesson.id}>
                      <span className="bq-lesson-num">{toBn(i + 1)}</span>
                      <span className="bq-lesson-main">
                        <strong>{lesson.title}</strong>
                        {lessonDurationLabel(lesson) ? (
                          <span>সময়কাল: {lessonDurationLabel(lesson)}</span>
                        ) : null}
                      </span>
                      {lesson.is_free ? <span className="bq-badge-free">ফ্রি</span> : null}
                    </li>
                  ))}
                </ol>
              ) : (
                <p className="bq-text-muted">
                  লেসনের তালিকা শীঘ্রই প্রকাশ করা হবে। ভর্তির পর ড্যাশবোর্ডে সব লেসন দেখতে পাবেন।
                </p>
              )}
            </div>

            {course.teacher_name ? (
              <div className="bq-detail-block">
                <h2>আপনার শিক্ষক</h2>
                <div className="bq-teacher-inline">
                  <span className="bq-avatar" aria-hidden="true">
                    {course.teacher_name.charAt(0)}
                  </span>
                  <span>
                    <strong>{course.teacher_name}</strong>
                    <span>{course.teacher_title ?? "কোরআন শিক্ষক"}</span>
                  </span>
                </div>
              </div>
            ) : null}
          </div>

          <aside className="bq-price-card">
            <div className="bq-course-price-row" style={{ borderTop: 0, paddingTop: 0, marginTop: 0 }}>
              <span className="bq-price">{formatPrice(course.price)}</span>
              {course.old_price && course.old_price > course.price ? (
                <span className="bq-price-old">{formatPrice(course.old_price)}</span>
              ) : null}
            </div>
            <p className="bq-text-muted" style={{ fontSize: 14.5, marginTop: 4 }}>
              এককালীন কোর্স ফি — কোনো লুকানো খরচ নেই
            </p>
            <Link
              href={`/quran-academy/enroll?course=${course.slug}`}
              className="bq-btn bq-btn-gold bq-btn-block"
              style={{ marginTop: 20 }}
            >
              এখনই ভর্তি হোন
            </Link>
            <Link
              href={`/quran-academy/enroll?course=${course.slug}`}
              className="bq-btn bq-btn-outline-green bq-btn-block"
              style={{ marginTop: 11 }}
            >
              <IconPlay style={{ width: 17, height: 17 }} /> ফ্রি ডেমো ক্লাস নিন
            </Link>
            <ul className="bq-includes">
              <li>
                <IconVideo /> {course.videos_count ?? course.lessons_count ?? 0}টি ভিডিও লেসন ও লাইভ ক্লাস
              </li>
              <li>
                <IconClock /> সুবিধাজনক সময়ে ক্লাসের সুযোগ
              </li>
              <li>
                <IconAward /> কোর্স শেষে সনদপত্র
              </li>
              <li>
                <IconShield /> নিরাপদ পেমেন্ট: বিকাশ / নগদ / রকেট
              </li>
              <li>
                <IconUsers /> ব্যক্তিগত যত্ন ও অগ্রগতি রিপোর্ট
              </li>
            </ul>
          </aside>
        </div>
      </section>
    </>
  );
}
