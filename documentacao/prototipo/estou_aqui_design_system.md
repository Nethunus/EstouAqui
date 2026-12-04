---
name: "Estou Aqui — MultiRio"
description: "Institutional design system for Estou Aqui, MultiRio's event and activity attendance and certification portal."
---

## Overview

Estou Aqui is MultiRio's institutional system for registering attendance at educational events and activities, validating participation by email, and tracking automatic eligibility for Certificados MultiRio. The interface serves two distinct contexts with one unified visual identity: a mobile-first, distraction-free public flow for participants scanning QR Codes on site, and a structured, high-clarity administrative workspace for event organizers managing schedules, certification rules, and integration reports.

The aesthetic is **Corporate / Modern**—approachable, civic, and reliable. Crisp white and cool off-white surfaces keep forms and data tables effortless to scan, while MultiRio's institutional blue anchors primary actions and warm orange highlights active attendance states and calls to attention. Status is never communicated by color alone: every state badge pairs an icon, a clear Portuguese label, and a high-contrast container.

## Colors

The palette is anchored in MultiRio's institutional blue (`#005CA9`, adjusted to `#0036A3` for primary buttons and actions) and the warm target orange (`#E46422`, anchored in `#A43E00` for accessible secondary actions) from the Estou Aqui logotype. Neutral cool-tinted grays provide clear hierarchy between page canvas, elevated cards, and form inputs.

- **Primary:** Institutional blue for primary CTAs, active navigation, and key administrative controls.
- **Secondary:** Warm orange for accent highlights, live session indicators, and secondary emphasis.
- **Status roles:** Accessible semantic pairs for confirmed attendance/certificates (`success`), pending email confirmation or integration (`warning`), and validation/integration conflicts (`error`).

```yaml
colors:
  success: "#146C2E"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#0F5122"
  warning: "#8F4B00"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#6B3800"
  light:
    primary: "#0036A3"
    on-primary: "#FFFFFF"
    primary-container: "#005CA9"
    on-primary-container: "#FFFFFF"
    secondary: "#A43E00"
    on-secondary: "#FFFFFF"
    secondary-container: "#FFEDE7"
    on-secondary-container: "#581E00"
    tertiary: "#7F005D"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#FFD8EA"
    on-tertiary-container: "#3C002A"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#F9F9FF"
    on-background: "#191C21"
    surface: "#F9F9FF"
    surface-dim: "#D8DAE1"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F2F3FA"
    surface-container: "#ECEDF5"
    surface-container-high: "#E7E8EF"
    surface-container-highest: "#E1E2E9"
    on-surface: "#191C21"
    surface-variant: "#DDE2EF"
    on-surface-variant: "#414751"
    outline: "#727782"
    outline-variant: "#C1C6D3"
    inverse-surface: "#2E3036"
    inverse-on-surface: "#EFF0F7"
    inverse-primary: "#A5C8FF"
  dark:
    primary: "#A5C8FF"
    on-primary: "#00315E"
    primary-container: "#005CA9"
    on-primary-container: "#BCD5FF"
    secondary: "#FFB596"
    on-secondary: "#581E00"
    secondary-container: "#BF4A01"
    on-secondary-container: "#FFF1ED"
    tertiary: "#FFAED9"
    on-tertiary: "#610046"
    tertiary-container: "#860B63"
    on-tertiary-container: "#FFD8EA"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#111318"
    on-background: "#E1E2E9"
    surface: "#111318"
    surface-dim: "#111318"
    surface-bright: "#37393F"
    surface-container-lowest: "#0B0E13"
    surface-container-low: "#191C21"
    surface-container: "#1D2025"
    surface-container-high: "#272A2F"
    surface-container-highest: "#32353A"
    on-surface: "#E1E2E9"
    surface-variant: "#414751"
    on-surface-variant: "#C1C6D3"
    outline: "#8B919C"
    outline-variant: "#414751"
    inverse-surface: "#E1E2E9"
    inverse-on-surface: "#2E3036"
    inverse-primary: "#0A5FAC"
```

## Typography

**Wix Madefor Display** gives headings a clean geometric institutional presence, while **Instrument Sans** ensures high legibility across mobile attendance forms, validation notices, and dense administrative reports. **Spline Sans Mono** is reserved for certificate template codes (`ABC123`), session timestamps, and integration payloads. All metrics, percentages, and time windows use `tabular-nums`.

```yaml
typography:
  display-lg:
    fontFamily: "Wix Madefor Display"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Wix Madefor Display"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Wix Madefor Display"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Wix Madefor Display"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: -0.15px
  title-lg:
    fontFamily: "Wix Madefor Display"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 22px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 16px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 11px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.3px
  mono-md:
    fontFamily: "Spline Sans Mono"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Public participant pages use a **single-column mobile-first** container (`max-w-md` centered on larger viewports) with generous tap targets (minimum `44px` height) and clear step progression. Administrative organizer pages use a **Fixed-Max-Width Grid** (`1280px` max width) with a persistent top bar or sidebar navigation on desktop that collapses cleanly on smaller viewports. All spacing follows a strict `4px` / `8px` rhythm.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 48px
  page-margin: 24px
```

## Elevation & Depth

Hierarchy relies on **tonal surface layering** (`surface` → `surface-container-low` → `surface-container-lowest`) paired with **low-contrast outlines** (`outline-variant`). Cards sit on `surface-container-lowest` (`#FFFFFF`) against a `surface` (`#F9F9FF`) canvas with `1px` `outline-variant` borders and minimal, soft ambient shadows only on floating modals or sticky action bars. No glassmorphism or heavy drop shadows.

## Shapes

Friendly, structured rounded corners: `8px` (`DEFAULT`) for inputs and standard buttons, `12px` (`md`) for cards and alert banners, `16px` (`lg`) for modals and QR print sheets, and `full` (`9999px`) for status pills and chips.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Motion is crisp, purposeful, and understated. Button presses and tab switches respond in `100ms` (`ease-out`), while modals, drawers, and validation banners enter over `200ms` with a decelerating curve. Respect `prefers-reduced-motion` and animate only `transform`, `opacity`, and `color`.

```yaml
motion:
  state-change:
    duration: 100ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 200ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Tone of voice:** Institutional, welcoming, clear, and direct in Brazilian Portuguese (`pt-BR`). Avoid technical jargon on public screens ("validação por e-mail" instead of "token de sessão").
- **Capitalisation:** Sentence case for headings, buttons, labels, and badges (`Confirmar presença`, `Aguardando confirmação`).
- **Terminology:** Use *Evento*, *Atividade*, *Sessão* (for each date/time slot), *Presença simples*, *Presença identificada*, *Pergunta estatística*, and *Certificado* consistently.
- **Button and action labels:** Verb-first outcomes (`Registrar presença`, `Salvar evento`, `Copiar link público`, `Reenviar confirmação`).
- **State clarity:** Always pair color with an icon and explicit text, and tell the user what happens next (e.g., *"Enviamos um link de confirmação para ana@multirio.rio.br. Abra o e-mail para validar sua presença."*).
- **Formatting:** Brazilian dates (`DD/MM/AAAA`), 24-hour times (`14h00`, `15h30`), and percentages (`75%`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Alert** → `@components/alert.html` — `alert-info`
- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
