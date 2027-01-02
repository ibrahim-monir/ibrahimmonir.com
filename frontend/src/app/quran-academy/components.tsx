/**
 * Quran Academy — own inline SVG illustrations & icons (no copied images).
 */
import type { CSSProperties } from "react";

interface SvgProps {
  className?: string;
  style?: CSSProperties;
}

export function BqLogoMark({ className, style }: SvgProps) {
  return (
    <svg className={className} style={style} viewBox="0 0 240 240" role="img" aria-label="কুরআন একাডেমি লোগো">
      <defs>
        <linearGradient id="bqLogoGreen" x1="0" y1="0" x2="1" y2="1">
          <stop offset="0" stopColor="#075e46" />
          <stop offset="1" stopColor="#063f31" />
        </linearGradient>
        <linearGradient id="bqLogoGold" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0" stopColor="#ffd97a" />
          <stop offset="1" stopColor="#f2b544" />
        </linearGradient>
      </defs>
      <path d="M120 8 C150 38 196 58 196 116 L196 196 Q196 232 160 232 L80 232 Q44 232 44 196 L44 116 C44 58 90 38 120 8 Z" fill="url(#bqLogoGreen)" />
      <path d="M120 24 C146 50 182 68 182 116 L182 194 Q182 218 158 218 L82 218 Q58 218 58 194 L58 116 C58 68 94 50 120 24 Z" fill="none" stroke="url(#bqLogoGold)" strokeWidth="3" />
      <path d="M132 52 a20 20 0 1 0 12 34 a16 16 0 1 1 -12 -34 Z" fill="url(#bqLogoGold)" />
      <circle cx="146" cy="60" r="4" fill="#ffd97a" />
      <path d="M120 118 C104 104 82 100 66 106 L66 176 C82 170 104 174 120 188 C136 174 158 170 174 176 L174 106 C158 100 136 104 120 118 Z" fill="#fff8e7" />
      <path d="M120 118 L120 188" stroke="#e3c98a" strokeWidth="3" />
      <path d="M120 118 C104 104 82 100 66 106 L66 176 C82 170 104 174 120 188 C136 174 158 170 174 176 L174 106 C158 100 136 104 120 118 Z" fill="none" stroke="url(#bqLogoGold)" strokeWidth="3.5" strokeLinejoin="round" />
      <g stroke="#075e46" strokeWidth="3.5" strokeLinecap="round" opacity="0.75">
        <path d="M78 122 C90 118 102 120 110 126" />
        <path d="M78 138 C90 134 102 136 110 142" />
        <path d="M78 154 C90 150 102 152 110 158" />
        <path d="M130 126 C138 120 150 118 162 122" />
        <path d="M130 142 C138 136 150 134 162 138" />
        <path d="M130 158 C138 152 150 150 162 154" />
      </g>
      <path d="M84 204 L156 188 M156 204 L84 188" stroke="url(#bqLogoGold)" strokeWidth="6" strokeLinecap="round" />
    </svg>
  );
}

/** Open Quran on a rehal stand, with mosque dome + lanterns behind. */
export function BqHeroArt({ className, style }: SvgProps) {
  return (
    <svg className={className} style={style} viewBox="0 0 520 440" role="img" aria-label="খোলা কোরআন ও মসজিদের চিত্র">
      <defs>
        <linearGradient id="bqHeroGold" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0" stopColor="#ffd97a" />
          <stop offset="1" stopColor="#f2b544" />
        </linearGradient>
        <linearGradient id="bqHeroPage" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0" stopColor="#fffdf4" />
          <stop offset="1" stopColor="#fdf0d2" />
        </linearGradient>
      </defs>

      {/* arch frame */}
      <path d="M260 14 C330 74 452 104 452 216 L452 400 Q452 428 424 428 L96 428 Q68 428 68 400 L68 216 C68 104 190 74 260 14 Z" fill="#ffffff" fillOpacity="0.06" stroke="#f2b544" strokeOpacity="0.45" strokeWidth="2.5" />
      <path d="M260 36 C322 90 430 118 430 216 L430 394 Q430 406 418 406 L102 406 Q90 406 90 394 L90 216 C90 118 198 90 260 36 Z" fill="none" stroke="#ffffff" strokeOpacity="0.14" strokeWidth="1.5" />

      {/* stars */}
      <g fill="#ffd97a">
        <path d="M150 120 l4 11 11 4 -11 4 -4 11 -4 -11 -11 -4 11 -4 Z" opacity="0.9" />
        <path d="M380 104 l3 9 9 3 -9 3 -3 9 -3 -9 -9 -3 9 -3 Z" opacity="0.8" />
        <path d="M340 168 l2.5 7 7 2.5 -7 2.5 -2.5 7 -2.5 -7 -7 -2.5 7 -2.5 Z" opacity="0.7" />
        <circle cx="186" cy="86" r="3" opacity="0.8" />
        <circle cx="408" cy="180" r="3" opacity="0.7" />
      </g>

      {/* crescent */}
      <path d="M276 66 a26 26 0 1 0 16 44 a20.5 20.5 0 1 1 -16 -44 Z" fill="url(#bqHeroGold)" />

      {/* mosque silhouette */}
      <g fill="#042e23" fillOpacity="0.5">
        <path d="M176 406 L176 322 Q176 288 214 268 Q226 238 238 220 L282 220 Q294 238 306 268 Q344 288 344 322 L344 406 Z" />
        <rect x="128" y="340" width="62" height="66" />
        <rect x="330" y="340" width="62" height="66" />
        <rect x="106" y="252" width="16" height="154" />
        <path d="M98 252 Q114 218 130 252 Z" />
        <rect x="398" y="252" width="16" height="154" />
        <path d="M390 252 Q406 218 422 252 Z" />
      </g>
      <g fill="#f2b544">
        <circle cx="114" cy="216" r="5" />
        <circle cx="406" cy="216" r="5" />
        <path d="M242 406 L242 356 Q242 336 260 326 Q278 336 278 356 L278 406 Z" fillOpacity="0.9" />
        <path d="M148 406 L148 372 Q148 358 159 352 Q170 358 170 372 L170 406 Z" fillOpacity="0.65" />
        <path d="M350 406 L350 372 Q350 358 361 352 Q372 358 372 372 L372 406 Z" fillOpacity="0.65" />
      </g>

      {/* hanging lanterns */}
      <g stroke="#f2b544" strokeWidth="2.5">
        <line x1="128" y1="66" x2="128" y2="118" />
        <line x1="392" y1="66" x2="392" y2="118" />
      </g>
      <g>
        <path d="M128 118 L146 140 L141 186 L115 186 L110 140 Z" fill="#063f31" fillOpacity="0.55" stroke="url(#bqHeroGold)" strokeWidth="3.5" strokeLinejoin="round" />
        <circle cx="128" cy="162" r="11" fill="#ffd97a" />
        <path d="M392 118 L410 140 L405 186 L379 186 L374 140 Z" fill="#063f31" fillOpacity="0.55" stroke="url(#bqHeroGold)" strokeWidth="3.5" strokeLinejoin="round" />
        <circle cx="392" cy="162" r="11" fill="#ffd97a" />
      </g>

      {/* open Quran */}
      <g transform="translate(110,196)">
        <ellipse cx="150" cy="196" rx="132" ry="16" fill="#042e23" fillOpacity="0.35" />
        <path d="M150 34 C116 4 60 -4 14 12 L14 172 C60 156 116 164 150 196 C184 164 240 156 286 172 L286 12 C240 -4 184 4 150 34 Z" fill="url(#bqHeroPage)" />
        <path d="M150 34 L150 196" stroke="#e3c98a" strokeWidth="4" />
        <path d="M150 34 C116 4 60 -4 14 12 L14 172 C60 156 116 164 150 196 C184 164 240 156 286 172 L286 12 C240 -4 184 4 150 34 Z" fill="none" stroke="url(#bqHeroGold)" strokeWidth="5" strokeLinejoin="round" />
        <g stroke="#075e46" strokeWidth="6" strokeLinecap="round" opacity="0.68">
          <path d="M42 48 C74 36 108 40 132 56" />
          <path d="M42 82 C74 70 108 74 132 90" />
          <path d="M42 116 C74 104 108 108 132 124" />
          <path d="M168 56 C192 40 226 36 258 48" />
          <path d="M168 90 C192 74 226 70 258 82" />
          <path d="M168 124 C192 108 226 104 258 116" />
        </g>
        <path d="M150 196 L150 216" stroke="#f2b544" strokeWidth="5" strokeLinecap="round" />
        <path d="M66 232 L234 200 M234 232 L66 200" stroke="url(#bqHeroGold)" strokeWidth="10" strokeLinecap="round" />
      </g>
    </svg>
  );
}

/** Small mosque/book motif used on course card thumbnails. */
export function BqCourseArt({ className, style, variant = 0 }: SvgProps & { variant?: number }) {
  const motifs = [
    // open book
    <g key="book" transform="translate(60,26)">
      <path d="M90 22 C68 2 34 -2 8 8 L8 104 C34 94 68 98 90 118 C112 98 146 94 172 104 L172 8 C146 -2 112 2 90 22 Z" fill="#fff8e7" fillOpacity="0.95" />
      <path d="M90 22 L90 118" stroke="#e3c98a" strokeWidth="3.5" />
      <g stroke="#075e46" strokeWidth="5" strokeLinecap="round" opacity="0.65">
        <path d="M28 34 C48 26 68 29 80 39" />
        <path d="M28 58 C48 50 68 53 80 63" />
        <path d="M100 39 C112 29 132 26 152 34" />
        <path d="M100 63 C112 53 132 50 152 58" />
      </g>
      <path d="M40 134 L140 114 M140 134 L40 114" stroke="#f2b544" strokeWidth="8" strokeLinecap="round" />
    </g>,
    // mosque dome
    <g key="mosque" transform="translate(70,14)">
      <path d="M80 6 a15 15 0 1 0 9 25 a12 12 0 1 1 -9 -25 Z" fill="#ffd97a" />
      <path d="M18 146 L18 92 Q18 62 52 46 Q62 24 80 12 Q98 24 108 46 Q142 62 142 92 L142 146 Z" fill="#ffffff" fillOpacity="0.16" stroke="#ffd97a" strokeWidth="3" />
      <path d="M62 146 L62 106 Q62 88 80 79 Q98 88 98 106 L98 146 Z" fill="#f2b544" />
      <rect x="-26" y="66" width="12" height="80" fill="#ffffff" fillOpacity="0.16" />
      <path d="M-32 66 Q-20 42 -8 66 Z" fill="#ffd97a" />
      <rect x="174" y="66" width="12" height="80" fill="#ffffff" fillOpacity="0.16" />
      <path d="M168 66 Q180 42 192 66 Z" fill="#ffd97a" />
    </g>,
    // lantern
    <g key="lantern" transform="translate(105,8)">
      <line x1="45" y1="0" x2="45" y2="26" stroke="#ffd97a" strokeWidth="3" />
      <path d="M45 26 L82 62 L72 140 L18 140 L8 62 Z" fill="#ffffff" fillOpacity="0.14" stroke="#ffd97a" strokeWidth="3.5" strokeLinejoin="round" />
      <circle cx="45" cy="98" r="24" fill="#ffd97a" />
      <path d="M45 74 a18 18 0 1 0 11 30 a14 14 0 1 1 -11 -30 Z" fill="#075e46" />
      <path d="M30 152 L60 152" stroke="#ffd97a" strokeWidth="5" strokeLinecap="round" />
    </g>,
    // prayer beads / tasbih arc
    <g key="tasbih" transform="translate(60,18)">
      {Array.from({ length: 13 }, (_, i) => {
        const angle = Math.PI * (0.08 + (i / 12) * 0.84);
        const cx = 90 + Math.cos(angle) * 78;
        const cy = 26 + Math.sin(angle) * 88;
        return <circle key={i} cx={cx} cy={cy} r="10" fill={i % 2 === 0 ? "#ffd97a" : "#ffffff"} fillOpacity={i % 2 === 0 ? 1 : 0.85} />;
      })}
      <path d="M90 128 L90 146" stroke="#ffd97a" strokeWidth="4" strokeLinecap="round" />
      <path d="M78 160 Q90 142 102 160 Q96 176 90 182 Q84 176 78 160 Z" fill="#f2b544" />
    </g>,
  ];
  return (
    <svg className={className} style={style} viewBox="0 0 300 170" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
      <defs>
        <pattern id={`bqCardStars-${variant}`} width="60" height="60" patternUnits="userSpaceOnUse">
          <path d="M30 8 L34 21 L47 25 L34 29 L30 42 L26 29 L13 25 L26 21 Z" fill="none" stroke="#ffffff" strokeOpacity="0.14" strokeWidth="1.5" />
        </pattern>
      </defs>
      <rect width="300" height="170" fill={`url(#bqCardStars-${variant})`} />
      <circle cx="268" cy="14" r="70" fill="#f2b544" fillOpacity="0.16" />
      <circle cx="18" cy="162" r="56" fill="#ffffff" fillOpacity="0.08" />
      {motifs[variant % motifs.length]}
    </svg>
  );
}

/* ---------------------------------- icons ---------------------------------- */

function iconProps(className?: string, style?: CSSProperties) {
  return {
    className,
    style,
    viewBox: "0 0 24 24",
    fill: "none",
    stroke: "currentColor",
    strokeWidth: 2.2,
    strokeLinecap: "round" as const,
    strokeLinejoin: "round" as const,
    "aria-hidden": true,
  };
}

export function IconCheck({ className, style }: SvgProps) {
  return (
    <svg {...iconProps(className, style)}>
      <path d="M20 6 9 17l-5-5" />
    </svg>
  );
}

export function IconPlay({ className, style }: SvgProps) {
  return (
    <svg className={className} style={style} viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
      <path d="M8 5.5v13l11-6.5Z" />
    </svg>
  );
}

export function IconClock({ className, style }: SvgProps) {
  return (
    <svg {...iconProps(className, style)}>
      <circle cx="12" cy="12" r="9" />
      <path d="M12 7v5l3 2" />
    </svg>
  );
}

export function IconUsers({ className, style }: SvgProps) {
  return (
    <svg {...iconProps(className, style)}>
      <circle cx="9" cy="8" r="3.5" />
      <path d="M2.5 20c.8-3.4 3.4-5 6.5-5s5.7 1.6 6.5 5" />
      <path d="M16 5.2a3.5 3.5 0 0 1 0 6.3M18.6 15.4c1.6.8 2.6 2.3 2.9 4.6" />
    </svg>
  );
}

export function IconStar({ className, style }: SvgProps) {
  return (
    <svg className={className} style={style} viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
      <path d="m12 2.5 2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.1 1.2-6.5L2.5 9.4l6.6-.9Z" />
    </svg>
  );
}

export function IconChevron({ className, style }: SvgProps) {
  return (
    <svg {...iconProps(className, style)}>
      <path d="m6 9 6 6 6-6" />
    </svg>
  );
}

export function IconBook({ className, style }: SvgProps) {
  return (
    <svg {...iconProps(className, style)}>
      <path d="M12 6c-1.8-1.6-4.4-2-8-1.4v14c3.6-.6 6.2-.2 8 1.4 1.8-1.6 4.4-2 8-1.4v-14c-3.6-.6-6.2-.2-8 1.4Z" />
      <path d="M12 6v14" />
    </svg>
  );
}

export function IconVideo({ className, style }: SvgProps) {
  return (
    <svg {...iconProps(className, style)}>
      <rect x="2.5" y="6" width="13" height="12" rx="2.5" />
      <path d="m15.5 10.5 6-3.5v10l-6-3.5" />
    </svg>
  );
}

export function IconCalendar({ className, style }: SvgProps) {
  return (
    <svg {...iconProps(className, style)}>
      <rect x="3" y="5" width="18" height="16" rx="2.5" />
      <path d="M3 10h18M8 3v4M16 3v4" />
    </svg>
  );
}

export function IconAward({ className, style }: SvgProps) {
  return (
    <svg {...iconProps(className, style)}>
      <circle cx="12" cy="9" r="6" />
      <path d="m8.5 14-2 7 5.5-3 5.5 3-2-7" />
    </svg>
  );
}

export function IconShield({ className, style }: SvgProps) {
  return (
    <svg {...iconProps(className, style)}>
      <path d="M12 3 5 5.8v5.4c0 4.6 3 7.7 7 9.3 4-1.6 7-4.7 7-9.3V5.8Z" />
      <path d="m9 11.5 2.2 2.2L15.5 9.4" />
    </svg>
  );
}

export function IconPhone({ className, style }: SvgProps) {
  return (
    <svg {...iconProps(className, style)}>
      <path d="M5 4h4l1.5 4.5L8 10.5a12 12 0 0 0 5.5 5.5l2-2.5L20 15v4a2 2 0 0 1-2.2 2A17 17 0 0 1 3 6.2 2 2 0 0 1 5 4Z" />
    </svg>
  );
}

export function IconMail({ className, style }: SvgProps) {
  return (
    <svg {...iconProps(className, style)}>
      <rect x="3" y="5" width="18" height="14" rx="2.5" />
      <path d="m3.5 7 8.5 6 8.5-6" />
    </svg>
  );
}

export function IconLogout({ className, style }: SvgProps) {
  return (
    <svg {...iconProps(className, style)}>
      <path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3M10 8l-4 4 4 4M6 12h11" />
    </svg>
  );
}
