<?php

namespace App\Support;

/**
 * FAQ copy for the Batch 1 pages. The same arrays render the on-page accordion
 * and the FAQPage JSON-LD, so schema always matches what is live.
 * Entries flagged 'adam' stay hidden until config('site.adam_approved') is true.
 */
class PageFaqs
{
    /**
     * @return array<int, array{q: string, a: string}>
     */
    public static function for(string $page): array
    {
        $approved = (bool) config('site.adam_approved');

        return array_values(array_map(
            fn (array $faq) => ['q' => $faq['q'], 'a' => $faq['a']],
            array_filter(self::all()[$page] ?? [], fn (array $faq) => $approved || empty($faq['adam']))
        ));
    }

    /**
     * @return array<string, array<int, array{q: string, a: string, adam?: bool}>>
     */
    protected static function all(): array
    {
        return [
            'home' => [
                ['q' => 'How much do you charge for a consultation?', 'a' => 'Consultations are 100% free and confidential. We want to hear your story and help you understand your legal options without any upfront cost.'],
                ['q' => 'What are your business hours?', 'a' => 'Our main office is open Monday through Friday from 8:00 AM to 7:00 PM. You can reach us at (970) 742-7476 during those hours.'],
                ['q' => 'Where is Shapiro Law Office located?', 'a' => 'Our main office is located in the heart of Forest Hills at 70-20 Austin St, Suite 111, Forest Hills, NY 11375.'],
                ['q' => 'How does the "No Win, No Fee" policy work?', 'a' => 'No Win, No Fee. We advance all litigation costs, medical expert fees, and filing charges. If we do not recover money for your claim, you owe us nothing.'],
                ['q' => 'How long do I have to file an injury claim in New York?', 'a' => 'For most accident cases, New York gives you three years from the date of the injury to file a lawsuit. Claims against New York City or a public agency are much faster: a Notice of Claim is usually due within 90 days. Medical malpractice (2½ years) and wrongful death (2 years) have their own deadlines. Call early so no deadline is missed.'],
                ['q' => 'Can you sue for pain and suffering in New York?', 'a' => 'Yes. In a personal injury case you can claim pain and suffering along with medical bills and lost wages. After a car accident, New York\'s no-fault rules mean you can only claim pain and suffering if your injury meets the state\'s \'serious injury\' threshold. Adam can tell you where your case stands.', 'adam' => true],
                ['q' => 'Do I need a lawyer after a car accident in Queens?', 'a' => 'Not every fender-bender needs a lawyer. But if you were hurt, missed work, or the insurance company is pushing you to settle fast, it\'s worth a call. New York\'s no-fault rules and "serious injury" threshold decide what you can recover, and a lawyer can tell you where you stand.'],
            ],
        ];
    }
}
