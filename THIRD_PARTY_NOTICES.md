# Third-party notices

`webconsulting/desiderio` is licensed GPL-2.0-or-later (see `LICENSE`), copyright
webconsulting GmbH. The material below was not written by webconsulting and keeps its own
licence. Each notice travels with the package.

| Item | Upstream | Version | Licence | Where |
|---|---|---|---|---|
| [Tailwind CSS](#tailwind) | [tailwindlabs/tailwindcss](https://github.com/tailwindlabs/tailwindcss) | 4.3.3 | MIT | compiled into `Resources/Public/Css/desiderio-tailwind.css` |
| [shadcn/ui](#shadcn) | [shadcn-ui/ui](https://github.com/shadcn-ui/ui), npm `shadcn` | 4.22.1 | MIT | `shadcn/tailwind.css` compiled into `desiderio-tailwind.css`; theme variables and presets in `Resources/Public/Css/shadcn-theme.css`; `Resources/Public/ShadcnRegistry/` |
| [tw-animate-css](#tw-animate) | [Wombosvideo/tw-animate-css](https://github.com/Wombosvideo/tw-animate-css) | 1.4.0 | MIT | compiled into `desiderio-tailwind.css` |
| [Prism](#prism) | [PrismJS/prism](https://github.com/PrismJS/prism) | 1.30.0 | MIT | `Resources/Public/Js/prism-lite.js` |
| [highlight.js](#hljs) | [highlightjs/highlight.js](https://github.com/highlightjs/highlight.js), npm `@highlightjs/cdn-assets` | 11.12.0 | BSD-3-Clause | `Resources/Public/Js/hljs-lite.js` |
| [Webfonts](#fonts): Geist, Inter, JetBrains Mono, Nunito Sans | Fontsource packages | 5.3.0 | OFL-1.1 | `Resources/Public/Css/files/` |
| [Lucide icon font](#icon-fonts) | `lucide-static` | 1.61.0 | ISC | `Resources/Public/IconFonts/lucide/` |
| [Tabler Icons font](#icon-fonts) | `@tabler/icons-webfont` | 3.49.0 | MIT | `Resources/Public/IconFonts/tabler/` |
| [Phosphor Icons font](#icon-fonts) | `@phosphor-icons/web` | 2.1.2 | MIT | `Resources/Public/IconFonts/phosphor/` |
| [Remix Icon font](#icon-fonts) | `remixicon` | 4.8.0 (pinned) | Apache-2.0 | `Resources/Public/IconFonts/remixicon/` |
| [HugeIcons font (own build)](#icon-fonts) | `@hugeicons/core-free-icons` | 4.3.5 (32 glyphs from 4.2.0) | MIT (SVG data) | `Resources/Public/IconFonts/hugeicons/`, `Build/hugeicons/` |
| [Unsplash photographs](#unsplash) (14) | <https://unsplash.com> | — | Unsplash License | `Resources/Public/Styleguide/Unsplash/` |
| [TYPO3 Dev Companion diagram](#dev-companion-diagram) (adapted) | [news.typo3.com article](https://news.typo3.com/article/meet-the-typo3-dev-companion-typo3-knowledge-for-your-coding-agent), Benjamin Kott / TYPO3 | 5 October 2026 | MIT | `Resources/Public/Styleguide/Frontend/frontend-dev-companion-skills-34483469.webp` |

## Generated material

These files were made for Desiderio with generative services. They are not third-party
works and carry no third-party licence. Whether they are protected by copyright at all
depends on the law where they are used. The service is named where the repository's history,
scripts or file names record it.

| Files | What | Service | Date added |
|---|---|---|---|
| `Resources/Public/Styleguide/Library/` (49) | element-library demo photos, badges, illustrations (`lib-*`) | OpenAI `gpt-image-2`, prompts in `Build/Data/library-image-prompts.json` | 2026-07-25 |
| `Resources/Public/Styleguide/Strategy/` (6) | editorial images of the strategy page | OpenAI `gpt-image-2.5` (commit `7590d9bf`; `Build/Scripts/generate-strategy-images.mjs` is a Gemini variant of the same job) | 2026-09-26 |
| `Resources/Public/Styleguide/People/` (43) | portraits of the 40 fictional people of the demo cast | generated, service not recorded | 2026-09-27 |
| `Resources/Public/Styleguide/Heroes/` (10) | hero photos of the showcase pages | generated, service not recorded | 2026-09-27 to 2026-11-05 |
| `Resources/Public/Styleguide/Blog/` (3) | blog post images | generated, service not recorded | 2026-10-04 |
| `Resources/Public/Styleguide/Video/` (film and poster) | product film "Desiderio in 90 seconds": screen recordings of Desiderio with narration in a synthetic voice (ElevenLabs library voice "George") and a generated music bed | ElevenLabs text-to-speech and ElevenLabs Music through fal.ai (`Build/Scripts/generate-film-audio.mjs`) | 2026-07-11 to 2026-11-04 |

Generated audio ships only inside the finished film. The music bed and the 14 voice takes in
`Build/Film/audio/` stay on the machine that renders the film and are listed in `.gitignore`;
`Build/Film/audio/narration.json` (the script and timings) is committed.
`Resources/Public/Styleguide/Audio/editorial-brief.wav` is not generator output: a two-second
440 Hz sine tone made for the audio element's demo.

`Resources/Public/Styleguide/Logos/Fictional/` holds 22 logos of invented brands, written as
SVG for this package. `Frontend/`, `Backend/` and `Mcp/` are screenshots taken by webconsulting
of its own TYPO3 installations; they show the user interfaces of TYPO3 and of the extensions
installed there.

### Terms of the services, as published

- **OpenAI** (API), [OpenAI Services Agreement](https://openai.com/policies/services-agreement/),
  updated 1 December 2025, effective 1 January 2026, read 2026-12-05, section 4.1: "As between
  Customer and OpenAI, to the extent permitted by applicable law, Customer: (a) retains all
  ownership rights in Input; and (b) owns all Output. OpenAI hereby assigns to Customer all
  OpenAI's right, title, and interest, if any, in and to Output." The
  [Service Terms](https://openai.com/policies/service-terms/) and the
  [Usage Policies](https://openai.com/policies/usage-policies/) (effective 20 November 2026)
  require no label for generated images.
- **Google Gemini API**, [Gemini API Additional Terms of Service](https://ai.google.dev/gemini-api/terms),
  effective 23 March 2026, read 2026-12-05, "Use of Generated Content": "Some of our Services
  allow you to generate original content. Google won't claim ownership over that content." The
  [Generative AI Prohibited Use Policy](https://policies.google.com/terms/generative-ai/use-policy)
  (last modified 17 December 2024) forbids "Misrepresenting the provenance of generated content
  by claiming it was created solely by a human, in order to deceive"; this file names the
  material as generated.
- **ElevenLabs through fal.ai** (models `fal-ai/elevenlabs/tts/multilingual-v2` and
  `fal-ai/elevenlabs/music`, both marked "Commercial use" on their fal.ai model pages, read
  2026-12-05). [fal.ai Terms of Service](https://fal.ai/terms), last updated 8 September 2026:
  "Company does not represent, warrant, or covenant that any Output Content will be original,
  will not infringe rights of any third party (including intellectual property rights), or
  otherwise entitle Company to any intellectual property rights in any Output Content."
  [ElevenLabs Terms of Service (EEA)](https://elevenlabs.io/terms-of-use-eu), last updated
  9 October 2026: "if you access or use our Services through a paid subscription plan (such a
  user, a "Paid User"), you may use the Services for commercial purposes". The
  [ElevenLabs Music Terms](https://elevenlabs.io/music-terms) (9 October 2026) allow, on every
  paid plan, "All online and offline commercial use … except film, TV, radio, and Studio Games"
  and prohibit "Music Library Creation and Distribution", a Music Library being "any
  collection of Output, in whole or in part, made available to third parties for those third
  parties to use, license, download, or incorporate into their content". Applied here: the
  music exists only mixed into the films, and no music file is distributed on its own. The
  [Prohibited Use Policy](https://elevenlabs.io/use-policy) (9 October 2026), section 10: "You
  must clearly disclose when people are interacting with AI where required by law or where
  failing to do so would materially mislead them." Applied here: the narration is named as a
  synthetic voice in this file. The films narrate product tours and are not presented as a
  person speaking, so the policy requires no label in the films themselves.

## Compatibility with GPL-2.0-or-later

- MIT, ISC and BSD-3-Clause code may be distributed with GPL-2.0-or-later code.
- The OFL-1.1 fonts are separate works; the OFL allows bundling them with software under any
  licence and covers the font files only.
- The Unsplash photographs are separate works under the Unsplash License. It allows copying,
  modifying and distributing them, including commercially, without attribution, but it is not
  an open-content licence: the photographs may not be sold without significant modification
  or compiled into a service that competes with Unsplash. They are not covered by the GPL.
- Remix Icon 4.8.0 is Apache-2.0, which is compatible with GPL version 3. In this
  GPL-2.0-or-later package it is combined through the "or later" option. Releases from
  4.9.0 on carry the "Remix Icon License v1.0", which is not compatible with the GPL, so
  `package.json` pins 4.8.0 (see `Documentation/Configuration/IconFonts.rst`).

<a id="tailwind"></a>

## Tailwind CSS

- Source: <https://github.com/tailwindlabs/tailwindcss>, npm `tailwindcss` 4.3.3
- Used in: the base layer, utilities and theme of `Resources/Public/Css/desiderio-tailwind.css`
  (built by `npm run build:css`; the file keeps Tailwind's own licence comment)

```text
MIT License

Copyright (c) Tailwind Labs, Inc.

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

<a id="shadcn"></a>

## shadcn/ui

- Source: <https://github.com/shadcn-ui/ui>, npm `shadcn` 4.22.1
- Used in: `shadcn/tailwind.css` (imported by `Resources/Private/Tailwind/desiderio.css` and
  compiled into `desiderio-tailwind.css`); the theme variables, presets and component styles
  follow shadcn/ui and are generated into `Resources/Public/Css/shadcn-theme.css` by
  `Build/Scripts/generate-shadcn-presets.php`; `Resources/Public/ShadcnRegistry/` uses the
  shadcn registry format.

```text
MIT License

Copyright (c) 2023 shadcn

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

<a id="tw-animate"></a>

## tw-animate-css

- Source: <https://github.com/Wombosvideo/tw-animate-css>, npm `tw-animate-css` 1.4.0
- Used in: compiled into `Resources/Public/Css/desiderio-tailwind.css`

```text
MIT License

Copyright (c) 2025 Wombosvideo

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

<a id="prism"></a>

## Prism

- Source: <https://github.com/PrismJS/prism>, npm `prismjs` 1.30.0
- Used in: `Resources/Public/Js/prism-lite.js` (core and selected language components, built
  by `Build/Scripts/build-prism-lite.mjs`)

```text
MIT LICENSE

Copyright (c) 2012 Lea Verou

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in
all copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.
```

<a id="hljs"></a>

## highlight.js

- Source: <https://github.com/highlightjs/highlight.js>, npm `@highlightjs/cdn-assets` 11.12.0
- Used in: `Resources/Public/Js/hljs-lite.js` (the language detector only, built by
  `Build/Scripts/build-hljs-lite.mjs`)

```text
BSD 3-Clause License

Copyright (c) 2006, Ivan Sagalaev.
All rights reserved.

Redistribution and use in source and binary forms, with or without
modification, are permitted provided that the following conditions are met:

* Redistributions of source code must retain the above copyright notice, this
  list of conditions and the following disclaimer.

* Redistributions in binary form must reproduce the above copyright notice,
  this list of conditions and the following disclaimer in the documentation
  and/or other materials provided with the distribution.

* Neither the name of the copyright holder nor the names of its
  contributors may be used to endorse or promote products derived from
  this software without specific prior written permission.

THIS SOFTWARE IS PROVIDED BY THE COPYRIGHT HOLDERS AND CONTRIBUTORS "AS IS"
AND ANY EXPRESS OR IMPLIED WARRANTIES, INCLUDING, BUT NOT LIMITED TO, THE
IMPLIED WARRANTIES OF MERCHANTABILITY AND FITNESS FOR A PARTICULAR PURPOSE ARE
DISCLAIMED. IN NO EVENT SHALL THE COPYRIGHT HOLDER OR CONTRIBUTORS BE LIABLE
FOR ANY DIRECT, INDIRECT, INCIDENTAL, SPECIAL, EXEMPLARY, OR CONSEQUENTIAL
DAMAGES (INCLUDING, BUT NOT LIMITED TO, PROCUREMENT OF SUBSTITUTE GOODS OR
SERVICES; LOSS OF USE, DATA, OR PROFITS; OR BUSINESS INTERRUPTION) HOWEVER
CAUSED AND ON ANY THEORY OF LIABILITY, WHETHER IN CONTRACT, STRICT LIABILITY,
OR TORT (INCLUDING NEGLIGENCE OR OTHERWISE) ARISING IN ANY WAY OUT OF THE USE
OF THIS SOFTWARE, EVEN IF ADVISED OF THE POSSIBILITY OF SUCH DAMAGE.
```

<a id="fonts"></a>

## Webfonts

Built from the Fontsource packages by `npm run build:fonts` into `Resources/Public/Css/files/`.

| Family | Package | Files |
|---|---|---|
| Geist | [`@fontsource-variable/geist`](https://www.npmjs.com/package/@fontsource-variable/geist) 5.3.0 | `geist-*.woff2` |
| Inter | [`@fontsource-variable/inter`](https://www.npmjs.com/package/@fontsource-variable/inter) 5.3.0 | `inter-*.woff2` |
| JetBrains Mono | [`@fontsource-variable/jetbrains-mono`](https://www.npmjs.com/package/@fontsource-variable/jetbrains-mono) 5.3.0 | `jetbrains-mono-*.woff2` |
| Nunito Sans | [`@fontsource-variable/nunito-sans`](https://www.npmjs.com/package/@fontsource-variable/nunito-sans) 5.3.0 | `nunito-sans-*.woff2` |

### Copyright statements

```text
Copyright 2024 The Geist Project Authors (https://github.com/vercel/geist-font)
Copyright 2016 The Inter Project Authors (https://github.com/rsms/inter)
Copyright 2020 The JetBrains Mono Project Authors (https://github.com/JetBrains/JetBrainsMono)
Copyright 2016 The Nunito Sans Project Authors (https://github.com/Fonthausen/NunitoSans)
```

### Licence text (OFL-1.1)

```text
This Font Software is licensed under the SIL Open Font License, Version 1.1.
This license is copied below, and is also available with a FAQ at:
http://scripts.sil.org/OFL


-----------------------------------------------------------
SIL OPEN FONT LICENSE Version 1.1 - 26 February 2007
-----------------------------------------------------------

PREAMBLE
The goals of the Open Font License (OFL) are to stimulate worldwide
development of collaborative font projects, to support the font creation
efforts of academic and linguistic communities, and to provide a free and
open framework in which fonts may be shared and improved in partnership
with others.

The OFL allows the licensed fonts to be used, studied, modified and
redistributed freely as long as they are not sold by themselves. The
fonts, including any derivative works, can be bundled, embedded,
redistributed and/or sold with any software provided that any reserved
names are not used by derivative works. The fonts and derivatives,
however, cannot be released under any other type of license. The
requirement for fonts to remain under this license does not apply
to any document created using the fonts or their derivatives.

DEFINITIONS
"Font Software" refers to the set of files released by the Copyright
Holder(s) under this license and clearly marked as such. This may
include source files, build scripts and documentation.

"Reserved Font Name" refers to any names specified as such after the
copyright statement(s).

"Original Version" refers to the collection of Font Software components as
distributed by the Copyright Holder(s).

"Modified Version" refers to any derivative made by adding to, deleting,
or substituting -- in part or in whole -- any of the components of the
Original Version, by changing formats or by porting the Font Software to a
new environment.

"Author" refers to any designer, engineer, programmer, technical
writer or other person who contributed to the Font Software.

PERMISSION & CONDITIONS
Permission is hereby granted, free of charge, to any person obtaining
a copy of the Font Software, to use, study, copy, merge, embed, modify,
redistribute, and sell modified and unmodified copies of the Font
Software, subject to the following conditions:

1) Neither the Font Software nor any of its individual components,
in Original or Modified Versions, may be sold by itself.

2) Original or Modified Versions of the Font Software may be bundled,
redistributed and/or sold with any software, provided that each copy
contains the above copyright notice and this license. These can be
included either as stand-alone text files, human-readable headers or
in the appropriate machine-readable metadata fields within text or
binary files as long as those fields can be easily viewed by the user.

3) No Modified Version of the Font Software may use the Reserved Font
Name(s) unless explicit written permission is granted by the corresponding
Copyright Holder. This restriction only applies to the primary font name as
presented to the users.

4) The name(s) of the Copyright Holder(s) or the Author(s) of the Font
Software shall not be used to promote, endorse or advertise any
Modified Version, except to acknowledge the contribution(s) of the
Copyright Holder(s) and the Author(s) or with their explicit written
permission.

5) The Font Software, modified or unmodified, in part or in whole,
must be distributed entirely under this license, and must not be
distributed under any other license. The requirement for fonts to
remain under this license does not apply to any document created
using the Font Software.

TERMINATION
This license becomes null and void if any of the above conditions are
not met.

DISCLAIMER
THE FONT SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND,
EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO ANY WARRANTIES OF
MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT
OF COPYRIGHT, PATENT, TRADEMARK, OR OTHER RIGHT. IN NO EVENT SHALL THE
COPYRIGHT HOLDER BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY,
INCLUDING ANY GENERAL, SPECIAL, INDIRECT, INCIDENTAL, OR CONSEQUENTIAL
DAMAGES, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING
FROM, OUT OF THE USE OR INABILITY TO USE THE FONT SOFTWARE OR FROM
OTHER DEALINGS IN THE FONT SOFTWARE.
```

<a id="icon-fonts"></a>

## Icon fonts

Each icon font is copied from its npm package by `Build/Scripts/sync-icon-fonts.mjs`, and each
directory under `Resources/Public/IconFonts/` holds the upstream licence text next to the
font. How each was checked for redistribution is described in
`Documentation/Configuration/IconFonts.rst`.

| Library | Package | Licence | Copyright | Licence file |
|---|---|---|---|---|
| Lucide | `lucide-static` 1.61.0 | ISC | Lucide Icons and Contributors | `lucide/LICENSE-ISC.txt` |
| Tabler Icons | `@tabler/icons-webfont` 3.49.0 | MIT | Paweł Kuna | `tabler/LICENSE-MIT.txt` |
| Phosphor Icons | `@phosphor-icons/web` 2.1.2 (regular weight) | MIT | Phosphor Icons | `phosphor/LICENSE-MIT.txt` |
| Remix Icon | `remixicon` 4.8.0 ([Remix-Design/RemixIcon](https://github.com/Remix-Design/RemixIcon) tag v4.8.0, commit `8e543a8`) | Apache-2.0 | RemixIcon.com | `remixicon/LICENSE-APACHE-2.0.txt` |
| HugeIcons | own webfont compiled from the MIT SVG data of `@hugeicons/core-free-icons` 4.3.5; 32 retired glyphs from 4.2.0 (`Build/hugeicons/published-4.2.0.woff2`, provenance in `Tests/Fixtures/Hugeicons/provenance.json`) | MIT | HugeIcons | `hugeicons/LICENSE-MIT.txt` |

The official HugeIcons webfont is not redistributed; its licence agreement forbids that.

<a id="unsplash"></a>

## Unsplash photographs

Licence: Unsplash License, <https://unsplash.com/license>. It allows copying, modifying and
distributing the photographs, including commercially, without attribution; the credits below
are given anyway. All files are in `Resources/Public/Styleguide/Unsplash/`; the seeders write
the same credit into each file reference (`Classes/Seeding/StyleguideDemoAssets.php`,
`Classes/Data/Showcase/ShowcaseBlocks.php::UNSPLASH_CREDITS` and the element fixtures).

| File | Photographer | Source |
|---|---|---|
| `dashboard-neil-fernandez.jpg` | Neil Fernandez | <https://unsplash.com/photos/a-modern-laptop-displaying-a-dark-themed-dashboard-6-0ajRI1cgs> |
| `desk-logan-weaver.jpg` | LOGAN WEAVER | @LGNWVR | <https://unsplash.com/photos/a-modern-desk-setup-with-laptop-and-books-xjyHDnA93Pk> |
| `facade-fabian-kleiser.jpg` | Fabian Kleiser | <https://unsplash.com/photos/glass-facade-of-a-modern-office-building-V5vF94h52r0> |
| `forest-marvin-meyer.jpg` | Marvin Meyer | <https://unsplash.com/photos/green-trees-on-forest-during-daytime-qLTsA_plc1k> |
| `laptop-glenn-carstens-peters.jpg` | Glenn Carstens-Peters | <https://unsplash.com/photos/person-using-macbook-pro-npxXWgQ33ZQ> |
| `laptop-mimi-thian.jpg` | Mimi Thian | <https://unsplash.com/photos/macbook-on-womans-lap-i5cd_SlY8XY> |
| `office-deliberate-directions.jpg` | Deliberate Directions | <https://unsplash.com/photos/modern-office-space-with-glass-walls-and-light-decor-wlHBYkK2y4k> |
| `office-e-vos.jpg` | E Vos | <https://unsplash.com/photos/modern-office-interior-with-glass-walls-and-walkways-V_yQ8IyCmYY> |
| `office-turquo-cabbit.jpg` | Turquo Cabbit | <https://unsplash.com/photos/modern-office-building-interior-with-multiple-floors-QkGDA4Q4Vdk> |
| `planning-blue-sky.jpg` | blue sky | <https://unsplash.com/photos/four-men-gathered-around-a-whiteboard-with-sticky-notes-MLWk6FFWURU> |
| `river-marvin-meyer.jpg` | Marvin Meyer | <https://unsplash.com/photos/people-walking-beside-river-WpCviXDvoyQ> |
| `whiteboard-vitaly-gariev.jpg` | Vitaly Gariev | <https://unsplash.com/photos/team-collaborating-around-a-whiteboard-in-an-office-CdTQI-Nh7J4> |
| `workspace-david-kristianto.jpg` | David Kristianto | <https://unsplash.com/photos/a-modern-organized-workspace-with-a-laptop-aN8yRTfGYXY> |
| `workspace-marvin-meyer.jpg` | Marvin Meyer | <https://unsplash.com/photos/people-sitting-down-near-table-with-assorted-laptop-computers-SYTO3xs06fU> |

None of these photographs shows a person next to a name, a role or a quote. The site's AI notice
says that names and quotes in the demo content are invented and that the people in the stock
photographs have no connection to them (`footer.aiNotice.text` in
`Resources/Private/Language/*locallang.xlf`).

Removed in this release: 77 further photographs in `Unsplash/` and `Unsplash/People/` whose
photographer and photo page were never recorded. Among them were 43 portraits of real people
that were shown next to invented names, roles and quotes. Their source could not be
established (the Unsplash collection #25880 they were said to come from no longer exists), so
they could not be shown to be licensed. Portrait and avatar fields now use the generated cast
in `Styleguide/People/`, and the other places use generated images from `Styleguide/Library/`.

<a id="dev-companion-diagram"></a>

## TYPO3 Dev Companion diagram (adapted)

- Source: the diagram "One line leaves the machine" in Benjamin Kott's article "Meet the TYPO3
  Dev Companion" on news.typo3.com, 5 October 2026,
  <https://news.typo3.com/article/meet-the-typo3-dev-companion-typo3-knowledge-for-your-coding-agent>
- Author and licence: the article's "Media Licenses" list names it "Benjamin Kott / TYPO3 (MIT)",
  linking <https://opensource.org/license/mit>. The Dev Companion's repository
  <https://github.com/TYPO3/dev-companion> carries the MIT licence text below with the
  copyright line of the TYPO3 Project
- Adapted: redrawn in TYPO3 colours with AI by webconsulting, wording shortened, one card for
  typo3-skills added; the credit stands in the picture, in its caption and in the text beside it
- Used in: `Resources/Public/Styleguide/Frontend/frontend-dev-companion-skills-34483469.webp`, shown
  on the skills hub by `Classes/Data/Showcase/ShowcaseSkillPages.php::devCompanion()`

```text
MIT License

Copyright (c) 2026 The TYPO3 Project (http://www.typo3.org/)

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```
