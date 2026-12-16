---
name: BPR Kerta Raharja
description: Corporate banking website for a West Java regional government-owned rural bank — Clay.com-inspired layout system on the incumbent teal institutional palette
colors:
  primary-teal: "#003d3d"
  primary-teal-container: "#002b2b"
  primary-teal-900: "oklch(0.15 0.028 195)"
  primary-teal-700: "oklch(0.26 0.048 195)"
  primary-teal-600: "oklch(0.326 0.055 195)"
  primary-teal-100: "oklch(0.93 0.020 195)"
  primary-teal-50: "oklch(0.97 0.010 195)"
  secondary-blue: "#006689"
  secondary-blue-500: "oklch(0.479 0.097 231)"
  footer-accent-blue: "#00a2ed"
  neutral-page: "#f7faf9"
  neutral-surface: "#ffffff"
  neutral-surface-variant: "#f1f5f4"
  neutral-outline: "#d1dada"
  neutral-on-surface: "#0a1a1a"
  neutral-on-background-dark: "#0a1a1a"
typography:
  display:
    fontFamily: "Plus Jakarta Sans, sans-serif"
    fontWeight: 800
    letterSpacing: "-0.02em"
  body:
    fontFamily: "Inter, sans-serif"
    fontWeight: 400
rounded:
  sm: "0.5rem"
  lg: "0.75rem"
  xl: "1rem"
  2xl: "1.5rem"
  3xl: "2.5rem"
  full: "9999px"
spacing:
  section-y: "6rem"
  card-gap: "1.5rem"
components:
  button-primary:
    backgroundColor: "{colors.primary-teal}"
    textColor: "{colors.neutral-surface}"
    rounded: "{rounded.xl}"
    padding: "12px 32px"
  button-primary-hover:
    backgroundColor: "#005371"
  button-secondary:
    backgroundColor: "{colors.neutral-surface}"
    textColor: "{colors.primary-teal-700}"
    border: "1px solid {colors.neutral-outline}"
    rounded: "{rounded.xl}"
    padding: "12px 32px"
  card-product:
    backgroundColor: "{colors.neutral-surface}"
    border: "1px solid {colors.neutral-outline}"
    rounded: "{rounded.2xl}"
    padding: "24px"
---

# Design System: BPR Kerta Raharja — Clay Layout Remake

## Overview

**Creative North Star: "The Trusted State Institution, laid out like a modern SaaS company"**

The brand stays exactly what it was — deep institutional teal, government backing, regulator badges, professional photography — but the *page architecture* is rebuilt on the Clay.com playbook: one consistent centered grid, airy whitespace-first sections, border-first cards instead of shadow-heavy cards, a repeated "eyebrow → big headline → supporting copy" section header pattern, bento grids, zigzag feature rows, marquee trust strips, and a full-width CTA band before the footer.

The Two-World Rule survives the remake: dark teal gradient sections (hero, CTA band, footer) still carry institutional weight; light sections carry transactional content. What changes is the light world — it now sits on a **teal-tinted off-white page background (`#f7faf9`)** instead of flat white, so white cards read as a distinct layer through hairline borders alone, the way Clay layers its cream page and white panels. (A warm cream base was deliberately rejected: it fights the cool teal brand. The tint is derived from `primary-teal-50` so the whole page stays in one temperature.)

Imagery is **professional photography only** — real branches, staff, customers, West Java context. No playful 3D illustration; Clay's illustration slots are filled with photos in heavily rounded frames or with UI-style stat/product panels.

**Key Characteristics:**
- ONE content grid: `max-w-[1200px]` for every section, hero to footer (the old dual-width system is retired)
- Teal-tinted page base `#f7faf9` with white bordered cards as the elevated layer
- Border-first depth: hairline borders at rest, shadow reserved for hover and the sticky nav
- The Clay section-header ritual on every light section: eyebrow chip → display headline → 1–2 sentence supporting copy
- Dark `premium-gradient` retained for hero, pre-footer CTA band, and footer
- Regulator badges (OJK, BI, LPS) as a fixed, non-negotiable trust element — now surfaced twice: hero trust strip + footer

## Colors

Unchanged brand palette; one addition (`neutral-page`) and a rebalanced usage model.

### Primary
- **Deep Institutional Teal** (`#003d3d`, scale `primary-50`…`primary-950` in oklch): primary CTA buttons, active nav state (`text-primary bg-primary/10`), headings on light sections (`text-primary-900`), base of the `premium-gradient` (`#004d4d` → `#002b2b`).

### Secondary
- **Institutional Blue** (`#006689`): hover accent for nav links and text-links ("Lihat semua produk").
- **Footer Link Blue** (`#00a2ed`): dark-footer-only accent for icon strokes and inline links. Never used against light backgrounds.

### Neutral
- **Page Base** (`#f7faf9`) — NEW: the default `<body>`/section background of the light world. A barely-there teal tint that makes white cards legible without shadows.
- **Surface White** (`#ffffff`): cards, nav bar, bento tiles, dropdowns, form panels — the "raised" layer.
- **Ink** (`#0a1a1a`): body text and the footer's near-black background.
- **Hairline** (`#d1dada`): the workhorse of the remake — card borders, section dividers, framed-photo borders, table rules.

### Named Rules
**The Two-World Rule (retained).** Dark gradient sections carry institutional trust signals; light sections carry transactional content. Never mix treatments across worlds.

**The Two-Layer Rule (new).** In the light world there are exactly two surfaces: page base (`#f7faf9`) and white. Anything interactive or contained is white with a hairline border; nothing else introduces a third gray. `neutral-surface-variant` (`#f1f5f4`) is reserved for inset elements *inside* white cards (input fields, code-like panels, table header rows).

## Typography

**Display Font:** Plus Jakarta Sans (300–800) — unchanged
**Body Font:** Inter (300–600) — unchanged

**Character:** identical to the incumbent system. The Clay influence shows in *scale and rhythm*, not typeface: headlines get bigger and copy blocks get shorter.

### Hierarchy
- **Hero Display** (extrabold 800, `text-4xl md:text-5xl lg:text-[56px]`, tracking `-0.02em`, `leading-[1.05]`): homepage hero headline only. Clay-style: one big centered statement, max ~2 lines, `max-w-[840px] mx-auto`.
- **Section Display** (extrabold 800, `text-3xl md:text-[40px]`, tight tracking): section headlines, always preceded by an eyebrow.
- **Eyebrow** (bold 700, `text-[12px] uppercase tracking-[0.12em] text-primary-600`, or the chip variant below): the label above every section headline. This pattern is mandatory on light sections.
- **Title** (bold 700, `text-lg`–`text-xl`): card titles, footer column headings.
- **Body** (regular/medium, `text-sm`–`text-[15px]`, `leading-[1.6]`): paragraphs, card descriptions (2-line clamp on product cards).
- **Label** (bold, `text-[12px]`–`text-[13px]`): chips, button text, table headers.

## Layout

**One grid.** Every section — nav content, hero, features, footer columns — aligns to `max-w-[1200px] px-6`. The old `max-w-7xl` width is retired.

**Section anatomy (the Clay ritual).** Each light section opens with: eyebrow → section display headline (`max-w-[640px]`) → one short supporting paragraph → content block. Headers are left-aligned by default; centered only for the hero and the pre-footer CTA band.

**Vertical rhythm:** `py-24 md:py-28` between sections; `mb-12 md:mb-16` between a section header and its content. Whitespace is the primary separator — section dividers (`border-t border-gray-100`) only where two light sections would otherwise blur together.

**Page skeleton (homepage):**
1. Sticky nav (full-width bar)
2. Dark hero: centered headline stack + dual CTA + hero photo breaking out of the gradient's bottom edge
3. Trust marquee: OJK / BI / LPS / awards / partner logos, auto-scrolling, grayscale-to-color on hover
4. Product bento grid (savings & loans)
5. Zigzag feature rows (2–3 alternating photo/text rows: digital services, branch network, e-form)
6. Stats band (4 counters on one hairline-bordered white panel)
7. News: horizontal scroll row with edge peek
8. Dark CTA band ("Buka rekening hari ini")
9. Dark footer

**Grids:**
- **Bento (products):** `grid-cols-1 md:grid-cols-3` with `gap-6`; the lead product spans 2 columns (`md:col-span-2`) with a larger photo. Remaining cards uniform. One featured cell per bento, never more.
- **Zigzag rows:** `grid md:grid-cols-2 gap-12 items-center`, image order alternating (`md:order-2`). Photo side uses the Framed Photo component.
- **Cards row (news/testimonials):** horizontal scroll (`flex overflow-x-auto snap-x`) with the last card peeking past the container edge — a deliberate Clay device signalling "more".

## Elevation & Depth

**Border-first.** The light world is flat by default: white surface + `border border-gray-100` communicates containment; the tinted page base does the layering. Shadows are an *event*, not a resting state.

### Shadow Vocabulary
- **Nav stick** (`box-shadow: 0 8px 30px rgb(0,0,0,0.06)`): applied to the sticky nav only after scroll (`scrolled` state); at top of page the nav is flat with a hairline bottom border.
- **Card hover** (`shadow-lg` + `-translate-y-1`): the only card shadow. At rest, cards have no shadow.
- **Framed photo** (`shadow-sm`): the one resting shadow allowed, on large zigzag/hero photos, to lift them off the tinted base.
- **Glass on dark** (`.glass-effect`: 5% white fill, 10px blur, 10% white border): unchanged, dark sections only.

### Named Rules
**The Lift-On-Hover Rule (softened).** Interactive cards pair `-translate-y-1` with `shadow-lg` and a border color shift to `border-primary-100`. Image zooms (`scale-105`) only on photo-led cards. The old `shadow-xl`/`scale-110` intensity is retired — Clay motion is quieter.

## Shapes

Rounding stays heavy and universal: `rounded-2xl` on cards and bento tiles, `rounded-3xl` on framed photos and the hero visual, `rounded-xl` on buttons and inputs, `rounded-full` on chips, avatars, badges, social icons. No sharp corners anywhere. Borders are hairline and structural, never decorative emphasis.

## Components

### Navigation (reworked)
- **Style:** full-width sticky bar, Clay-style — `bg-white/90 backdrop-blur-xl border-b border-gray-100`, inner content on the 1200px grid. Logo left, nav links center, CTA cluster right ("Simulasi Kredit" as secondary + "Ajukan Sekarang" as primary).
- **The floating pill bar is retired.**
- Active/hover: `text-primary bg-primary/10` pill highlight on the link itself (no underline bar). Dropdowns: white `rounded-xl border border-gray-100 shadow-lg` cards, fade/scale in.
- **Mobile:** toggle-driven full-sheet menu (Alpine.js `mobileOpen`).

### Buttons
- **Shape:** `rounded-xl` — unchanged from the incumbent system.
- **Primary:** `bg-primary text-white font-bold px-8 py-3`; hover `#005371`.
- **Secondary (reworked):** white with hairline border — `bg-white border border-gray-200 text-primary-700 hover:border-primary-300 hover:bg-primary-50`. The gray-fill secondary is retired; bordered-white reads better on the tinted page base.
- **Focus:** `focus-visible:outline-2 outline-offset-2 outline-primary` on all interactive elements.

### Chips / Eyebrows
- **Chip eyebrow:** `rounded-full bg-primary-50 border border-primary-100 text-primary-600 text-[12px] font-bold px-3 py-1` — doubles as the product-type tag on cards and the section eyebrow.

### Cards / Containers
- **Corner:** `rounded-2xl`
- **Rest state:** `bg-white border border-gray-100`, **no shadow**
- **Hover:** `shadow-lg -translate-y-1 border-primary-100`
- **Padding:** `p-6 md:p-7`; photo-led cards: image top `h-[220px] object-cover`, bento lead cell `h-[280px]`

### Framed Photo (new, signature of light sections)
Large photography presented Clay-style: `rounded-3xl overflow-hidden border border-gray-100 shadow-sm`, `aspect-[4/3]` in zigzag rows, `aspect-[16/9]` as the hero breakout visual. Optionally a floating white stat chip (`glass on photos`: white card, `rounded-xl`, `shadow-lg`, absolute-positioned) overlapping one corner.

### Marquee Trust Strip (new)
Directly under the hero: auto-scrolling logo row (OJK, BI, LPS, awards, partners) with a short lead-in label ("Diawasi dan dijamin oleh"). Logos grayscale at rest, full color on hover; `mask-image` fade at both edges. Duplicate the badges here — this does not replace the footer badges.

### Stats Band (new)
One white `rounded-2xl border border-gray-100` panel spanning the grid, `grid-cols-2 md:grid-cols-4 divide-x divide-gray-100`, each cell: extrabold display number (`text-3xl text-primary-900`) + small label. Numbers count up on scroll-into-view (respect `prefers-reduced-motion`).

### Inputs / Fields
- `rounded-xl border border-gray-200 bg-white` (inside white cards: `bg-[#f1f5f4]` inset variant), consistent focus ring. E-form remains the multi-step flow; each step is a Clay-style numbered row (`01 / 02 / 03`) — numbering is legitimate here because the flow is a real sequence.

### Hero / Dark Sections (signature, retained)
`premium-gradient` (`#004d4d` → `#002b2b`) with blurred color blobs (`blur-[100px]`–`blur-[120px]`). Hero composition is now Clay-centered: eyebrow chip (glass variant) → display headline → subcopy (`max-w-[560px]`) → dual CTA row → full-width framed photo whose bottom half breaks out of the gradient into the light section below (negative margin overlap). The pre-footer CTA band reuses the same gradient with a centered headline + single primary CTA (white button, teal text — the one place the primary button inverts).

## Do's and Don'ts

### Do:
- **Do** open every light section with the eyebrow → headline → copy ritual; it is the remake's most visible Clay inheritance.
- **Do** keep the page base `#f7faf9` and let hairline-bordered white surfaces do the layering — depth through layers, not shadows.
- **Do** keep the `premium-gradient` on exactly three sections: hero, pre-footer CTA band, footer.
- **Do** keep regulator badges (OJK, BI, LPS) and the full legal name in the dark footer, plus the marquee strip under the hero — binding compliance commitment.
- **Do** use only professional photography; where Clay would place an illustration, place a framed photo or a stat/UI panel instead.

### Don't:
- **Don't** reintroduce a second container width — `max-w-[1200px]` everywhere.
- **Don't** give cards resting shadows; shadow is hover-only (framed photos' `shadow-sm` is the sole exception).
- **Don't** use warm cream backgrounds; the Clay layering is achieved with the teal-tinted base, never with beige tones that clash with the brand.
- **Don't** use sharp corners anywhere; minimum `rounded-xl`.
- **Don't** break the Two-World Rule: no glass/gradient treatments in light sections, no bordered-white card pattern inside dark sections.
- **Don't** bring back the floating pill nav or the animated underline bar — the nav is a full-width sticky bar now.