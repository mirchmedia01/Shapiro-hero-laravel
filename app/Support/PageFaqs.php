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
                ['q' => 'Can you sue for pain and suffering in New York?', 'a' => 'Yes. In a personal injury case you can claim pain and suffering along with medical bills and lost wages. After a car accident, New York\'s no-fault rules mean you can only claim pain and suffering if your injury meets the state\'s \'serious injury\' threshold. Adam can tell you where your case stands.'],
                ['q' => 'Do I need a lawyer after a car accident in Queens?', 'a' => 'Not every fender-bender needs a lawyer. But if you were hurt, missed work, or the insurance company is pushing you to settle fast, it\'s worth a call. New York\'s no-fault rules and "serious injury" threshold decide what you can recover, and a lawyer can tell you where you stand.'],
            ],
            'about' => [
                ['q' => 'Who is Adam Shapiro?', 'a' => "Adam L. Shapiro is a New York personal injury lawyer and the founder of Adam L. Shapiro & Associates in Forest Hills, Queens, the 'Need a Hero? Call Shapiro' firm. He was admitted in New York and Florida in 1994, spent years defending insurance companies such as Lloyd's of London, Harley Davidson and Ford Motor Credit, and has represented injured people since 1997."],
            ],
            'pi' => [
                ['q' => 'How do I know if I have a personal injury case?', 'a' => 'If someone else\'s negligence caused your injury and you suffered real harm because of it, you likely have a case. The best way to know for certain is a free call with Adam. No obligation, no pressure.'],
                ['q' => 'What does it cost to hire a personal injury lawyer?', 'a' => 'Nothing upfront. We work on contingency. You pay nothing unless we win your case. No hourly fees, and no out-of-pocket costs during the litigation.'],
                ['q' => 'Should I talk to the insurance company before calling you?', 'a' => 'No. Do not give a recorded statement, accept any offer, or sign anything before speaking with us. A single recorded statement can seriously damage your claim. Call us first.'],
                ['q' => 'What if my injury does not seem that serious right now?', 'a' => 'Some injuries worsen days or weeks after the accident. A gap in medical treatment is one of the first things insurers use to reduce your claim. See a doctor immediately after any accident, even if you feel fine initially.'],
                ['q' => 'What if the accident was partly my fault?', 'a' => 'You can still recover under New York\'s pure comparative negligence law. Your compensation is reduced by your share of fault, but not eliminated. Call us and we will tell you exactly where you stand.'],
                ['q' => 'How long will my case take?', 'a' => 'Straightforward cases can settle in months. Complex cases involving serious injuries or disputed liability can take longer. We keep you informed at every stage and we never push you toward a fast settlement that undervalues your claim.'],
                ['q' => 'Do you handle cases in Spanish?', 'a' => 'Yes. Full legal services in English and Spanish. Hablamos Español. We ensure language is never an obstacle to justice.'],
                ['q' => 'How much does a personal injury lawyer cost?', 'a' => 'Personal injury cases are usually handled on a contingency fee: no legal fee up front, and the fee is a percentage of the money recovered. If nothing is recovered, you owe no fee and no case costs.'],
                ['q' => 'How long do I have to file a personal injury claim in New York?', 'a' => 'In most accident cases you have three years from the injury to file a lawsuit in New York. Claims against New York City or another public agency usually need a Notice of Claim within 90 days. Medical malpractice (generally 2½ years) and wrongful death (generally 2 years) have their own limits.'],
                ['q' => 'Can you sue for pain and suffering in New York?', 'a' => 'Yes. In a personal injury case you can claim pain and suffering along with medical bills and lost wages. After a car accident, New York\'s no-fault rules mean you can only claim pain and suffering if your injury meets the state\'s \'serious injury\' threshold. Adam can tell you where your case stands.'],
            ],
            'construction' => [
                ['q' => 'Do I need a lawyer if I was injured on a job site?', 'a' => 'Yes, especially if parties beyond your direct employer contributed to the accident. Workers’ comp caps your recovery and excludes pain and suffering entirely. A third-party lawsuit can recover significantly more. We evaluate both from the first call.'],
                ['q' => 'How long do I have to file a construction accident claim in New York?', 'a' => 'Three years for most construction accident claims. If a government entity owns the site, a Notice of Claim must be filed within 90 days of the accident. Do not wait.'],
                ['q' => 'How are damages calculated in a construction accident case?', 'a' => 'Based on injury severity, lost income, future medical needs, and impact on quality of life. We work with medical and economic experts to build a damage picture that reflects the full long-term cost, not just the immediate bills.'],
                ['q' => 'What if I was partly at fault for the accident?', 'a' => 'Under Labor Law 240, your own conduct is generally not a defense the property owner can use against you. Under Labor Law 241, your recovery is reduced proportionally but not eliminated. Either way, you have a case worth fighting.'],
                ['q' => 'Do construction accident attorneys work on contingency?', 'a' => 'Yes. We charge nothing unless we recover money for you. No upfront fees. No hourly charges. The consultation is free.'],
                ['q' => 'Do I need to be in a union to file a construction accident claim?', 'a' => 'No. New York\'s Labor Law protections apply to union and non-union workers alike. What matters is the type of work, the type of accident and who controlled the site, not union membership. Adam represents both union and non-union construction workers.'],
                ['q' => 'Can I file a claim if I\'m not a U.S. citizen?', 'a' => 'In New York, immigration status generally does not prevent an injured worker from bringing a construction accident claim. Courts have allowed undocumented workers to recover damages. Your conversations with your lawyer are confidential, so you can talk openly about what happened.'],
                ['q' => 'How long do I have to file a construction accident lawsuit?', 'a' => 'In most New York construction accident cases, you have three years from the date of the accident to file a lawsuit. If a city agency or other public entity is involved, a Notice of Claim is usually due within 90 days. Workers\' compensation has its own reporting deadlines.'],
                ['q' => 'Can I sue the general contractor?', 'a' => 'Usually not your employer, because workers\' comp protects employers. But the property owner, the general contractor and other subcontractors can often be held responsible under New York\'s Labor Law, on top of your workers\' comp benefits.'],
            ],
            'ebike' => [
                ['q' => 'Do I have a case if I was riding an e-bike and got hit by a car?', 'a' => 'Yes. If a driver’s negligence caused the accident, you can pursue their liability insurance for compensation, including pain and suffering, medical bills, and lost wages. Call us before you speak to their insurer.'],
                ['q' => 'What if no-fault insurance doesn\'t apply to my e-bike?', 'a' => 'That is common. We identify every other insurance policy and legal avenue available to you, including the driver’s liability coverage, rental company coverage, manufacturer liability, and MVAIC if the driver was uninsured.'],
                ['q' => 'What if the rental company\'s app waiver says I cannot sue?', 'a' => 'Those waivers are frequently challenged and limited under New York law. We review every waiver and fight its enforceability where the law allows.'],
                ['q' => 'How long do I have to file an e-bike accident claim?', 'a' => 'Three years from the accident date for a personal injury claim. Two years for wrongful death. If a government entity or city property was involved, a Notice of Claim must be filed within 90 days. Do not wait.'],
                ['q' => 'What if I was partly at fault?', 'a' => 'New York’s comparative negligence law means you can still recover compensation even if you were partially responsible. Your recovery is reduced proportionally but not eliminated. We fight to keep your assigned fault percentage as close to the actual facts as possible.'],
                ['q' => 'Do you handle cases for commercial delivery workers?', 'a' => 'Yes. We represent delivery workers across all five boroughs. Full services in English and Spanish. Hablamos Español.'],
                ['q' => 'What happens if a car hits me while I\'m riding an electric scooter?', 'a' => 'If the driver was careless – speeding, not yielding, opening a door into your path – you can bring a claim against the driver\'s insurance for your medical bills, lost wages and pain and suffering. Get medical care, report the crash to the police, and get the driver\'s name, plate and insurance. Talk to a lawyer before you give the driver\'s insurer a statement.', 'adam' => true],
                ['q' => 'Who pays if I\'m hit by an e-bike as a pedestrian?', 'a' => 'It depends on who the rider was and why they were riding. The rider may be personally responsible, and if they were working, the company they were delivering for may be too. A rental company or your own insurance may also apply. Adam looks at every possible source of payment.', 'adam' => true],
                ['q' => 'Are electric scooters and e-bikes legal in New York City?', 'a' => 'Yes. New York State allows e-bikes and electric scooters, with rules on speed, age and where you can ride, and New York City adds its own rules. Breaking one of those rules doesn\'t automatically end your injury claim – under New York\'s comparative fault rule you may still recover, reduced by your share of the blame.', 'adam' => true],
            ],
            'slip' => [
                ['q' => 'How do I prove a property owner is liable?', 'a' => 'You must establish that the owner created the hazard or had actual or constructive notice of it (meaning it existed long enough that they should have discovered and fixed it). We prove this through surveillance video timestamps, maintenance logs, inspection reports, and witness testimony.'],
                ['q' => 'What if I was partly at fault for looking at my phone?', 'a' => 'You can still recover. New York\'s pure comparative fault rule reduces your compensation by your percentage of fault, but does not eliminate your claim. We fight to keep that percentage as close to zero as possible.'],
                ['q' => 'How long do I have to file a slip and fall claim in New York?', 'a' => 'Three years from the accident date for private property owners. If a government entity owns or operates the property, a formal Notice of Claim must be served within 90 days. Do not delay.'],
                ['q' => 'What if the property owner says they had no warning?', 'a' => 'That is the most common defense insurer adjusters raise. We counter it with surveillance footage proving how long the hazard sat unaddressed, employee cleaning records, and prior complaints on record.'],
                ['q' => 'Does it matter if there was no wet floor sign?', 'a' => config('site.adam_approved')
                    ? 'Often, yes. A missing warning sign can be evidence that the owner knew about the hazard and failed to warn visitors about it.'
                    : 'Yes. The total absence of a yellow warning cone or wet floor sign is direct evidence of negligence, proving the owner failed their basic legal duty to warn visitors of a known dangerous condition.'],
                ['q' => 'What if I slipped on a public sidewalk?', 'a' => 'Under NYC Local Law 49, adjacent commercial and residential building owners are liable for sidewalk maintenance in front of their building. If it is city property, the 90-day Notice of Claim applies. We determine exact ownership from day one.'],
                ['q' => 'Do I have a case if I fell in my own apartment building?', 'a' => 'Yes. Landlords are legally required to maintain common areas, stairwells, lobbies, and laundry rooms in a safe, code-compliant condition. Tenants have the exact same rights to a safe premises as any visitor.'],
                ['q' => 'How much is a slip and fall case worth in New York?', 'a' => 'There\'s no standard amount. The value depends on how badly you were hurt, your medical treatment, the time you missed from work, how the injury affects your daily life, and how clearly the owner was at fault. Adam can explain what drives the value of your case once he has reviewed the facts and your records.'],
                ['q' => 'Do I need a lawyer after a slip and fall in NYC?', 'a' => 'If you were hurt badly enough to need medical care or miss work, it\'s worth a call. Property owners and their insurers often deny knowing about the hazard, and the deadlines can be short – just 90 days to file a Notice of Claim if the City is involved. A lawyer gathers the video, records and witness statements before they disappear.'],
            ],
            'wc' => [
                ['q' => 'Do I have to prove my employer was negligent to get workers\' comp?', 'a' => 'No. Workers\' compensation in New York is a no-fault system. If you were injured in the course and scope of your employment, you are generally entitled to statutory benefits regardless of who caused the accident.'],
                ['q' => 'Can I be fired for filing a workers\' comp claim?', 'a' => 'No. Employer retaliation for filing a workers\' comp claim is strictly illegal under New York Workers\' Compensation Law § 120. If your employer fires, demotes, or retaliates against you, we pursue additional legal claims against them.'],
                ['q' => 'What if my workers\' comp claim is denied?', 'a' => 'You have the absolute right to appeal before an Administrative Law Judge at the New York State Workers\' Compensation Board. We handle the entire hearing and appeals process, gathering medical proof to overturn the denial.'],
                ['q' => 'Can I sue my employer directly?', 'a' => 'In most circumstances, workers\' compensation is your exclusive remedy against your direct employer. However, it does not prevent you from suing third parties — such as general contractors, property owners, or equipment manufacturers — whose negligence contributed to your harm.'],
                ['q' => 'How much of my wages will I actually receive?', 'a' => 'Two-thirds of your average weekly wage, up to the state\'s weekly maximum, which the Workers\' Compensation Board updates every July 1. We ensure your AWW is calculated correctly.'],
                ['q' => 'What if I have a pre-existing condition?', 'a' => 'Under New York law, aggravation of a pre-existing condition caused by a job accident or repetitive occupational stress is fully compensable. We work with physicians to document how the workplace event worsened your condition.'],
                ['q' => 'Do you charge anything upfront?', 'a' => 'Nothing. All legal fees in workers\' compensation and third-party injury claims are strictly contingency-based and must be approved by the Workers\' Compensation Board or court. You pay nothing out-of-pocket.'],
                ['q' => 'Can I get a lawyer if I\'m already on workers\' comp?', 'a' => 'Yes. You can hire a lawyer at any stage of a workers\' comp claim, including after benefits have started, if they are cut off or a hearing is scheduled.'],
                ['q' => 'How much does a workers\' comp lawyer cost?', 'a' => 'Workers\' comp legal fees are set and approved by the Workers\' Compensation Board and are paid out of your award. You pay nothing up front.'],
            ],
            'medmal' => [
                ['q' => 'How do I know if I have a medical malpractice case?', 'a' => 'If a healthcare provider made an error that a reasonably competent provider would not have made, and that error caused you serious harm, you may have a case. Call us. We review the facts and tell you exactly where you stand.'],
                ['q' => 'How long do I have to file a medical malpractice claim in New York?', 'a' => 'Two years and six months from the date of the malpractice in most cases. Public hospital cases require a Notice of Claim within 90 days. Cancer misdiagnosis cases follow different rules under Lavern’s Law. Call us immediately and do not assume you know which deadline applies.'],
                ['q' => 'Do I need a medical expert to file a case?', 'a' => 'Yes. New York requires a Certificate of Merit filed with every medical malpractice complaint. We retain the expert, review the records, and build that foundation before we file anything.'],
                ['q' => 'What if the doctor says the outcome was just a known risk?', 'a' => 'Known risks are not automatically malpractice. But if the risk materialized because of negligence, that is a different matter. We investigate what happened and whether the standard of care was followed. The doctor’s explanation is the beginning of the inquiry, not the end.'],
                ['q' => 'What if the malpractice happened at a city or public hospital?', 'a' => 'A Notice of Claim must be filed within 90 days of the malpractice. This is a hard deadline with very limited exceptions. Call us the same day you suspect negligence at a public hospital.'],
                ['q' => 'Is there a limit on how much I can recover?', 'a' => 'No. New York has no cap on medical malpractice damages. We fight for the full amount your case is worth.'],
                ['q' => 'Do you charge anything upfront?', 'a' => 'Nothing. Contingency fee only. No win, no fee.'],
            ],
            'wd' => [
                ['q' => 'Who files the wrongful death lawsuit if there is no will?', 'a' => 'The court appoints a personal representative for the estate. We help families navigate that process immediately so no deadlines are jeopardized.'],
                ['q' => 'Can multiple family members share in a wrongful death recovery?', 'a' => 'Yes. The estate representative files the claim and any recovery is distributed among the eligible beneficiaries, typically the spouse, children, and parents of the deceased, according to New York law.'],
                ['q' => 'What if the person who caused the death is facing criminal charges?', 'a' => 'The civil wrongful death case runs separately from any criminal prosecution. A criminal conviction is not required to win a civil wrongful death claim. The standard of proof is lower in civil court.'],
                ['q' => 'What if my loved one was partly at fault for the accident?', 'a' => 'New York’s comparative fault rules apply. Recovery is reduced proportionally by the deceased’s share of fault but is not eliminated entirely. We fight to keep that percentage as close to the actual facts as possible.'],
                ['q' => 'What does it cost to hire a wrongful death attorney?', 'a' => 'Nothing upfront. We work on contingency. No win, no fee.'],
                ['q' => 'How long does a wrongful death case take?', 'a' => 'It depends on the complexity of the case and whether the defendant’s insurer is willing to pay what the case is worth. Straightforward cases can resolve in months. Cases involving disputed liability or serious damages often take longer and may go to trial. We do not push families toward fast settlements that undervalue their loss.'],
            ],
            'mv' => [
                ['q' => 'What should I do immediately after a car accident in New York?', 'a' => 'Call the police and ensure an official report is filed. Seek medical attention immediately even if you feel fine — an initial gap in treatment is the primary weapon insurers use to devalue claims. Document the scene with photos, gather witness info, and call us before speaking to any insurance adjuster.'],
                ['q' => 'How much is a car accident worth in New York?', 'a' => 'It depends on injury severity, duration of treatment, lost income, and available insurance coverage. What is consistent is that the first offer is almost never the right number. We evaluate every factor and fight for what your case is actually worth.'],
                ['q' => 'How long will my case take?', 'a' => 'Straightforward cases can settle in months. Cases involving serious injuries or disputed fault can take longer and may go to trial. We keep you informed at every stage and never push you toward a fast settlement that undervalues your claim.'],
                ['q' => 'What if I was partially at fault?', 'a' => 'You can still recover under New York\'s comparative fault law. Your recovery is reduced proportionally by your percentage of fault, but not eliminated. We fight to ensure your assigned fault percentage strictly reflects the actual facts.'],
                ['q' => 'What if the driver who hit me had no insurance?', 'a' => 'We pursue recovery through your own uninsured motorist coverage and through New York\'s Motor Vehicle Accident Indemnification Corporation (MVAIC). An uninsured driver does not mean an uncompensated victim.'],
                ['q' => 'How long do I have to file a car accident lawsuit in New York?', 'a' => 'Most car accident lawsuits in New York must be filed within three years of the crash. If a city vehicle or the MTA was involved, a Notice of Claim is usually due within 90 days. No-fault claims have a much shorter deadline, generally 30 days.', 'adam' => true],
                ['q' => 'Should I talk to the other driver\'s insurance company?', 'a' => 'Be careful. You must report the crash to your own insurer, but you don\'t have to give the other driver\'s insurer a recorded statement. Adjusters may use what you say to reduce your claim. Talk to a lawyer first, and let them handle communication with the other side.'],
                ['q' => 'Who pays my medical bills after a car accident in New York?', 'a' => 'At first, your own no-fault insurance pays reasonable medical bills and part of your lost wages, up to the policy limit, no matter who caused the crash. If your injury is serious and someone else was at fault, a claim against that driver can cover costs no-fault doesn\'t.'],
                ['q' => 'What if the driver who hit me was in an Uber or Lyft?', 'a' => 'Rideshare cases depend on whether the driver was logged into the app, carrying a passenger, or off duty, and on the vehicle\'s TLC-required insurance in New York City. Several policies may apply. Adam sorts out which insurers are responsible so you aren\'t bounced between them.'],
                ['q' => 'Do I need a car accident lawyer if I was a passenger?', 'a' => 'Passengers often have the strongest claims, because they usually aren\'t at fault. You may be able to claim against your own driver, the other driver, or both. A lawyer makes sure every available insurance policy is identified and that you meet the no-fault and lawsuit deadlines.'],
            ],
        ];
    }
}
