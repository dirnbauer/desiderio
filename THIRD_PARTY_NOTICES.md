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
| [Remix Icon font](#icon-fonts) | `remixicon` | 4.9.1 | **Remix Icon License v1.0** (not Apache-2.0, see below) | `Resources/Public/IconFonts/remixicon/` |
| [HugeIcons font (own build)](#icon-fonts) | `@hugeicons/core-free-icons` | 4.3.5 (32 glyphs from 4.2.0) | MIT (SVG data) | `Resources/Public/IconFonts/hugeicons/`, `Build/hugeicons/` |
| [Unsplash photographs](#unsplash) | <https://unsplash.com> | — | Unsplash License | `Resources/Public/Styleguide/Unsplash/` |

## What is not third-party material

- The demo images in `Resources/Public/Styleguide/` outside `Unsplash/` (`People/`, `Heroes/`,
  `Library/`, `Blog/`, `Strategy/`, `Logos/Fictional/` and the others) were generated for
  this package with image models from committed prompts, or drawn by hand; the people,
  businesses and logos in them are invented. `Frontend/`, `Backend/` and `Mcp/` are
  screenshots taken by webconsulting of its own TYPO3 installations; they show the user
  interfaces of TYPO3 and of the extensions installed there.
- The product film (`Resources/Public/Styleguide/Video/`) and its sound (`Build/Film/audio/`)
  were made for this package: narration with an ElevenLabs library voice and a generated
  music bed, both produced through the ElevenLabs models on fal.ai.
  `Resources/Public/Styleguide/Audio/editorial-brief.wav` is generated demo audio.

## Compatibility with GPL-2.0-or-later

- MIT, ISC and BSD-3-Clause code may be distributed with GPL-2.0-or-later code.
- The OFL-1.1 fonts are separate works; the OFL allows bundling them with software under any
  licence and covers the font files only.
- The Unsplash photographs are separate works under the Unsplash License. It allows copying,
  modifying and distributing them, including commercially, without attribution, but it is not
  an open-content licence: the photographs may not be sold without significant modification
  or compiled into a service that competes with Unsplash. They are not covered by the GPL.
- The **Remix Icon License v1.0** that `remixicon` 4.9.0 and later carry forbids selling the
  icons as a standalone product, using them to build a competing icon library, and using them
  as a logo. These are restrictions the GPL does not allow on the program itself; whether the
  font can stay in a GPL package as a separate, aggregated work is listed for the owner in the
  licence report. Releases up to 4.8.0 were Apache-2.0. Note that the file is still named
  `LICENSE-APACHE-2.0.txt` although it holds the Remix Icon License, and that the `license`
  field of the `remixicon` npm package still says Apache-2.0.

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
| Remix Icon | `remixicon` 4.9.1 | Remix Icon License v1.0 | Remix Design | `remixicon/LICENSE-APACHE-2.0.txt` (misnamed, see above) |
| HugeIcons | own webfont compiled from the MIT SVG data of `@hugeicons/core-free-icons` 4.3.5; 32 retired glyphs from 4.2.0 (`Build/hugeicons/published-4.2.0.woff2`, provenance in `Tests/Fixtures/Hugeicons/provenance.json`) | MIT | HugeIcons | `hugeicons/LICENSE-MIT.txt` |

The official HugeIcons webfont is not redistributed; its licence agreement forbids that.

<a id="unsplash"></a>

## Unsplash photographs

- Source: <https://unsplash.com>; each photograph's page, photographer and credit are recorded
  where it is seeded: `Classes/Seeding/StyleguideDemoAssets.php`,
  `Classes/Data/StyleguidePortraitAssets.php`, `Classes/Data/Showcase/ShowcaseBlocks.php`,
  `Classes/Data/StarterSiteDefinitions.php`; the photographer's name is also part of most
  file names
- Licence: Unsplash License, <https://unsplash.com/license>. Attribution is not required;
  the credits are kept as a courtesy.
- Used in: `Resources/Public/Styleguide/Unsplash/` and `Resources/Public/Styleguide/Unsplash/People/`
  (demo content for the styleguide and the starter sites)
