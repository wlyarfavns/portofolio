<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function index(Request $request): View
    {
        $certificates = Certificate::published()
            ->orderByDesc('issue_date')
            ->get()
            ->map(function (Certificate $cert) {
                return [
                    'id' => $cert->id,
                    'slug' => $cert->slug,
                    'title' => $cert->title,
                    'issuer' => $cert->issuer,
                    'issuer_initials' => $cert->issuer_initials,
                    'issuer_logo_url' => $cert->issuer_logo ? Storage::disk('public')->url($cert->issuer_logo) : null,
                    'category' => $cert->category,
                    'issue_date' => $cert->issue_date->format('Y-m-d'),
                    'issue_label' => $cert->issue_date->format('M Y'),
                    'issue_year' => (int) $cert->issue_date->format('Y'),
                    'expiry_date' => $cert->expiry_date?->format('M Y'),
                    'is_expired' => $cert->is_expired,
                    'credential_id' => $cert->credential_id,
                    'credential_url' => $cert->credential_url,
                    'image_url' => Storage::disk('public')->url($cert->image),
                    'pdf_url' => $cert->pdf ? Storage::disk('public')->url($cert->pdf) : null,
                    'skills' => $cert->skills ?? [],
                    'description' => $cert->description,
                    'featured' => $cert->featured,
                    'share_url' => route('certificates.index', ['id' => $cert->slug]),
                ];
            })
            ->values();

        $stats = [
            'total' => $certificates->count(),
            'issuers' => $certificates->pluck('issuer')->unique()->count(),
            'latest_year' => $certificates->max('issue_year') ?? (int) date('Y'),
        ];

        $initialSlug = $request->query('id');

        return view('pages.certificates', compact('certificates', 'stats', 'initialSlug'));
    }
}
