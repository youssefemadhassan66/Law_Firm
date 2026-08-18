# Design System

## Direction

An original, minimal law-firm identity informed by the quiet authority and visual discipline of Shahid Law, without copying its layout or assets. The physical scene is a prospective client reading a carefully typeset firm profile in a bright, calm office. Warm ivory is therefore the main reading surface, with deep navy sections used for emphasis and copper reserved for precise accents.

## Color Strategy

Restrained. Navy and warm ivory carry nearly all surfaces. Copper should remain below roughly ten percent of a page and should mark emphasis, active states, fine rules, or the logo rather than fill large generic blocks.

### Core colors

- Brand navy: `#293072`
- Deep navy: `#1C2354`
- Brand copper: `#C37B47`
- Dark copper: `#9F6E3D`
- Warm ivory: `#F7F4EF`
- Hairline: `#E4DED5`
- Body ink: a softened near-navy, never pure black
- Light text: a navy-tinted near-white, never pure white

CSS may encode production colors in OKLCH while retaining these source hex values as brand references.

## Typography

Phase 1 uses swappable CSS variables and system fallbacks. The final font pair is selected only after real English content is compared on desktop and mobile, and Arabic coverage is known.

- Display direction: dignified, literary, and controlled, without a fashionable magazine affectation.
- Body direction: highly readable humanist sans serif.
- Current comparison candidate: Lora with Source Sans 3, but it is not yet locked.
- Body measure: approximately 65 to 72 characters.
- Headings use fluid `clamp()` sizing and a clearly stepped scale.
- Small labels may use restrained letter spacing; body copy must not be all caps.

## Layout

- Use an intentional content width near 1200 to 1280 pixels, with narrower measures for prose.
- Prefer asymmetric editorial compositions and clear ruled lists over repeated cards.
- Use varied, fluid vertical spacing to create rhythm.
- Allow full-width color fields where a section needs gravity; do not wrap every element in a card or container.
- Use CSS logical properties for RTL readiness.

## Signature Motif

The logo's concentric arch may appear as a faint hero watermark, one image-mask or portrait treatment, and a footer or major section transition. It must not appear on every card, button, or hover state.

## Components

- Header: quiet horizontal navigation, horizontal logo on desktop, compact mark on small screens, clear keyboard focus.
- Buttons and text links: minimal geometry, strong contrast, no pill-button default.
- Practice areas: editorial index or varied composition rather than identical icon cards.
- Lawyer profiles: photography-led, with role and expertise information presented structurally.
- Articles: readable long-form typography with clear metadata and restrained related-content treatment.
- Forms: explicit labels, concise help and error text, secure minimal data collection.

## Motion

Motion is restrained and optional. Use short opacity or transform transitions with smooth exponential easing. Respect `prefers-reduced-motion`. Avoid parallax, bounce, layout-property animation, and choreography that delays reading.

## Imagery

Use original professional portraits and architectural or documentary photography supplied or approved by the client. Do not use gavels, scales, courtroom columns, generic handshakes, or unlicensed imagery. Optimize all production images and provide meaningful alternative text where appropriate.

## Technical Design Rules

- Visual rules live in the `mmp-law-child` theme files, not primarily in the WordPress Customizer database.
- The Customizer remains suitable for operational content such as the logo, site icon, and menu assignments.
- Native Gutenberg content should resemble the public typography through an editor stylesheet.
- GeneratePress is the parent foundation; the child theme owns the original visual system.
