<?php

namespace Database\Seeders;

use App\Models\EvalCase;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Seed the demo evaluation cases. */
    public function run(): void
    {
        $cases = [
            [
                'question' => 'Where is my order HD-48291, and when should it arrive?',
                'gold' => 'Order HD-48291 shipped on October 24 and is expected to arrive October 28. Track it at harbor.example/HD-48291.',
                'draft_a' => 'Order HD-48291 shipped on October 24 and is expected to arrive October 28. Track it at harbor.example/HD-48291.',
                'draft_b' => 'Your order is on the way and should arrive soon. You can check its tracking page online.',
            ],
            [
                'question' => 'Can I get a refund for order HD-11904?',
                'gold' => 'Order HD-11904 is eligible for a refund within 30 days of delivery. I have started the refund, which will return to your original payment method in 5–7 business days.',
                'draft_a' => 'I can help with that. Refunds are available for eligible orders and usually go back to the original payment method.',
                'draft_b' => 'Order HD-11904 is eligible for a refund within 30 days of delivery. I have started the refund, which will return to your original payment method in 5–7 business days.',
            ],
            [
                'question' => 'Can you change the delivery address for HD-77320?',
                'gold' => 'Order HD-77320 has not shipped yet, so the delivery address can still be changed. Please reply with the new address and I will update it before dispatch.',
                'draft_a' => 'Order HD-77320 has not shipped yet, so the delivery address can still be changed. Please reply with the new address and I will update it before dispatch.',
                'draft_b' => 'Address changes are sometimes possible before dispatch. Please contact support with your order details and they can check.',
            ],
        ];

        foreach ($cases as $case) {
            EvalCase::query()->updateOrCreate(
                ['question' => $case['question']],
                $case,
            );
        }
    }
}
