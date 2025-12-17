@extends('common.master')
@section('content')

    <link rel="stylesheet" href="{{ asset('assets/css/details.css') }}">

    <style>
        a.viewLocation span:hover {
            text-decoration: underline;
            text-underline-offset: 4px;
            text-decoration-thickness: 2px;
        }
    </style>

    @php
        $images = [];
        if (!empty($propertydetails->image_url) && File::exists(public_path($propertydetails->image_url))) {
            $images = File::files(public_path($propertydetails->image_url));
        }
    @endphp

    <section class="product-main-section">
        <div class="product-image-slider">
            <div class="slider-wrapper">
                <button class="slider-arrow left" aria-label="Previous">&#8592;</button>
                @if(count($images) > 0)
                    <img src="{{ asset($propertydetails->image_url . '/' . $images[0]->getFilename()) }}" 
                        alt="Property Image" class="slider-image" id="mainSliderImage">
                @else
                    <img src="{{ asset('images/no-image.png') }}" alt="No Image Available" class="slider-image" id="mainSliderImage">
                @endif
                <button class="slider-arrow right" aria-label="Next">&#8594;</button>
            </div>

            <div class="slider-thumbnails">
                @forelse($images as $index => $img)
                    <img src="{{ asset($propertydetails->image_url . '/' . $img->getFilename()) }}" 
                        class="slider-thumb {{ $index == 0 ? 'active' : '' }}" 
                        data-index="{{ $index }}" 
                        alt="Thumb {{ $index+1 }}">
                @empty
                    <img src="{{ asset('images/no-image.png') }}" 
                        class="slider-thumb active" 
                        data-index="0" 
                        alt="Thumb 1">
                @endforelse
            </div>
        </div>

        <!-- Product Details -->
        <div class="product-details">
            <h1 class="product-title">{{ $propertydetails->title }}</h1>
            <div class="product-meta">
                {{ $propertydetails->city }} {{ $propertydetails->state }} 
                @if($propertydetails->has_geo_location)
                    &bull; Verified
                @endif
                &bull; {{ $propertydetails->bedrooms }} Bedrooms 
                &bull; {{ $propertydetails->bathrooms }} Bathrooms
            </div>
            <div class="product-location">
                @if(!empty($propertydetails->latitude) && !empty($propertydetails->longitude))
                <section style="margin: 0px 0;">
                    <a class="viewLocation" style="font-size: 1.2rem !important; font-weight:500;" href="https://www.google.com/maps/search/?api=1&query={{ (float)$propertydetails->latitude }},{{ (float)$propertydetails->longitude }}" target="_blank" rel="noopener noreferrer">
                    &#x1F4CD; <span>View on Google Maps</span>
                    </a>
                </section>
                @endif
            </div>
            <div class="product-price">£
                {{ $propertydetails->rent }}
                <span style="font-size:1rem;color: var(--color-black);font-weight:400;">/Month</span>
            </div>
            
            <div class="product-fulladdress">
                <strong>Address:</strong>
                {{ $propertydetails->address_line1 }}
                @if(!empty($propertydetails->address_line2)), {{ $propertydetails->address_line2 }}@endif
                @if(!empty($propertydetails->address_line3)), {{ $propertydetails->address_line3 }}@endif,
                {{ $propertydetails->city }}, {{ $propertydetails->county }},
                {{ $propertydetails->country_name ?? $propertydetails->country_code }}
                - {{ $propertydetails->postcode }}
            </div>

            <div class="product-description">
                <p>{{ $propertydetails->description }}</p>
            </div>
      
            <div class="product-actions">
                @if($propertydetails->status->value === 1)
                    <button class="action-btn">Book Appointment</button>
                @else
                    <button class="action-btn" disabled>Not Available</button>
                    @if(isset($propertydetails->leases) && $propertydetails->leases->isNotEmpty())
                        @php
                            $nextAvailableDate = \Carbon\Carbon::parse($propertydetails->leases->first()->end_date)->addDay()->format('d M Y');
                        @endphp
                        <button class="action-btn" disabled>Available Date : {{ $nextAvailableDate }}</button>
                    @endif
                @endif
            </div>
        </div>
    </section>

    <script>
        const images = [
            @foreach($images as $img)
                "{{ asset($propertydetails->image_url . '/' . $img->getFilename()) }}",
            @endforeach
            @if(count($images) == 0)
                "{{ asset('images/no-image.png') }}"
            @endif
        ];

        let currentImage = 0;
        const mainImage = document.getElementById('mainSliderImage');
        const thumbs = document.querySelectorAll('.slider-thumb');
        const leftArrow = document.querySelector('.slider-arrow.left');
        const rightArrow = document.querySelector('.slider-arrow.right');

        function showImage(idx) {
            currentImage = idx;
            mainImage.src = images[idx];
            thumbs.forEach((thumb, i) => {
                thumb.classList.toggle('active', i === idx);
            });
        }

        leftArrow.addEventListener('click', () => {
            let idx = currentImage - 1;
            if (idx < 0) idx = images.length - 1;
            showImage(idx);
        });

        rightArrow.addEventListener('click', () => {
            let idx = (currentImage + 1) % images.length;
            showImage(idx);
        });

        thumbs.forEach((thumb, i) => {
            thumb.addEventListener('click', () => showImage(i));
        });

        document.querySelector('.product-actions .action-btn').addEventListener('click', function() {
            window.open('https://calendly.com/sentosalettings/new-meeting', '_blank');
        });

        // Map replaced by Google Maps link
    </script>
    {{-- Google Maps script removed in favor of external link --}}

@endsection
