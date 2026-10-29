# Eval Judge Desk

Eval Judge Desk is a small, recruiter-ready evaluation workbench for comparing two Harbor Desk customer-support replies against a gold answer. Edit the drafts, run the judge, and inspect both the winner and transparent overlap scores. All examples are fictional.

## How the judge works

```mermaid
flowchart LR
    A[Draft A] --> C[Deterministic token overlap]
    B[Draft B] --> C
    G[Gold answer] --> C
    C -->|Scores differ by more than 0.05| W[Overlap winner]
    C -->|Scores are within 0.05| L[Optional LLM tie-break]
    L --> W
    W --> R[Persisted judge run]
```

The scorer normalizes text to lowercase Unicode tokens and calculates the fraction of unique gold-answer tokens present in each draft. Word order does not affect the score. The LLM is only called when the scores differ by at most `0.05`; if that call fails, the deterministic overlap result is retained. Gemini requests have a 12-second timeout.

`App\Services\Llm\LlmClient` isolates the optional judge. `FakeLlmClient` is bound automatically when no Gemini API key is configured, so the application and demo continue to work offline. Set `GEMINI_API_KEY` to enable the optional Gemini judge.

## Run locally without an API key

Requirements: PHP 8.3+, Composer, Node.js 22+, and npm.

```bash
composer setup
```

`composer setup` installs PHP dependencies, creates the local environment and key, migrates SQLite, seeds the three demo cases, and installs frontend dependencies. After setup, run these in separate terminals:

```bash
php artisan serve
npm run dev
```

Open the Laravel URL (typically `http://127.0.0.1:8000`) and leave Vite running for the development assets.

No demo login is needed. The seeded cases cover order tracking, refunds, and address changes. Their IDs and customer details are fictional test data, not real tickets.

To enable Gemini, add this to `.env` and restart the app:

```dotenv
GEMINI_API_KEY=your-key
GEMINI_MODEL=gemini-2.5-flash
```

Without that setting, the offline fake judge deterministically selects Draft A for a close-score tie. Clear the key to return to offline mode.

## Tests and checks

```bash
php artisan test
composer lint:check
composer types:check
npm run check
npm run types:check
npm run build
```

The Pest feature tests exercise a guest evaluation and verify that the draft containing the gold order ID wins on overlap, assert the offline fake client binding, confirm the LLM is called only for close scores, and prove that an LLM failure falls back without breaking evaluation.

## Stack

- Laravel 13, PHP 8.3+
- Vue 3, Inertia, Tailwind CSS
- SQLite for local development
- Optional Gemini API via Laravel's HTTP client

## Data model

- `EvalCase`: customer question, gold answer, and editable starter drafts.
- `JudgeRun`: case, submitted drafts, winner, each overlap score, decision method, and optional judge reasoning.
