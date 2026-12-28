<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Data\Showcase;

/**
 * Editorial deep dives: the GEO / AI-search explainer and the TYPO3 v14
 * strategy for AI agents.
 *
 * @phpstan-import-type ShowcaseBlock from ShowcaseBlocks
 * @phpstan-import-type ShowcasePage from ShowcaseBlocks
 */
final class ShowcaseStrategyPages
{
    /**
     * @return array<int, ShowcasePage>
     */
    public static function pages(): array
    {
        return [
            self::geoAiSearchPage(),
            self::typo3V14StrategyPage(),
        ];
    }

    /**
     * The short version for the home page and the product pages. The
     * strategy page shows how to apply these principles in eleven decisions.
     *
     * @return list<array{title: string, description_text: string}>
     */
    public static function fivePoints(): array
    {
        return [
            ['title' => 'Agents use governed tools', 'description_text' => 'They work through MCP tools, CLI commands and APIs, never through a shared admin login.'],
            ['title' => 'People approve what goes live', 'description_text' => 'Workspaces, permissions and approval steps apply to agents as they do to editors.'],
            ['title' => 'One registry defines each action', 'description_text' => 'An ability is described once, with its scopes and risk level, and every surface uses it.'],
            ['title' => 'You choose the AI model', 'description_text' => 'The model layer connects many providers, so price, location and data policy stay your decision.'],
            ['title' => 'Governance is what clients buy', 'description_text' => 'Buyers pay for audit trails, approvals and EU hosting, not for AI decoration.'],
        ];
    }

    /**
     * The one sentence that says the five points apply to everything we
     * build (plan D13: communicated, not audited). The software pages pass
     * the product's name; without a subject it reads "Everything we build
     * follows ...". One wording everywhere, and at most 25 words.
     */
    public static function standardLine(string $subject = ''): string
    {
        $points = 'our five strategy points: governed tools, human approval, one registry, your choice of model, governance you can buy.';

        return $subject === ''
            ? 'Everything we build follows ' . $points
            : 'Like everything we build, ' . $subject . ' follows ' . $points;
    }

    /**
     * @return ShowcasePage
     */
    private static function geoAiSearchPage(): array
    {
        return [
            'title' => 'GEO: visibility in AI search',
            'navTitle' => 'Visibility in AI search (GEO)',
            'slug' => '/ai/geo-ai-search',
            'formerSlugs' => ['/geo-ai-search'],
            'abstract' => 'What Generative Engine Optimisation (GEO) means for a Desiderio site. The page covers what AI answers change, the chances, the risks and what the package includes.',
            'description' => 'How semantic markup, a clean heading order, FAQ elements and page metadata in Desiderio prepare a TYPO3 site for AI Overviews and AI citations.',
            'parentSlug' => 'ai',
            'content' => [
                ShowcaseBlocks::block('desiderio_headersection', [
                    'eyebrow' => 'SEO and GEO',
                    'header' => 'When search shows an answer, not a link',
                    'subheadline' => 'Google AI Overviews, ChatGPT and Perplexity answer many queries directly and cite the pages they used. Generative Engine Optimisation (GEO) is the work of becoming one of those pages.',
                    'variant' => 'center',
                ]),
                ShowcaseBlocks::block('desiderio_contenthighlight', [
                    'header' => 'What has changed',
                    'content' => '<p>AI Overviews and assistant answers appear above the classic result list, and they change often. SEO practitioners such as Lily Ray have documented how often Google changes which queries show an overview and which sources it cites. Nobody can promise you a citation. What you can control is how easy your pages are to extract: clear headings, semantic markup, fast responses and passages that each answer one question.</p>',
                    'variant' => 'muted',
                    'alignment' => 'center',
                    'link' => '',
                    'link_text' => '',
                ]),
                ShowcaseBlocks::block('desiderio_featurecards', [
                    'eyebrow' => 'The chances',
                    'header' => 'What helps AI search use your content',
                    'subheadline' => 'What helps a language model extract your content is markup and performance. Desiderio controls exactly that layer.',
                    'items' => [
                        ['title' => 'Semantic HTML in every element', 'description' => 'All 244 elements use landmarks, native HTML elements and one logical heading order per page. Extractors can see where the answer starts.'],
                        ['title' => 'Elements shaped like questions', 'description' => 'FAQ, accordion, how-to steps and definition lists match the question-and-answer format that AI answers are built from.'],
                        ['title' => 'Clean metadata on every page', 'description' => 'Each page has a meta description, Open Graph and Twitter cards, plus schema-friendly markup. Engines use these to title and attribute their citations.'],
                        ['title' => 'Fast, static pages', 'description' => 'Fluid renders pages on the server with static CSS tokens and no JavaScript framework. The crawler gets the same content as the reader.'],
                    ],
                ]),
                ShowcaseBlocks::block('desiderio_accordion', [
                    'header' => 'Risks and open questions',
                    'allow_multiple' => 1,
                    'items' => [
                        [
                            'title' => 'Fewer people click through',
                            'content' => '<p><strong>Zero-click loss is real.</strong> When the answer appears in the overview, fewer people visit the page. Publishers report falling click-through rates on queries that AI answers.</p><ul><li><strong>Convert better</strong>: improve the pages that people still visit.</li><li><strong>Own your channels</strong>: give newsletters, communities and direct traffic the same weight as search.</li></ul>',
                            'open_by_default' => 1,
                        ],
                        [
                            'title' => 'Attribution is uncertain',
                            'content' => '<p><strong>Attribution is uncertain.</strong> Assistants cite sources inconsistently and sometimes paraphrase without a link. Analytics tools still struggle to separate AI referrals.</p><ul><li><strong>Measure what you can</strong>: referral domains such as chatgpt.com and perplexity.ai.</li><li><strong>Stay sceptical</strong> of anyone who sells guaranteed AI rankings.</li></ul>',
                            'open_by_default' => 0,
                        ],
                        [
                            'title' => 'AI Overviews change often',
                            'content' => '<p><strong>AI Overviews change often.</strong> Which queries show one changes all the time, and analyses such as Lily Ray’s show large swings within weeks.</p><ul><li><strong>Build for the long term</strong>: invest in pages that are easy to extract, not in single snapshots.</li></ul>',
                            'open_by_default' => 0,
                        ],
                        [
                            'title' => 'What Desiderio includes',
                            'content' => '<p>You get GEO readiness because the HTML is built properly.</p><ul><li><strong>Semantic structure</strong>: landmarks and a clean heading order in every element.</li><li><strong>Metadata per page</strong>: meta and Open Graph support.</li><li><strong>Question-shaped content</strong>: FAQ and how-to elements.</li><li><strong>Machine-readable pages</strong>: translated screen-reader labels and fast server-rendered output.</li></ul>',
                            'open_by_default' => 0,
                        ],
                    ],
                ]),
                ShowcaseBlocks::block('desiderio_ctabanner', [
                    'header' => 'Build pages people and machines can read',
                    'description' => 'The markup that earns citations also helps with accessibility audits and Core Web Vitals. Install Desiderio for free and get all three.',
                    'cta_text' => 'View on GitHub',
                    'cta_link' => ShowcaseBlocks::REPO_URL,
                    'bg_style' => 'primary',
                ]),
            ],
        ];
    }

    /**
     * The TYPO3 v14 AI strategy: a concise opening, the core thesis, eleven
     * logically ordered principles, how they work in TYPO3 (interfaces,
     * execution model, durability, verification, sovereignty), current lab
     * status, adoption roadmap and safeguards.
     *
     * @return ShowcasePage
     */
    private static function typo3V14StrategyPage(): array
    {
        return [
            'title' => 'TYPO3 v14 and AI agents: our strategy',
            'navTitle' => 'Strategy: TYPO3 v14 and AI agents',
            'slug' => '/ai/typo3-v14-strategy',
            'formerSlugs' => ['/typo3-v14-strategy', '/desiderio/typo3-v14-strategy'],
            'seoTitle' => 'TYPO3 v14 AI strategy: 11 principles',
            'abstract' => 'Our blueprint for running AI agents safely inside TYPO3 v14: clear permissions, automated checks and editors in control.',
            'description' => 'Webconsulting’s TYPO3 v14 strategy for AI agents: 11 principles, durable bots, vendor-agnostic models, lab status and roadmap to 2030.',
            'parentSlug' => 'ai',
            'content' => [
                // ------------------------------------------------ 1. Opening
                ShowcaseBlocks::salesHero(
                    'Strategy 2026–2030',
                    'TYPO3 v14 for editors and AI agents',
                    'Our plan for running AI agents safely inside TYPO3 v14. Agents take on routine work such as translations, updates and checks, while editors decide what goes live.',
                    ['text' => 'Read 11 principles', 'link' => '#principles'],
                    ['text' => 'See lab status', 'link' => '#lab-status'],
                    self::strategyImage('strategy-why-now-e77b0626.webp', 'Page proofs on an editorial desk', 'Printed page layouts, a pencil and a closed laptop on a bright wooden desk.')
                ),

                // --------------------------------------------- 2. Core thesis
                ShowcaseBlocks::block('desiderio_contenthighlight', [
                    'header' => 'Why architecture beats the next model',
                    'content' => '<p>In his <a href="https://x.com/eladgil/status/2133665154470683001">outlook on 2027</a>, <a href="https://blog.eladgil.com/p/ai-10x-in-2027">Elad Gil</a> observes that AI advances faster than organisations can adopt it. For TYPO3 teams, writing a draft is no longer the bottleneck. Lasting value comes from clear permissions, repeatable checks and workflows that outlast any single model.</p>',
                    'variant' => 'muted',
                    'alignment' => 'center',
                    'link' => '',
                    'link_text' => '',
                ]),

                // ------------------------------------------ 3. Eleven principles
                ShowcaseBlocks::block('desiderio_featurenumbered', [
                    'tx_desiderio_anchor' => 'principles',
                    'header' => 'Our strategy in 11 principles',
                    'subheadline' => 'Eleven rules that guide how we design TYPO3 v14 interfaces, APIs and bots from first draft to live release.',
                    'items' => [
                        [
                            'title' => 'Offer chat in every view',
                            'description' => '<p>Select <a href="#in-practice">any page, form or record</a>, describe a change in chat and confirm an interactive preview. Standard TYPO3 controls stay untouched.</p>',
                        ],
                        [
                            'title' => '“Do it for the agents.”',
                            'description' => '<p>Following <a href="https://www.linkedin.com/pulse/apis-guillermo-rauch-aeupf">Guillermo Rauch</a>, every UI action needs a typed, documented API, CLI or MCP tool. A drafting token must never allow publishing, and a key must stop working when its site is copied to staging or a test machine.</p>',
                        ],
                        [
                            'title' => 'Use code before prompts',
                            'description' => '<p>Let deterministic code check permissions, find records and verify results. Use models for wording and <a href="#execution-model">agents only when findings guide the next step</a>.</p>',
                        ],
                        [
                            'title' => 'Automate updates and routine checks',
                            'description' => '<p>Run bots on a staging copy in <a href="{{page:software/t3-ops}}">T3 Ops</a> to test updates, backups, links, forms and accessibility, with proof for every finding.</p>',
                        ],
                        [
                            'title' => 'Build bots that survive restarts',
                            'description' => '<p>Store job state in a database outside the chat. After a restart or timeout, <a href="#durable-bots">verify what was saved</a> and resume only open steps.</p>',
                        ],
                        [
                            'title' => 'Keep editors in charge of publishing',
                            'description' => '<p>Give each agent narrow permissions. Editors compare every proposed draft in a <a href="{{page:extensions/easy-workspace}}">TYPO3 workspace</a> and decide which changes go live.</p>',
                        ],
                        [
                            'title' => 'Turn fixes into automated checks',
                            'description' => '<p>Following Lauren Tan, enforce clear rules in code. Let agents <a href="#verification">run the application</a> and prove a fix works before review.</p>',
                        ],
                        [
                            'title' => 'Cite sources and flag stale content',
                            'description' => '<p>Check read access and cite the source revision. When a source changes, flag affected <a href="https://www.webconsulting.at/en/knowledge-base/4020">knowledge base entries</a> and translations for review.</p>',
                        ],
                        [
                            'title' => 'Stay independent of one AI vendor',
                            'description' => '<p>Keep permissions, job state and tests inside TYPO3. <a href="#sovereignty">Swap between local and EU-hosted models</a> without rebuilding your workflows.</p>',
                        ],
                        [
                            'title' => 'Measure cost per approved result',
                            'description' => '<p>Count retries, review time and corrections alongside token spend. Cap runtime and budget per job and <a href="#roadmap">compare against manual work</a>.</p>',
                        ],
                        [
                            'title' => 'Watch from outside and treat silence as failure',
                            'description' => '<p>Check every site from <a href="{{page:software/t3-ops}}">a system that does not depend on it</a>, because a site that is down reports nothing. If an expected report is missing, raise an alarm instead of showing the last good result.</p>',
                        ],
                    ],
                ]),

                // ------------------------------------- 4. How it works in TYPO3
                ShowcaseBlocks::block('desiderio_featurealternating', [
                    'tx_desiderio_anchor' => 'in-practice',
                    'header' => 'How the principles work in TYPO3',
                    'subheadline' => 'Three working layers from webconsulting show how chat interfaces, governed APIs and maintenance bots fit together.',
                    'items' => [
                        [
                            'title' => 'Chat with context and inline previews',
                            'description' => '<p>In TYPO3, <a href="{{page:ai/ai-assistant}}">AI Chat</a> knows the current page and asks before every write. Its <code>nr-mcp-agent</code> panel uses Lit and shadcn/ui styles via <code>nr-llm</code>, while our <a href="https://www.webconsulting.at/chatbot">website chat</a> uses the AI SDK for React.</p><p>Next, <a href="https://www.webconsulting.at/en/knowledge-base/6778">interactive previews</a> inside the chat will show old and new versions side by side so editors can pick which drafts to save.</p>',
                            'image' => ShowcaseBlocks::screenshot('feature-ai-assistant-toolbar-733f6769.webp', 'The chat follows you through the backend', 'AI Chat beside the TYPO3 Layout module, with the current page selected as context.', 'Live screenshot from the TYPO3 v14 lab.'),
                        ],
                        [
                            'title' => 'Governed tools behind every action',
                            'description' => '<p>Every action an editor can trigger in the backend should also exist as an API, CLI command or MCP tool. The <a href="{{page:ai/typo3-abilities}}">abilities registry</a> documents inputs, outputs and required scopes.</p><p>Permissions are enforced on every call. A drafting token can save a workspace draft, while any publish call fails, enters the log and leaves live pages untouched.</p>',
                            'image' => ShowcaseBlocks::screenshot('feature-typo3-abilities-traces-878eacc5.webp', 'Every attempt is traced, denials included', 'Traces table, newest first, with ok and failed runs from MCP and CLI, durations, backend user ids and JSON inputs.', 'Live screenshot from the TYPO3 v14 lab.'),
                        ],
                        [
                            'title' => 'Automated updates and accessibility checks',
                            'description' => '<p>In <a href="{{page:software/t3-ops}}">T3 Ops</a>, scripts verify the backup, run TYPO3 updates on a staging copy and compare pages before and after. If a form breaks, the release stops with screenshots and reproduction steps.</p><p>Next, bots add <a href="https://www.webconsulting.at/en/knowledge-base/5532">automated accessibility checks</a> that flag missing form labels before a reviewer tests keyboard navigation.</p>',
                            'image' => ShowcaseBlocks::screenshot('frontend-feature-t3ops-update-assistant-0c6c3071.webp', 'Review the update on a copy', 'T3 Ops overview of four demo projects, their TYPO3 versions and the pages selected for testing.', 'Screenshot of the T3 Ops demo with fictional sites.'),
                        ],
                    ],
                ]),

                // ------------------------------------- 5. Execution model
                self::v14StrategyTextmedia(
                    'execution-model',
                    'Code first, agents when judgement matters',
                    'media-right',
                    'Not every automation needs an autonomous agent. Choosing the simplest reliable layer keeps systems predictable and affordable.',
                    '<p>We split every task into three layers and use the lowest layer that solves it reliably.</p><ul><li><strong>Workflow (code):</strong> Runs fixed rules identically every time, such as checking permissions, verifying backups, matching invoice totals or locating translations. Any mismatch stops the run.</li><li><strong>Model call:</strong> Handles bounded language work inside a workflow, such as drafting a translation for workspace review.</li><li><strong>Agent:</strong> Investigates open cases where findings guide the next step, such as tracing a late payment across invoices, delivery notes and reminders. It cites its sources, flags missing records and never releases a payment on its own.</li></ul><p>Try this pattern in our <a href="https://www.webconsulting.at/blog/ki-workshop">AI workshop in German</a>.</p>',
                    self::strategyImage('strategy-layer-tools-31203f33.webp', 'Arranged workshop tools on a pegboard', 'A wooden pegboard with neatly arranged hand tools above a workbench, standing for governed tools and deterministic code.')
                ),

                // ------------------------------------- 6. Durable bots
                ShowcaseBlocks::block('desiderio_featuretimeline', [
                    'tx_desiderio_anchor' => 'durable-bots',
                    'header' => 'Durable bots that survive failure',
                    'subheadline' => 'Suppose a bot updates the opening hours in three translations and the connection drops before the third reply arrives. State outside the chat keeps recovery safe.',
                    'items' => [
                        [
                            'step' => '1',
                            'title' => 'Save checkpoints before writing',
                            'description' => '<p>Before writing, save the job ID, language, source revision, owner and a unique key in a database. Record each draft ID when TYPO3 confirms.</p>',
                        ],
                        [
                            'step' => '2',
                            'title' => 'Verify state after a restart',
                            'description' => '<p>When the worker resumes, it rechecks permissions and looks up the third draft by key in the workspace. Already confirmed drafts stay untouched.</p>',
                        ],
                        [
                            'step' => '3',
                            'title' => 'Retry only under strict limits',
                            'description' => '<p>If the draft is missing after a temporary outage, retry with the same key under a fixed cap. Stop if permissions or sources changed.</p>',
                        ],
                        [
                            'step' => '4',
                            'title' => 'Hand open cases to an editor',
                            'description' => '<p>If results stay uncertain or retries run out, hand drafts, errors and checkpoints to the owner. More on <a href="https://www.webconsulting.at/en/knowledge-base/6877">event-driven bots</a> in our knowledge base.</p>',
                        ],
                    ],
                ]),

                // ------------------------------------- 7. Verifiable trust
                self::v14StrategyTextmedia(
                    'verification',
                    'Trust comes from the environment',
                    'media-left',
                    'Lauren Tan (@poteto) from the SpaceX Grok Bot team shows why agent trust comes from automated checks, not longer prompts.',
                    '<p>In her <a href="https://www.youtube.com/watch?v=O_zcc6Xl12g">AI Engineer talk</a>, Lauren Tan moves clear rules into code, lets agents run the app and reserves prompts for judgement. Suppose an update leaves a TYPO3 contact form accepting an empty email address:</p><ol><li><strong>Reproduce:</strong> On a test site, the agent submits the form with and without an email address and logs both outcomes.</li><li><strong>Enforce:</strong> It adds server-side validation and automated tests for both cases.</li><li><strong>Prove:</strong> It reruns the submissions, captures screenshots and verifies that only the valid message reaches the inbox.</li><li><strong>Retain:</strong> Both tests run before every release. Our team reviews the proof before approval and rolls back if a live check fails.</li></ol><p>Read more on <a href="https://www.webconsulting.at/en/knowledge-base/6173">software factories</a> and <a href="{{page:developers/software-factories|developer-tools/software-factories|resources}}">examples in the lab</a>.</p>',
                    self::strategyImage('strategy-layer-review-8b07a8c0.webp', 'Page proofs under review', 'Hands ticking printed page proofs next to a wooden stamp, standing for human review before anything goes live.')
                ),

                // ------------------------------------- 8. Sovereignty
                self::v14StrategyTextmedia(
                    'sovereignty',
                    'Own your state, swap the model',
                    'media-right',
                    'Permissions, job history and regression tests stay inside TYPO3, so changing AI providers never forces a rebuild.',
                    '<p>Through <code>nr-llm</code> and <code>nr-vault</code>, the same workflow runs against a local model on your own servers or an EU-hosted API. Before switching providers, we replay a real multi-language job in an isolated workspace and check accuracy, data residency and cost.</p><p>TYPO3 enforces access rules before any prompt leaves the server. An account without rights to read a price list never exposes those figures to a model. If every external AI service goes offline, editors can still finish the work directly in TYPO3.</p>',
                    self::strategyImage('strategy-own-infrastructure-b72491fc.webp', 'A server cabinet in a bright office', 'A small server cabinet with its door open in a bright office, standing for infrastructure you run yourself.')
                ),

                // ------------------------------------- 9. Lab status (+ film)
                ShowcaseBlocks::block('desiderio_comparisontable', [
                    'tx_desiderio_anchor' => 'lab-status',
                    'header' => 'Where each part stands today',
                    'description' => '<p>This lab runs TYPO3 v14 live. The table separates what works today from the next milestones we are building and testing.</p>',
                    'column_items' => [
                        ['name' => 'In the lab now', 'highlighted' => 1],
                        ['name' => 'Next step', 'highlighted' => 0],
                    ],
                    'comparison_feature_items' => [
                        ['name' => 'Agent access', 'tier_values' => [['value' => 'OAuth, access tokens and user permissions'], ['value' => 'Record who delegated a task and when access ends']]],
                        ['name' => 'Tools for agents', 'tier_values' => [['value' => 'MCP server and abilities registry'], ['value' => 'Verify API coverage for every backend action']]],
                        ['name' => 'Reusable workflows', 'tier_values' => [['value' => 'Skillflow skills and review results in TYPO3'], ['value' => 'Turn failed reviews into repeatable tests']]],
                        ['name' => 'AI models and keys', 'tier_values' => [['value' => 'nr-llm for models and nr-vault for keys'], ['value' => 'Benchmark local and EU-hosted models on one job']]],
                        ['name' => 'Review before publishing', 'tier_values' => [['value' => 'Workspaces and approval before each chat write'], ['value' => 'Request a fresh review when the source changes']]],
                        ['name' => 'Traces and costs', 'tier_values' => [['value' => 'Logs of ability calls and model usage'], ['value' => 'Link cost, checkpoints and recovery to one job ID']]],
                        ['name' => 'Knowledge for agents', 'tier_values' => [['value' => 'Solr search and typed records'], ['value' => 'Check access and revision on each search result']]],
                        ['name' => 'Site for machines', 'tier_values' => [['value' => 'llms.txt, agents.md, JSON-LD and x402'], ['value' => 'Test which pages outside agents can read or buy']]],
                        ['name' => 'Agent protocols', 'tier_values' => [['value' => 'Agent Nexus demos for A2UI, AG-UI, A2A, UCP, AP2 and Poppy'], ['value' => 'Check handovers when a user declines a request']]],
                        ['name' => 'Media provenance', 'tier_values' => [['value' => 'Image credits and file metadata'], ['value' => 'Check C2PA credentials after an image is resized']]],
                    ],
                ]),

                // ------------------------------------- 10. Roadmap
                ShowcaseBlocks::block('desiderio_timeline', [
                    'tx_desiderio_anchor' => 'roadmap',
                    'header' => 'The roadmap to 2030',
                    'subheadline' => 'Start with one workflow your team knows well and expand only when results justify the review time.',
                    'items' => [
                        ['step' => 'Now', 'title' => 'Set a clear baseline', 'content' => '<p>Time a manual translation, including review. Repeat it with a bot in a workspace and compare review effort and cost per approved draft.</p>'],
                        ['step' => 'Next', 'title' => 'Automate failure tests', 'content' => '<p>Test interrupted saves, changed sources and revoked access. Keep these <a href="https://www.webconsulting.at/en/knowledge-base/6650">failure tests</a> and rerun them before changing a model, tool or prompt.</p>'],
                        ['step' => 'By 2030', 'title' => 'Scale with clear ownership', 'content' => '<p>Reuse proven abilities and approval rules across products. Assign owners to <a href="https://www.webconsulting.at/en/knowledge-base/4159">maintain each bot</a>, retire unused tools and let clients export logs.</p>'],
                    ],
                ]),

                // ------------------------------------- 11. Safeguards FAQ
                ShowcaseBlocks::block('desiderio_faq', [
                    'tx_desiderio_anchor' => 'guardrails',
                    'header' => 'Common failure modes and safeguards',
                    'subheadline' => 'Real failure reports from teams running AI agents shape the guardrails we test before going live.',
                    'items' => [
                        [
                            'question' => 'How do we prevent duplicate saves?',
                            'answer' => '<p>Teams report <a href="https://www.reddit.com/r/AI_Agents/comments/1vwfujf/what_do_you_guys_do_when_an_agent_times_out_but/">lost replies after a write succeeds</a>. Each write carries a unique idempotency key so a repeated call returns the same draft ID. If the state cannot be verified, an editor resolves it.</p>',
                        ],
                        [
                            'question' => 'What if source data changes mid-task?',
                            'answer' => '<p>An <a href="https://www.reddit.com/r/Rag/comments/1yja4pu/how_do_you_handle_a_source_changing_between/">outdated source</a> can turn a valid draft into a wrong quote. Bots check the source revision again before finalising. If it changed, the workflow refreshes the data and requests a new approval.</p>',
                        ],
                        [
                            'question' => 'How do we verify every required test ran?',
                            'answer' => '<p>One report showed an agent <a href="https://www.reddit.com/r/ClaudeCode/comments/1ww3knt/claude_kept_telling_me_all_tests_pass_after/">claiming success after one test file</a>. Releases stay blocked in CI until the test runner itself records a full pass for that exact change.</p>',
                        ],
                        [
                            'question' => 'What if drafts pile up for review?',
                            'answer' => '<p>As a <a href="https://www.reddit.com/r/ExperiencedDevs/comments/1xnl43h/the_agentic_code_review_dilemma/">code review discussion</a> highlights, human attention is finite. We cap how many changes may await review, pause new jobs when the queue is full and track review time per change.</p>',
                        ],
                        [
                            'question' => 'How do we stop loops and runaway costs?',
                            'answer' => '<p>Without bounds, an <a href="https://www.reddit.com/r/LocalLLaMA/comments/1r41h6v/how_do_you_handle_agent_loops_and_cost_overruns/">agent loop</a> can burn budget on repeated errors. Hard step, time and spend limits in code stop the run, report the cost so far and notify the assigned owner.</p>',
                        ],
                        [
                            'question' => 'What checks apply before anything goes live?',
                            'answer' => '<p>Every release checks permissions, dependencies, backups, keyboard accessibility and load times. We disclose AI contributions, document media sources and treat uploaded files as untrusted data. An assigned owner monitors the launch and rehearses a rollback.</p>',
                        ],
                    ],
                ]),

                // ------------------------------------- 12. Closing CTA
                ShowcaseBlocks::block('desiderio_ctawithimage', [
                    'header' => 'Start with one workflow',
                    'description' => '<p>Bring one routine TYPO3 task to webconsulting. Together we decide what code should handle, where an agent helps and who approves the result.</p>',
                    'cta_text' => 'Book a call',
                    'cta_link' => '{{page:resources/desiderio-powermail/callback|desiderio-powermail/callback}}',
                    'image_position' => 'right',
                    'image' => self::strategyImage('strategy-planning-call-7fe89208.webp', 'Two people planning at a table', 'Two people planning at a table with a notebook sketch and a laptop, as in a first strategy call.'),
                ]),
            ],
        ];
    }

    /**
     * @param array{file: string, title: string, alternative: string, description: string, source: string}|null $media
     * @return ShowcaseBlock
     */
    private static function v14StrategyTextmedia(string $anchor, string $header, string $layout, string $subheadline, string $content, ?array $media = null): array
    {
        $fields = [
            'tx_desiderio_anchor' => $anchor,
            'header' => $header,
            'shadcn_layout' => $layout,
            'subheadline' => $subheadline,
            'content' => $content,
            'media_rounded' => 1,
        ];

        if ($media !== null) {
            $fields['media'] = $media;
        }

        return ShowcaseBlocks::block('desiderio_textmedia', $fields);
    }

    /**
     * One of the generated editorial photos in Resources/Public/Styleguide/Strategy/.
     *
     * @return array{file: string, title: string, alternative: string, description: string, source: string}
     */
    private static function strategyImage(string $filename, string $title, string $alternative): array
    {
        return [
            'file' => 'Resources/Public/Styleguide/Strategy/' . $filename,
            'title' => $title,
            'alternative' => $alternative,
            'description' => 'Generated image for the TYPO3 v14 strategy page.',
            'source' => ShowcaseBlocks::REPO_URL,
        ];
    }
}
