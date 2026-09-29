<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Banner;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebsiteController extends BaseApiController
{
    public function banners(): JsonResponse
    {
        $banners = Banner::where('status', true)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('banner_type');

        return $this->successResponse([
            'all' => Banner::where('status', true)->orderBy('sort_order')->get(),
            'hero' => $banners->get('hero', collect()),
            'section' => $banners->get('section', collect()),
            'topside' => $banners->get('topside', collect()),
            'footer' => $banners->get('footer', collect()),
        ]);
    }

    public function settings(): JsonResponse
    {
        $settings = SiteSetting::pluck('value', 'key')->all();

        return $this->successResponse($settings);
    }

    public function contact(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:10|max:2000',
        ]);

        $contact = ContactMessage::create($validated);

        return $this->successResponse($contact, 'Thank you! Your message has been received. Our skincare advisor will get back to you shortly.', 201);
    }

    public function newsletter(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $subscriber = NewsletterSubscriber::updateOrCreate(
            ['email' => strtolower($request->email)],
            ['status' => 'active']
        );

        return $this->successResponse($subscriber, 'Welcome to the SafeCell Skincare Club! Check your inbox for your 10% welcome coupon.');
    }
}
