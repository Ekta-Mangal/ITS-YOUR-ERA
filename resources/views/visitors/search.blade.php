@extends('common.master')
@section('content')
    <link rel="stylesheet" href="{{ asset('assets/css/search.css') }}">

    <!-- Search Results Header -->
    <section class="search-header">
        <div class="search-header-container" style="max-width: var(--container-max); margin: 0 auto; padding: 0 var(--space-md);">
            <div class="search-header-content" style="text-align: center;">
                <h1 class="search-title">Search Results</h1>
                <p class="search-subtitle">
                    Found <span class="results-count">{{ $properties->count() }}</span>
                    {{ Str::plural('property', $properties->count()) }} matching your criteria
                </p>
            </div>
        </div>
    </section>

    <!-- Filters & Sort Section -->
    <section class="filters-section">
        <div class="filters-container" style="max-width: var(--container-max); margin: 0 auto; padding: 0 var(--space-md);">
            <div class="filters-wrapper">
                <!-- Filter Toggles -->
                <div class="filter-toggles">
                    <button class="filter-btn" data-filter="All Properties">All Properties</button>
                    <button class="filter-btn" data-filter="House">House</button>
                    <button class="filter-btn" data-filter="Flat">Flat</button>
                    <button class="filter-btn" data-filter="Studio">Studio</button>
                    <button class="filter-btn" data-filter="Townhouse">Townhouse</button>
                </div>

                <!-- Country Filter -->
                <div class="filter-toggles">
                    <button class="filter-btn" data-filter="Liverpool">Liverpool</button>
                    @foreach($countries as $isoCode => $name)
                        <button class="filter-btn" data-filter="{{ $name }}">{{ $name }}</button>
                    @endforeach
                </div>

                <!-- Sort Options -->
                <div class="sort-options">
                    <select class="sort-select">
                        <option value="relevance">Sort by Relevance</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                        <option value="rating">Highest Rated</option>
                        <option value="newest">Newest First</option>
                    </select>
                </div>
            </div>

            <!-- Price & Bedrooms Filters -->
            <div class="filters-extra" 
                style="margin-top: 20px; display: flex; gap: 20px; flex-wrap: wrap; align-items: center;">

                <!-- Price Range -->
                <div style="display: flex; align-items: center; gap: 10px;">
                    <label for="min-price" style="font-weight: 600; color:#fff; white-space: nowrap;">Price (£):</label>
                    <input type="number" id="min-price" placeholder="Min" class="filter-input" 
                        style="padding: 8px 10px; width:110px; border-radius: 8px; border: 1px solid #ccc; background:#fff; color: #000;">
                    <span style="color:#fff;">-</span>
                    <input type="number" id="max-price" placeholder="Max" class="filter-input" 
                        style="padding: 8px 10px; width:110px; border-radius: 8px; border: 1px solid #ccc; background:#fff; color: #000;">
                </div>

                <!-- Bedrooms Range -->
                <div style="display: flex; align-items: center; gap: 10px;">
                    <label for="min-bedroom" style="font-weight: 600; color:#fff; white-space: nowrap;">Bedrooms:</label>
                    <select id="min-bedroom" class="filter-input" style="padding: 8px; width:100px; border-radius: 8px; border: 1px solid #ccc; background:#fff; color: #000; appearance: auto; -webkit-appearance: auto; -moz-appearance: auto;">
                        <option value="">Min</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select>
                    <span style="color:#fff;">-</span>
                    <select id="max-bedroom" class="filter-input" style="padding: 8px; width:100px; border-radius: 8px; border: 1px solid #ccc; background:#fff; color: #000; appearance: auto; -webkit-appearance: auto; -moz-appearance: auto;">
                        <option value="">Max</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select>
                </div>

                <!-- Apply Button -->
                <button id="apply-extra-filters" style="padding: 10px 20px; background: linear-gradient(90deg,#4A6CFF,#2E4ACF); border:none; font-weight:600; cursor:pointer; color: #fff; border-radius: 8px; transition: 0.3s;">
                    Apply
                </button>
            </div>

            <!-- Active Filters Display -->
            <div class="active-filters mt-8" 
                style="margin-top: 16px; display: flex; gap: 10px; flex-wrap: wrap;">
            </div>
        </div>
    </section>

    <!-- Search Results Grid -->
    <section class="search-results-section">
        <div class="results-container" style="max-width: var(--container-max); margin: 0 auto; padding: 0 var(--space-md);">

            <!-- Results Grid -->
            <div class="results-grid" id="results_grid">
                <!-- Property Card-->
                @foreach($properties as $property)
                    <div class="property-card" >
                        @php
                            $images = [];
                            if (!empty($property->image_url) && File::exists(public_path($property->image_url))) {
                                $images = File::files(public_path($property->image_url));
                            }
                        @endphp

                        <div class="property-image-wrapper">
                            @if(count($images) > 0)
                                <img src="{{ asset($property->image_url . '/' . $images[0]->getFilename()) }}" 
                                    alt="{{ $property->title }}" 
                                    class="property-image">
                            @else
                                <img src="{{ asset('images/no-image.png') }}" 
                                    alt="No Image Available" 
                                    class="property-image">
                            @endif

                            <div class="property-badges">
                                @if($property->has_geo_location)
                                    <span class="badge-verified">Verified</span>
                                @else
                                    <span class="badge-new">New</span>
                                @endif
                                <span class="badge-featured">Featured</span>
                            </div>
                        </div>

                        <div class="property-content">
                            <div class="property-header">
                                <h3 class="property-title">{{ $property->title }}</h3>
                            </div>
                            <div class="property-location">
                                <svg class="location-icon" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M10 2a6 6 0 016 6c0 4.418-6 10-6 10S4 12.418 4 8a6 6 0 016-6zm0 8a2 2 0 100-4 2 2 0 000 4z" />
                                </svg>
                                <span>{{ $property->city }}</span>
                            </div>
                            <div class="property-features">
                                <span class="feature">{{ $property->bedrooms }} Bedrooms</span>
                                <span class="feature">{{ $property->bathrooms }} Bathrooms</span>
                            </div>
                            <div class="property-price">
                                @php $currencySymbol = $property->country_code === 'IN' ? '₹' : '£'; @endphp
                                <span class="price-amount">{{ $currencySymbol }}{{ $property->rent }}</span>
                                <span class="price-period">/month</span>
                            </div>
                            <button class="book-btn" data-id="{{ $property->id }}">View Details</button>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // =======================
        // GLOBAL FUNCTIONS
        // =======================

        function getActiveFilters() {
            const filters = [];
            $(".filter-btn.active").each(function() {
                const value = $(this).data("filter");
                if (value && value !== "All Properties") {
                    filters.push({ type: "button", value });
                }
            });
            const minPrice = $("#min-price").data("active");
            const maxPrice = $("#max-price").data("active");
            const minBedrooms = $("#min-bedroom").data("active");
            const maxBedrooms = $("#max-bedroom").data("active");
            if (minPrice) filters.push({ type: "minPrice", value: minPrice });
            if (maxPrice) filters.push({ type: "maxPrice", value: maxPrice });
            if (minBedrooms) filters.push({ type: "minBedrooms", value: minBedrooms });
            if (maxBedrooms) filters.push({ type: "maxBedrooms", value: maxBedrooms });
            return filters;
        }

        function updateSearchHeader(properties) {
            const $searchHeaderContent = $(".search-header-content");
            const count = Array.isArray(properties) ? properties.length : 0;
            $searchHeaderContent.find(".results-count").text(count);
            $searchHeaderContent.find(".search-subtitle").html(
                `Found <span class="results-count">${count}</span> ${count === 1 ? 'property' : 'properties'} matching your criteria`
            );

            const filters = getActiveFilters();
            const $searchTermDisplay = $searchHeaderContent.find(".search-term-display");

            /*if (filters.length > 0) {
                let html = `<span class="search-label">Searching for:</span><span class="search-term">`;
                filters.forEach(f => html += `${f.value} <br>`);
                html += `</span>`;
                if ($searchTermDisplay.length) {
                    $searchTermDisplay.html(html);
                } else {
                    $searchHeaderContent.append(`<div class="search-term-display">${html}</div>`);
                }
            } else {
                $searchTermDisplay.remove();
            }*/
        }

        function searchProperty() {
            const activeFilters = getActiveFilters();
            if (activeFilters.length === 0 || activeFilters.some(f => f.value === "all")) {
                const propertyCount = $("#results_grid .property-card").length;
                updateSearchHeader(new Array(propertyCount).fill({}));
            }
            $.ajax({
                url: "{{ route('search') }}",
                type: "POST",
                data: {
                    search: JSON.stringify(activeFilters),
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    const $grid = $("#results_grid");
                    $grid.empty();
                    let props = [];
                    if (response && Array.isArray(response.properties)) {
                        props = response.properties;
                        updateSearchHeader(props);
                        props.forEach(property => {
                            const currencySymbol = property.country_code === 'IN' ? '₹' : '£';
                            const img = property.image_url;
                            const html = `
                                <div class="property-card">
                                    <div class="property-image-wrapper">
                                        <img src="${img}" alt="${property.title}" class="property-image">
                                        <div class="property-badges">
                                            ${property.has_geo_location ? '<span class="badge-verified">Verified</span>' : '<span class="badge-new">New</span>'}
                                            <span class="badge-featured">Featured</span>
                                        </div>
                                    </div>
                                    <div class="property-content">
                                        <div class="property-header">
                                            <h3 class="property-title">${property.title}</h3>
                                        </div>
                                        <div class="property-location">
                                            <svg class="location-icon" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 2a6 6 0 016 6c0 4.418-6 10-6 10S4 12.418 4 8a6 6 0 016-6zm0 8a2 2 0 100-4 2 2 0 000 4z" />
                                            </svg>
                                            <span>${property.city}, ${property.country_name || property.country_code}</span>
                                        </div>
                                        <div class="property-features">
                                            <span class="feature">${property.bedrooms} Bedrooms</span>
                                            <span class="feature">${property.bathrooms} Bathrooms</span>
                                        </div>
                                        <div class="property-price">
                                            <span class="price-amount">${currencySymbol}${property.rent}</span>
                                            <span class="price-period">/month</span>
                                        </div>
                                        <button class="book-btn" data-id="${property.id}">View Details</button>
                                    </div>
                                </div>`;
                            $grid.append(html);
                        });
                    } else {
                        $grid.append(`<div style="color: #fff; text-align: center; padding: 24px;">No properties found</div>`);
                    }
                    updateSearchHeader(props);
                },
                error: function(xhr) {
                    console.error("Error fetching filtered properties:", xhr.responseText);
                    $("#results_grid").html(`<div style="color: #fff; text-align: center; padding: 24px;">Error loading data</div>`);
                    updateSearchHeader([]);
                }
            });
        }

        // =======================
        // MAIN SCRIPT
        // =======================

        $(document).ready(function() {
            const $sortSelect = $(".sort-select");
            const $activeFiltersContainer = $(".active-filters");
            const searchParam = "{{ $search ?? 'All' }}";

            function sortCards() {
                const sortValue = $sortSelect.val();
                const $grid = $(".results-grid");
                const $cards = $(".property-card").toArray();

                $cards.sort((a, b) => {
                    const priceA = parseInt($(a).find(".price-amount").text().replace(/[^\d]/g, '')) || 0;
                    const priceB = parseInt($(b).find(".price-amount").text().replace(/[^\d]/g, '')) || 0;
                    const ratingA = parseFloat($(a).find(".rating-number").text()) || 0;
                    const ratingB = parseFloat($(b).find(".rating-number").text()) || 0;

                    switch (sortValue) {
                        case 'price-low': return priceA - priceB;
                        case 'price-high': return priceB - priceA;
                        case 'rating': return ratingB - ratingA;
                        default: return 0;
                    }
                });

                $cards.forEach(card => $grid.append(card));
                $cards.forEach((card, index) => $(card).css("animation", `slideUp 0.6s ease-out ${index * 0.1}s both`));
            }

            $sortSelect.on("change", sortCards);

            function revealCards() {
                $(".property-card").each(function() {
                    const cardTop = $(this).offset().top - $(window).scrollTop();
                    if (cardTop < $(window).height() - 50) $(this).addClass("reveal");
                });
            }
            $(window).on("scroll", revealCards);
            revealCards();

            function renderActiveFilters() {
                $activeFiltersContainer.empty();
                const filters = getActiveFilters();
                if (filters.length === 0) {
                    $activeFiltersContainer.append(`<span class="filter-tag" style="background: #4A6CFF; color: white; padding: 8px 16px; border-radius: 20px; font-size: 14px; font-weight: 500; display: inline-flex; align-items: center; gap: 8px; margin: 4px;">All Properties</span>`);
                } else {
                    filters.forEach(f => {
                        let label = '';
                        if (f.type === "button") label = f.value;
                        if (f.type === "minPrice") label = `Min Price: £${f.value}`;
                        if (f.type === "maxPrice") label = `Max Price: £${f.value}`;
                        if (f.type === "minBedrooms") label = `Min ${f.value} Bedrooms`;
                        if (f.type === "maxBedrooms") label = `Max ${f.value} Bedrooms`;
                        $activeFiltersContainer.append(`
                            <span class="filter-tag" style="background: #4A6CFF; color: white; padding: 8px 16px; border-radius: 20px; font-size: 14px; font-weight: 500; display: inline-flex; align-items: center; gap: 8px; margin: 4px;">
                                <span>${label}</span>
                                <button class="remove-filter" 
                                        data-filter="${f.value}" 
                                        data-type="${f.type}"
                                        data-input="${
                                            f.type === 'minPrice' ? 'min-price' :
                                            f.type === 'maxPrice' ? 'max-price' :
                                            f.type === 'minBedrooms' ? 'min-bedroom' :
                                            f.type === 'maxBedrooms' ? 'max-bedroom' : ''
                                        }" 
                                        style="background: rgba(255,255,255,0.2); border: none; color: white; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 12px; font-weight: bold;">×</button>
                            </span>
                        `);
                    });
                }
                searchProperty();
            }

            $(".filter-btn").on("click", function() {
                const value = $(this).data("filter");
                if (value === "All Properties") {
                    // Select All -> unselect others
                    $(".filter-btn").removeClass("active");
                    $(this).addClass("active");
                    $("#max-price, #min-bedroom, #min-price, #max-bedroom").removeData("active").val("");
                } else {
                    // Select specific -> unselect All
                    $(".filter-btn[data-filter='All Properties']").removeClass("active");
                    $(this).toggleClass("active");
                }

                // If no button active, default to All
                if (!$(".filter-btn.active").length) {
                    $(".filter-btn[data-filter='All Properties']").addClass("active");
                }
                renderActiveFilters();
            });

            $(document).on("click", ".remove-filter", function() {
                const type = $(this).data("type");
                const value = $(this).data("filter");
                
                if (type === "minPrice") {
                    $("#min-price").removeData("active").val("");
                } else if (type === "maxPrice") {
                    $("#max-price").removeData("active").val("");
                } else if (type === "minBedrooms") {
                    $("#min-bedroom").removeData("active").val("");
                } else if (type === "maxBedrooms") {
                    $("#max-bedroom").removeData("active").val("");
                } else if (type === "button") {
                    $(`.filter-btn[data-filter='${value}']`).removeClass("active");
                }
                
                // If no button active, default to All
                if (!$(".filter-btn.active").length) {
                    $(".filter-btn[data-filter='All Properties']").addClass("active");
                }
                
                renderActiveFilters();
            });

            $("#apply-extra-filters").on("click", function() {
                const minPrice = $("#min-price").val();
                const maxPrice = $("#max-price").val();
                const minBedrooms = $("#min-bedroom").val();
                const maxBedrooms = $("#max-bedroom").val();

                if (minPrice) $("#min-price").data("active", minPrice);
                if (maxPrice) $("#max-price").data("active", maxPrice);
                if (minBedrooms) $("#min-bedroom").data("active", minBedrooms);
                if (maxBedrooms) $("#max-bedroom").data("active", maxBedrooms);

                renderActiveFilters();
            });

            if (searchParam && (searchParam !== "All" && searchParam.toLowerCase() !== "all")) {
                const normalized = searchParam.trim().toLowerCase();
                const filterMap = {
                    "liverpool": "Liverpool",
                    "gb": "United Kingdom",
                    "uk": "United Kingdom",
                    "united kingdom": "United Kingdom",
                    "in": "India",
                    "india": "India",
                    "house": "House",
                    "flat": "Flat",
                    "studio": "Studio",
                    "townhouse": "Townhouse"
                };

                const mappedFilter = filterMap[normalized] || searchParam;

                $(`.filter-btn[data-filter='${mappedFilter}']`).addClass("active");
            } else {
                $(".filter-btn[data-filter='All Properties']").addClass("active");
            }
        });

        $(document).on("click", ".book-btn", function() {
            const propertyId = $(this).data("id");
            if (propertyId) {
                window.location.href = `{{ route('viewdetails') }}?id=${propertyId}`;
            }
        });
    </script>
@endsection