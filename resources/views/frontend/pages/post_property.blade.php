@extends('frontend.layouts.master')

@section('title', 'Post Property')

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

        select.form-control {
            background-image: url("data:image/svg+xml;utf8,<svg fill='black' height='20' viewBox='0 0 20 20' width='20' xmlns='http://www.w3.org/2000/svg'><path d='M5 7l5 5 5-5H5z'/></svg>");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 15px;
            padding-right: 35px;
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



    <body style="background: #f5f7fa;">
        <form id="propertyForm" enctype="multipart/form-data">
            @csrf

            <!-- hidden values -->
            <!-- <input type="hidden" name="purpose" id="purpose">
            <input type="hidden" name="property_category" id="property_category"> -->
            <!-- <input type="hidden" name="property_type" id="property_type">
            <input type="hidden" name="bedrooms" id="bedrooms">
            <input type="hidden" name="bathrooms" id="bathrooms">
            <input type="hidden" name="amenities" id="amenities"> -->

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

                    <div class="step active">
                        <h2>Basic Details</h2>

                        <div class="rentup-group">
                            <label>I’m looking to</label>

                            <div class="rentup-chip-group">
                                <input type="radio" name="property_purpose" id="sell" value="Sell">
                                <label for="sell" class="chip">Sell</label>

                                <input type="radio" name="property_purpose" id="rent" value="Rent">
                                <label for="rent" class="chip">Rent / Lease</label>
                            </div>
                        </div>

                        <div class="rentup-group">
                            <label>Property Type</label>
                            <div>
                                <label><input type="radio" name="property_type" value="apartment"> Apartment </label>
                                <label><input type="radio" name="property_type" value="villa"> Villa </label>
                                <label><input type="radio" name="property_type" value="plot"> Plot </label>
                                <label><input type="radio" name="property_type" value="commercial"> Commercial </label>
                            </div>
                        </div>

                        <div class="rentup-group">
                            <label>Property Title *</label>
                            <input type="text" name="title" id="title" placeholder="Title" required>
                        </div>

                        <div class="rentup-group">
                            <label>Property Slug *</label>
                            <input type="text" name="slug" id="slug" placeholder="Slug" required>
                        </div>
                    </div>

                    <!-- STEP 2 -->
                    <div class="step">
                        <h2>Location Details</h2>
                        <div class="rentup-group">
                            <label>City <span style="color:red">*</span></label>
                            <input type="text" name="seller_city" id="city">
                            <small class="error-msg"></small>
                        </div>

                        <div class="rentup-group">
                            <label>Locality <span style="color:red">*</span></label>
                            <input type="text" name="seller_locality" id="locality">
                            <small class="error-msg"></small>
                        </div>

                        <div class="rentup-group">
                            <label>Sub Locality</label>
                            <input type="text" name="seller_sub_locality" id="sub_locality">
                            <small class="error-msg"></small>
                        </div>

                        <div class="rentup-group">
                            <label>Address <span style="color:red">*</span></label>
                            <textarea name="seller_address" id="seller_address" rows="3" placeholder="Enter full address"></textarea>
                            <small class="error-msg"></small>
                        </div>

                        <div class="rentup-group">
                            <label>Nearby Places</label>

                            <div id="nearby-wrapper">

                                <div class="nearby-item row mb-2 align-items-center">

                                    <div class="col-md-5">
                                        <input type="text" name="nearby_places[]" class="form-control"
                                            placeholder="Place Name">
                                    </div>

                                    <div class="col-md-4">
                                        <select name="nearby_types[]" class="form-control">
                                            <option value="">Select Type</option>
                                            <option value="metro">Metro</option>
                                            <option value="school">School</option>
                                            <option value="hospital">Hospital</option>
                                            <option value="mall">Mall</option>
                                            <option value="highway">Highway</option>
                                            <option value="market">Market</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger remove-place">X</button>
                                    </div>

                                </div>

                            </div>

                            <button type="button" class="btn btn-primary mt-2" id="add-place">
                                + Add More
                            </button>

                        </div>
                    </div>

                    <!-- STEP 3 -->
                    <div class="step">
                        <h2>Property Profile</h2>

                        <div class="rentup-group">
                            <label>Area Size *</label>
                            <div class="inline-group">
                                <input type="number" name="area_size"
                                    class="form-control @error('area_size') is-invalid @enderror" value=""
                                    placeholder="Enter Area Size">

                                <select name="area_unit" class="form-select @error('area_unit') is-invalid @enderror">
                                    <option value="">Select Area Unit</option>
                                    <option value="Sqft">Sqft</option>
                                    <option value="Sqm">Sqm</option>
                                </select>
                            </div>
                        </div>

                        <div class="rentup-group">
                            <label>Bedrooms *</label>
                            <div class="rentup-chip-group">

                                <input type="radio" name="bedrooms" id="bed_1" value="1">
                                <label for="bed_1" class="chip">1</label>

                                <input type="radio" name="bedrooms" id="bed_2" value="2">
                                <label for="bed_2" class="chip">2</label>

                                <input type="radio" name="bedrooms" id="bed_3" value="3">
                                <label for="bed_3" class="chip">3</label>

                                <input type="radio" name="bedrooms" id="bed_4" value="4">
                                <label for="bed_4" class="chip">4</label>

                                <input type="radio" name="bedrooms" id="bed_5" value="5+">
                                <label for="bed_5" class="chip">5+</label>

                                <small class="error-msg"></small>
                            </div>
                        </div>

                        <div class="rentup-group">
                            <label>Bathrooms *</label>
                            <div class="rentup-chip-group">

                                <input type="radio" name="bathrooms" id="bath_1" value="1">
                                <label for="bath_1" class="chip">1</label>

                                <input type="radio" name="bathrooms" id="bath_2" value="2">
                                <label for="bath_2" class="chip">2</label>

                                <input type="radio" name="bathrooms" id="bath_3" value="3">
                                <label for="bath_3" class="chip">3</label>

                                <input type="radio" name="bathrooms" id="bath_4" value="4+">
                                <label for="bath_4" class="chip">4</label>

                                <input type="radio" name="bathrooms" id="bath_5" value="4+">
                                <label for="bath_4" class="chip">5+</label>

                                <small class="error-msg"></small>
                            </div>
                        </div>

                        <div class="rentup-group">
                            <label>Balconies</label>
                            <div class="rentup-chip-group">

                                <input type="radio" name="balconies" id="bal_0" value="0">
                                <label for="bal_0" class="chip">1</label>

                                <input type="radio" name="balconies" id="bal_1" value="1">
                                <label for="bal_1" class="chip">2</label>

                                <input type="radio" name="balconies" id="bal_2" value="2">
                                <label for="bal_2" class="chip">3</label>

                                <input type="radio" name="balconies" id="bal_3" value="3">
                                <label for="bal_3" class="chip">4</label>

                                <input type="radio" name="balconies" id="bal_4" value="4+">
                                <label for="bal_3" class="chip">5+</label>

                                <small class="error-msg"></small>
                            </div>
                        </div>

                        <div class="rentup-group">
                            <label>Floors *</label>
                            <div class="inline-group">
                                <input type="number" name="floors" placeholder="Total Floors" min="0"
                                    value="" required>
                            </div>
                            <small class="error-msg"></small>
                        </div>

                        <div class="rentup-group">
                            <label>Availability *</label>
                            <div class="rentup-chip-group">

                                <input type="radio" name="availability" id="avail_ready" value="ready to move">
                                <label for="avail_ready" class="chip">Ready to Move</label>

                                <input type="radio" name="availability" id="avail_uc" value="under construction">
                                <label for="avail_uc" class="chip">Under Construction</label>

                            </div>
                            <small class="error-msg"></small>
                        </div>

                        <div class="rentup-group">
                            <label>Property Age</label>
                            <input type="text" name="property_age" placeholder="" value="">
                            <small class="error-msg"></small>
                        </div>

                        <div class="rentup-group">
                            <label>Ownership *</label>
                            <div class="rentup-chip-group">

                                <input type="radio" name="ownership_type" id="own_free" value="Freehold">
                                <label for="own_free" class="chip">Freehold</label>

                                <input type="radio" name="ownership_type" id="own_lease" value="Leasehold">
                                <label for="own_lease" class="chip">Leasehold</label>

                                <!-- <input type="radio" name="ownership" id="own_coop" value="Co-operative">
                                <label for="own_coop" class="chip">Co-operative</label> -->

                            </div>
                            <small class="error-msg"></small>
                        </div>

                        <div class="rentup-group">
                            <label>Expected Price *</label>
                            <input type="number" name="price" placeholder="₹ Price" min="0"
                                value="{{ old('expected_price', $property->expected_price ?? '') }}" required>

                            <small class="error-msg"></small>
                        </div>

                        <div class="rentup-group">
                            <label>Price Type *</label>
                            <div class="rentup-chip-group">

                                <input type="radio" name="price_type" id="price_fixed" value="Fixed">
                                <label for="price_fixed" class="chip">Fixed</label>

                                <input type="radio" name="price_type" id="price_neg" value="Negotiable">
                                <label for="price_neg" class="chip">Negotiable</label>

                            </div>
                            <small class="error-msg"></small>
                        </div>

                        <div class="rentup-group">
                            <label>Property Description *</label>
                            <textarea name="description" id="description" rows="5"
                                placeholder="Write detailed description about property..." required></textarea>
                            <small class="error-msg"></small>
                        </div>

                    </div>

                    <!-- STEP 4 -->
                    <div class="step">
                        <h2>Amenities</h2>

                        <div class="rentup-group" id="amenities-group">
                            <div class="rentup-chip-group amenities">

                                <input type="checkbox" name="amenities[]" id="amenity_lift" value="Lift">
                                <label for="amenity_lift" class="chip">Lift</label>

                                <input type="checkbox" name="amenities[]" id="amenity_gym" value="Gym">
                                <label for="amenity_gym" class="chip">Gym</label>

                                <input type="checkbox" name="amenities[]" id="amenity_parking" value="Parking">
                                <label for="amenity_parking" class="chip">Parking</label>

                                <input type="checkbox" name="amenities[]" id="amenity_power" value="Power Backup">
                                <label for="amenity_power" class="chip">Power Backup</label>

                                <input type="checkbox" name="amenities[]" id="amenity_security" value="Security">
                                <label for="amenity_security" class="chip">Security</label>

                                <input type="checkbox" name="amenities[]" id="amenity_garden" value="Garden">
                                <label for="amenity_garden" class="chip">Garden</label>

                                <input type="checkbox" name="amenities[]" id="amenity_club" value="Club House">
                                <label for="amenity_club" class="chip">Club House</label>

                                <input type="checkbox" name="amenities[]" id="amenity_pool" value="Swimming Pool">
                                <label for="amenity_pool" class="chip">Swimming Pool</label>

                                <input type="checkbox" name="amenities[]" id="amenity_play" value="Play Area">
                                <label for="amenity_play" class="chip">Play Area</label>

                            </div>

                            <small class="error-msg"></small>
                        </div>
                    </div>



                    <!-- STEP 5 -->
                    <div class="step">
                        <h2>Upload Images</h2>

                        <div class="rentup-group" id="photo-group">
                            <label>Upload Property Images *</label>

                            <div class="upload-box" id="uploadBox">
                                📷 Click to Upload Images
                            </div>

                            <input type="file" id="photos" name="photos[]" hidden multiple accept="image/*">
                            <div class="preview-grid" id="preview"></div>
                            <small class="error-msg"></small>
                        </div>

                        <!-- <div class="rentup-group">
                            <label>Upload Video (optional)</label>
                            <input type="file" name="video" accept="video/*">
                        </div> -->
                    </div>


                    <div class="actions">
                        <button type="button" class="back" onclick="prev()">Back</button>
                        <button type="button" class="next" onclick="next()">Continue</button>
                    </div>

                </section>
            </main>
        </form>

        <script>
            let step = 0;
            const steps = document.querySelectorAll(".step");
            const li = document.querySelectorAll(".rentup-steps li");
            const progress = document.getElementById("progress");

            /* ================= STEP SHOW ================= */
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

            /* ================= SAFE HELPERS ================= */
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

            /* ================= VALIDATION ================= */
            function validateStep() {

                /* STEP 0 */
                if (step === 0) {
                    if (!document.querySelector('input[name="property_purpose"]:checked')) {
                        alert("Select Sell or Rent");
                        return false;
                    }
                    if (!document.querySelector('input[name="property_type"]:checked')) {
                        alert("Select Property Type");
                        return false;
                    }
                    if (!title.value.trim() || !slug.value.trim()) {
                        alert("Title & Slug required");
                        return false;
                    }
                }

                /* STEP 1 */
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

                /* STEP 2 */
                if (step === 2) {
                    if (!document.querySelector('input[name="bedrooms"]:checked')) return alert("Select bedrooms"), false;
                    if (!document.querySelector('input[name="bathrooms"]:checked')) return alert("Select bathrooms"), false;
                    if (!document.querySelector('input[name="availability"]:checked')) return alert("Select availability"),
                        false;
                    if (!document.querySelector('input[name="ownership_type"]:checked')) return alert("Select ownership"),
                    false;
                    if (!document.querySelector('input[name="price_type"]:checked')) return alert("Select price type"), false;
                    // if (!document.getElementById('description').value.trim()) return alert("Description required"), false;
                }

                /* STEP 3 */
                if (step === 3) {
                    const grp = document.getElementById('amenities-group');
                    if (!grp.querySelectorAll('input:checked').length) {
                        showGroupError(grp, "Select at least one amenity");
                        return false;
                    }
                    clearGroupError(grp);
                    return true;
                }

                /* STEP 4 */
                if (step === 4) {
                    const grp = document.getElementById('photo-group');
                    const file = document.getElementById('photos');
                    if (!file.files.length) {
                        showGroupError(grp, "Upload at least one image");
                        return false;
                    }
                    clearGroupError(grp);
                }

                return true;
            }

            function next() {
                if (!validateStep()) return;

                if (step < steps.length - 1) {
                    step++;
                    show();
                } else {
                    submitProperty();
                }
            }

            function prev() {
                if (step > 0) {
                    step--;
                    show();
                }
            }

            /* ================= IMAGE PREVIEW ================= */
            const uploadBox = document.getElementById("uploadBox");
            const photoInput = document.getElementById("photos");
            const preview = document.getElementById("preview");

            uploadBox.onclick = () => photoInput.click();

            photoInput.onchange = () => {
                preview.innerHTML = "";
                [...photoInput.files].forEach(file => {
                    const img = document.createElement("img");
                    img.src = URL.createObjectURL(file);
                    preview.appendChild(img);
                });
                clearGroupError(document.getElementById('photo-group'));
            };

            function submitProperty() {
                console.log("Submitting form...");

                let formData = new FormData(document.getElementById('propertyForm'));

                $.ajax({
                    url: "{{ route('property.store') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    success(res) {
                        if (res.status) window.location.href = res.redirect;
                    },
                    error(err) {
                        console.error(err);
                        alert("Submit failed. Check console.");
                    }
                });
            }

            show();

            document.getElementById('add-place').addEventListener('click', function() {

                let wrapper = document.getElementById('nearby-wrapper');

                let html = `
        <div class="nearby-item row mb-2 align-items-center">

            <div class="col-md-5">
                <input type="text"
                    name="nearby_places[]"
                    class="form-control"
                    placeholder="Place Name">
            </div>

            <div class="col-md-4">
                <select name="nearby_types[]" class="form-control">
                    <option value="">Select Type</option>
                    <option value="metro">Metro</option>
                    <option value="school">School</option>
                    <option value="hospital">Hospital</option>
                    <option value="mall">Mall</option>
                    <option value="highway">Highway</option>
                    <option value="market">Market</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-place">X</button>
            </div>

        </div>
    `;

                wrapper.insertAdjacentHTML('beforeend', html);
            });

            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-place')) {
                    e.target.closest('.nearby-item').remove();
                }
            });
        </script>



    </body>



@endsection
