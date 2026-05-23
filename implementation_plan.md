# THTCare Landing Page Implementation Plan

We will build a state-of-the-art, premium landing page for **THTCare** focused on dental and oral health education, incorporating all the requested text and elevating it into a highly engaging, interactive, and visually stunning web experience.

## Design Concept & Premium Aesthetics

To deliver on our **Premium Design** guidelines, the landing page will feature:
1. **Harmonious Color Palette**: Deep Medical Teal (`#0d6e6e` / `hsl(180, 79%, 24%)`), Fresh Mint Green (`#2bb673` / `hsl(151, 62%, 44%)`), Clean Pearl White, and subtle Slate/Charcoal for readability.
2. **Glassmorphism**: Frosted glass navigation bars, cards, and interactive modal windows using backdrop-filters.
3. **Micro-Animations**: Custom scroll-driven entrance transitions, hover glows on interactive cards, animated checkmarks, and custom SVG illustrations.
4. **Interactive Dental Self-Screening Simulator (Mekanisme Skrining Mandiri)**: An intuitive, step-by-step interactive questionnaire that allows users to select symptoms and receive an instant, smart preliminary evaluation of their dental and oral health (pointing to potential issues like halitosis, cavities, or tartar) and recommended steps.
5. **Modern Typography**: Using Google Fonts ("Outfit" or "Inter" for headers and body text) to ensure clean, high-end readability.
6. **Responsive Layout**: Perfect viewing experience from small mobile screens to widescreen monitors.

---

## Proposed Files

We will create a self-contained, high-performance frontend application in `c:\xampp\htdocs\THTCareWeb`:

### 1. [NEW] [index.html](file:///c:/xampp/htdocs/THTCareWeb/index.html)
The main structure of the landing page:
- **Navbar**: Clean, responsive header with animated logo, links to sections (Home, Edukasi, Masalah Gigi, Skrining Mandiri), and action buttons.
- **Hero Section**: Visually stunning introduction explaining the pilar fundamental of dental health, challenges in Indonesia (cost, dentist availability), and highlighting the urgence of access, with Call to Action (CTA) buttons to start the self-screening simulator.
- **Edukasi Section (Cara Menjaga Kesehatan)**: Interactive tabs/cards for:
  1. Memilih Sikat Gigi yang Tepat (with visual toothbrush tips)
  2. Melakukan Flossing (with dynamic steps and a custom lacing/thread diagram)
  3. Menggunakan Obat Kumur (with animations highlighting active protection)
- **Masalah Gigi Section (Glossary of Oral Diseases)**: Premium grid showcasing the five conditions (Bau Mulut, Gigi Berlubang, Kanker Lidah, Abses Gigi, Karang Gigi) with beautiful custom icon tags, severity badges, explanations, and preventive tips.
- **Simulator Section (Mekanisme Skrining Mandiri)**: The interactive digital helper letting users select their symptoms and see an instant risk assessment report.
- **Footer**: Professional, trusted healthcare footer with site map, info, and copyright.

### 2. [NEW] [style.css](file:///c:/xampp/htdocs/THTCareWeb/style.css)
The design system and styles:
- Custom CSS variables for HSL color system (Primary, Secondary, Dark, Light, Accents).
- Layout utilities (Flexbox, Grid) with fluid responsiveness.
- Beautiful linear gradients and keyframe animations (`@keyframes fadeInUp`, `pulse`, `glow`).
- Glassmorphism utility classes.

### 3. [NEW] [script.js](file:///c:/xampp/htdocs/THTCareWeb/script.js)
Dynamic frontend scripts:
- Smooth scroll navigation.
- Interaction logic for the "Mekanisme Skrining Mandiri" interactive quiz.
- Active card/tabs switching and scroll animation triggers.

---

## User Review Required

> [!NOTE]
> The original content repeats two sections (Flossing is listed twice, and Mouthwash/Obat Kumur is listed twice). In the implementation, I will merge these duplicates to ensure the educational guide is structured cleanly and professionally.

> [!IMPORTANT]
> The THTCare branding is elevated with dental educational content. We are creating this inside the empty `THTCareWeb` directory so it stands on its own as a beautifully polished showcase.

---

## Verification Plan

### Manual Verification
- We will use the browser tool to open, verify, and interact with the landing page.
- Test the mobile responsiveness using viewport adjustments.
- Test the "Skrining Mandiri" simulator to verify it calculates results correctly and displays a clean visual report.
