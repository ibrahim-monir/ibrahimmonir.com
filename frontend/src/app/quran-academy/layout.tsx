import type { Metadata } from "next";
import Link from "next/link";
import type { ReactNode } from "react";
import "./bq.css";
import BqHeader from "./header";
import { BqLogoMark, IconMail, IconPhone } from "./components";

export const metadata: Metadata = {
  title: "কুরআন একাডেমি | Quran Academy — অনলাইনে কোরআন শিক্ষা",
  description:
    "সহজে এবং সঠিকভাবে কোরআন শিখুন। অভিজ্ঞ শিক্ষকের তত্ত্বাবধানে অনলাইন লাইভ ক্লাসে তিলাওয়াত, তাজউইদ, হিফজ, শিশুদের নূরানী কায়দা ও ইসলামিক স্টাডিজ কোর্স।",
  openGraph: {
    title: "কুরআন একাডেমি | Quran Academy",
    description: "সহজে এবং সঠিকভাবে কোরআন শিখুন — অনলাইন লাইভ ক্লাস, অভিজ্ঞ শিক্ষক, সকল বয়সের জন্য।",
    images: ["/quran-academy/banner.svg"],
  },
};

export default function QuranAcademyLayout({ children }: { children: ReactNode }) {
  return (
    <div className="bq-root">
      <BqHeader />
      <main>{children}</main>
      <footer className="bq-footer" id="contact">
        <div className="bq-container">
          <div className="bq-footer-grid">
            <div>
              <Link href="/quran-academy" className="bq-brand" aria-label="কুরআন একাডেমি হোম">
                <BqLogoMark className="bq-brand-logo" />
                <span className="bq-brand-text">
                  <span className="bq-brand-name">কুরআন একাডেমি</span>
                  <span className="bq-brand-tag">QURAN ACADEMY</span>
                </span>
              </Link>
              <p className="bq-footer-about">
                বিশ্বের যেকোনো প্রান্ত থেকে ঘরে বসেই অভিজ্ঞ শিক্ষকের তত্ত্বাবধানে সহীহভাবে কোরআন
                শেখার নির্ভরযোগ্য অনলাইন প্রতিষ্ঠান।
              </p>
            </div>

            <div>
              <h4>কোর্সসমূহ</h4>
              <ul className="bq-footer-links">
                <li><Link href="/quran-academy/courses/quran-tilawat-tajwid">কোরআন তিলাওয়াত ও তাজউইদ</Link></li>
                <li><Link href="/quran-academy/courses/quran-hifz-program">কোরআন হিফজ প্রোগ্রাম</Link></li>
                <li><Link href="/quran-academy/courses/noorani-qaida-kids">শিশুদের নূরানী কায়দা</Link></li>
                <li><Link href="/quran-academy/courses/islamic-studies">ইসলামিক স্টাডিজ</Link></li>
              </ul>
            </div>

            <div>
              <h4>দ্রুত লিংক</h4>
              <ul className="bq-footer-links">
                <li><Link href="/quran-academy">হোম</Link></li>
                <li><Link href="/quran-academy#courses">সকল কোর্স</Link></li>
                <li><Link href="/quran-academy#teachers">আমাদের শিক্ষক</Link></li>
                <li><Link href="/quran-academy/enroll">ভর্তি হোন</Link></li>
                <li><Link href="/quran-academy/login">লগইন</Link></li>
              </ul>
            </div>

            <div>
              <h4>যোগাযোগ</h4>
              <ul className="bq-footer-links bq-footer-contact">
                <li>
                  <IconMail />
                  <span>ভর্তি ও তথ্যের জন্য অনলাইন ভর্তি ফর্মটি পূরণ করুন — আমরাই যোগাযোগ করব।</span>
                </li>
                <li>
                  <IconPhone />
                  <span>ফ্রি ডেমো ক্লাসের জন্য ভর্তি ফর্মটি পূরণ করুন, আমরাই যোগাযোগ করব ইনশাআল্লাহ।</span>
                </li>
              </ul>
            </div>
          </div>

          <div className="bq-footer-bottom">
            <span>© {new Date().getFullYear()} কুরআন একাডেমি (Quran Academy)। সর্বস্বত্ব সংরক্ষিত।</span>
            <span>আল্লাহ আমাদের সবাইকে কোরআনের আলোয় জীবন গড়ার তাওফীক দান করুন। আমীন।</span>
          </div>
        </div>
      </footer>
    </div>
  );
}
