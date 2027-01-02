"use client";

import Link from "next/link";
import { useRouter } from "next/navigation";
import { useCallback, useEffect, useState, type FormEvent } from "react";
import {
  BqApiError,
  FALLBACK_COURSES,
  apiGet,
  apiPost,
  clearToken,
  fetchCourses,
  formatPrice,
  getToken,
  lessonDurationLabel,
  unwrapList,
  unwrapObject,
  type BqCourse,
  type BqEnrollment,
  type BqLesson,
  type BqMe,
  type BqPayment,
  type BqTeacherData,
  type BqTeacherStudent,
  type BqUser,
} from "@/lib/quran-academy";
import { BqHeroArt, IconCheck, IconLogout, IconPlay } from "../components";

const BN_DIGITS = ["০", "১", "২", "৩", "৪", "৫", "৬", "৭", "৮", "৯"];
function toBn(value: number | string): string {
  return String(value).replace(/\d/g, (d) => BN_DIGITS[Number(d)]);
}

function statusBadge(status?: string): { label: string; cls: string } {
  const s = (status ?? "").toLowerCase();
  if (["paid", "verified"].includes(s))
    return { label: "পরিশোধিত", cls: "bq-badge-done" };
  if (["approved", "active", "completed", "success"].includes(s))
    return { label: "সক্রিয়", cls: "bq-badge-done" };
  if (["rejected", "failed", "cancelled", "canceled"].includes(s))
    return { label: "বাতিল", cls: "bq-badge-rejected" };
  return { label: "যাচাই চলছে", cls: "bq-badge-pending" };
}

function methodLabel(method?: string): string {
  const m = (method ?? "").toLowerCase();
  if (m === "bkash") return "বিকাশ";
  if (m === "nagad") return "নগদ";
  if (m === "rocket") return "রকেট";
  if (m === "bank") return "ব্যাংক";
  if (m === "cod") return "ক্যাশ";
  return method ?? "—";
}

function roleLabel(role?: string): string {
  const r = (role ?? "student").toLowerCase();
  if (r === "admin") return "অ্যাডমিন";
  if (r === "teacher") return "শিক্ষক";
  return "শিক্ষার্থী";
}

function parseMe(payload: unknown): BqMe {
  const root = unwrapObject<Record<string, unknown>>(payload, []) ?? {};
  const user = unwrapObject<BqUser>(payload, ["user"]) ?? {};
  const enrollments = unwrapList<BqEnrollment>(payload, [
    "enrollments",
    "my_courses",
    "courses",
  ]);
  const rawPayments = unwrapList<BqPayment>(payload, ["payments"]);
  const titleByEnrollment = new Map<string, string>();
  for (const e of enrollments) {
    if (e.id !== undefined) titleByEnrollment.set(String(e.id), enrollmentTitle(e));
  }
  const payments = rawPayments.map((payment) => ({
    ...payment,
    course_title:
      payment.course_title ??
      (payment.enrollment_id !== undefined
        ? titleByEnrollment.get(String(payment.enrollment_id))
        : undefined),
  }));
  const mergedUser: BqUser = {
    id: (root.id as BqUser["id"]) ?? user.id,
    name: (root.name as string | undefined) ?? user.name,
    email: (root.email as string | undefined) ?? user.email,
    role: (root.role as string | undefined) ?? user.role,
  };
  return { user: mergedUser, enrollments, payments };
}

function enrollmentSlug(e: BqEnrollment): string {
  return e.course_slug ?? e.course?.slug ?? "";
}
function enrollmentTitle(e: BqEnrollment): string {
  return e.course_title ?? e.course?.title ?? "কোর্স";
}
function enrollmentProgress(e: BqEnrollment): number {
  if (typeof e.progress === "number") return Math.min(100, Math.max(0, e.progress));
  if (e.progress && typeof e.progress.percent === "number")
    return Math.min(100, Math.max(0, e.progress.percent));
  const { completed, total } = enrollmentCounts(e);
  if (total > 0) return Math.round((completed / total) * 100);
  return 0;
}

function enrollmentCounts(e: BqEnrollment): { completed: number; total: number } {
  if (e.progress && typeof e.progress === "object") {
    return {
      completed: e.progress.completed_lessons ?? 0,
      total: e.progress.total_lessons ?? 0,
    };
  }
  return { completed: e.completed_lessons ?? 0, total: e.total_lessons ?? 0 };
}

export default function DashboardPage() {
  const router = useRouter();
  const [me, setMe] = useState<BqMe | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [noToken, setNoToken] = useState(false);

  const [openSlug, setOpenSlug] = useState<string | null>(null);
  const [lessons, setLessons] = useState<BqLesson[]>([]);
  const [lessonsLoading, setLessonsLoading] = useState(false);
  const [lessonsError, setLessonsError] = useState<string | null>(null);
  const [completingId, setCompletingId] = useState<string | null>(null);

  const [teacher, setTeacher] = useState<BqTeacherData | null>(null);
  const [teacherError, setTeacherError] = useState<string | null>(null);
  const [courses, setCourses] = useState<BqCourse[]>(FALLBACK_COURSES);
  const [lessonForm, setLessonForm] = useState({
    course_slug: FALLBACK_COURSES[0].slug,
    title: "",
    description: "",
    video_url: "",
    duration: "",
    is_free: false,
  });
  const [lessonSaving, setLessonSaving] = useState(false);
  const [lessonMsg, setLessonMsg] = useState<{ ok: boolean; text: string } | null>(null);

  const load = useCallback(async () => {
    if (!getToken()) {
      setNoToken(true);
      setLoading(false);
      return;
    }
    setLoading(true);
    setError(null);
    try {
      const payload = await apiGet("/api/quran-academy/me");
      let parsed = parseMe(payload);
      if (parsed.enrollments.length === 0) {
        try {
          const mine = await apiGet("/api/quran-academy/my-courses");
          const list = unwrapList<BqEnrollment>(mine, ["enrollments", "my_courses", "courses"]);
          if (list.length > 0) parsed = { ...parsed, enrollments: list };
        } catch {
          /* my-courses optional */
        }
      }
      setMe(parsed);
      const role = (parsed.user.role ?? "student").toLowerCase();
      if (role === "teacher" || role === "admin") {
        try {
          const tPayload = await apiGet("/api/quran-academy/teacher");
          const root = unwrapObject<Record<string, unknown>>(tPayload, []) ?? {};
          const statsRaw =
            root.stats && typeof root.stats === "object"
              ? (root.stats as Record<string, number | string>)
              : {};
          const teacherCourses = unwrapList<
            BqCourse & { students?: BqTeacherStudent[] }
          >(tPayload, ["courses"]);
          const flatStudents: BqTeacherStudent[] = teacherCourses.flatMap((course) =>
            (course.students ?? []).map((student) => ({
              ...student,
              course_title: student.course_title ?? course.title ?? course.title_bn,
              course_slug: student.course_slug ?? course.slug,
            })),
          );
          setTeacher({
            stats: statsRaw,
            students:
              flatStudents.length > 0
                ? flatStudents
                : unwrapList<BqTeacherStudent>(tPayload, ["students", "enrollments"]),
          });
        } catch (err) {
          setTeacherError(
            err instanceof BqApiError ? err.message : "শিক্ষক ডেটা লোড করা যায়নি।",
          );
        }
        void fetchCourses().then((list) => {
          if (list.length > 0) setCourses(list);
        });
      }
    } catch (err) {
      if (err instanceof BqApiError && (err.status === 401 || err.status === 403)) {
        clearToken();
        setNoToken(true);
      } else {
        setError(err instanceof BqApiError ? err.message : "ড্যাশবোর্ড লোড করা যায়নি।");
      }
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => {
    void load();
  }, [load]);

  function logout() {
    clearToken();
    router.push("/quran-academy/login");
  }

  async function toggleLessons(slug: string) {
    if (openSlug === slug) {
      setOpenSlug(null);
      return;
    }
    setOpenSlug(slug);
    setLessons([]);
    setLessonsError(null);
    setLessonsLoading(true);
    try {
      const payload = await apiGet(
        `/api/quran-academy/my-courses/${encodeURIComponent(slug)}/lessons`,
      );
      setLessons(unwrapList<BqLesson>(payload, ["lessons"]));
    } catch (err) {
      const fallback = FALLBACK_COURSES.find((c) => c.slug === slug);
      if (fallback?.lessons && fallback.lessons.length > 0) {
        setLessons(fallback.lessons);
      } else {
        setLessonsError(
          err instanceof BqApiError ? err.message : "লেসন লোড করা যায়নি।",
        );
      }
    } finally {
      setLessonsLoading(false);
    }
  }

  async function completeLesson(lesson: BqLesson) {
    setCompletingId(String(lesson.id));
    try {
      await apiPost(`/api/quran-academy/lessons/${encodeURIComponent(String(lesson.id))}/complete`, {});
      setLessons((prev) =>
        prev.map((l) => (String(l.id) === String(lesson.id) ? { ...l, completed: true } : l)),
      );
      void load();
    } catch (err) {
      setLessonsError(
        err instanceof BqApiError ? err.message : "লেসন সম্পন্ন হিসেবে চিহ্নিত করা যায়নি।",
      );
    } finally {
      setCompletingId(null);
    }
  }

  async function addLesson(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    setLessonMsg(null);
    if (lessonForm.title.trim().length < 3) {
      setLessonMsg({ ok: false, text: "লেসনের শিরোনাম লিখুন।" });
      return;
    }
    setLessonSaving(true);
    try {
      const durationMin = Number(lessonForm.duration);
      await apiPost(
        `/api/quran-academy/teacher/courses/${encodeURIComponent(lessonForm.course_slug)}/lessons`,
        {
          title: lessonForm.title.trim(),
          description: lessonForm.description.trim() || null,
          video_url: lessonForm.video_url.trim() || null,
          duration_min:
            lessonForm.duration.trim() && Number.isFinite(durationMin)
              ? Math.round(durationMin)
              : null,
          is_free: lessonForm.is_free,
        },
      );
      setLessonMsg({ ok: true, text: "আলহামদুলিল্লাহ! নতুন লেসন যোগ হয়েছে।" });
      setLessonForm((prev) => ({ ...prev, title: "", description: "", video_url: "", duration: "", is_free: false }));
    } catch (err) {
      setLessonMsg({
        ok: false,
        text: err instanceof BqApiError ? err.message : "লেসন যোগ করা যায়নি। আবার চেষ্টা করুন।",
      });
    } finally {
      setLessonSaving(false);
    }
  }

  if (loading) {
    return (
      <section className="bq-section">
        <div className="bq-container bq-loading">
          <div className="bq-spinner" />
          ড্যাশবোর্ড লোড হচ্ছে…
        </div>
      </section>
    );
  }

  if (noToken) {
    return (
      <section className="bq-section bq-section-cream">
        <div className="bq-container">
          <div className="bq-form-card bq-empty" style={{ maxWidth: 560, marginInline: "auto" }}>
            <BqHeroArt />
            <h3>ড্যাশবোর্ড দেখতে লগইন করুন</h3>
            <p>আপনার কোর্স ও অগ্রগতি দেখতে প্রথমে লগইন করতে হবে।</p>
            <p className="bq-mt">
              <Link href="/quran-academy/login" className="bq-btn bq-btn-gold">
                লগইন করুন
              </Link>
            </p>
          </div>
        </div>
      </section>
    );
  }

  const user = me?.user ?? {};
  const role = (user.role ?? "student").toLowerCase();
  const isTeacher = role === "teacher" || role === "admin";
  const enrollments = me?.enrollments ?? [];
  const payments = me?.payments ?? [];

  const statEntries: Array<[string, number | string]> = teacher
    ? Object.entries(teacher.stats)
    : [];
  const statLabel = (key: string): string => {
    const labels: Record<string, string> = {
      total_students: "মোট শিক্ষার্থী",
      students: "মোট শিক্ষার্থী",
      total_courses: "মোট কোর্স",
      courses: "মোট কোর্স",
      total_enrollments: "মোট ভর্তি",
      enrollments: "মোট ভর্তি",
      total_revenue: "মোট আয় (৳)",
      revenue: "মোট আয় (৳)",
      pending_payments: "যাচাই বাকি পেমেন্ট",
      verified_revenue: "যাচাইকৃত আয়",
      active_enrollments: "সক্রিয় ভর্তি",
      total_lessons: "মোট লেসন",
      lessons: "মোট লেসন",
    };
    return labels[key] ?? key.replace(/_/g, " ");
  };

  return (
    <section className="bq-section bq-section-cream" style={{ paddingTop: 48 }}>
      <div className="bq-container">
        <div className="bq-dash-head">
          <div style={{ marginRight: "auto" }}>
            <h1>আসসালামু আলাইকুম{user.name ? `, ${user.name}` : ""}</h1>
            <p>
              {user.email ?? ""}{" "}
              <span className="bq-role-badge">{roleLabel(role)}</span>
            </p>
          </div>
          <button type="button" className="bq-btn bq-btn-outline-green bq-btn-sm" onClick={logout}>
            <IconLogout style={{ width: 18, height: 18 }} /> লগআউট
          </button>
        </div>

        {error ? (
          <div className="bq-alert bq-alert-error" role="alert">
            {error}{" "}
            <button type="button" className="bq-link" onClick={() => void load()}>
              আবার চেষ্টা করুন
            </button>
          </div>
        ) : null}

        {isTeacher ? (
          <>
            {teacherError ? (
              <div className="bq-alert bq-alert-error" role="alert">
                {teacherError}
              </div>
            ) : null}

            <div className="bq-stat-grid">
              {statEntries.length > 0 ? (
                statEntries.slice(0, 4).map(([key, value]) => (
                  <div className="bq-stat-card" key={key}>
                    <strong>
                      {key.includes("revenue") && typeof value === "number"
                        ? formatPrice(value)
                        : typeof value === "number"
                          ? toBn(value)
                          : value}
                    </strong>
                    <span>{statLabel(key)}</span>
                  </div>
                ))
              ) : (
                <>
                  <div className="bq-stat-card">
                    <strong>{toBn(teacher?.students.length ?? 0)}</strong>
                    <span>মোট শিক্ষার্থী</span>
                  </div>
                  <div className="bq-stat-card">
                    <strong>{toBn(courses.length)}</strong>
                    <span>মোট কোর্স</span>
                  </div>
                </>
              )}
            </div>

            <div className="bq-panel">
              <h2>শিক্ষার্থীদের তালিকা</h2>
              {teacher && teacher.students.length > 0 ? (
                <div className="bq-table-wrap">
                  <table className="bq-table">
                    <thead>
                      <tr>
                        <th>শিক্ষার্থী</th>
                        <th>কোর্স</th>
                        <th>অগ্রগতি</th>
                        <th>পেমেন্ট</th>
                        <th>অবস্থা</th>
                      </tr>
                    </thead>
                    <tbody>
                      {teacher.students.map((student, i) => {
                        const pay = statusBadge(student.payment_status ?? student.status);
                        const st = statusBadge(student.status);
                        return (
                          <tr key={student.id ?? i}>
                            <td>
                              <strong>{student.name ?? "—"}</strong>
                              <br />
                              <span className="bq-text-muted">{student.email ?? student.phone ?? ""}</span>
                            </td>
                            <td>{student.course_title ?? student.course_slug ?? "—"}</td>
                            <td>{typeof student.progress === "number" ? `${toBn(student.progress)}%` : "—"}</td>
                            <td>
                              <span className={pay.cls}>{pay.label}</span>
                            </td>
                            <td>
                              <span className={st.cls}>{st.label}</span>
                            </td>
                          </tr>
                        );
                      })}
                    </tbody>
                  </table>
                </div>
              ) : (
                <p className="bq-text-muted">এখনো কোনো শিক্ষার্থী ভর্তি হয়নি।</p>
              )}
            </div>

            <div className="bq-panel">
              <h2>নতুন লেসন যোগ করুন</h2>
              {lessonMsg ? (
                <div
                  className={`bq-alert ${lessonMsg.ok ? "bq-alert-success" : "bq-alert-error"}`}
                  role="alert"
                >
                  {lessonMsg.text}
                </div>
              ) : null}
              <form onSubmit={addLesson} noValidate>
                <div className="bq-form-grid">
                  <div className="bq-field">
                    <label htmlFor="bq-lesson-course">কোর্স</label>
                    <select
                      id="bq-lesson-course"
                      className="bq-select"
                      value={lessonForm.course_slug}
                      onChange={(e) =>
                        setLessonForm((p) => ({ ...p, course_slug: e.target.value }))
                      }
                    >
                      {courses.map((course) => (
                        <option key={course.slug} value={course.slug}>
                          {course.title}
                        </option>
                      ))}
                    </select>
                  </div>
                  <div className="bq-field">
                    <label htmlFor="bq-lesson-title">
                      লেসনের শিরোনাম <span className="bq-req">*</span>
                    </label>
                    <input
                      id="bq-lesson-title"
                      className="bq-input"
                      type="text"
                      placeholder="যেমন: সূরা ফাতিহার তাজউইদ"
                      value={lessonForm.title}
                      onChange={(e) => setLessonForm((p) => ({ ...p, title: e.target.value }))}
                    />
                  </div>
                  <div className="bq-field bq-field-full">
                    <label htmlFor="bq-lesson-desc">বিবরণ</label>
                    <textarea
                      id="bq-lesson-desc"
                      className="bq-textarea"
                      rows={3}
                      placeholder="এই লেসনে যা শেখানো হবে…"
                      value={lessonForm.description}
                      onChange={(e) =>
                        setLessonForm((p) => ({ ...p, description: e.target.value }))
                      }
                    />
                  </div>
                  <div className="bq-field">
                    <label htmlFor="bq-lesson-video">ভিডিও লিংক (যদি থাকে)</label>
                    <input
                      id="bq-lesson-video"
                      className="bq-input"
                      type="url"
                      placeholder="https://…"
                      value={lessonForm.video_url}
                      onChange={(e) =>
                        setLessonForm((p) => ({ ...p, video_url: e.target.value }))
                      }
                    />
                  </div>
                  <div className="bq-field">
                    <label htmlFor="bq-lesson-duration">সময়কাল (মিনিট)</label>
                    <input
                      id="bq-lesson-duration"
                      className="bq-input"
                      type="number"
                      min={0}
                      placeholder="যেমন: 30"
                      value={lessonForm.duration}
                      onChange={(e) =>
                        setLessonForm((p) => ({ ...p, duration: e.target.value }))
                      }
                    />
                  </div>
                  <div className="bq-field">
                    <label htmlFor="bq-lesson-free">ফ্রি লেসন?</label>
                    <select
                      id="bq-lesson-free"
                      className="bq-select"
                      value={lessonForm.is_free ? "yes" : "no"}
                      onChange={(e) =>
                        setLessonForm((p) => ({ ...p, is_free: e.target.value === "yes" }))
                      }
                    >
                      <option value="no">না, শুধু ভর্তি শিক্ষার্থীদের জন্য</option>
                      <option value="yes">হ্যাঁ, সবার জন্য ফ্রি</option>
                    </select>
                  </div>
                </div>
                <button
                  type="submit"
                  className="bq-btn bq-btn-green"
                  style={{ marginTop: 22 }}
                  disabled={lessonSaving}
                >
                  {lessonSaving ? "যোগ করা হচ্ছে…" : "লেসন যোগ করুন"}
                </button>
              </form>
            </div>
          </>
        ) : (
          <>
            <div className="bq-panel">
              <h2>আমার কোর্সসমূহ</h2>
              {enrollments.length === 0 ? (
                <div className="bq-empty">
                  <BqHeroArt />
                  <h3>এখনো কোনো কোর্সে ভর্তি হননি</h3>
                  <p>পছন্দের কোর্সে ভর্তি হয়ে আজই কোরআন শেখা শুরু করুন।</p>
                  <p className="bq-mt">
                    <Link href="/quran-academy#courses" className="bq-btn bq-btn-gold">
                      কোর্সসমূহ দেখুন
                    </Link>
                  </p>
                </div>
              ) : (
                enrollments.map((enrollment, i) => {
                  const slug = enrollmentSlug(enrollment);
                  const progress = enrollmentProgress(enrollment);
                  const badge = statusBadge(enrollment.payment_status ?? enrollment.status);
                  const isOpen = openSlug === slug && slug !== "";
                  return (
                    <div className="bq-my-course" key={enrollment.id ?? `${slug}-${i}`}>
                      <div className="bq-my-course-head">
                        <h3>{enrollmentTitle(enrollment)}</h3>
                        <span className={badge.cls}>{badge.label}</span>
                        {slug ? (
                          <button
                            type="button"
                            className="bq-btn bq-btn-green bq-btn-sm"
                            onClick={() => void toggleLessons(slug)}
                          >
                            <IconPlay style={{ width: 15, height: 15 }} />
                            {isOpen ? "লেসন লুকান" : progress > 0 ? "শেখা চালিয়ে যান" : "শেখা শুরু করুন"}
                          </button>
                        ) : null}
                      </div>
                      <div
                        className="bq-progress"
                        role="progressbar"
                        aria-valuenow={progress}
                        aria-valuemin={0}
                        aria-valuemax={100}
                        aria-label={`${enrollmentTitle(enrollment)} অগ্রগতি`}
                      >
                        <div className="bq-progress-bar" style={{ width: `${progress}%` }} />
                      </div>
                      <div className="bq-progress-label">
                        <span>
                          {enrollmentCounts(enrollment).total > 0
                            ? `${toBn(enrollmentCounts(enrollment).completed)} / ${toBn(enrollmentCounts(enrollment).total)} লেসন সম্পন্ন`
                            : enrollment.status === "pending"
                              ? "পেমেন্ট যাচাই শেষে কোর্স সক্রিয় হবে"
                              : "অগ্রগতি"}
                        </span>
                        <span>{toBn(progress)}%</span>
                      </div>

                      {isOpen ? (
                        <div style={{ marginTop: 20 }}>
                          {lessonsLoading ? (
                            <p className="bq-text-muted">লেসন লোড হচ্ছে…</p>
                          ) : lessonsError ? (
                            <div className="bq-alert bq-alert-error" role="alert">
                              {lessonsError}
                            </div>
                          ) : lessons.length === 0 ? (
                            <p className="bq-text-muted">
                              এই কোর্সের লেসন এখনো প্রকাশ হয়নি। শীঘ্রই যোগ করা হবে ইনশাআল্লাহ।
                            </p>
                          ) : (
                            <ol className="bq-lesson-list">
                              {lessons.map((lesson, li) => (
                                <li className="bq-lesson-item" key={lesson.id}>
                                  <span className="bq-lesson-num">
                                    {lesson.completed ? (
                                      <IconCheck style={{ width: 18, height: 18 }} />
                                    ) : (
                                      toBn(li + 1)
                                    )}
                                  </span>
                                  <span className="bq-lesson-main">
                                    <strong>{lesson.title}</strong>
                                    <span>
                                      {lessonDurationLabel(lesson)
                                        ? `সময়কাল: ${lessonDurationLabel(lesson)}`
                                        : ""}
                                      {lesson.description ? ` ${lesson.description}` : ""}
                                    </span>
                                  </span>
                                  {lesson.is_free ? (
                                    <span className="bq-badge-free">ফ্রি</span>
                                  ) : lesson.locked ? (
                                    <span className="bq-badge-pending">লক করা</span>
                                  ) : null}
                                  {lesson.video_url ? (
                                    <a
                                      href={lesson.video_url}
                                      target="_blank"
                                      rel="noopener noreferrer"
                                      className="bq-btn bq-btn-outline-green bq-btn-sm"
                                    >
                                      <IconPlay style={{ width: 14, height: 14 }} /> ভিডিও দেখুন
                                    </a>
                                  ) : null}
                                  {lesson.completed ? (
                                    <span className="bq-badge-done">সম্পন্ন</span>
                                  ) : (
                                    <button
                                      type="button"
                                      className="bq-btn bq-btn-gold bq-btn-sm"
                                      disabled={completingId === String(lesson.id) || Boolean(lesson.locked)}
                                      onClick={() => void completeLesson(lesson)}
                                    >
                                      {completingId === String(lesson.id)
                                        ? "অপেক্ষা করুন…"
                                        : "সম্পন্ন করুন"}
                                    </button>
                                  )}
                                </li>
                              ))}
                            </ol>
                          )}
                        </div>
                      ) : null}
                    </div>
                  );
                })
              )}
            </div>

            <div className="bq-panel">
              <h2>পেমেন্টের তথ্য</h2>
              {payments.length > 0 ? (
                <div className="bq-table-wrap">
                  <table className="bq-table">
                    <thead>
                      <tr>
                        <th>কোর্স</th>
                        <th>পরিমাণ</th>
                        <th>পদ্ধতি</th>
                        <th>ট্রানজ্যাকশন আইডি</th>
                        <th>অবস্থা</th>
                      </tr>
                    </thead>
                    <tbody>
                      {payments.map((payment, i) => {
                        const badge = statusBadge(payment.status);
                        return (
                          <tr key={payment.id ?? i}>
                            <td>{payment.course_title ?? "—"}</td>
                            <td>
                              {typeof payment.amount === "number"
                                ? formatPrice(payment.amount)
                                : "—"}
                            </td>
                            <td>{methodLabel(payment.method)}</td>
                            <td>{payment.txn_id ?? payment.transaction_id ?? "—"}</td>
                            <td>
                              <span className={badge.cls}>{badge.label}</span>
                            </td>
                          </tr>
                        );
                      })}
                    </tbody>
                  </table>
                </div>
              ) : (
                <p className="bq-text-muted">এখনো কোনো পেমেন্টের রেকর্ড নেই।</p>
              )}
            </div>
          </>
        )}
      </div>
    </section>
  );
}
