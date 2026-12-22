<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Services\ContactService;
use App\Services\SeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __construct(
        protected ContactService $contactService,
        protected SeoService $seoService
    ) {}

    public function index(): View
    {
        $seo = $this->seoService->forPage(
            title: 'Contact Shapiro Personal Injury Lawyer Queens (970) 742-7476',
            description: 'Contact Shapiro the Hero in Forest Hills, Queens for a free case review. Call (970) 742-7476, Mon–Fri 8am–7pm, or send the form. No fee unless we win.',
            canonicalUrl: url('/contact-us/'),
            options: ['webpage_type' => 'ContactPage', 'breadcrumb' => 'Contact']
        );

        return view('pages.contact', compact('seo'));
    }

    public function submit(ContactRequest $request): RedirectResponse
    {
        $this->contactService->handleSubmission($request->validated(), $request);

        return redirect()
            ->route('contact')
            ->with('lead_saved', true)
            ->with('success', 'Thank you! Your case evaluation request has been submitted successfully. An attorney will contact you shortly.');
    }
}
