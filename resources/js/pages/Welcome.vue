<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

type EvalCase = {
    id: number;
    question: string;
    gold: string;
    draftA: string;
    draftB: string;
};

type JudgeResult = {
    id: number;
    winner: 'A' | 'B';
    overlapA: number;
    overlapB: number;
    method: 'overlap' | 'llm';
    reasoning: string | null;
};

const props = defineProps<{
    cases: EvalCase[];
    selectedCaseId: number | null;
    result: JudgeResult | null;
    geminiEnabled: boolean;
}>();

const selectedCase = computed(
    () => props.cases.find((item) => item.id === props.selectedCaseId) ?? null,
);

const form = useForm({
    eval_case_id: props.selectedCaseId ?? 0,
    draft_a: selectedCase.value?.draftA ?? '',
    draft_b: selectedCase.value?.draftB ?? '',
});

watch(
    () => props.selectedCaseId,
    () => {
        if (!selectedCase.value) {
            return;
        }

        form.eval_case_id = selectedCase.value.id;
        form.draft_a = selectedCase.value.draftA;
        form.draft_b = selectedCase.value.draftB;
        form.clearErrors();
    },
);

function chooseCase(event: Event) {
    const id = Number((event.target as HTMLSelectElement).value);
    router.get(
        '/',
        { case: id },
        { preserveScroll: true, preserveState: false },
    );
}

function evaluate() {
    form.post('/evaluate', { preserveScroll: true });
}

function percent(score: number) {
    return `${Math.round(score * 100)}%`;
}
</script>

<template>
    <Head title="Eval Judge Desk">
        <meta
            name="description"
            content="Compare two Harbor Desk support replies with deterministic overlap scoring and an optional AI judge."
        />
    </Head>

    <div class="min-h-screen bg-[#f5f6f3] text-[#17231f]">
        <header class="border-b border-[#e3e8e3] bg-white">
            <div
                class="mx-auto flex max-w-[1440px] items-center justify-between px-6 py-4 lg:px-10"
            >
                <a
                    href="/"
                    class="flex items-center gap-3"
                    aria-label="Eval Judge Desk home"
                >
                    <span
                        class="grid h-10 w-10 place-items-center rounded-xl bg-[#153f35] text-[#d9f26b]"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            class="h-5 w-5"
                            aria-hidden="true"
                        >
                            <path
                                d="M5 6.5h14M5 12h9M5 17.5h6"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />
                            <path
                                d="m16 16 2 2 4-5"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </span>
                    <span>
                        <span class="block text-sm font-bold tracking-[-0.02em]"
                            >Harbor Desk</span
                        >
                        <span
                            class="block text-[11px] font-medium tracking-[0.08em] text-[#79867f] uppercase"
                            >Eval Judge Desk</span
                        >
                    </span>
                </a>

                <div
                    class="flex items-center gap-3 text-xs font-semibold text-[#65736c]"
                >
                    <span
                        class="hidden rounded-full border border-[#e3e8e3] px-3 py-1.5 sm:inline-flex"
                        >EVALUATION WORKSPACE</span
                    >
                    <span
                        class="flex items-center gap-2 rounded-full bg-[#f0f5eb] px-3 py-1.5 text-[#35654d]"
                    >
                        <span
                            class="h-1.5 w-1.5 rounded-full bg-[#55a66e]"
                        ></span>
                        {{
                            geminiEnabled ? 'Gemini connected' : 'Offline-ready'
                        }}
                    </span>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-[1440px] px-6 py-8 lg:px-10 lg:py-11">
            <section
                class="mb-8 flex flex-col justify-between gap-6 md:flex-row md:items-end"
            >
                <div class="max-w-2xl">
                    <div
                        class="mb-3 flex items-center gap-2 text-xs font-bold tracking-[0.12em] text-[#587267] uppercase"
                    >
                        <span class="h-px w-6 bg-[#9daa9f]"></span>
                        Quality assurance · Support replies
                    </div>
                    <h1
                        class="text-3xl font-semibold tracking-[-0.045em] text-[#17231f] sm:text-4xl"
                    >
                        Which reply gets it right?
                    </h1>
                    <p
                        class="mt-3 max-w-xl text-[15px] leading-6 text-[#65736c]"
                    >
                        Compare two drafts against the gold answer. A
                        transparent token-overlap score leads; an AI judge only
                        steps in when the scores are close.
                    </p>
                </div>

                <div class="flex w-full flex-col gap-2 md:max-w-[300px]">
                    <label
                        for="case-picker"
                        class="text-[11px] font-bold tracking-[0.1em] text-[#77857e] uppercase"
                        >Evaluation case</label
                    >
                    <div class="relative">
                        <select
                            id="case-picker"
                            :value="selectedCaseId ?? ''"
                            class="w-full appearance-none rounded-xl border border-[#dce3dc] bg-white px-4 py-3 pr-10 text-sm font-semibold text-[#25352e] shadow-sm transition outline-none focus:border-[#558b70] focus:ring-4 focus:ring-[#558b70]/10"
                            @change="chooseCase"
                        >
                            <option
                                v-for="(item, index) in cases"
                                :key="item.id"
                                :value="item.id"
                            >
                                Case {{ String(index + 1).padStart(2, '0') }} ·
                                {{ item.question }}
                            </option>
                        </select>
                        <svg
                            class="pointer-events-none absolute top-1/2 right-4 h-4 w-4 -translate-y-1/2 text-[#748178]"
                            viewBox="0 0 20 20"
                            fill="none"
                            aria-hidden="true"
                        >
                            <path
                                d="m5 7.5 5 5 5-5"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </div>
                </div>
            </section>

            <section
                v-if="selectedCase"
                class="mb-6 grid gap-4 lg:grid-cols-[minmax(0,1.7fr)_minmax(260px,0.8fr)]"
            >
                <div
                    class="rounded-2xl border border-[#e1e7df] bg-white p-5 shadow-[0_2px_8px_rgba(27,49,39,0.025)] sm:p-6"
                >
                    <div
                        class="mb-3 flex items-center gap-2 text-[11px] font-bold tracking-[0.12em] text-[#718078] uppercase"
                    >
                        <svg
                            class="h-4 w-4 text-[#6e8f7a]"
                            viewBox="0 0 20 20"
                            fill="none"
                            aria-hidden="true"
                        >
                            <path
                                d="M3.5 4.5h13v9h-7l-4 3v-3h-2v-9Z"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linejoin="round"
                            />
                        </svg>
                        Customer question
                    </div>
                    <p
                        class="text-[17px] leading-7 font-medium tracking-[-0.015em] text-[#263a31]"
                    >
                        {{ selectedCase.question }}
                    </p>
                </div>
                <div
                    class="rounded-2xl border border-[#dce7dc] bg-[#edf4eb] p-5 sm:p-6"
                >
                    <div
                        class="mb-3 flex items-center gap-2 text-[11px] font-bold tracking-[0.12em] text-[#52725d] uppercase"
                    >
                        <svg
                            class="h-4 w-4"
                            viewBox="0 0 20 20"
                            fill="none"
                            aria-hidden="true"
                        >
                            <path
                                d="m10 2.5 2.2 4.4 4.8.7-3.5 3.4.8 4.8-4.3-2.3-4.3 2.3.8-4.8L3 7.6l4.8-.7L10 2.5Z"
                                stroke="currentColor"
                                stroke-width="1.35"
                                stroke-linejoin="round"
                            />
                        </svg>
                        Gold answer
                    </div>
                    <p class="text-sm leading-6 text-[#3e5949]">
                        {{ selectedCase.gold }}
                    </p>
                </div>
            </section>

            <div
                v-if="result"
                class="mb-6 overflow-hidden rounded-2xl border border-[#1a483b] bg-[#173f34] text-white shadow-[0_8px_24px_rgba(26,61,49,0.12)]"
            >
                <div
                    class="flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6"
                >
                    <div class="flex items-start gap-4">
                        <span
                            class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-[#d9f26b] text-[#204535]"
                        >
                            <svg
                                class="h-5 w-5"
                                viewBox="0 0 20 20"
                                fill="none"
                                aria-hidden="true"
                            >
                                <path
                                    d="m4 10.5 4 4 8-9"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </span>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2
                                    class="text-lg font-semibold tracking-[-0.02em]"
                                >
                                    Draft {{ result.winner }} is the stronger
                                    reply
                                </h2>
                                <span
                                    class="rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-bold tracking-[0.1em] text-[#d9f26b] uppercase"
                                    >{{
                                        result.method === 'llm'
                                            ? 'Judge tie-break'
                                            : 'Overlap winner'
                                    }}</span
                                >
                            </div>
                            <p
                                v-if="result.reasoning"
                                class="mt-1.5 max-w-2xl text-sm leading-5 text-[#d1ded5]"
                            >
                                {{ result.reasoning }}
                            </p>
                            <p
                                v-else
                                class="mt-1.5 text-sm leading-5 text-[#d1ded5]"
                            >
                                The overlap metric found the closest match to
                                the gold answer.
                            </p>
                        </div>
                    </div>
                    <div class="flex gap-3 sm:pl-5">
                        <div
                            class="min-w-[105px] rounded-xl border border-white/10 bg-white/[0.06] px-4 py-3"
                        >
                            <div
                                class="text-[10px] font-bold tracking-[0.1em] text-[#bdcbc2] uppercase"
                            >
                                Draft A
                            </div>
                            <div
                                class="mt-1 text-xl font-semibold tabular-nums"
                            >
                                {{ percent(result.overlapA) }}
                            </div>
                        </div>
                        <div
                            class="min-w-[105px] rounded-xl border border-white/10 bg-white/[0.06] px-4 py-3"
                        >
                            <div
                                class="text-[10px] font-bold tracking-[0.1em] text-[#bdcbc2] uppercase"
                            >
                                Draft B
                            </div>
                            <div
                                class="mt-1 text-xl font-semibold tabular-nums"
                            >
                                {{ percent(result.overlapB) }}
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="flex flex-wrap items-center gap-x-2 gap-y-1 border-t border-white/10 px-6 py-3 text-xs text-[#c3d2c8]"
                >
                    <span class="font-bold text-[#d9f26b]"
                        >How it was decided</span
                    >
                    <span
                        >Unique gold-answer tokens present in each draft ÷
                        unique gold-answer tokens.</span
                    >
                    <span v-if="result.method === 'llm'"
                        >Scores were within 5 points, so the judge broke the
                        tie.</span
                    >
                </div>
            </div>

            <section v-if="selectedCase" class="grid gap-4 lg:grid-cols-2">
                <article
                    class="overflow-hidden rounded-2xl border border-[#e0e6df] bg-white shadow-[0_2px_8px_rgba(27,49,39,0.025)]"
                >
                    <div
                        class="flex items-center justify-between border-b border-[#edf0ec] px-5 py-4 sm:px-6"
                    >
                        <div class="flex items-center gap-3">
                            <span
                                class="grid h-8 w-8 place-items-center rounded-lg bg-[#eef3ef] text-sm font-bold text-[#536b5d]"
                                >A</span
                            >
                            <div>
                                <h2 class="text-sm font-bold text-[#283a31]">
                                    Draft A
                                </h2>
                                <p class="mt-0.5 text-xs text-[#819087]">
                                    Candidate reply
                                </p>
                            </div>
                        </div>
                        <span
                            v-if="result"
                            class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase"
                            :class="
                                result.winner === 'A'
                                    ? 'bg-[#eaf4db] text-[#47703e]'
                                    : 'bg-[#f0f2ef] text-[#758078]'
                            "
                            >{{
                                result.winner === 'A'
                                    ? 'Winner'
                                    : `${percent(result.overlapA)} overlap`
                            }}</span
                        >
                    </div>
                    <textarea
                        v-model="form.draft_a"
                        aria-label="Draft A reply"
                        class="min-h-[210px] w-full resize-y border-0 bg-white px-5 py-5 text-sm leading-6 text-[#394b42] outline-none placeholder:text-[#a0aaa3] focus:ring-0 sm:px-6"
                        placeholder="Write the first candidate reply…"
                    ></textarea>
                    <p
                        v-if="form.errors.draft_a"
                        class="px-6 pb-4 text-xs font-medium text-red-600"
                    >
                        {{ form.errors.draft_a }}
                    </p>
                </article>

                <article
                    class="overflow-hidden rounded-2xl border border-[#e0e6df] bg-white shadow-[0_2px_8px_rgba(27,49,39,0.025)]"
                >
                    <div
                        class="flex items-center justify-between border-b border-[#edf0ec] px-5 py-4 sm:px-6"
                    >
                        <div class="flex items-center gap-3">
                            <span
                                class="grid h-8 w-8 place-items-center rounded-lg bg-[#eef3ef] text-sm font-bold text-[#536b5d]"
                                >B</span
                            >
                            <div>
                                <h2 class="text-sm font-bold text-[#283a31]">
                                    Draft B
                                </h2>
                                <p class="mt-0.5 text-xs text-[#819087]">
                                    Candidate reply
                                </p>
                            </div>
                        </div>
                        <span
                            v-if="result"
                            class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase"
                            :class="
                                result.winner === 'B'
                                    ? 'bg-[#eaf4db] text-[#47703e]'
                                    : 'bg-[#f0f2ef] text-[#758078]'
                            "
                            >{{
                                result.winner === 'B'
                                    ? 'Winner'
                                    : `${percent(result.overlapB)} overlap`
                            }}</span
                        >
                    </div>
                    <textarea
                        v-model="form.draft_b"
                        aria-label="Draft B reply"
                        class="min-h-[210px] w-full resize-y border-0 bg-white px-5 py-5 text-sm leading-6 text-[#394b42] outline-none placeholder:text-[#a0aaa3] focus:ring-0 sm:px-6"
                        placeholder="Write the second candidate reply…"
                    ></textarea>
                    <p
                        v-if="form.errors.draft_b"
                        class="px-6 pb-4 text-xs font-medium text-red-600"
                    >
                        {{ form.errors.draft_b }}
                    </p>
                </article>
            </section>

            <div
                v-if="cases.length"
                class="mt-5 flex flex-col gap-4 rounded-2xl border border-[#e0e6df] bg-white px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6"
            >
                <div
                    class="flex items-start gap-3 text-xs leading-5 text-[#758178]"
                >
                    <svg
                        class="mt-0.5 h-4 w-4 shrink-0 text-[#728c7c]"
                        viewBox="0 0 20 20"
                        fill="none"
                        aria-hidden="true"
                    >
                        <circle
                            cx="10"
                            cy="10"
                            r="7.5"
                            stroke="currentColor"
                            stroke-width="1.4"
                        />
                        <path
                            d="M10 9v4M10 6.5h.01"
                            stroke="currentColor"
                            stroke-width="1.6"
                            stroke-linecap="round"
                        />
                    </svg>
                    <p>
                        <span class="font-semibold text-[#53635a]"
                            >Judge flow:</span
                        >
                        deterministic token overlap first.
                        {{
                            geminiEnabled
                                ? 'Gemini evaluates close scores (≤ 0.05).'
                                : 'With no API key, the offline fake judge handles close scores.'
                        }}
                        All runs are saved for this demo.
                    </p>
                </div>
                <button
                    type="button"
                    :disabled="form.processing || !selectedCase"
                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#173f34] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#245847] focus:ring-4 focus:ring-[#558b70]/20 focus:outline-none disabled:cursor-wait disabled:opacity-60"
                    @click="evaluate"
                >
                    <svg
                        v-if="!form.processing"
                        class="h-4 w-4 text-[#d9f26b]"
                        viewBox="0 0 20 20"
                        fill="none"
                        aria-hidden="true"
                    >
                        <path
                            d="m11.5 2-7 9h5l-1 7 7-9h-5l1-7Z"
                            stroke="currentColor"
                            stroke-width="1.5"
                            stroke-linejoin="round"
                        />
                    </svg>
                    <span
                        v-else
                        class="h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white"
                    ></span>
                    {{ form.processing ? 'Scoring drafts…' : 'Run evaluation' }}
                </button>
            </div>
            <p
                v-if="form.errors.eval_case_id"
                class="mt-3 text-sm font-medium text-red-600"
            >
                {{ form.errors.eval_case_id }}
            </p>

            <footer
                class="mt-8 flex flex-col gap-2 border-t border-[#e1e6df] pt-5 text-[11px] font-medium text-[#8a958e] sm:flex-row sm:items-center sm:justify-between"
            >
                <span
                    >Eval Judge Desk
                    <span class="px-1.5 text-[#c5cdc6]">/</span> Transparent
                    evaluation for support quality</span
                >
                <span
                    >Laravel 13 <span class="px-1.5 text-[#c5cdc6]">·</span> Vue
                    3 <span class="px-1.5 text-[#c5cdc6]">·</span> Optional
                    Gemini</span
                >
            </footer>
        </main>
    </div>
</template>
