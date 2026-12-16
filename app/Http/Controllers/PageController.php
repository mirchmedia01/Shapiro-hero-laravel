<?php

namespace App\Http\Controllers;

use App\Services\BlogService;
use App\Services\SeoService;
use App\Support\PageFaqs;
use App\Support\SiteUrl;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(
        protected SeoService $seoService,
        protected BlogService $blogService
    ) {}

    public function about(): View
    {
        $faqs = PageFaqs::for('about');
        $base = SiteUrl::base();

        $seo = $this->seoService->forPage(
            title: 'Adam L. Shapiro, Personal Injury Lawyer | Shapiro the Hero',
            description: 'Meet Adam L. Shapiro: Queens native, former insurance defense attorney and the personal injury lawyer behind "Need a Hero? Call Shapiro" in Forest Hills.',
            options: [
                'webpage_type' => 'ProfilePage',
                'breadcrumb' => 'About Adam L. Shapiro',
                'main_entity' => $base.'/about-us/#adam-shapiro',
                'faqs' => $faqs,
                'nodes' => [[
                    '@type' => 'Person',
                    '@id' => $base.'/about-us/#adam-shapiro',
                    'name' => 'Adam L. Shapiro',
                    'jobTitle' => 'Founder & Managing Attorney',
                    'url' => $base.'/about-us/',
                    'worksFor' => ['@id' => $base.'/#organization'],
                    'alumniOf' => [
                        ['@type' => 'CollegeOrUniversity', 'name' => 'University of Miami School of Law'],
                        ['@type' => 'CollegeOrUniversity', 'name' => 'University at Albany (SUNY)'],
                    ],
                ]],
            ]
        );

        return view('pages.about', compact('seo', 'faqs'));
    }

    public function services(): View
    {
        $seo = $this->seoService->forPage(
            title: 'Personal Injury Practice Areas | NY Injury Lawyer | Shapiro',
            description: 'Car, construction, slip and fall, e-bike, workers\' comp, medical malpractice and wrongful death cases in Queens and NYC. Call Shapiro: 970-742-7476.'
        );

        return view('pages.services', compact('seo'));
    }

    public function personalInjury(): View
    {
        $faqs = PageFaqs::for('pi');

        $seo = $this->seoService->forPage(
            title: 'Personal Injury Lawyer NYC | Brain & Spinal Injury | Shapiro',
            description: 'NYC personal injury lawyer Adam Shapiro, a former insurance defense attorney, helps people hurt in all five boroughs. Call 970-742-7476.',
            options: [
                'breadcrumb' => 'Personal Injury Lawyer NYC',
                'service' => ['type' => 'Personal injury law', 'areas' => ['New York City']],
                'faqs' => $faqs,
            ]
        );

        return view('pages.practice.personal-injury', compact('seo', 'faqs'));
    }

    public function motorVehicle(): View
    {
        $faqs = PageFaqs::for('mv');

        $seo = $this->seoService->forPage(
            title: 'Car Accident Lawyer Queens NY | Truck & Pedestrian | Shapiro',
            description: 'Hurt in a car, truck, rideshare or pedestrian accident in Queens or NYC? Adam Shapiro, a former insurance defense attorney, can help. Call 970-742-7476.',
            options: [
                'breadcrumb' => 'Car Accident Lawyer Queens NY',
                'service' => ['type' => 'Motor vehicle accident law', 'areas' => ['Queens', 'New York City']],
                'faqs' => $faqs,
            ]
        );

        return view('pages.practice.motor-vehicle', compact('seo', 'faqs'));
    }

    public function slipTripFall(): View
    {
        $faqs = PageFaqs::for('slip');

        $seo = $this->seoService->forPage(
            title: 'Slip and Fall Lawyer Queens & NYC | Shapiro the Hero',
            description: 'Slipped on ice, a wet floor or a broken sidewalk in Queens or NYC? Adam Shapiro handles slip and fall cases. Call 970-742-7476.',
            options: [
                'breadcrumb' => 'Slip and Fall Lawyer Queens & NYC',
                'service' => ['type' => 'Slip and fall / premises liability law', 'areas' => ['Queens', 'New York City']],
                'faqs' => $faqs,
            ]
        );

        return view('pages.practice.slip-trip-fall', compact('seo', 'faqs'));
    }

    public function workersCompensation(): View
    {
        $faqs = PageFaqs::for('wc');

        $seo = $this->seoService->forPage(
            title: 'Workers\' Comp Lawyer Queens NY | Injured at Work | Shapiro',
            description: 'Hurt at work in Queens or NYC? Adam Shapiro helps with workers\' comp benefits, denied claims, loss of use awards and third-party claims. Call 970-742-7476.',
            options: [
                'breadcrumb' => 'Workers\' Comp Lawyer Queens NY',
                'service' => ['type' => 'Workers\' compensation law', 'areas' => ['Queens', 'New York City']],
                'faqs' => $faqs,
            ]
        );

        return view('pages.practice.workers-compensation', compact('seo', 'faqs'));
    }

    public function medicalMalpractice(): View
    {
        $faqs = PageFaqs::for('medmal');

        $seo = $this->seoService->forPage(
            title: 'Medical Malpractice Lawyer Queens NY | Shapiro',
            description: 'Hurt by a doctor\'s or hospital\'s mistake in Queens or NYC? Adam Shapiro explains what you must prove and handles malpractice claims. Call 970-742-7476.',
            options: [
                'breadcrumb' => 'Medical Malpractice Lawyer Queens NY',
                'service' => ['type' => 'Medical malpractice law', 'areas' => ['Queens', 'New York City']],
                'faqs' => $faqs,
            ]
        );

        return view('pages.practice.medical-malpractice', compact('seo', 'faqs'));
    }

    public function wrongfulDeath(): View
    {
        $faqs = PageFaqs::for('wd');

        $seo = $this->seoService->forPage(
            title: 'Wrongful Death Lawyer Queens NY | NYC Families | Shapiro',
            description: 'Lost a loved one because of someone\'s negligence in Queens or NYC? Adam Shapiro explains who can file, deadlines and next steps. Call 970-742-7476.',
            options: [
                'breadcrumb' => 'Wrongful Death Lawyer Queens NY',
                'service' => ['type' => 'Wrongful death law', 'areas' => ['Queens', 'New York City']],
                'faqs' => $faqs,
            ]
        );

        return view('pages.practice.wrongful-death', compact('seo', 'faqs'));
    }

    public function constructionAccident(): View
    {
        $faqs = PageFaqs::for('construction');

        $seo = $this->seoService->forPage(
            title: 'Construction Accident Lawyer NYC | Labor Law 240 | Shapiro',
            description: 'Hurt on a NYC construction site? Adam Shapiro handles scaffold and ladder falls and Labor Law 240 and 241 claims for union and non-union workers.',
            options: [
                'breadcrumb' => 'Construction Accident Lawyer NYC',
                'service' => ['type' => 'Construction accident law', 'areas' => ['New York City']],
                'faqs' => $faqs,
            ]
        );

        return view('pages.practice.construction-accident', compact('seo', 'faqs'));
    }

    public function ebikeScooter(): View
    {
        $faqs = PageFaqs::for('ebike');

        $seo = $this->seoService->forPage(
            title: 'Electric Scooter & E-Bike Accident Lawyer NYC | Shapiro',
            description: 'Hurt on an e-bike or electric scooter, or hit by one, anywhere in NYC? Adam Shapiro handles rider, pedestrian and delivery worker cases. Call 970-742-7476.',
            options: [
                'breadcrumb' => 'Electric Scooter & E-Bike Accident Lawyer NYC',
                'service' => ['type' => 'E-bike and electric scooter accident law', 'areas' => ['Manhattan', 'Brooklyn', 'The Bronx', 'Queens', 'Staten Island']],
                'faqs' => $faqs,
            ]
        );

        return view('pages.practice.ebike-scooter', compact('seo', 'faqs'));
    }

    public function highProfileCases(): View
    {
        $seo = $this->seoService->forPage(
            title: 'High-Profile Cases | Adam L. Shapiro | Shapiro the Hero',
            description: 'Newsworthy cases Adam L. Shapiro has handled, including the Bronx Zoo lawsuit and the Combs litigation. Prior results do not guarantee a similar outcome.',
            options: ['breadcrumb' => 'High-Profile Cases']
        );

        return view('pages.high-profiles-cases', compact('seo'));
    }

    public function awards(): View
    {
        $seo = $this->seoService->forPage(
            title: 'Awards & Recognition | Adam L. Shapiro | Shapiro the Hero',
            description: 'See the awards and recognition earned by Shapiro the Hero for dedication in New York personal injury law. Our achievements reflect results.'
        );

        return view('pages.awards', compact('seo'));
    }

    public function career(): View
    {
        $seo = $this->seoService->forPage(
            title: 'Careers | Shapiro the Hero',
            description: 'Searching For A Professional Law Firm? Book Consultation Now. A Reputation Backed by National Recognition and Client Success.'
        );

        return view('pages.career', compact('seo'));
    }

    public function disclaimer(): View
    {
        $seo = $this->seoService->forPage(
            title: 'Disclaimer provided by the law firm Shapiro The Hero',
            description: 'Disclaimer provided by the law firm of Adam L. Shapiro, which uses the marketing slogan "Need a Hero? Call Shapiro!".'
        );

        return view('pages.disclaimer', compact('seo'));
    }

    public function privacyPolicy(): View
    {
        $seo = $this->seoService->forPage(
            title: 'Privacy Policy | Shapiro The Hero',
            description: 'Privacy Policy : Adam L. Shapiro & Associates focuses on Accident and Injury claims, Worker’s Compensation Matters.'
        );

        return view('pages.privacy-policy', compact('seo'));
    }

    public function termsConditions(): View
    {
        $seo = $this->seoService->forPage(
            title: 'Terms & Conditions | Shapiro The Hero',
            description: 'Terms & Conditions: You need to consult an attorney in person for legal advice regarding your individual situation Call Shapirothehero.'
        );

        return view('pages.terms-conditions', compact('seo'));
    }

    public function attorneyAdvertising(): View
    {
        $seo = $this->seoService->forPage(
            title: 'Attorney Advertising | Shapiro The Hero',
            description: 'Attorney Advertising | Shapiro The Hero. You need to consult an attorney in person for legal advice regarding your individual situation.'
        );

        return view('pages.attorney-advertising', compact('seo'));
    }

    public function references(): View
    {
        $seo = $this->seoService->forPage(
            title: 'References & Recommendations | Shapiro The Hero',
            description: 'References & Recommendations : used Mr. Shapiro multiple times and found his professionalism and attention to details to be excellent.'
        );

        return view('pages.references-recommendations', compact('seo'));
    }
}
