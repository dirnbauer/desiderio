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
     * strategy page shows how to apply these principles in ten decisions.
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
            'slug' => '/geo-ai-search',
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
     * The product principles above in practice. The comparison keeps the ten
     * original areas separate from the recommendations and pilot scenarios.
     *
     * @return ShowcasePage
     */
    private static function typo3V14StrategyPage(): array
    {
        return [
            'title' => 'TYPO3 v14 and AI agents: our strategy',
            'navTitle' => 'Strategy: TYPO3 v14 and AI agents',
            'slug' => '/typo3-v14-strategy',
            'formerSlugs' => ['/desiderio/typo3-v14-strategy'],
            'seoTitle' => '10 rules for AI agents in TYPO3 v14',
            'abstract' => 'An editor asks for 3 translations, but only 2 saves are confirmed. Our 10 rules show how the team can finish the job safely.',
            'description' => 'See how webconsulting plans to use chat, bots and AI agents in TYPO3 v14. Check the drafts after a timeout and decide what goes live.',
            'parentSlug' => 'ai',
            'content' => [
                ShowcaseBlocks::block('desiderio_herostats', [
                    'eyebrow' => 'Strategy 2026–2030',
                    'header' => 'TYPO3 v14 for editors and AI agents',
                    'subheadline' => '“Change Friday’s closing time to noon in all 3 translations.” The bot loses its connection on the last save.',
                    'primary_button_text' => 'Our 10 points',
                    'primary_button_link' => '#top-10',
                    'stats' => [
                        ['value' => '3', 'label' => 'Translations requested', 'stat_description' => 'German, Chinese and Hungarian.'],
                        ['value' => '2', 'label' => 'Drafts confirmed', 'stat_description' => 'TYPO3 confirms the German and Chinese drafts.'],
                        ['value' => '1', 'label' => 'Missing reply', 'stat_description' => 'The Hungarian draft might already exist.'],
                        ['value' => '0', 'label' => 'Blind retries', 'stat_description' => 'Check what TYPO3 saved before writing again.'],
                    ],
                ]),
                ShowcaseBlocks::block('desiderio_callout', [
                    'header' => 'What happens when the bot goes quiet?',
                    'content' => '<p>In <a href="https://x.com/eladgil/status/2133665154470683001">his forecast for 2027</a>, <a href="https://blog.eladgil.com/p/ai-10x-in-2027">Elad Gil</a> argues that AI capabilities are growing faster than teams can put them to work. Here is our test for TYPO3. Can another editor open the job tomorrow, see what was saved and finish it without creating a duplicate?</p>',
                    'variant' => 'note',
                ]),
                ShowcaseBlocks::block('desiderio_featurenumbered', [
                    'tx_desiderio_anchor' => 'top-10',
                    'header' => 'Our strategy in 10 points',
                    'subheadline' => 'These are our design goals. The table below shows what you can try in the lab today.',
                    'items' => [
                        [
                            'title' => 'Offer chat in every view',
                            'description' => '<p>Select <a href="#in-practice">any element</a> on a page, in a form or in a list. Ask for a change, compare the preview with the original and confirm it there. The usual controls stay available.</p>',
                        ],
                        [
                            'title' => '“Do it for the agents.”',
                            'description' => '<p>Following <a href="https://www.linkedin.com/pulse/apis-guillermo-rauch-aeupf">Guillermo Rauch</a>, we want an API for every action in the interface. Document inputs, results and errors. A token for saving drafts must never allow publishing.</p>',
                        ],
                        [
                            'title' => 'Use code for predictable steps',
                            'description' => '<p>Let code find the 3 translations, check permissions and verify the saved time. Use a model for wording. An agent can <a href="#workflow-vs-agent">investigate discrepancies</a> when the next step depends on what it finds.</p>',
                        ],
                        [
                            'title' => 'Use bots for updates and routine checks',
                            'description' => '<p>Have a bot <a href="{{page:software/t3-ops}}">test updates on a copy</a>. Schedule checks for broken links, missing backups and forms that no longer work. Attach a reproducible example to each report.</p>',
                        ],
                        [
                            'title' => 'Build bots that survive a restart',
                            'description' => '<p>Save progress outside the chat. <a href="#durable-bots">Check the last result</a> before resuming unfinished work. Give unresolved cases to a named person.</p>',
                        ],
                        [
                            'title' => 'Keep people in charge of publishing',
                            'description' => '<p>Give each bot only the access it needs. An editor compares the drafts in a <a href="{{page:features/easy-workspace}}">TYPO3 workspace</a> and decides which changes go live.</p>',
                        ],
                        [
                            'title' => 'Show where each answer came from',
                            'description' => '<p>Check read access and cite the source revision. When a source changes, flag affected <a href="https://www.webconsulting.at/en/knowledge-base/4020">knowledge base entries</a> and translations for review.</p>',
                        ],
                        [
                            'title' => 'Keep providers interchangeable',
                            'description' => '<p>Keep job state, permissions and tests in your own system. <a href="#provider-switch">Switch the model behind the API</a> and check that the same rules still apply.</p>',
                        ],
                        [
                            'title' => 'Build a software factory',
                            'description' => '<p>Turn each bug into a test. A coding agent proposes a fix. An independent test run and a human review decide whether the <a href="#software-factory">fix can ship</a>.</p>',
                        ],
                        [
                            'title' => 'Measure the cost per approved result',
                            'description' => '<p>Count <a href="#roadmap">retries, review time and corrections</a>. Set a time and spending limit per job. Turn each failure into a test for the next run.</p>',
                        ],
                    ],
                ]),

                ShowcaseBlocks::block('desiderio_featuretimeline', [
                    'tx_desiderio_anchor' => 'durable-bots',
                    'header' => 'The missing reply from TYPO3',
                    'subheadline' => 'Our plan for a durable bot is to store progress in a database. After a restart a worker picks up open jobs and checks each result, even if the chat is closed.',
                    'items' => [
                        [
                            'step' => '1',
                            'title' => 'Save a checkpoint for each language',
                            'description' => '<p>Before writing, store the job ID, language, source revision and owner. Give each save a unique key. Record the draft ID when TYPO3 replies.</p>',
                        ],
                        [
                            'step' => '2',
                            'title' => 'Look up the Hungarian draft',
                            'description' => '<p>Check access again, then look up the key in the workspace. Verify the source revision and the Friday closing time. Only mark the draft complete if it says noon. Leave the other 2 drafts alone.</p>',
                        ],
                        [
                            'step' => '3',
                            'title' => 'Retry only when safe',
                            'description' => '<p>Only retry a confirmed missing draft after a temporary failure. The service must reject duplicates. In this example, reuse the key after 1 minute and once more after 5 minutes. Stop if access or the source changes.</p>',
                        ],
                        [
                            'step' => '4',
                            'title' => 'Hand the open case to the editor',
                            'description' => '<p>Wrong time, unknown result or both retries failed? Pause the job and notify the assigned editor. The job shows the error, drafts and last confirmed step. The editor can correct the draft, resume after checking or cancel.</p>',
                        ],
                    ],
                ]),
                ShowcaseBlocks::block('desiderio_callout', [
                    'header' => 'Try closing the chat halfway through',
                    'content' => '<p>Reopen the job. Expect 1 draft per language or a visible request for help. The live pages must stay unchanged. The <a href="https://www.webconsulting.at/en/knowledge-base/6877">webconsulting knowledge base</a> explains how bots can wait between events.</p>',
                    'variant' => 'note',
                ]),

                self::v14StrategyTextmedia(
                    'workflow-vs-agent',
                    'When to use a workflow or an agent',
                    'media-right',
                    'The same invoice can give you two very different jobs.',
                    '<p><strong>Check the total.</strong> A workflow follows fixed steps. It reads the items, adds them up in code and sends the invoice for approval. A mismatch stops the process.</p><p><strong>Find out why payment is late.</strong> An agent chooses its next step from the evidence. It might check the invoice, a delivery note or a reminder. It cites its sources and flags missing documents. Only the accounts team can release a payment.</p><p>Try the example in our <a href="https://www.webconsulting.at/blog/ki-workshop">AI workshop in German</a>.</p>',
                    self::strategyImage('strategy-why-now-e77b0626.webp', 'Page proofs on an editorial desk', 'Printed page layouts, a pencil and a closed laptop on a desk, standing for web work that is about to change.')
                ),

                ShowcaseBlocks::block('desiderio_featurealternating', [
                    'tx_desiderio_anchor' => 'in-practice',
                    'header' => 'How we apply the rules',
                    'subheadline' => 'Three examples from webconsulting show where people give instructions, where code runs and where the team takes over.',
                    'items' => [
                        [
                            'title' => 'Preview a change in chat',
                            'description' => '<p>Our plan is to let you select the opening hours and type “Close at noon on Friday.” An <a href="https://www.webconsulting.at/en/knowledge-base/6778">interactive preview</a> shows the old and new times for each language. Select which drafts to save.</p><p>Today, <a href="{{page:ai/ai-assistant}}">AI Chat in the lab</a> already knows the current TYPO3 page and asks before writing. Its nr-mcp-agent panel uses Lit and shadcn/ui styles. The tools run through nr-llm. Our <a href="https://www.webconsulting.at/chatbot">website chat</a> uses the AI SDK for React.</p>',
                            'image' => ShowcaseBlocks::screenshot('feature-ai-assistant-toolbar-733f6769.webp', 'The chat follows you through the backend', 'AI Chat beside the TYPO3 Layout module, with the current page selected as context.', 'Live screenshot from the TYPO3 v14 lab.'),
                        ],
                        [
                            'title' => 'Test an update before release',
                            'description' => '<p>In <a href="{{page:software/t3-ops}}">T3 Ops</a>, scripts check the backup, run the update on a staging copy and compare pages before and after.</p><p>If a form fails, hold the release. A developer gets the failing test and the screenshots. A person approves the tested version for release.</p><p>For the next test, have a bot <a href="https://www.webconsulting.at/en/knowledge-base/5532">check form accessibility</a>. Remove a field label on the test site. The report should identify the field. A reviewer then tests keyboard navigation.</p>',
                            'image' => ShowcaseBlocks::screenshot('frontend-feature-t3ops-update-assistant-0c6c3071.webp', 'Review the update on a copy', 'T3 Ops overview of four demo projects, their TYPO3 versions and the pages selected for testing.', 'Screenshot of the T3 Ops demo with fictional sites.'),
                        ],
                        [
                            'title' => 'Check what an agent could do',
                            'description' => '<p>An editor can save a draft in TYPO3. We want an agent to do the same via an API, the command line or the Model Context Protocol (MCP). The <a href="{{page:ai/typo3-abilities}}">abilities registry</a> lists the actions and their permissions.</p><p>Try a token that allows drafting but excludes publishing. Saving a draft should work. A request to publish must fail, appear in the log and leave the live page unchanged.</p>',
                            'image' => ShowcaseBlocks::screenshot('feature-typo3-abilities-traces-878eacc5.webp', 'Every attempt is traced, denials included', 'Traces table, newest first, with ok and failed runs from MCP and CLI, durations, backend user ids and JSON inputs.', 'Live screenshot from the TYPO3 v14 lab.'),
                        ],
                    ],
                ]),

                ShowcaseBlocks::block('desiderio_comparisontable', [
                    'tx_desiderio_anchor' => 'lab-status',
                    'header' => 'Where each part stands today',
                    'description' => '<p>These are the 10 areas we track in the lab. The last column lists work we still want to test, including the recovery plan above.</p>',
                    'column_items' => [
                        ['name' => 'In the lab now', 'highlighted' => 0],
                        ['name' => 'Next step', 'highlighted' => 0],
                    ],
                    'comparison_feature_items' => [
                        ['name' => 'Agent access', 'tier_values' => [['value' => 'OAuth, access tokens and user permissions'], ['value' => 'Record who delegated a task and when access ends']]],
                        ['name' => 'Tools for agents', 'tier_values' => [['value' => 'MCP server and abilities registry'], ['value' => 'Check every interface action has an API equivalent']]],
                        ['name' => 'Reusable workflows', 'tier_values' => [['value' => 'Skillflow skills and review results in TYPO3'], ['value' => 'Turn failed reviews into repeatable tests']]],
                        ['name' => 'AI models and keys', 'tier_values' => [['value' => 'nr-llm for models and nr-vault for keys'], ['value' => 'Repeat a job with a local and an EU-hosted model']]],
                        ['name' => 'Review before publishing', 'tier_values' => [['value' => 'Workspaces and approval before each chat write'], ['value' => 'Request a fresh review when the source changes']]],
                        ['name' => 'Traces and costs', 'tier_values' => [['value' => 'Logs of ability calls and model usage'], ['value' => 'Link cost, saved steps and recovery to one job ID']]],
                        ['name' => 'Knowledge for agents', 'tier_values' => [['value' => 'Solr search and typed records'], ['value' => 'Check access and revision on each search result']]],
                        ['name' => 'Site for machines', 'tier_values' => [['value' => 'llms.txt, agents.md, JSON-LD and x402'], ['value' => 'Test which pages outside agents can read or buy']]],
                        ['name' => 'Agent protocols', 'tier_values' => [['value' => 'Agent Nexus demos for A2UI, AG-UI, A2A, UCP, AP2 and Poppy'], ['value' => 'Check handovers when a user declines a request']]],
                        ['name' => 'Media provenance', 'tier_values' => [['value' => 'Image credits and file metadata'], ['value' => 'Check C2PA credentials after an image is resized']]],
                    ],
                ]),

                self::v14StrategyTextmedia(
                    'software-factory',
                    'A software factory for a broken form',
                    'media-left',
                    'After an update, the contact form accepts an empty email address. Give the team a test it can run again.',
                    '<ol><li><strong>Reproduce the fault.</strong> The ticket includes a failing example and a valid submission that must still work.</li><li><strong>Prepare a small fix.</strong> A coding agent works on a separate branch. The team’s test system runs both cases and the full set of required checks.</li><li><strong>Review the evidence.</strong> A developer checks the change and the test report. After approval, release the tested version and check the form again.</li><li><strong>Keep a way back.</strong> If the live check fails, stop the rollout and restore the last working version.</li></ol><p>The <a href="https://www.webconsulting.at/en/knowledge-base/6173">software factory example</a> shows why teams share tools, tests and instructions. See more <a href="{{page:developer-tools/software-factories|resources}}">examples from the lab</a>.</p>',
                    self::strategyImage('strategy-layer-review-8b07a8c0.webp', 'Page proofs under review', 'Hands ticking printed page proofs next to a wooden stamp, standing for human review before anything goes live.')
                ),

                ShowcaseBlocks::block('desiderio_faq', [
                    'tx_desiderio_anchor' => 'failure-tests',
                    'header' => 'What goes wrong in practice',
                    'subheadline' => 'These reports from Reddit describe individual experiences. Each gives us a test we can run before handing work to a bot.',
                    'items' => [
                        [
                            'question' => 'How do we catch duplicate saves?',
                            'answer' => '<p>Simulate a <a href="https://www.reddit.com/r/AI_Agents/comments/1vwfujf/what_do_you_guys_do_when_an_agent_times_out_but/">lost reply after a save</a>. Send the same job twice. The service should return the same draft ID both times. If it cannot check the result, ask a person to resolve it.</p>',
                        ],
                        [
                            'question' => 'What if the price changes mid-task?',
                            'answer' => '<p>Try the <a href="https://www.reddit.com/r/Rag/comments/1yja4pu/how_do_you_handle_a_source_changing_between/">outdated source case</a>. Change a price after the bot reads it. Before sending a quote, check the revision again. If it changed, get a fresh price and a new approval.</p>',
                        ],
                        [
                            'question' => 'Did the agent run every required test?',
                            'answer' => '<p>An agent <a href="https://www.reddit.com/r/ClaudeCode/comments/1ww3knt/claude_kept_telling_me_all_tests_pass_after/">reported success after one test file</a>. Leave a second required test failing. The release must stay blocked until the test system records a full pass for that exact change.</p>',
                        ],
                        [
                            'question' => 'What if changes pile up for review?',
                            'answer' => '<p>A <a href="https://www.reddit.com/r/ExperiencedDevs/comments/1xnl43h/the_agentic_code_review_dilemma/">discussion about code review</a> raises a practical limit. Set a maximum number of changes awaiting review. When the queue is full, pause new jobs. Measure how long a person needs to check each change.</p>',
                        ],
                        [
                            'question' => 'How do we stop a costly loop?',
                            'answer' => '<p>Simulate a <a href="https://www.reddit.com/r/LocalLLaMA/comments/1r41h6v/how_do_you_handle_agent_loops_and_cost_overruns/">loop with no progress</a>. Make the tool return the same error. The program must stop at its limit, show the cost so far and say who takes over.</p>',
                        ],
                    ],
                ]),

                self::v14StrategyTextmedia(
                    'provider-switch',
                    'Test a change of provider',
                    'media-right',
                    'Export the task, rules and history. Run the same translation with a second provider in a test workspace. Both runs must produce 3 drafts with the correct time and leave the live site unchanged.',
                    '<p>Try a model on your own servers and one hosted in the EU. Check where each sends the text, stores logs and keeps backups. Use only the data the task needs.</p><p>Repeat the test with an account that cannot read the price list. The system must block access before either model sees a price. A person must still be able to finish the job if both services fail.</p>',
                    self::strategyImage('strategy-own-infrastructure-b72491fc.webp', 'A server cabinet in a bright office', 'A small server cabinet with its door open in a bright office, standing for infrastructure you run yourself.')
                ),

                ShowcaseBlocks::block('desiderio_timeline', [
                    'tx_desiderio_anchor' => 'roadmap',
                    'header' => 'The roadmap to 2030',
                    'subheadline' => 'Start with one task your team already knows. Expand only when you can show that the result is worth the review time.',
                    'items' => [
                        ['step' => 'Now', 'title' => 'Set a baseline', 'content' => '<p>Time a manual translation, including review. Repeat it with a bot in a workspace. Count approved drafts, corrections and total cost per approved draft.</p>'],
                        ['step' => 'Next', 'title' => 'Test the failure cases', 'content' => '<p>Interrupt a save, change the source and withdraw access. Rerun these <a href="https://www.webconsulting.at/en/knowledge-base/6650">failure tests</a> before changing a model, tool or instruction.</p>'],
                        ['step' => 'By 2030', 'title' => 'Reuse what works across products', 'content' => '<p>Reuse tested actions and approval rules across products. Assign someone to <a href="https://www.webconsulting.at/en/knowledge-base/4159">maintain each bot</a>, remove unused tools and repeat the tests after every change. Clients can export the log.</p>'],
                    ],
                ]),
                ShowcaseBlocks::block('desiderio_callout', [
                    'header' => 'Before anything goes live',
                    'content' => '<p>Review access, dependencies and backups. Test the page with a keyboard and check load times. Label AI contributions and document image sources. Treat instructions inside uploaded files as untrusted text. Assign someone to monitor the release and rehearse a restore.</p>',
                    'variant' => 'note',
                ]),
                ShowcaseBlocks::block('desiderio_ctawithimage', [
                    'header' => 'Bring one task to webconsulting',
                    'description' => '<p>Bring a routine job and one case that went wrong. We’ll decide what code can handle, where an agent helps and who approves the result.</p>',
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
