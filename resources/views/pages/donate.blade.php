@extends('layouts.app')

@section('title', 'Make a Donation')

@section('content')
  @php
    $banner = $sections['banner'] ?? null;
    $intro = $sections['intro'] ?? null;
    $tiers = $intro && !empty($intro->metadata['donation_tiers']) ? $intro->metadata['donation_tiers'] : [
      [
        'label' => 'Education Supporter',
        'amount' => '₹ 2,500',
        'impact' => 'Provides books and supplies for one child for an entire school year.',
        'featured' => false,
      ],
      [
        'label' => 'Community Champion',
        'amount' => '₹ 5,000',
        'impact' => 'Funds a complete healthcare check-up for 10 families in underserved areas.',
        'featured' => true,
      ],
      [
        'label' => 'Impact Leader',
        'amount' => '₹ 10,000',
        'impact' => 'Sponsors a full skill development programme for one aspiring entrepreneur.',
        'featured' => false,
      ],
    ];
    $trustBadges = $intro && !empty($intro->metadata['trust_badges']) ? $intro->metadata['trust_badges'] : [
      '100% Transparent', 'Tax Deductible', 'Secure & Verified', 'Reg. No. ' . \App\Models\SiteSetting::get('reg_no', '28/2026')
    ];
  @endphp

  <!-- PAGE BANNER -->
  <section class="page-banner" style="background-image: url('{{ asset($banner->image_path ?? 'assets/donation-ban.png') }}');">
    <div class="page-banner__overlay"></div>
    <div class="container container--wide">
      <h1 class="page-banner__title" data-animate="fade-up">{{ $banner->title ?? 'Make a Difference' }}</h1>
    </div>
  </section>

  <!-- DONATION SECTION -->
  <section class="donation" id="donate" aria-label="Make a Donation">
    <div class="container">
      <div class="donation__header">
        <span class="section-tag" data-animate="fade-up">{{ $intro->badge ?? 'Support Our Cause' }}</span>
        <h2 class="section-title" data-animate="fade-up" data-delay="100">
          {!! $intro->title ?? 'Your Generosity<br>Creates Ripples of Change' !!}
        </h2>
        <p class="section-subtitle" data-animate="fade-up" data-delay="200">
          {{ $intro->subtitle ?? 'Every contribution, no matter the size, directly impacts the lives of those who need it most.' }}
        </p>
      </div>

      <div class="donation__cards" data-animate="fade-up" data-delay="300">
        @foreach($tiers as $tier)
          <div class="donation-card {{ !empty($tier['featured']) ? 'donation-card--featured' : '' }}">
            <div class="donation-card__amount">{{ $tier['amount'] }}</div>
            <div class="donation-card__label">{{ $tier['label'] }}</div>
            <p class="donation-card__impact">{{ $tier['impact'] }}</p>
            <a href="#bank-details" class="donation-card__btn {{ !empty($tier['featured']) ? 'donation-card__btn--primary' : 'donation-card__btn--outline' }} magnetic-btn" style="text-decoration: none; text-align: center; display: inline-block;">Contribute</a>
          </div>
        @endforeach
      </div>

      <!-- BANK & UPI DONATION DETAILS -->
      <div id="bank-details" style="margin-top: 60px; background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 20px; padding: 40px; backdrop-filter: blur(10px);" data-animate="fade-up" data-delay="350">
        <div style="text-align: center; margin-bottom: 30px;">
          <h3 style="font-size: 1.8rem; font-family: 'Playfair Display', serif; color: #fff;">Direct Bank Transfer &amp; UPI</h3>
          <p style="color: #bbb; max-width: 600px; margin: 8px auto 0;">You can make your donation directly via NEFT, RTGS, IMPS, or UPI scanning.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; align-items: center;">
          <!-- Bank Details -->
          <div style="background: rgba(0,0,0,0.2); padding: 24px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
            <h4 style="color: var(--primary, #52b788); margin-bottom: 16px; font-size: 1.2rem;">Account Details</h4>
            <p style="margin: 8px 0; color: #ddd;"><strong>Bank:</strong> {{ $bankDetails['bank_name'] }}</p>
            <p style="margin: 8px 0; color: #ddd;"><strong>Beneficiary Name:</strong> {{ $bankDetails['account_name'] }}</p>
            <p style="margin: 8px 0; color: #ddd;"><strong>Account Number:</strong> <code style="background: rgba(255,255,255,0.1); padding: 2px 6px; border-radius: 4px;">{{ $bankDetails['account_no'] }}</code></p>
            <p style="margin: 8px 0; color: #ddd;"><strong>IFSC Code:</strong> <code style="background: rgba(255,255,255,0.1); padding: 2px 6px; border-radius: 4px;">{{ $bankDetails['ifsc'] }}</code></p>
            <p style="margin: 8px 0; color: #ddd;"><strong>Branch:</strong> {{ $bankDetails['branch'] }}</p>
          </div>

          <!-- UPI Details -->
          <div style="background: rgba(0,0,0,0.2); padding: 24px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05); text-align: center;">
            <h4 style="color: var(--primary, #52b788); margin-bottom: 16px; font-size: 1.2rem;">Donate via UPI</h4>
            @if(!empty($bankDetails['upi_qr']))
              <img src="{{ asset($bankDetails['upi_qr']) }}" alt="UPI QR Code" style="max-width: 160px; border-radius: 8px; margin-bottom: 12px; background: #fff; padding: 6px;">
            @endif
            <p style="color: #ddd; margin: 8px 0;"><strong>UPI ID:</strong> <span style="color: #fff; font-weight: 600;">{{ $bankDetails['upi_id'] }}</span></p>
            <p style="font-size: 0.85rem; color: #888; margin-top: 10px;">{{ \App\Models\SiteSetting::get('it_exemption') }}</p>
          </div>
        </div>
      </div>

      <div class="donation__trust" data-animate="fade-up" data-delay="400">
        @foreach($trustBadges as $badge)
          <div class="donation__trust-item">
            <span class="donation__trust-icon" aria-hidden="true"></span>
            {{ $badge }}
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endsection
