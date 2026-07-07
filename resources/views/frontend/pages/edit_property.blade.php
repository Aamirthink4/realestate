@extends('frontend.layouts.master')

@section('title', 'Edit Property')

@section('content')

    <style>
        .rentup-container {
            display: flex;
            gap: 20px;
            padding: 20px;
            justify-content: center;
        }

        .rentup-container {
            background-image: url(assets/img/bg.png);

            height: auto;
        }

        .rentup-sidebar {
            width: 260px;
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            border: 1px solid #8080802e;
        }

        .rentup-steps {
            list-style: none;
            padding: 0;
        }

        .rentup-steps li {
            padding: 12px;
            font-size: 14px;
            border-left: 3px solid transparent;
            color: #555
        }

        .rentup-steps li.active {
            border-color: #0b5ed7;
            font-weight: bold;
            color: #000
        }

        .rentup-steps li.completed {
            color: #2ecc71;
            font-weight: bold
        }

        .rentup-score {
            text-align: center;
            margin-top: 25px
        }

        .circle {
            width: 80px;
            height: 80px;
            border: 6px solid #2ecc71;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold
        }

        .rentup-content {
            background: #fff;
            width: 100%;
            max-width: 750px;
            border-radius: 8px;
            padding: 30px;
            border: 1px solid #8080802e;
        }

        .step {
            display: none
        }

        .step.active {
            display: block
        }

        .rentup-group {
            margin-top: 20px
        }

        .rentup-group label {
            display: inline-flex;
            font-weight: bold;
            margin-bottom: 8px;
            gap: 10px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border-radius: 4px;
            border: 1px solid #ccc;
            font-size: 14px
        }

        .inline-group {
            display: flex;
            gap: 12px
        }

        .rentup-options button,
        .rentup-chip-group button {
            padding: 8px 16px;
            border-radius: 20px;
            border: 1px solid #ccc;
            background: #fff;
            margin: 5px;
            cursor: pointer;
            color: #555;
        }

        .rentup-options button.active,
        .rentup-chip-group button.active {
            background: #e7f0ff;
            border-color: #0b5ed7;
            color: #0b5ed7
        }

        .upload-box {
            border: 2px dashed #ccc;
            padding: 30px;
            text-align: center;
            border-radius: 6px;
            cursor: pointer;
            background: #fafafa
        }

        .preview-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 10px;
            margin-top: 10px
        }

        .preview-grid img {
            width: 100%;
            height: 90px;
            object-fit: cover;
            border-radius: 4px
        }

        .actions {
            text-align: right;
            margin-top: 30px
        }

        .actions button {
            padding: 10px 25px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px
        }

        .back {
            background: #6c757d;
            color: #fff
        }

        .next {
            background: #A71F28;
            color: #fff
        }

        .ptype-group {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .ptype-group label {
            display: flex;
            align-items: center;
            gap: 5px;
            font-weight: normal;
        }

        @media(max-width:900px) {
            .rentup-container {
                flex-direction: column
            }

            .rentup-sidebar {
                width: 100%
            }

            .inline-group {
                flex-direction: column
            }
        }

        .chip-group input {
            display: none;
        }

        .chip {
            padding: 8px 16px;
            border: 1px solid #ccc;
            border-radius: 20px;
            cursor: pointer;
        }

        .chip-group input:checked+.chip {
            background: #e7f0ff;
            border-color: #0b5ed7;
            color: #0b5ed7;
        }

        .rentup-chip-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .rentup-chip-group input {
            display: none;
        }

        .rentup-chip-group .chip {
            padding: 8px 18px;
            border-radius: 20px;
            border: 1px solid #ccc;
            background: #fff;
            cursor: pointer;
            font-size: 14px;
            color: #555;
            transition: 0.2s;
        }

        .rentup-chip-group input:checked+.chip {
            background: #e7f0ff;
            border-color: #0b5ed7;
            color: #0b5ed7;
            font-weight: 500;
        }

        .error-msg {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 4px;
            display: none;
        }

        input.error {
            border-color: #e74c3c;
        }

        .amenities input {
            display: none;
        }

        .amenities input:checked+.chip {
            background: #e7f0ff;
            border-color: #0b5ed7;
            color: #0b5ed7;
            font-weight: 500;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <body style="background: #f5f7fa;">

        <form id="propertyForm" enctype="multipart/form-data" method="POST"
            action="{{ route('customer.property.update', $property->id) }}">
            @csrf
            @method('PUT')

            <main class="rentup-container">
                <aside class="rentup-sidebar">
                    <ul class="rentup-steps">
                        <li class="active">Basic Details</li>
                        <li>Location Details</li>
                        <li>Property Profile</li>
                        <li>Amenities</li>
                        <li>Images</li>
                    </ul>

                    <div class="rentup-score">
                        <div class="circle" id="progress">0%</div>
                    </div>
                </aside>

                <section class="rentup-content">

                    <!-- STEP 1: Basic Details -->
                    <div class="step active">
                        <h2>Basic Details</h2>

                        <div class="rentup-group">
                            <label>I’m looking to</label>
                            <div class="rentup-chip-group">
                                <input type="radio" name="property_purpose" id="sell" value="Sell"
                                    {{ ($property->property_purpose ?? '') == 'Sell' ? 'checked' : '' }}>
                                <label for="sell" class="chip">Sell</label>

                                <input type="radio" name="property_purpose" id="rent" value="Rent"
                                    {{ ($property->property_purpose ?? '') == 'Rent' ? 'checked' : '' }}>
                                <label for="rent" class="chip">Rent / Lease</label>
                            </div>
                        </div>

                        <div class="rentup-group">
                            <label>Property Type</label>
                            <div>
                                @foreach (['apartment', 'villa', 'plot', 'commercial'] as $type)
                                    <label>
                                        <input type="radio" name="property_type" value="{{ $type }}"
                                            {{ ($property->property_type ?? '') == $type ? 'checked' : '' }}>
                                        {{ ucfirst($type) }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="rentup-group">
                            <label>Property Title *</label>
                            <input type="text" name="title" id="title" value="{{ $property->title ?? '' }}"
                                placeholder="Title" required>
                        </div>

                        <div class="rentup-group">
                            <label>Property Slug *</label>
                            <input type="text" name="slug" id="slug" value="{{ $property->slug ?? '' }}"
                                placeholder="Slug" required>
                        </div>
                    </div>

                    <!-- STEP 2: Location Details -->
                    <div class="step">
                        <h2>Location Details</h2>

                        <div class="rentup-group">
                            <label>City <span style="color:red">*</span></label>
                            <input type="text" name="seller_city" id="city"
                                value="{{ $property->seller_city ?? '' }}">
                            <small class="error-msg"></small>
                        </div>

                        <div class="rentup-group">
                            <label>Locality <span style="color:red">*</span></label>
                            <input type="text" name="seller_locality" id="locality"
                                value="{{ $property->seller_locality ?? '' }}">
                            <small class="error-msg"></small>
                        </div>

                        <div class="rentup-group">
                            <label>Sub Locality</label>
                            <input type="text" name="seller_sub_locality" id="sub_locality"
                                value="{{ $property->seller_sub_locality ?? '' }}">
                            <small class="error-msg"></small>
                        </div>

                        <div class="rentup-group">
                            <label>Address <span style="color:red">*</span></label>
                            <textarea name="seller_address" id="seller_address" rows="3">{{ $property->address ?? '' }}</textarea>
                            <small class="error-msg"></small>
                        </div>

                        <div class="rentup-group">
                            <label>Places Nearby</label>

                            <div id="nearby-wrapper">

                                @if ($property->nearbyPlaces && $property->nearbyPlaces->count())
                                    @foreach ($property->nearbyPlaces as $place)
                                        <div class="nearby-item inline-group" style="margin-bottom:10px;">

                                            <input type="hidden" name="nearby_ids[]" value="{{ $place->id }}">

                                            <input type="text" name="nearby_places[]" value="{{ $place->place_name }}"
                                                placeholder="Place Name">

                                            <select name="nearby_types[]">
                                                <option value="">Select Type</option>
                                                <option value="metro" {{ $place->place_type == 'metro' ? 'selected' : '' }}>
                                                    Metro</option>
                                                <option value="school" {{ $place->place_type == 'school' ? 'selected' : '' }}>
                                                    School</option>
                                                <option value="hospital"
                                                    {{ $place->place_type == 'hospital' ? 'selected' : '' }}>Hospital</option>
                                                <option value="mall" {{ $place->place_type == 'mall' ? 'selected' : '' }}>Mall
                                                </option>
                                                <option value="highway" {{ $place->place_type == 'highway' ? 'selected' : '' }}>
                                                    Highway</option>
                                                <option value="market" {{ $place->place_type == 'market' ? 'selected' : '' }}>
                                                    Market</option>
                                            </select>

                                            <button type="button" class="remove-place">X</button>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="nearby-item inline-group" style="margin-bottom:10px;">
                                        <input type="hidden" name="nearby_ids[]" value="">
                                        <input type="text" name="nearby_places[]" placeholder="Place Name">
                                        <select name="nearby_types[]">
                                            <option value="">Select Type</option>
                                            <option value="metro">Metro</option>
                                            <option value="school">School</option>
                                            <option value="hospital">Hospital</option>
                                            <option value="mall">Mall</option>
                                            <option value="highway">Highway</option>
                                            <option value="market">Market</option>
                                        </select>
                                        <button type="button" class="remove-place">X</button>
                                    </div>
                                @endif

                            </div>

                            <button type="button" id="add-place" class="next" style="margin-top:10px;">
                                + Add Place
                            </button>
                        </div>

                    </div>

                    <!-- STEP 3: Property Profile -->
                    <div class="step">
                        <h2>Property Profile</h2>

                        <div class="rentup-group">
                            <label>Area Size *</label>
                            <div class="inline-group">
                                <input type="number" name="area_size" value="{{ $property->area_size ?? '' }}"
                                    placeholder="Enter Area Size">
                                <select name="area_unit">
                                    <option value="">Select Area Unit</option>
                                    <option value="Sqft" {{ ($property->area_unit ?? '') == 'Sqft' ? 'selected' : '' }}>
                                        Sqft</option>
                                    <option value="Sqm" {{ ($property->area_unit ?? '') == 'Sqm' ? 'selected' : '' }}>Sqm
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="rentup-group">
                            <label>Bedrooms *</label>
                            <div class="rentup-chip-group">
                                @foreach ([1, 2, 3, 4, '5+'] as $bed)
                                    <input type="radio" name="bedrooms" id="bed_{{ $bed }}"
                                        value="{{ $bed }}"
                                        {{ ($property->bedrooms ?? '') == $bed ? 'checked' : '' }}>
                                    <label for="bed_{{ $bed }}" class="chip">{{ $bed }}</label>
                                @endforeach
                            </div>
                        </div>

                        <div class="rentup-group">
                            <label>Bathrooms *</label>
                            <div class="rentup-chip-group">
                                @foreach ([1, 2, 3, 4, '5+'] as $bath)
                                    <input type="radio" name="bathrooms" id="bath_{{ $bath }}"
                                        value="{{ $bath }}"
                                        {{ ($property->bathrooms ?? '') == $bath ? 'checked' : '' }}>
                                    <label for="bath_{{ $bath }}" class="chip">{{ $bath }}</label>
                                @endforeach
                            </div>
                        </div>

                        <div class="rentup-group">
                            <label>Balconies</label>
                            <div class="rentup-chip-group">
                                @foreach ([0, 1, 2, 3, 4] as $bal)
                                    <input type="radio" name="balconies" id="bal_{{ $bal }}"
                                        value="{{ $bal }}"
                                        {{ ($property->balconies ?? '') == $bal ? 'checked' : '' }}>
                                    <label for="bal_{{ $bal }}" class="chip">{{ $bal }}</label>
                                @endforeach
                            </div>
                        </div>

                        <div class="rentup-group">
                            <label>Floors *</label>
                            <input type="number" name="floors" value="{{ $property->floors ?? '' }}"
                                placeholder="Total Floors" min="0" required>
                        </div>

                        <div class="rentup-group">
                            <label>Availability *</label>
                            <div class="rentup-chip-group">
                                @foreach (['ready to move', 'under construction'] as $avail)
                                    <input type="radio" name="availability" id="avail_{{ Str::slug($avail) }}"
                                        value="{{ $avail }}"
                                        {{ ($property->availability ?? '') == $avail ? 'checked' : '' }}>
                                    <label for="avail_{{ Str::slug($avail) }}"
                                        class="chip">{{ ucfirst($avail) }}</label>
                                @endforeach
                            </div>
                        </div>

                        <div class="rentup-group">
                            <label>Property Age</label>
                            <input type="text" name="property_age" value="{{ $property->property_age ?? '' }}">
                        </div>

                        <div class="rentup-group">
                            <label>Ownership *</label>
                            <div class="rentup-chip-group">
                                @foreach (['Freehold', 'Leasehold'] as $own)
                                    <input type="radio" name="ownership_type" id="own_{{ strtolower($own) }}"
                                        value="{{ $own }}"
                                        {{ ($property->ownership_type ?? '') == $own ? 'checked' : '' }}>
                                    <label for="own_{{ strtolower($own) }}" class="chip">{{ $own }}</label>
                                @endforeach
                            </div>
                        </div>

                        <div class="rentup-group">
                            <label>Expected Price *</label>
                            <input type="number" name="price" value="{{ $property->price ?? '' }}"
                                placeholder="₹ Price" min="0" required>
                        </div>

                        <div class="rentup-group">
                            <label>Price Type *</label>
                            <div class="rentup-chip-group">
                                @foreach (['Fixed', 'Negotiable'] as $ptype)
                                    <input type="radio" name="price_type" id="price_{{ strtolower($ptype) }}"
                                        value="{{ $ptype }}"
                                        {{ ($property->price_type ?? '') == $ptype ? 'checked' : '' }}>
                                    <label for="price_{{ strtolower($ptype) }}"
                                        class="chip">{{ $ptype }}</label>
                                @endforeach
                            </div>
                        </div>

                        <div class="rentup-group">
                            <label>Description *</label>
                            <textarea name="description" rows="4" placeholder="Enter Property Description">{{ $property->description ?? '' }}</textarea>
                        </div>
                    </div>

                    <!-- STEP 4: Amenities -->
                    <div class="step">
                        <h2>Amenities</h2>
                        <div class="rentup-group" id="amenities-group">
                            <div class="rentup-chip-group amenities">
                                @php
                                    // Ensure $amenities is always an array
                                    if (is_string($property->seller_amenities)) {
                                        $amenities = json_decode($property->seller_amenities, true); // decode JSON string to array
                                    } elseif (is_array($property->seller_amenities)) {
                                        $amenities = $property->seller_amenities; // already an array
                                    } else {
                                        $amenities = []; // fallback
                                    }

                                    $allAmenities = [
                                        'Lift',
                                        'Gym',
                                        'Parking',
                                        'Power Backup',
                                        'Security',
                                        'Garden',
                                        'Club House',
                                        'Swimming Pool',
                                        'Play Area',
                                    ];
                                @endphp

                                @foreach ($allAmenities as $amen)
                                    <input type="checkbox" name="amenities[]" id="amenity_{{ Str::slug($amen) }}"
                                        value="{{ $amen }}" {{ in_array($amen, $amenities) ? 'checked' : '' }}>
                                    <label for="amenity_{{ Str::slug($amen) }}"
                                        class="chip">{{ $amen }}</label>
                                @endforeach

                            </div>
                        </div>
                    </div>

                    <!-- STEP 5: Images -->
                    <!-- <div class="step">
                        <h2>Upload Images</h2>
                        <div class="rentup-group" id="photo-group">
                            <label>Upload Property Images *</label>

                            <div class="upload-box" id="uploadBox">
                                📷 Click to Upload Images
                            </div>

                            <input type="file" id="photos" name="photos[]" hidden multiple accept="image/*">
                            @php
                                $images = is_array($property->images)
                                    ? $property->images
                                    : json_decode($property->images ?? '[]');
                            @endphp

                            <div class="preview-grid" id="preview">
                                @foreach ($images as $img)
    <img src="{{ asset('storage/properties/' . $img) }}" alt="Property Image">
    @endforeach
                            </div>
                        </div>
                    </div> -->

                    <div class="step">
                        <h2>Upload Images</h2>
                        <div class="rentup-group" id="photo-group">
                            <label>Upload Property Images *</label>

                            <div class="upload-box" id="uploadBox">
                                📷 Click to Upload Images
                            </div>

                            <input type="file" id="photos" name="photos[]" hidden multiple accept="image/*">

                            @php
                                $images = is_array($property->images)
                                    ? $property->images
                                    : json_decode($property->images ?? '[]');
                            @endphp

                            <div class="preview-grid" id="preview">
                                @foreach ($images as $key => $img)
                                    <div class="preview-image" data-index="{{ $key }}">
                                        <img src="{{ asset('storage/properties/' . $img) }}" alt="Property Image">
                                        <button type="button" class="remove-image"
                                            onclick="removeImage({{ $key }})">×</button>
                                        <input type="hidden" name="existing_images[]" value="{{ $img }}">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="actions">
                        <button type="button" class="back" onclick="prev()">Back</button>
                        <button type="button" class="next" onclick="next()">Continue</button>
                    </div>

                </section>
            </main>
        </form>

        <script>
            function removeImage(index) {
                const previewDiv = document.querySelector(`.preview-image[data-index='${index}']`);
                if (previewDiv) {
                    // Remove the whole div including hidden input
                    previewDiv.remove();
                }
            }

            let step = 0;
            const steps = document.querySelectorAll(".step");
            const li = document.querySelectorAll(".rentup-steps li");
            const progress = document.getElementById("progress");

            function show() {
                steps.forEach(s => s.classList.remove("active"));
                li.forEach(l => l.classList.remove("active", "completed"));
                steps[step].classList.add("active");
                li.forEach((l, i) => {
                    if (i < step) l.classList.add("completed");
                    if (i === step) l.classList.add("active");
                });
                progress.innerText = Math.round((step + 1) / steps.length * 100) + "%";
            }

            function showError(el, msg) {
                if (!el) return;
                const group = el.closest('.rentup-group');
                if (!group) return;
                let error = group.querySelector('.error-msg');
                if (!error) {
                    error = document.createElement('small');
                    error.className = 'error-msg';
                    group.appendChild(error);
                }
                error.innerText = msg;
                error.style.display = 'block';
            }

            function clearError(el) {
                if (!el) return;
                const group = el.closest('.rentup-group');
                if (!group) return;
                const error = group.querySelector('.error-msg');
                if (error) error.style.display = 'none';
            }

            function validateStep() {
                if (step === 0) {
                    if (!document.querySelector('input[name="property_purpose"]:checked')) return alert("Select Sell or Rent"),
                        false;
                    if (!document.querySelector('input[name="property_type"]:checked')) return alert("Select Property Type"),
                        false;
                    if (!title.value.trim() || !slug.value.trim()) return alert("Title & Slug required"), false;
                }
                if (step === 1) {
                    let ok = true;
                    ['city', 'locality', 'seller_address'].forEach(id => {
                        const el = document.getElementById(id);
                        if (!el.value.trim()) {
                            showError(el, "Required");
                            ok = false;
                        } else clearError(el);
                    });
                    return ok;
                }
                if (step === 2) {
                    if (!document.querySelector('input[name="bedrooms"]:checked')) return alert("Select bedrooms"), false;
                    if (!document.querySelector('input[name="bathrooms"]:checked')) return alert("Select bathrooms"), false;
                    if (!document.querySelector('input[name="availability"]:checked')) return alert("Select availability"),
                        false;
                    if (!document.querySelector('input[name="ownership_type"]:checked')) return alert("Select ownership"),
                    false;
                    if (!document.querySelector('input[name="price_type"]:checked')) return alert("Select price type"), false;
                }
                if (step === 3) {
                    const grp = document.getElementById('amenities-group');
                    if (!grp.querySelectorAll('input:checked').length) {
                        showGroupError(grp, "Select at least one amenity");
                        return false;
                    }
                    clearGroupError(grp);
                    return true;
                }
                if (step === 4) {
                    const existing = document.querySelectorAll('input[name="existing_images[]"]').length;
                    const newFiles = document.getElementById('photos').files.length;

                    if (existing === 0 && newFiles === 0) {
                        showGroupError(document.getElementById('photo-group'), "At least one image required");
                        return false;
                    }

                    clearGroupError(document.getElementById('photo-group'));
                    return true;
                }
                return true;
            }

            function next() {
                if (!validateStep()) return;
                if (step < steps.length - 1) {
                    step++;
                    show();
                } else submitProperty();
            }

            function prev() {
                if (step > 0) {
                    step--;
                    show();
                }
            }

            function showGroupError(group, msg) {
                if (!group) return;
                const error = group.querySelector('.error-msg');
                if (error) {
                    error.innerText = msg;
                    error.style.display = 'block';
                }
            }

            function clearGroupError(group) {
                if (!group) return;
                const error = group.querySelector('.error-msg');
                if (error) error.style.display = 'none';
            }

            /* Image Preview */
            const uploadBox = document.getElementById("uploadBox");
            const photoInput = document.getElementById("photos");
            const preview = document.getElementById("preview");
            uploadBox.onclick = () => photoInput.click();
            photoInput.onchange = () => {
                [...photoInput.files].forEach(file => {
                    const img = document.createElement("img");
                    img.src = URL.createObjectURL(file);
                    preview.appendChild(img);
                });
            };

            function submitProperty() {
                let formData = new FormData(document.getElementById('propertyForm'));
                $.ajax({
                    url: "{{ route('customer.property.update', $property->id) }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    success(res) {
                        if (res.status) {
                            window.location.href = res.redirect;
                        } else {
                            alert("Something went wrong.");
                        }
                    },
                    error(err) {
                        console.error(err);
                        alert("Submit failed. Check console.");
                    }
                });
            }

            show();

            document.addEventListener("click", function(e) {

                // Add new place
                if (e.target.id === "add-place") {
                    let wrapper = document.getElementById("nearby-wrapper");

                    let html = `
            <div class="nearby-item inline-group" style="margin-bottom:10px;">
                <input type="hidden" name="nearby_ids[]" value="">
                <input type="text" name="nearby_places[]" placeholder="Place Name">
                <select name="nearby_types[]">
                    <option value="">Select Type</option>
                    <option value="metro">Metro</option>
                    <option value="school">School</option>
                    <option value="hospital">Hospital</option>
                    <option value="mall">Mall</option>
                    <option value="highway">Highway</option>
                    <option value="market">Market</option>
                </select>
                <button type="button" class="remove-place">X</button>
            </div>
        `;

                    wrapper.insertAdjacentHTML("beforeend", html);
                }

                // Remove place
                if (e.target.classList.contains("remove-place")) {
                    e.target.closest(".nearby-item").remove();
                }

            });
        </script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {

                let preview = document.getElementById('preview');

                new Sortable(preview, {
                    animation: 150,
                    ghostClass: 'dragging',
                    onEnd: function() {
                        updateImageOrder();
                    }
                });

                function updateImageOrder() {

                    let items = document.querySelectorAll("#preview .preview-image");

                    items.forEach((item, index) => {
                        item.setAttribute("data-index", index);
                    });

                }

            });
        </script>

    @endsection
