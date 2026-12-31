import type { Metadata } from "next";
import { notFound } from "next/navigation";
import BlogPostClient from "./BlogPostClient";

interface PageProps { params: Promise<{ slug: string }> }

interface Category { id: number; name: string; slug: string }
interface Post {
  id: number; title: string; slug: string;
  content: string | null; excerpt: string | null;
  image: string | null; published_at: string | null;
  created_at: string; views: number;
  category: Category | null;
}

const API      = process.env.NEXT_PUBLIC_API_URL ?? "http://localhost:8000/api";
const STORAGE  = API.replace(/\/api\/?$/, "") + "/storage";

function img(path: string | null) {
  return path ? `${STORAGE}/${path}` : null;
}
function fmtDate(d: string) {
  return new Date(d).toLocaleDateString("en-US", { year: "numeric", month: "short", day: "numeric" });
}
function readTime(html: string | null) {
  if (!html) return "1 min";
  const words = html.replace(/<[^>]+>/g, " ").split(/\s+/).filter(Boolean).length;
  return `${Math.max(1, Math.ceil(words / 200))} min read`;
}

async function getPost(slug: string): Promise<Post | null> {
  try {
    const res = await fetch(`${API}/blog/${slug}`, { next: { revalidate: 60 } });
    if (!res.ok) return null;
    return (await res.json()).post ?? null;
  } catch { return null; }
}

async function getRelated(categorySlug: string | null, excludeSlug: string): Promise<Post[]> {
  try {
    // First try same-category posts
    if (categorySlug) {
      const res = await fetch(`${API}/blog?category=${categorySlug}&per_page=10`, { next: { revalidate: 60 } });
      if (res.ok) {
        const data = await res.json();
        const posts = (data.data ?? []).filter((p: Post) => p.slug !== excludeSlug).slice(0, 3);
        if (posts.length > 0) return posts;
      }
    }
    // Fallback: latest posts from any category
    const res = await fetch(`${API}/blog?per_page=10`, { next: { revalidate: 60 } });
    if (!res.ok) return [];
    const data = await res.json();
    return (data.data ?? []).filter((p: Post) => p.slug !== excludeSlug).slice(0, 3);
  } catch { return []; }
}

async function getRecent(excludeSlug: string): Promise<Post[]> {
  try {
    const res = await fetch(`${API}/blog?per_page=6`, { next: { revalidate: 60 } });
    if (!res.ok) return [];
    const data = await res.json();
    return (data.data ?? []).filter((p: Post) => p.slug !== excludeSlug).slice(0, 5);
  } catch { return []; }
}

// Static export pre-renders exactly the routes this returns -- unlike the
// portal's client-only IDs, every blog slug is known from the API at build
// time, so this is the case static export is actually built for.
export async function generateStaticParams(): Promise<{ slug: string }[]> {
  try {
    const res = await fetch(`${API}/blog?per_page=1000`);
    if (!res.ok) return [];
    const data = await res.json();
    return (data.data ?? []).map((p: Post) => ({ slug: p.slug }));
  } catch {
    return [];
  }
}

export async function generateMetadata({ params }: PageProps): Promise<Metadata> {
  const { slug } = await params;
  const post = await getPost(slug);
  if (!post) return { title: "Not Found" };
  return { title: post.title, description: post.excerpt ?? undefined };
}

export default async function BlogPostPage({ params }: PageProps) {
  const { slug } = await params;
  const [post, recent] = await Promise.all([getPost(slug), getRecent(slug)]);
  if (!post) notFound();
  const related = await getRelated(post.category?.slug ?? null, slug);
  return <BlogPostClient initialPost={post} related={related} recent={recent} />;
}
