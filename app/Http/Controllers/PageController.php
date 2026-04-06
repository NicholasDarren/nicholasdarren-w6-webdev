<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $whyChooseUs = [
            [
                'title' => 'High Quality Prints',
                'description' => 'Studio-quality lighting and professional DSLR cameras ensure your guests look their best.',
            ],
            [
                'title' => 'Custom Props',
                'description' => 'A huge variety of fun, quirky, and themed props tailored for your specific event.',
            ],
            [
                'title' => 'Instant Sharing',
                'description' => 'Share photos instantly via email or QR code direct from the photobooth screen.',
            ],
        ];

        return view('index', compact('whyChooseUs'));
    }

    public function about(): View
    {
        return view('about');
    }

    public function services(): View
    {
        $packages = [
            [
                'name' => 'Basic Snap',
                'price' => 'Rp 1.500.000',
                'duration' => '/2 hours',
                'features' => [
                    'Unlimited Prints (2x6)',
                    'Standard Backdrop',
                    'Fun Props Set',
                    'Online Gallery',
                ],
                'highlight' => false,
                'badge' => null,
                'header_class' => 'bg-secondary text-white',
                'btn_class' => 'btn-outline-dark',
                'btn_text' => 'Choose Basic',
                'feature_class' => 'text-muted',
            ],
            [
                'name' => 'Premium Joy',
                'price' => 'Rp 2.500.000',
                'duration' => '/4 hours',
                'features' => [
                    'Unlimited Premium Prints (4x6)',
                    'Custom Premium Backdrop',
                    'Themed High-End Props',
                    'Boomerang & GIF Creation',
                    'Scrapbook Station',
                ],
                'highlight' => true,
                'badge' => 'Most Popular',
                'header_class' => 'bg-warning text-dark',
                'btn_class' => 'btn-warning text-dark fw-bold shadow-sm',
                'btn_text' => 'Choose Premium',
                'feature_class' => 'text-dark fw-medium',
            ],
            [
                'name' => 'Wedding VIP',
                'price' => 'Rp 4.000.000',
                'duration' => '/6 hours',
                'features' => [
                    'Everything in Premium',
                    '360 Video Booth Included',
                    'Custom Photo Template Design',
                    'Instant Social Media Sharing Kiosk',
                    'Idle Time (1 hour free)',
                ],
                'highlight' => false,
                'badge' => null,
                'header_class' => 'bg-dark text-warning',
                'btn_class' => 'btn-outline-dark',
                'btn_text' => 'Choose VIP',
                'feature_class' => 'text-muted',
            ],
        ];

        return view('services', compact('packages'));
    }

    public function contact(): View
    {
        return view('contact');
    }
}
