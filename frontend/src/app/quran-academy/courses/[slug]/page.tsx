import type { Metadata } from "next";
import { BQ_COURSE_SLUGS, FALLBACK_COURSES } from "@/lib/quran-academy";
import CourseDetail from "./course-detail";

export function generateStaticParams(): Array<{ slug: string }> {
  return BQ_COURSE_SLUGS.map((slug) => ({ slug }));
}

export async function generateMetadata({
  params,
}: {
  params: Promise<{ slug: string }>;
}): Promise<Metadata> {
  const { slug } = await params;
  const course = FALLBACK_COURSES.find((c) => c.slug === slug);
  return {
    title: course
      ? `${course.title} | কুরআন একাডেমি`
      : "কোর্সের বিস্তারিত | কুরআন একাডেমি",
    description:
      course?.description ??
      "কুরআন একাডেমিের অনলাইন কোর্সের বিস্তারিত তথ্য, কারিকুলাম ও ভর্তির নিয়ম।",
  };
}

export default async function CoursePage({
  params,
}: {
  params: Promise<{ slug: string }>;
}) {
  const { slug } = await params;
  return <CourseDetail slug={slug} />;
}
