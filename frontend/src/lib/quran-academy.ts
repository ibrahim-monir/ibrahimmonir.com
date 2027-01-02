/**
 * Quran Academy — shared API helpers, types and fallback data.
 * API base can be overridden with NEXT_PUBLIC_NQ_API_BASE at build time.
 */

export const BQ_API_BASE: string =
  process.env.NEXT_PUBLIC_NQ_API_BASE ?? "https://ibrahimmonir.com";

export const BQ_TOKEN_KEY = "bq_token";
export const BQ_USER_KEY = "bq_user";

/* ---------------------------------- types --------------------------------- */

export interface BqLesson {
  id: number | string;
  title: string;
  description?: string;
  duration?: string;
  duration_min?: number;
  video_url?: string | null;
  is_free?: boolean;
  locked?: boolean;
  sort_order?: number;
  completed?: boolean;
}

export interface BqCourse {
  id?: number | string;
  slug: string;
  title: string;
  title_bn?: string;
  title_en?: string;
  subtitle?: string;
  description?: string;
  price: number;
  old_price?: number;
  level?: string;
  category?: string;
  lessons_count?: number;
  videos_count?: number;
  duration_hours?: number;
  duration_label?: string;
  total_hours_label?: string;
  features?: string[];
  enrollments_count?: number;
  teacher?: { name: string; title?: string; bio?: string; expertise?: string } | null;
  teacher_name?: string;
  teacher_title?: string;
  rating?: number;
  students_count?: number;
  gradient?: string;
  lessons?: BqLesson[];
  outcomes?: string[];
}

export interface BqTeacher {
  id?: number | string;
  name: string;
  title: string;
  bio?: string;
  experience?: string;
  expertise?: string;
  students?: string;
  initials?: string;
}

export interface BqUser {
  id?: number | string;
  name?: string;
  email?: string;
  role?: string;
}

export interface BqEnrollment {
  id?: number | string;
  course_slug?: string;
  course_title?: string;
  course?: BqCourse;
  status?: string;
  progress?:
    | number
    | { completed_lessons?: number; total_lessons?: number; percent?: number };
  completed_lessons?: number;
  total_lessons?: number;
  amount?: number;
  payment_status?: string;
  created_at?: string;
}

export interface BqPayment {
  id?: number | string;
  enrollment_id?: number | string;
  course_title?: string;
  amount?: number;
  method?: string;
  txn_id?: string;
  transaction_id?: string;
  status?: string;
  created_at?: string;
}

export interface BqMe {
  user: BqUser;
  enrollments: BqEnrollment[];
  payments: BqPayment[];
}

export interface BqTeacherStudent {
  id?: number | string;
  name?: string;
  email?: string;
  phone?: string;
  course_title?: string;
  course_slug?: string;
  status?: string;
  payment_status?: string;
  progress?: number;
  created_at?: string;
}

export interface BqTeacherData {
  stats: Record<string, number | string>;
  students: BqTeacherStudent[];
}

/* ------------------------------- fallback data ----------------------------- */

export const FALLBACK_COURSES: BqCourse[] = [
  {
    slug: "quran-tilawat-tajwid",
    title: "কোরআন তিলাওয়াত ও তাজউইদ",
    subtitle: "সঠিক উচ্চারণে সুন্দর তিলাওয়াত শিখুন",
    description:
      "মাখরাজ, সিফাত ও তাজউইদের সকল নিয়ম ধাপে ধাপে শিখে সহীহ ও সুন্দরভাবে কোরআন তিলাওয়াত করতে পারবেন। লাইভ ক্লাসে শিক্ষকের সরাসরি তত্ত্বাবধানে প্রতিদিন অনুশীলন ও ভুল সংশোধনের সুযোগ থাকবে।",
    price: 2500,
    old_price: 4000,
    level: "সকল স্তর",
    category: "তিলাওয়াত",
    lessons_count: 40,
    videos_count: 40,
    duration_hours: 30,
    teacher_name: "হাফেজ মাওলানা আব্দুল্লাহ আল মামুন",
    teacher_title: "তাজউইদ বিশেষজ্ঞ, ১২ বছরের অভিজ্ঞতা",
    rating: 4.9,
    students_count: 180,
    gradient: "linear-gradient(135deg,#075e46,#0a8a63)",
    outcomes: [
      "আরবি হরফের সঠিক মাখরাজ ও উচ্চারণ",
      "নূন সাকিন, মীম সাকিন ও মাদ্দের নিয়ম",
      "ওয়াকফ ও ইবতিদার সঠিক প্রয়োগ",
      "সূরা ফাতিহা থেকে নির্বাচিত সূরার সহীহ তিলাওয়াত",
      "প্রতিদিনের তিলাওয়াতে আত্মবিশ্বাস",
    ],
    lessons: [
      { id: 1, title: "পরিচিতি ও তাজউইদের গুরুত্ব", duration: "১৫ মিনিট", is_free: true },
      { id: 2, title: "আরবি হরফ ও মাখরাজ পরিচিতি", duration: "২৫ মিনিট", is_free: true },
      { id: 3, title: "হরকত, তানউইন ও সাকিন", duration: "৩০ মিনিট" },
      { id: 4, title: "নূন সাকিন ও তানউইনের নিয়ম", duration: "৩৫ মিনিট" },
      { id: 5, title: "মীম সাকিনের নিয়ম", duration: "৩০ মিনিট" },
      { id: 6, title: "মাদ্দের প্রকারভেদ", duration: "৪০ মিনিট" },
      { id: 7, title: "ওয়াকফ ও ইবতিদা", duration: "৩০ মিনিট" },
      { id: 8, title: "সূরা ফাতিহার সহীহ তিলাওয়াত অনুশীলন", duration: "৪৫ মিনিট" },
    ],
  },
  {
    slug: "quran-hifz-program",
    title: "কোরআন হিফজ প্রোগ্রাম",
    subtitle: "পরিকল্পিত পদ্ধতিতে পুরো কোরআন মুখস্থ",
    description:
      "অভিজ্ঞ হাফেজ শিক্ষকের তত্ত্বাবধানে প্রতিদিনের সবক, সাত সবক ও আমুখতা পদ্ধতিতে ধারাবাহিকভাবে কোরআন হিফজ করুন। প্রতিটি শিক্ষার্থীর জন্য আলাদা পরিকল্পনা ও নিয়মিত মূল্যায়ন থাকবে।",
    price: 4500,
    old_price: 7000,
    level: "মধ্যম",
    category: "হিফজ",
    lessons_count: 120,
    videos_count: 120,
    duration_hours: 90,
    teacher_name: "হাফেজ কারী মুহাম্মদ ইমরান",
    teacher_title: "হাফেজ ও কারী, ১০ বছরের অভিজ্ঞতা",
    rating: 5.0,
    students_count: 95,
    gradient: "linear-gradient(135deg,#063f31,#075e46)",
    outcomes: [
      "প্রতিদিনের সবক ও আমুখতার নিয়মিত রুটিন",
      "শক্তিশালী মুখস্থ ও ভুলে যাওয়া রোধের কৌশল",
      "তাজউইদসহ সহীহ হিফজ",
      "সাপ্তাহিক ও মাসিক মূল্যায়ন",
      "অভিভাবকের জন্য অগ্রগতি রিপোর্ট",
    ],
    lessons: [
      { id: 1, title: "হিফজের প্রস্তুতি ও নিয়ত", duration: "২০ মিনিট", is_free: true },
      { id: 2, title: "সবক, সাত সবক ও আমুখতা পদ্ধতি", duration: "৩০ মিনিট", is_free: true },
      { id: 3, title: "আমপারা হিফজ শুরু", duration: "৪৫ মিনিট" },
      { id: 4, title: "মুখস্থ শক্ত করার কৌশল", duration: "৩৫ মিনিট" },
      { id: 5, title: "দৈনিক তিলাওয়াত ও পুনরাবৃত্তি", duration: "৪০ মিনিট" },
      { id: 6, title: "মাসিক মূল্যায়ন ও পরিকল্পনা", duration: "৩০ মিনিট" },
    ],
  },
  {
    slug: "noorani-qaida-kids",
    title: "শিশুদের নূরানী কায়দা",
    subtitle: "ছোট্ট সোনামণিদের জন্য আনন্দময় শুরু",
    description:
      "৪–১০ বছর বয়সী শিশুদের জন্য মজার ও সহজ পদ্ধতিতে আরবি হরফ, কায়দা ও ছোট সূরা শেখানো হয়। ধৈর্যশীল শিক্ষক, রঙিন উপকরণ ও নিয়মিত অভিভাবক আপডেটসহ সম্পূর্ণ শিশুবান্ধব পরিবেশ।",
    price: 1500,
    old_price: 2500,
    level: "শিশু (৪–১০ বছর)",
    category: "শিশু শিক্ষা",
    lessons_count: 36,
    videos_count: 36,
    duration_hours: 24,
    teacher_name: "উস্তাযা ফাতিমা আক্তার",
    teacher_title: "শিশু শিক্ষা বিশেষজ্ঞ, ৮ বছরের অভিজ্ঞতা",
    rating: 4.9,
    students_count: 210,
    gradient: "linear-gradient(135deg,#0a8a63,#12b981)",
    outcomes: [
      "আরবি হরফ চেনা ও সঠিক উচ্চারণ",
      "নূরানী কায়দা সম্পূর্ণ শেষ করা",
      "ছোট ছোট সূরা মুখস্থ",
      "দৈনন্দিন দোয়া ও আদব-আখলাক",
      "কোরআন পড়ার ভিত্তি তৈরি",
    ],
    lessons: [
      { id: 1, title: "আরবি হরফ পরিচিতি (আলিফ–যা)", duration: "২০ মিনিট", is_free: true },
      { id: 2, title: "হরফের বিভিন্ন রূপ", duration: "২৫ মিনিট", is_free: true },
      { id: 3, title: "হরকত দিয়ে পড়া শেখা", duration: "৩০ মিনিট" },
      { id: 4, title: "তানউইন ও জযম", duration: "৩০ মিনিট" },
      { id: 5, title: "ছোট সূরা মুখস্থ: সূরা ইখলাস", duration: "২৫ মিনিট" },
      { id: 6, title: "দৈনন্দিন দোয়া শিক্ষা", duration: "২০ মিনিট" },
    ],
  },
  {
    slug: "islamic-studies",
    title: "ইসলামিক স্টাডিজ",
    subtitle: "আকীদা, ফিকহ, সীরাত ও আখলাকের পূর্ণাঙ্গ কোর্স",
    description:
      "আকীদা, নামাজ-রোজার মাসআলা, সীরাতে নববী (সা.) ও ইসলামী আখলাক নিয়ে সাজানো পূর্ণাঙ্গ কোর্স। দৈনন্দিন জীবনে ইসলামকে সঠিকভাবে জানা ও আমল করার জন্য আদর্শ।",
    price: 2000,
    old_price: 3500,
    level: "সকল স্তর",
    category: "ইসলামিক শিক্ষা",
    lessons_count: 48,
    videos_count: 48,
    duration_hours: 36,
    teacher_name: "মাওলানা মুফতি সাইফুল ইসলাম",
    teacher_title: "আলেম ও মুফতি, ১৫ বছরের অভিজ্ঞতা",
    rating: 4.8,
    students_count: 140,
    gradient: "linear-gradient(135deg,#075e46,#0d9488)",
    outcomes: [
      "বিশুদ্ধ আকীদার মৌলিক জ্ঞান",
      "নামাজ, রোজা, যাকাতের প্রয়োজনীয় মাসআলা",
      "রাসূলুল্লাহ (সা.)-এর সীরাত থেকে শিক্ষা",
      "ইসলামী আখলাক ও চরিত্র গঠন",
      "প্রশ্নোত্তর পর্বে সরাসরি সমাধান",
    ],
    lessons: [
      { id: 1, title: "ইসলামের মৌলিক পরিচিতি", duration: "২৫ মিনিট", is_free: true },
      { id: 2, title: "ঈমান ও আকীদা", duration: "৩৫ মিনিট", is_free: true },
      { id: 3, title: "পবিত্রতা ও অজুর মাসআলা", duration: "৩০ মিনিট" },
      { id: 4, title: "নামাজের ফরজ, ওয়াজিব ও সুন্নত", duration: "৪৫ মিনিট" },
      { id: 5, title: "রোজা ও যাকাতের বিধান", duration: "৪০ মিনিট" },
      { id: 6, title: "সীরাতে নববী (সা.): মক্কী জীবন", duration: "৫০ মিনিট" },
    ],
  },
];

export const FALLBACK_TEACHERS: BqTeacher[] = [
  {
    name: "হাফেজ মাওলানা আব্দুল্লাহ আল মামুন",
    title: "তাজউইদ বিশেষজ্ঞ",
    bio: "কওমি মাদরাসা থেকে দাওরায়ে হাদীস সম্পন্ন। দেশ-বিদেশের শত শত শিক্ষার্থীকে সহীহ তিলাওয়াত শিখিয়েছেন।",
    experience: "১২ বছরের অভিজ্ঞতা",
    students: "১৮০+ শিক্ষার্থী",
    initials: "আ",
  },
  {
    name: "হাফেজ কারী মুহাম্মদ ইমরান",
    title: "হিফজ বিভাগ প্রধান",
    bio: "মাত্র ৯ বছর বয়সে হিফজ সম্পন্ন। পরিকল্পিত পদ্ধতিতে শিশু ও বড়দের হিফজ করানোয় বিশেষ পারদর্শী।",
    experience: "১০ বছরের অভিজ্ঞতা",
    students: "৯৫+ শিক্ষার্থী",
    initials: "ই",
  },
  {
    name: "উস্তাযা ফাতিমা আক্তার",
    title: "শিশু শিক্ষা বিশেষজ্ঞ",
    bio: "শিশুদের মনোবিজ্ঞান বুঝে আনন্দময় পরিবেশে কায়দা ও কোরআন শেখান। অভিভাবকদের কাছে অত্যন্ত প্রিয় শিক্ষক।",
    experience: "৮ বছরের অভিজ্ঞতা",
    students: "২১০+ শিক্ষার্থী",
    initials: "ফ",
  },
];

export const BQ_COURSE_SLUGS: string[] = FALLBACK_COURSES.map((c) => c.slug);

/* --------------------------------- helpers -------------------------------- */

export function formatPrice(amount: number): string {
  return `৳${amount.toLocaleString("en-US")}`;
}

export function getToken(): string | null {
  if (typeof window === "undefined") return null;
  try {
    return window.localStorage.getItem(BQ_TOKEN_KEY);
  } catch {
    return null;
  }
}

export function setToken(token: string): void {
  try {
    window.localStorage.setItem(BQ_TOKEN_KEY, token);
  } catch {
    /* storage unavailable */
  }
}

export function clearToken(): void {
  try {
    window.localStorage.removeItem(BQ_TOKEN_KEY);
    window.localStorage.removeItem(BQ_USER_KEY);
  } catch {
    /* storage unavailable */
  }
}

function isRecord(value: unknown): value is Record<string, unknown> {
  return typeof value === "object" && value !== null && !Array.isArray(value);
}

/** Unwrap common Laravel response shapes: [...], {data:[...]}, {courses:[...]}. */
export function unwrapList<T>(payload: unknown, keys: string[]): T[] {
  if (Array.isArray(payload)) return payload as T[];
  if (isRecord(payload)) {
    for (const key of keys) {
      const value = payload[key];
      if (Array.isArray(value)) return value as T[];
      if (isRecord(value) && Array.isArray(value.data)) return value.data as T[];
    }
    if (Array.isArray(payload.data)) return payload.data as T[];
  }
  return [];
}

export function unwrapObject<T>(payload: unknown, keys: string[]): T | null {
  if (isRecord(payload)) {
    for (const key of keys) {
      const value = payload[key];
      if (isRecord(value)) return value as T;
    }
    if (isRecord(payload.data)) return payload.data as T;
    return payload as T;
  }
  return null;
}

export function extractToken(payload: unknown): string | null {
  if (!isRecord(payload)) return null;
  const direct = payload.token ?? payload.access_token;
  if (typeof direct === "string" && direct.length > 0) return direct;
  if (isRecord(payload.data)) return extractToken(payload.data);
  return null;
}

export function extractMessage(payload: unknown): string | null {
  if (!isRecord(payload)) return null;
  if (typeof payload.message === "string") return payload.message;
  if (isRecord(payload.errors)) {
    const first = Object.values(payload.errors)[0];
    if (Array.isArray(first) && typeof first[0] === "string") return first[0];
    if (typeof first === "string") return first;
  }
  return null;
}

export class BqApiError extends Error {
  status: number;
  constructor(message: string, status: number) {
    super(message);
    this.name = "BqApiError";
    this.status = status;
  }
}

async function bqFetch(path: string, init: RequestInit): Promise<unknown> {
  const token = getToken();
  const headers: Record<string, string> = {
    Accept: "application/json",
    ...(init.body ? { "Content-Type": "application/json" } : {}),
    ...(token ? { Authorization: `Bearer ${token}` } : {}),
  };
  let res: Response;
  try {
    res = await fetch(`${BQ_API_BASE}${path}`, { ...init, headers });
  } catch {
    throw new BqApiError("সার্ভারের সাথে সংযোগ করা যাচ্ছে না। ইন্টারনেট সংযোগ পরীক্ষা করে আবার চেষ্টা করুন।", 0);
  }
  let payload: unknown = null;
  try {
    payload = await res.json();
  } catch {
    payload = null;
  }
  if (!res.ok) {
    throw new BqApiError(
      extractMessage(payload) ?? "কিছু একটা ভুল হয়েছে। আবার চেষ্টা করুন।",
      res.status,
    );
  }
  return payload;
}

export function apiGet(path: string): Promise<unknown> {
  return bqFetch(path, { method: "GET" });
}

export function apiPost(path: string, body: Record<string, unknown>): Promise<unknown> {
  return bqFetch(path, { method: "POST", body: JSON.stringify(body) });
}

/* ------------------------------ data loaders ------------------------------ */

const BN_TO_EN: Record<string, string> = {
  "০": "0", "১": "1", "২": "2", "৩": "3", "৪": "4",
  "৫": "5", "৬": "6", "৭": "7", "৮": "8", "৯": "9",
};

export function courseHoursLabel(course: BqCourse): string {
  if (course.total_hours_label) return course.total_hours_label;
  if (course.duration_hours) return `${course.duration_hours} ঘণ্টা`;
  return "লাইভ ক্লাস";
}

export function lessonDurationLabel(lesson: BqLesson): string {
  if (lesson.duration) return lesson.duration;
  if (lesson.duration_min) return `${lesson.duration_min} মিনিট`;
  return "";
}

function normalizeCourse(raw: BqCourse, index: number): BqCourse {
  const fallback = FALLBACK_COURSES.find((c) => c.slug === raw.slug) ?? FALLBACK_COURSES[index % FALLBACK_COURSES.length];
  const hoursFromLabel = raw.total_hours_label
    ? Number(raw.total_hours_label.replace(/[০-৯]/g, (d) => BN_TO_EN[d]).replace(/[^0-9.]/g, ""))
    : NaN;
  return {
    ...fallback,
    ...raw,
    title: raw.title ?? raw.title_bn ?? fallback?.title ?? "",
    subtitle: raw.subtitle ?? fallback?.subtitle,
    description: raw.description ?? fallback?.description,
    category: raw.category ?? fallback?.category,
    level: raw.level ?? fallback?.level,
    teacher_name: raw.teacher?.name ?? raw.teacher_name ?? fallback?.teacher_name,
    teacher_title: raw.teacher?.title ?? raw.teacher_title ?? fallback?.teacher_title,
    students_count: raw.students_count ?? raw.enrollments_count ?? fallback?.students_count,
    duration_hours:
      raw.duration_hours ??
      (Number.isFinite(hoursFromLabel) && hoursFromLabel > 0 ? hoursFromLabel : fallback?.duration_hours),
    price: Number(raw.price ?? fallback?.price ?? 0),
    lessons_count: raw.lessons_count ?? raw.videos_count ?? fallback?.lessons_count,
    videos_count: raw.videos_count ?? raw.lessons_count ?? fallback?.videos_count,
    gradient: raw.gradient ?? fallback?.gradient,
    lessons: raw.lessons && raw.lessons.length > 0 ? raw.lessons : fallback?.lessons,
    outcomes:
      raw.outcomes && raw.outcomes.length > 0
        ? raw.outcomes
        : raw.features && raw.features.length > 0
          ? raw.features
          : fallback?.outcomes,
  };
}

export async function fetchCourses(): Promise<BqCourse[]> {
  try {
    const payload = await apiGet("/api/quran-academy/courses");
    const list = unwrapList<BqCourse>(payload, ["courses"]);
    if (list.length === 0) return FALLBACK_COURSES;
    return list.map((c, i) => normalizeCourse(c, i));
  } catch {
    return FALLBACK_COURSES;
  }
}

export async function fetchCourse(slug: string): Promise<BqCourse | null> {
  const fallback = FALLBACK_COURSES.find((c) => c.slug === slug) ?? null;
  try {
    const payload = await apiGet(`/api/quran-academy/courses/${encodeURIComponent(slug)}`);
    const course = unwrapObject<BqCourse>(payload, ["course"]);
    if (!course || !course.slug) return fallback;
    return normalizeCourse(course, 0);
  } catch {
    return fallback;
  }
}

export async function fetchTeachers(): Promise<BqTeacher[]> {
  try {
    const payload = await apiGet("/api/quran-academy/teachers");
    const list = unwrapList<BqTeacher>(payload, ["teachers"]);
    if (list.length === 0) return FALLBACK_TEACHERS;
    return list.map((t) => ({
      ...t,
      title: t.title ?? "কোরআন শিক্ষক",
      experience: t.experience ?? t.expertise,
      initials: t.initials ?? (t.name ? t.name.charAt(0) : "শ"),
    }));
  } catch {
    return FALLBACK_TEACHERS;
  }
}
