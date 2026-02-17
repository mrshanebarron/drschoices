<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DrsChoicesSeeder extends Seeder
{
    public function run(): void
    {
        // Services
        DB::table('services')->insert([
            [
                'slug' => 'disability-insurance-physicians',
                'title' => 'Disability Insurance for Physicians',
                'subtitle' => 'Protect your most valuable asset — your ability to practice medicine',
                'description' => 'As a physician, your earning potential is your greatest financial asset. Own-occupation disability insurance ensures that if you can\'t perform the specific duties of your medical specialty, you receive benefits — even if you can work in another capacity.',
                'long_description' => "Why Physicians Need Specialized Disability Coverage\n\nStandard disability policies often fall short for medical professionals. A surgeon who develops hand tremors may still be able to teach or consult, but their surgical career — and the income it generates — is effectively over. Without true own-occupation coverage, a standard policy might deny your claim because you can still \"work.\"\n\nAt Dr's Choices, we specialize in securing own-occupation disability policies from top-rated carriers like Guardian, MassMutual, Principal, and The Standard. We understand the nuances of specialty-specific coverage, residual disability riders, and future increase options that matter to physicians at every career stage.\n\nWhat We Cover\n\nWe work with physicians across all specialties — from surgical subspecialties where manual dexterity is critical, to hospital-based specialties like anesthesiology and radiology. Whether you're a resident just starting out or an attending twenty years into practice, we'll find the right policy structure.\n\nOur process is straightforward: we review your specialty, income, existing coverage, and financial obligations. Then we shop multiple carriers to find the strongest policy at the most competitive premium. No pressure, no gimmicks — just informed guidance from advisors who understand physician finances.",
                'image' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?w=800&q=80',
                'icon' => 'shield',
                'category' => 'disability',
                'primary' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'residents-fellows-disability',
                'title' => 'Disability Insurance for Residents & Fellows',
                'subtitle' => 'Lock in coverage early — before your health history complicates things',
                'description' => 'Residency is the ideal time to secure disability coverage. You\'re young, typically healthy, and premiums are at their lowest. Many carriers offer discounted programs specifically for residents and fellows with benefit amounts based on your future attending income.',
                'long_description' => "The Resident Advantage\n\nMost top disability carriers offer special programs for medical residents and fellows. These programs allow you to secure coverage based on your projected attending salary — not your current resident stipend. This means you can lock in \$5,000 to \$7,500 in monthly benefits now, with guaranteed future increase options that let you scale up as your income grows.\n\nPerhaps more importantly, securing coverage during residency means your policy is issued based on your current health. As you age and accumulate health history — even minor issues like elevated cholesterol or a back strain — carriers may add exclusions or rate you higher. Locking in a clean policy now protects you from these future complications.\n\nWhat to Look For\n\nNot all resident discount programs are equal. We help you compare:\n\n- True own-occupation definitions (not modified own-occ)\n- Future increase option amounts and exercise periods\n- Residual/partial disability riders\n- Mental health and substance abuse coverage terms\n- Cost of living adjustment riders\n- Student loan riders\n\nWe'll walk you through exactly what each policy covers and where the gaps are, so you can make an informed decision before signing.",
                'image' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=800&q=80',
                'icon' => 'academic',
                'category' => 'disability',
                'primary' => false,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'life-insurance-physicians',
                'title' => 'Life Insurance for Physicians',
                'subtitle' => 'Term and permanent coverage designed around physician financial planning',
                'description' => 'Physicians often carry significant debt — student loans, practice loans, mortgages — alongside growing family obligations. Life insurance ensures your family is protected and your financial plan stays intact if the worst happens.',
                'long_description' => "Life Insurance Built for Physician Finances\n\nPhysician financial planning is unlike any other profession. You may carry \$300,000+ in student loans, have a mortgage on a home purchased during early attending years, and be building toward retirement later than peers who started earning a decade earlier. Life insurance is the foundation that holds all of this together.\n\nTerm Life Insurance\n\nFor most physicians, a term policy is the right starting point. We typically recommend coverage that accounts for:\n\n- Outstanding student loan debt (especially if co-signed or privately held)\n- Mortgage balance\n- Income replacement for 10-15 years\n- Children's education funding\n- Practice buy-sell obligations\n\nWe work with carriers like Protective, Lincoln Financial, Banner Life, and North American to secure highly competitive term rates. Physicians in good health almost always qualify for preferred or preferred-plus rates.\n\nPermanent Life Insurance\n\nFor physicians with estate planning needs, business succession requirements, or those who have maxed out traditional retirement vehicles, permanent life insurance can be a strategic tool. We'll help you determine if whole life, universal life, or indexed universal life makes sense for your specific situation.\n\nWe don't sell products — we solve problems. If term is the right answer, that's what we recommend.",
                'image' => 'https://images.unsplash.com/photo-1551190822-a9ce113ac100?w=800&q=80',
                'icon' => 'heart',
                'category' => 'life',
                'primary' => false,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'group-health-insurance',
                'title' => 'Group Health Insurance for Small Businesses',
                'subtitle' => 'Affordable group plans for medical practices and small businesses',
                'description' => 'Whether you\'re running a private practice with five employees or a small business with fifty, we help you navigate group health insurance options that attract talent, manage costs, and meet compliance requirements.',
                'long_description' => "Group Health Solutions\n\nFinding the right group health plan is a balancing act between cost, coverage quality, and employee satisfaction. We work with national and regional carriers to find plans that fit your practice or business.\n\nWhat We Offer\n\n- Fully insured group plans (PPO, HMO, EPO)\n- Level-funded plans for groups of 10-50\n- Health Savings Account (HSA) compatible high-deductible plans\n- Dental and vision packages\n- Compliance guidance for ACA employer mandates\n\nFor Medical Practices\n\nPrivate practices have unique needs. Your staff may range from front-desk administrators to nurses and physician assistants — each with different coverage expectations. We design plan structures that work across your entire team while keeping premiums manageable.\n\nWe handle the enrollment process, carrier negotiations, and annual renewals so you can focus on patient care instead of insurance paperwork.\n\nFor Small Businesses\n\nSmall businesses compete with larger employers for talent. A strong benefits package — anchored by quality health insurance — makes a real difference in recruitment and retention. We'll help you find the sweet spot between comprehensive coverage and budget reality.",
                'image' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=800&q=80',
                'icon' => 'users',
                'category' => 'group_health',
                'primary' => false,
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Blog Posts
        DB::table('posts')->insert([
            [
                'slug' => 'own-occupation-vs-any-occupation',
                'title' => 'Own-Occupation vs. Any-Occupation: Why the Definition Matters',
                'excerpt' => 'The single most important clause in your disability policy is the definition of disability. Here\'s why own-occupation coverage is non-negotiable for physicians.',
                'body' => "If you take away one thing from this article, let it be this: not all disability insurance policies are created equal, and the difference comes down to how \"disability\" is defined.\n\nOwn-Occupation Definition\n\nA true own-occupation policy pays benefits if you cannot perform the material duties of your specific medical specialty. A surgeon who can no longer operate receives full benefits — even if they transition to a teaching or consulting role. The policy looks at what you were trained to do, not what you might be able to do instead.\n\nAny-Occupation Definition\n\nAn any-occupation policy only pays if you cannot work in any occupation for which you are reasonably suited by education, training, or experience. For a physician, this is a dangerously broad definition. A dermatologist who develops severe contact allergies might be denied benefits because they could theoretically practice telemedicine or work in healthcare administration.\n\nThe Modified Own-Occupation Trap\n\nSome policies advertise \"own-occupation\" coverage but include a modified definition: they'll pay benefits if you can't do your specialty, but only if you're not working in another occupation. The moment you take any other job — even part-time consulting — your benefits stop. This is not true own-occupation coverage.\n\nWhat to Look For\n\nWhen reviewing a disability policy, look for language like \"unable to perform the material and substantial duties of your regular occupation\" without qualifiers about other employment. The strongest policies explicitly state that benefits continue regardless of whether you choose to work in another capacity.\n\nAt Dr's Choices, we only recommend policies with true own-occupation definitions from carriers we trust. Your career deserves nothing less.",
                'image' => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=800&q=80',
                'author' => 'Michael Torres, CFP',
                'category' => 'disability',
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            [
                'slug' => 'when-to-buy-disability-insurance-residency',
                'title' => 'When Should Residents Buy Disability Insurance? (Hint: Now)',
                'excerpt' => 'The best time to secure disability coverage is during residency. Here\'s the math behind why waiting costs you more than you think.',
                'body' => "Every year you delay purchasing disability insurance, two things happen: you get older (premiums go up) and your health history grows (underwriting gets stricter). For residents, the window of opportunity is now.\n\nThe Premium Advantage\n\nA 28-year-old internal medicine resident can typically secure a \$5,000/month disability policy for \$80-120/month. Wait until age 35 as a new attending, and that same coverage costs \$150-200/month — for the rest of the policy. Over a 30-year premium-paying period, that's tens of thousands of dollars in additional cost.\n\nThe Health Advantage\n\nAt 28, most residents have a clean health history. By 35, you might have elevated blood pressure, a musculoskeletal issue from long hours, or a mental health diagnosis. Any of these can result in exclusion riders (the carrier won't cover disabilities related to that condition) or rated premiums (you pay more because of increased risk).\n\nA colleague of ours secured a policy during PGY-2 with no exclusions. Three years later, after being treated for anxiety during fellowship, she would have received an exclusion for mental/nervous conditions — one of the most common disability claim categories for physicians.\n\nResident Discount Programs\n\nCarriers like Guardian, MassMutual, and Principal offer structured discount programs for residents:\n\n- Discounted premiums during training (typically 20-40% off)\n- Benefit amounts based on projected attending salary\n- Guaranteed future increase options without additional medical underwriting\n- Unisex rates in some programs\n\nThese programs are specifically designed to make coverage accessible during the years when your income is lowest but your insurability is highest.\n\nThe Bottom Line\n\nYou insure your car. You insure your apartment. Your ability to practice medicine generates millions of dollars over a career. Insuring that income isn't optional — it's foundational. And the best time to do it is right now.",
                'image' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=800&q=80',
                'author' => 'Sarah Kim, Insurance Advisor',
                'category' => 'disability',
                'created_at' => now()->subDays(12),
                'updated_at' => now()->subDays(12),
            ],
            [
                'slug' => 'how-much-life-insurance-do-physicians-need',
                'title' => 'How Much Life Insurance Do Physicians Actually Need?',
                'excerpt' => 'Student loans, mortgages, practice debt, and family obligations — here\'s a practical framework for calculating the right amount of coverage.',
                'body' => "The standard advice of \"10x your income\" for life insurance is a starting point, but it rarely accounts for the unique financial profile of physicians. Here's a more precise framework.\n\nStep 1: Calculate Your Debts\n\nStart with everything that would need to be paid off:\n- Student loans (federal loans are discharged at death, but private loans may not be)\n- Mortgage balance\n- Practice loans or buy-in obligations\n- Auto loans, credit cards, other consumer debt\n\nFor many early-career physicians, this number alone can exceed \$500,000.\n\nStep 2: Income Replacement\n\nHow many years of income does your family need to maintain their standard of living? A common approach:\n- If children are young: 15-20 years of income replacement\n- If children are older: 10-15 years\n- If no dependents: enough to cover debts and final expenses\n\nRemember to account for the loss of employer benefits (health insurance, retirement contributions) in your calculation.\n\nStep 3: Future Obligations\n\nThink about costs that will arise regardless:\n- Children's education (private school, college)\n- Childcare costs if a surviving spouse needs to work\n- Retirement funding gap (your spouse may not have their own sufficient retirement savings)\n\nStep 4: Subtract Existing Resources\n\nNow subtract what's already covered:\n- Existing life insurance (employer group policies, other individual policies)\n- Savings and investments\n- Spouse's income and earning potential\n\nA Typical Example\n\nDr. Chen, age 34, earns \$350,000 as a cardiologist:\n- Student loans: \$280,000\n- Mortgage: \$450,000\n- Income replacement (15 years): \$3,500,000 (adjusted for spouse's income)\n- Children's education: \$400,000\n- Minus employer life insurance: -\$350,000\n- Minus savings: -\$200,000\n\nTotal need: approximately \$4,080,000\n\nA \$4 million 20-year term policy for a healthy 34-year-old physician typically costs \$150-200/month — a fraction of the protection it provides.\n\nWe'll run these numbers with you and find the right policy. No obligation, no pressure.",
                'image' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6e?w=800&q=80',
                'author' => 'Michael Torres, CFP',
                'category' => 'life',
                'created_at' => now()->subDays(20),
                'updated_at' => now()->subDays(20),
            ],
        ]);

        // FAQs
        DB::table('faqs')->insert([
            ['question' => 'What is own-occupation disability insurance?', 'answer' => 'Own-occupation disability insurance pays benefits if you cannot perform the specific duties of your medical specialty — even if you can work in another capacity. For example, a surgeon who develops a hand condition would receive benefits even if they could still work as a medical consultant.', 'category' => 'disability', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['question' => 'When is the best time for physicians to buy disability insurance?', 'answer' => 'During residency or fellowship. You\'re typically youngest and healthiest, which means lower premiums and fewer exclusions. Many carriers offer special resident discount programs with benefit amounts based on projected attending salary.', 'category' => 'disability', 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['question' => 'How much disability coverage do I need?', 'answer' => 'Most carriers allow you to insure 60-70% of your gross income. We recommend maximizing your coverage — the benefit is tax-free when you pay premiums with after-tax dollars, so 60% of gross often comes close to your net take-home pay.', 'category' => 'disability', 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['question' => 'Which carriers do you work with?', 'answer' => 'We work with all major disability and life insurance carriers including Guardian, MassMutual, Principal, The Standard, Ameritas, Protective, Lincoln Financial, and Banner Life. As independent brokers, we shop multiple carriers to find the best policy and price for your situation.', 'category' => 'general', 'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['question' => 'Do you charge a fee for your services?', 'answer' => 'No. We are compensated by the insurance carriers when a policy is placed. Our services — including policy comparison, application assistance, and ongoing support — are free to you. The premiums you pay are the same whether you buy direct or through us.', 'category' => 'general', 'sort_order' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['question' => 'How much life insurance do physicians need?', 'answer' => 'It depends on your debts (student loans, mortgage), income replacement needs, and family obligations. A common range for early-career physicians is $2-5 million in term coverage. We\'ll run a personalized needs analysis to determine the right amount.', 'category' => 'life', 'sort_order' => 6, 'created_at' => now(), 'updated_at' => now()],
            ['question' => 'What\'s the difference between term and permanent life insurance?', 'answer' => 'Term insurance provides coverage for a specific period (10, 20, or 30 years) at a fixed premium. Permanent insurance (whole life, universal life) covers you for life and includes a cash value component. For most physicians, term insurance is the most cost-effective choice.', 'category' => 'life', 'sort_order' => 7, 'created_at' => now(), 'updated_at' => now()],
            ['question' => 'How many employees do I need for group health insurance?', 'answer' => 'Most states require a minimum of 2 eligible employees (including the owner in some states) to qualify for small group health insurance. We work with groups from 2 to 50+ employees and can help you find the right plan structure.', 'category' => 'group_health', 'sort_order' => 8, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
