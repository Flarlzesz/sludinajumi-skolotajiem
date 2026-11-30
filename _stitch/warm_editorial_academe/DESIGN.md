---
name: Warm Editorial Academe
colors:
  surface: '#fcf9f4'
  surface-dim: '#dcdad5'
  surface-bright: '#fcf9f4'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f6f3ee'
  surface-container: '#f0ede9'
  surface-container-high: '#ebe8e3'
  surface-container-highest: '#e5e2dd'
  on-surface: '#1c1c19'
  on-surface-variant: '#45464e'
  inverse-surface: '#31302d'
  inverse-on-surface: '#f3f0eb'
  outline: '#76777f'
  outline-variant: '#c6c6cf'
  surface-tint: '#525d80'
  primary: '#081534'
  on-primary: '#ffffff'
  primary-container: '#1e2a4a'
  on-primary-container: '#8691b7'
  inverse-primary: '#bac5ee'
  secondary: '#39684d'
  on-secondary: '#ffffff'
  secondary-container: '#b9ebca'
  on-secondary-container: '#3e6c51'
  tertiary: '#350400'
  on-tertiary: '#ffffff'
  tertiary-container: '#5a0d00'
  on-tertiary-container: '#ed6b4d'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dae2ff'
  primary-fixed-dim: '#bac5ee'
  on-primary-fixed: '#0d1a39'
  on-primary-fixed-variant: '#3a4667'
  secondary-fixed: '#bbeecc'
  secondary-fixed-dim: '#a0d2b1'
  on-secondary-fixed: '#002111'
  on-secondary-fixed-variant: '#214f37'
  tertiary-fixed: '#ffdad2'
  tertiary-fixed-dim: '#ffb4a3'
  on-tertiary-fixed: '#3d0600'
  on-tertiary-fixed-variant: '#87210a'
  background: '#fcf9f4'
  on-background: '#1c1c19'
  surface-variant: '#e5e2dd'
typography:
  headline-xl:
    fontFamily: Lora
    fontSize: 48px
    fontWeight: '600'
    lineHeight: 56px
    letterSpacing: -0.02em
  headline-xl-mobile:
    fontFamily: Lora
    fontSize: 32px
    fontWeight: '600'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-lg:
    fontFamily: Lora
    fontSize: 36px
    fontWeight: '600'
    lineHeight: 44px
    letterSpacing: -0.015em
  headline-lg-mobile:
    fontFamily: Lora
    fontSize: 26px
    fontWeight: '600'
    lineHeight: 34px
  headline-md:
    fontFamily: Lora
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  headline-sm:
    fontFamily: Lora
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  title-md:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '600'
    lineHeight: 26px
  title-sm:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '600'
    lineHeight: 24px
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Inter
    fontSize: 15px
    fontWeight: '400'
    lineHeight: 24px
  body-sm:
    fontFamily: Inter
    fontSize: 13px
    fontWeight: '400'
    lineHeight: 20px
  label-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '500'
    lineHeight: 20px
  label-sm:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
    letterSpacing: 0.02em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  gutter: 1.5rem
  gutter-mobile: 1rem
  margin: 2.5rem
  margin-mobile: 1.25rem
  space-xs: 0.25rem
  space-sm: 0.5rem
  space-md: 1rem
  space-lg: 1.5rem
  space-xl: 2.5rem
---

## Brand & Style
The design system establishes a warm, academic, and reassuring atmosphere tailored to private education and mentorship. Balancing scholarly tradition with the clarity of a modern digital marketplace, it evokes the quiet comfort of a bright sunlit study hall rather than a clinical administrative dashboard. 

The aesthetic synthesizes warm editorial restraint with soft contemporary UI patterns. It prioritizes psychological safety and human encouragement for parents, adult learners, and students seeking vetted guidance across mathematics, languages, arts, and technology. Tactile warmth is achieved through organic cream foundations, grounded deep ink text, and tactile card surfaces paired with airy, generous line heights.

## Colors
The palette balances institutional trust with warm vitality:

- **Primary (`#1E2A4A` - Deep Ink Blue):** The anchor for all structural typography, primary buttons, and navigational weight. Conveys authority and focus.
- **Secondary (`#6E9E80` - Sage Green):** Used for verified badges, successful bookings, subject markers (languages/music), and calm supportive states.
- **Tertiary (`#E8674A` - Warm Coral):** Reserved for high-value calls to action, urgent availability alerts, trial lesson prompts, and interactive highlights.
- **Highlight (`#F2C14E` - Soft Mustard):** Dedicated to reviews, ratings, featured tutor ribbons, and spotlight badges.
- **Surface & Foundation:**
  - Base Canvas: `#FAF7F2` (Warm Cream).
  - Surface Containers / Cards: `#FFFFFF` (Pure White).
  - Subtle Dividing Lines: `#ECE6DC` (Soft Sandstone border).
  - Body & Auxiliary Typography: `#1E2A4A` (Primary ink), `#6B7280` (Muted caption/secondary text).

## Typography
Headlines utilize Lora to deliver literary polish and warmth, rendered with optical precision and robust support for Latvian diacritical glyphs (`ā`, `ē`, `ī`, `ū`, `č`, `ģ`, `ķ`, `ļ`, `ņ`, `š`, `ž`). Its softly bracketed serifs provide human warmth to subject titles, tutor statements, and hero copy.

Body copy, functional controls, schedules, and numerical rate tags rely on Inter. Inter provides structural neutrality, legible tabular digits for lesson rates (`€/h`), and clarity across small mobile viewports.

## Layout & Spacing
The layout follows a 12-column responsive fluid grid maxing out at 1280px to preserve editorial readability and prevent profile cards from over-stretching:

- **Desktop (1024px+):** 12 columns, 24px gutters, 40px outer margins. Search filters sit docked in a 3-column sticky panel, while listing cards occupy the remaining 9 columns.
- **Tablet (768px - 1023px):** 8 columns, 20px gutters, 32px margins. Filter panels collapse into an expandable top drawer.
- **Mobile (< 768px):** 4 columns, 16px gutters, 20px margins. Tutor cards stack into single-column horizontal layouts with dedicated tap zones.

Component padding adheres strictly to the vertical scale, allowing generous internal padding inside listing containers to preserve the open, friendly campus atmosphere.

## Elevation & Depth
Depth is created through organic stacking rather than intense lighting contrasts:

- **Flat Foundation:** Canvas rests at `#FAF7F2`.
- **Resting Layer (Cards & Surfaces):** Pure White (`#FFFFFF`) bound by a 1px border of `#ECE6DC`. A gentle, deep-tinted shadow is applied: `0px 2px 8px -2px rgba(30, 42, 74, 0.05), 0px 1px 3px 0px rgba(30, 42, 74, 0.03)`.
- **Interactive Hover Layer:** Tutor profile cards lift slightly on hover: `0px 8px 24px -4px rgba(30, 42, 74, 0.08), 0px 2px 6px -1px rgba(30, 42, 74, 0.04)` with border transitioning to `rgba(30, 42, 74, 0.12)`.
- **Overlays & Dialogs:** Filter modals, scheduling flyouts, and video-introduction popovers use `0px 16px 36px -8px rgba(30, 42, 74, 0.14)` over a backdrop tint of `rgba(30, 42, 74, 0.35)` with a 4px blur.

## Shapes
The design system pairs two geometry families to balance structure with soft approachability:

- **Structural Surfaces & Cards:** Standardized with `rounded-lg` (16px / 1rem) corner radiuses, giving tutor cards, review blocks, and schedule sheets a gentle, book-jacket profile.
- **Interactive Controls & Tags:** Elements built for direct tapping—such as primary action buttons, filter chips, category tags, and status badges—feature fully rounded pill contours (`border-radius: 9999px`).
- **Media & Avatars:** Tutor portrait frames apply a soft 16px radius, while circular micro-avatars maintain 9999px.

## Components

### Buttons
- **Primary:** Background `#1E2A4A`, text `#FFFFFF`, pill shape (`9999px`), horizontal padding `space-lg`, height `48px`. Hover shifts to `#2A3A64`.
- **Accent (Book Lesson / Trial):** Background `#E8674A`, text `#FFFFFF`, pill shape. Hover shifts to `#D6563A`.
- **Secondary / Ghost:** Transparent background, 1px border `#ECE6DC`, text `#1E2A4A`. Hover shifts surface to `#FFFFFF` with ink text emphasis.

### Chips & Filter Pills
- Fully rounded (`9999px`), 36px height, font `label-md`.
- **Inactive:** `#FFFFFF` background, `#ECE6DC` border, `#1E2A4A` text.
- **Active:** `#1E2A4A` background, `#FFFFFF` text.
- **Subject-Specific Tags:** Soft pastel tint surfaces (`#6E9E80` at 12% opacity with `#2D543C` text for languages; `#F2C14E` at 20% opacity with `#5C4400` text for exam prep).

### Input Fields & Search
- Background `#FFFFFF`, 1px border `#ECE6DC`, `rounded-md` (8px) or pill (`9999px` for universal search bars).
- Height `48px`, text `#1E2A4A`, placeholder `#6B7280`.
- Focus state: border color `#1E2A4A` with 3px concentric ring of `rgba(30, 42, 74, 0.1)`. No harsh drop shadows.

### Checkboxes & Radio Buttons
- Radios are circular; checkboxes use a subtle 4px rounded corner.
- Checked state: background `#1E2A4A`, border `#1E2A4A`, pure white checkmark/dot.
- Unchecked: `#FFFFFF` surface with `#ECE6DC` border.

### Tutor Listing Cards
- Surface `#FFFFFF`, border 1px `#ECE6DC`, radius 16px, padding `space-lg`.
- Layout: 80px rounded avatar, tutor name in `headline-sm`, subject chips directly below, hourly rate emphasized in bold tabular numbers, and a clear pill CTA button.
- Star ratings render in `#F2C14E` accompanied by review counts in `#6B7280`.

### Iconography
- Thin, human line icons (1.5px stroke width) aligned to Lucide conventions. Stroke color matches adjacent typography (`#1E2A4A` or `#6B7280`).