@extends('admin.layouts.admin')

@section('title', 'Trust & Site Settings')
@section('page_title', 'Trust Configuration &amp; Donations')

@section('content')
  <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <!-- Trust Legal & General Information -->
    <div class="card">
      <div class="card__header">
        <h3 class="card__title">🏛️ Trust Registration &amp; Legal Details</h3>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="trust_name">Official Trust Name</label>
          <input type="text" name="trust_name" id="trust_name" class="form-control" value="{{ $settings['trust_name']->value ?? '' }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="trust_tagline">Tagline / Motto</label>
          <input type="text" name="trust_tagline" id="trust_tagline" class="form-control" value="{{ $settings['trust_tagline']->value ?? '' }}">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="reg_no">Registration Number</label>
          <input type="text" name="reg_no" id="reg_no" class="form-control" value="{{ $settings['reg_no']->value ?? '' }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="csr_no">CSR Registration No.</label>
          <input type="text" name="csr_no" id="csr_no" class="form-control" value="{{ $settings['csr_no']->value ?? '' }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="pan_no">Trust PAN</label>
          <input type="text" name="pan_no" id="pan_no" class="form-control" value="{{ $settings['pan_no']->value ?? '' }}">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="it_exemption">Income Tax Exemption Note (80G)</label>
        <input type="text" name="it_exemption" id="it_exemption" class="form-control" value="{{ $settings['it_exemption']->value ?? '' }}">
      </div>

      <div class="form-group">
        <label class="form-label" for="footer_about">Footer Short Bio</label>
        <textarea name="footer_about" id="footer_about" rows="2" class="form-control">{{ $settings['footer_about']->value ?? '' }}</textarea>
      </div>
    </div>

    <!-- Contact & Communications -->
    <div class="card">
      <div class="card__header">
        <h3 class="card__title">📞 Contact &amp; Office Information</h3>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="primary_phone">Primary Phone</label>
          <input type="text" name="primary_phone" id="primary_phone" class="form-control" value="{{ $settings['primary_phone']->value ?? '' }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="secondary_phone">Secondary Phone</label>
          <input type="text" name="secondary_phone" id="secondary_phone" class="form-control" value="{{ $settings['secondary_phone']->value ?? '' }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="whatsapp_number">WhatsApp Number (with country code, no +)</label>
          <input type="text" name="whatsapp_number" id="whatsapp_number" class="form-control" value="{{ $settings['whatsapp_number']->value ?? '' }}" placeholder="919390945695">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="primary_email">Primary Email</label>
          <input type="email" name="primary_email" id="primary_email" class="form-control" value="{{ $settings['primary_email']->value ?? '' }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="volunteer_email">Volunteer Email</label>
          <input type="email" name="volunteer_email" id="volunteer_email" class="form-control" value="{{ $settings['volunteer_email']->value ?? '' }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="office_hours">Office Hours</label>
          <input type="text" name="office_hours" id="office_hours" class="form-control" value="{{ $settings['office_hours']->value ?? '' }}">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="address_line1">Address Line 1</label>
          <input type="text" name="address_line1" id="address_line1" class="form-control" value="{{ $settings['address_line1']->value ?? '' }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="address_line2">Address Line 2 (City / State / Pin)</label>
          <input type="text" name="address_line2" id="address_line2" class="form-control" value="{{ $settings['address_line2']->value ?? '' }}">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="google_map_embed">Google Maps Embed URL</label>
        <textarea name="google_map_embed" id="google_map_embed" rows="2" class="form-control">{{ $settings['google_map_embed']->value ?? '' }}</textarea>
      </div>
    </div>

    <!-- Donation Bank & UPI Details -->
    <div class="card">
      <div class="card__header">
        <h3 class="card__title">💳 Bank Account &amp; UPI Donation Details</h3>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="bank_name">Bank Name</label>
          <input type="text" name="bank_name" id="bank_name" class="form-control" value="{{ $settings['bank_name']->value ?? '' }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="bank_account_name">Account Holder Name</label>
          <input type="text" name="bank_account_name" id="bank_account_name" class="form-control" value="{{ $settings['bank_account_name']->value ?? '' }}">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="bank_account_no">Account Number</label>
          <input type="text" name="bank_account_no" id="bank_account_no" class="form-control" value="{{ $settings['bank_account_no']->value ?? '' }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="bank_ifsc">IFSC Code</label>
          <input type="text" name="bank_ifsc" id="bank_ifsc" class="form-control" value="{{ $settings['bank_ifsc']->value ?? '' }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="bank_branch">Branch Name</label>
          <input type="text" name="bank_branch" id="bank_branch" class="form-control" value="{{ $settings['bank_branch']->value ?? '' }}">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="upi_id">UPI ID (VPA)</label>
          <input type="text" name="upi_id" id="upi_id" class="form-control" value="{{ $settings['upi_id']->value ?? '' }}" placeholder="e.g. sudarshanraotrust@sbi">
        </div>
        <div class="form-group">
          <label class="form-label" for="upi_qr">Upload UPI QR Code Image</label>
          @if(!empty($settings['upi_qr_path']->value))
            <div style="margin-bottom: 8px;">
              <img src="{{ asset($settings['upi_qr_path']->value) }}" alt="UPI QR" style="width: 80px; height: 80px; object-fit: contain; background: #fff; padding: 4px; border-radius: 6px;">
            </div>
          @endif
          <input type="file" name="upi_qr" id="upi_qr" class="form-control" accept="image/*">
        </div>
      </div>
    </div>

    <!-- Social Media Links -->
    <div class="card">
      <div class="card__header">
        <h3 class="card__title">🌐 Social Media Links</h3>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="facebook_url">Facebook URL</label>
          <input type="url" name="facebook_url" id="facebook_url" class="form-control" value="{{ $settings['facebook_url']->value ?? '' }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="instagram_url">Instagram URL</label>
          <input type="url" name="instagram_url" id="instagram_url" class="form-control" value="{{ $settings['instagram_url']->value ?? '' }}">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="twitter_url">Twitter / X URL</label>
          <input type="url" name="twitter_url" id="twitter_url" class="form-control" value="{{ $settings['twitter_url']->value ?? '' }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="linkedin_url">LinkedIn URL</label>
          <input type="url" name="linkedin_url" id="linkedin_url" class="form-control" value="{{ $settings['linkedin_url']->value ?? '' }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="youtube_url">YouTube Channel URL</label>
          <input type="url" name="youtube_url" id="youtube_url" class="form-control" value="{{ $settings['youtube_url']->value ?? '' }}">
        </div>
      </div>
    </div>

    <div style="margin-bottom: 40px;">
      <button type="submit" class="btn btn-primary" style="padding: 12px 28px; font-size: 1rem;">
        💾 Save All Settings
      </button>
    </div>
  </form>
@endsection
