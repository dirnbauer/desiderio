# Contributing to Desiderio

Desiderio targets **TYPO3 14.3.6+ and PHP 8.4–8.5**. Use the
[DDEV setup](Documentation/Developer/Build.rst) for a reproducible local environment.

## Workflow

1. Fork or create a feature branch from `main`.
2. **One-time setup**: enable the repo's git hooks so the pre-commit
   pipeline catches stale generated assets before they reach CI:

   ```bash
   Build/Scripts/setup-hooks.sh
   ```

   That sets `core.hooksPath = Build/Hooks`. When staged rendering code or
   build dependencies change, the hook rebuilds the generated assets and
   confirms that the result is staged.
3. Run the full local check before pushing:

   ```bash
   ddev exec Build/Scripts/runTests.sh
   ```

   That runs PHPStan at `level: 8` (no baseline), the unit tests (including
   the strict content element audit and the atomic-design conformance test),
   SQLite-backed functional tests (including the Fluid template lint gate),
   dependency checks, and the generated-assets verification. CI covers PHP
   8.4 and 8.5.
4. For a focused Content Block check while editing, run:

   ```bash
   ddev exec Build/Scripts/runTests.sh -s audit
   ```

   Strict categories such as `template_undeclared_field`,
   `hardcoded_inline_style`, and `hardcoded_color` must stay at zero.
   This check already runs in the unit suite; it need not be repeated after
   the full gate passes.
5. If you edited any Fluid template, component, CSS partial or preset, the
   generated assets must travel with the change:

   ```bash
   ddev exec npm run build
   git add Resources/Public
   ```

   The pre-commit hook checks the rebuild and staging; it does not stage
   files for you. The `generated-assets` CI job rejects stale committed
   output.
6. Open a PR against `main` with the behavior change and validation results.
   Follow the [maintainability rules](Documentation/Developer/Index.rst)
   when changing seed commands, shared services, or finishers. Update the
   relevant manual page when a command or configuration contract changes.

## Releases

Push the candidate commit to GitHub `main` on its own. Never include a tag
in that push. Wait for **CI** and **Browser QA** on the exact commit, then
run the following from the candidate checkout with Python 3 and Git LFS.

```bash
candidate=$(git rev-parse HEAD)
python3 Build/Scripts/check_release.py "$candidate" &&
  git tag -a vX.Y.Z "$candidate" -m "Desiderio X.Y.Z" &&
  git push origin refs/tags/vX.Y.Z
```

Substitute the release version for `X.Y.Z`. The pre-push hook checks the
commit behind each tag again. It uses GitHub HTTPS credentials or
`GH_TOKEN` / `GITHUB_TOKEN` if available. Missing results, errors and
incomplete runs block publication. Rerun failed jobs on the main push.
Publish release notes only for the existing green tag.

GitHub enforces required checks on tag creation. Keep the tag ruleset and
the `release-readiness` dependencies in sync with CI and Browser QA when
adding or renaming jobs. Keep tags out of branch pushes to mirrors too.
For the private GitLab mirror, the local hook also requires the identical
tag object to be published on GitHub first. Enable the hooks in every clone
used for releases. GitLab does not enforce this local check.

## Coding standards

- PHP 8.4+ with `declare(strict_types=1);` on every PHP file; formatting is
  `vendor/bin/php-cs-fixer fix` (typo3/coding-standards).
- Constructor DI for services — no `GeneralUtility::makeInstance()` for
  Symfony-injectable classes.
- Fluid 5 strict-typed `<f:argument>` on every component; run
  `vendor/bin/typo3 desiderio:templates:lint` after template changes.
- Atoms use no molecules or organisms, molecules no organisms, and organisms
  appear only in page templates — `AtomicDesignConformanceTest` enforces it.
- Tailwind / shadcn tokens only — no `hsl()`, `rgb()`, `#hex` outside
  the icon `var(--token, fallback)` contract.
- PSR-12 / PSR-4 layout, one class per file, namespace matches the
  on-disk path.
- Content Block top-level `Collection` fields must use `prefixField: true`
  when the root block keeps `prefixFields: false`. Do not share collection
  child tables automatically by generic identifiers such as `items`; reuse a
  table only when the child rows are deliberately the same model and the TCA
  matching rules stay unambiguous.
- Sharing a child table means `foreign_table:` pointing at a Record Type in
  `ContentBlocks/RecordTypes/`, plus BOTH `shareAcrossTables: true` and
  `shareAcrossFields: true` on every sharer — omit one and each sharer's
  children appear in the others, silently. The Record Type must set
  `prefixFields: false` so its columns keep their plain names, and a sharing
  Collection must not keep its own `fields:` (they are inert). The audit gates
  all of this; the [collection guide](Documentation/Developer/CollectionTableConsolidation.rst)
  explains the shared models and upgrade procedure.
- Every `<f:for>` over a Content Block `Collection` marks each entry's root
  element with `f:mark.item` (the Visual Editor's row marker, invisible
  outside edit mode). Run `php Build/Scripts/codemod-collection-markers.php`
  after template changes; `--check` and `ContentBlockCollectionMarkerTest`
  fail on unmarked loops that are not listed exceptions. See the
  [row marker guide](Documentation/Developer/CollectionRowMarkers.rst).
- Content Block image fields render through `<f:image>` or `f:uri.image()`.
  Pass custom `data-*` attributes through structured Fluid arguments such as
  `data="{d-gallery-main: 'true'}"`; do not hand-write literal `<img>` tags for
  FAL `FileReference` objects.
- A picture whose `f:image` size is about its box needs a `srcset`, or it is
  soft on screens with a pixel ratio of 2. Pass the same size to
  `dv:imageSrcset` (1x, 1.5x and 2x, never above the source) and describe the
  box in `sizes`, e.g. `maxWidth="640" srcset="{dv:imageSrcset(image: file,
  maxWidth: 640)}" sizes="(min-width: 1280px) 592px, 100vw"`. Without `sizes`
  use `descriptor: 'x'`. Keep `width`/`height` from `f:image`; the 1x entry is
  the same file as `src`.

## Translation files

- TYPO3 v14 XLIFF 2.0 (`<unit>` + `<segment>`), 2-space indent.
- English label files use `srcLang="en"` only.
- Translated files use `srcLang="en" trgLang="<code>"` and
  `<segment state="final">` segments.
- Maintain the XLIFF 2.0 files directly. The completed source conversion
  is enforced by the structure tests; no conversion script is required.

## Commit style

- Imperative subject line, ≤ 72 characters.
- Body paragraphs explain *why*, not *what*. The diff already shows
  *what*.
- Co-author footer is optional but encouraged when pairing with an
  agent.

## Reporting issues

Open an issue with:

- Affected TYPO3 version (must be 14.3.x — older is out of scope).
- Affected PHP version.
- Reproduction steps or a failing test case.
- The relevant failing check or error output, if available.

## License

By contributing, you agree your work is licensed under
[GPL-2.0-or-later](LICENSE) on the same terms as the rest of the
project.
