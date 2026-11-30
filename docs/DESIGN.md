# Design

The light “spec-sheet” look, no dark mode. Tokens, contrast rules and the family bracket are in `../../../docs/BRAND_FAMILY.md`; this document names what differs here.

* **Eyebrow and badge always come from their partial.** The badge is driven by the optional `tag` field in the content JSON.
* **Hero:** light (`neutral-50`), no photo, the gear oversized and cropped off the right edge as texture, key facts in free-standing chips.
* **Section rhythm:** light → light (`Über mich`, set off from `Leistungen` by a top border) → `neutral-100` (`Arbeitsweise`) → light (`Referenzen`) → dark (`Ablauf`) → `neutral-100` (`Kundenstimmen`, only when there are any) → `neutral-50` (`Kontakt`) → dark cross-promo; the first dark block arrives late on purpose. `Ablauf` is one padding step shallower (`py-20 lg:py-24`): its steps have no box, so it carries less content and would otherwise hold too much air. `Leistungen` has a sticky title column on the left and cards on the right; every other section stacks its heading above the content.
* **`Über mich` carries the one photo of the site**, the square portrait shared with krausgedruckt, left of the text since the portrait looks to the right; the hero stays without one.
* **`Ablauf` has three steps, not four**, in the sibling's beat: conception and contact are one, because to a client they are one conversation, not two appointments.
* **A section heading on the homepage is a sentence and ends with its punctuation**; the headings of the legal pages and the footer labels take none.
* **Principle cards** in `Arbeitsweise` close on a one-word promise from the `note` key, preceded by a dash in the accent color that the template sets.
* **Mono micro label inside a card** is `text-[0.625rem]`.
* **Tap targets** in the footer are 40 px (contact rows, `py-2.5`) and 32 px (legal links, `py-2`); the header aims for 44. Both clear the 24 px minimum of WCAG 2.5.8.
* **Reference cards carry no images.** Six of the eight references have no usable screenshot, and two illustrated cards beside six empty ones look worse than none.

**Place names carry two roles.** *Where I am* is “Erftstadt bei Köln”—title, meta description, hero lead, JSON-LD and the imprint, matching the imprint address, which search engines compare; “bei Köln” makes the town placeable for anyone outside the district. *How far I travel* is “Rhein-Erft-Kreis”—the region chip, the footer and the contact panel.

## Brand mark and favicons

The logo in `_logo.html.twig` is gear-brace and wordmark as one lockup; the brace embraces the “k”. `fill-accent` for gear and “kraus”, `fill-neutral-900` for “gebaut”. The favicon tile is the petrol ground carrying the white gear.

## SEO / meta

Centralized in `base.html.twig`. `ProfessionalService` + `Person` JSON-LD in the homepage `structured_data` block; its `sameAs` names the LinkedIn page, whose address lives once in `app.linkedin_url` and feeds the footer too. Subpage title scheme: `{Page} · krausgebaut von Marcel Kraus`. Case studies are indexable and listed in the sitemap.

**The homepage `<title>` (85 characters) and meta description (219) stay as they are**, though search results truncate them.

The sharing image is white: the logo lockup with the `Internet- & IT-Dienstleistungen` eyebrow on the left, domain and location as a mono line at the bottom, the gear oversized and cropped off the right edge in **solid** accent.
