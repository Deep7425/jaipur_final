
@extends("layout.admin.Master")

@section("title", "Edit Product - Jaipur Jazbaa Admin")

@section("description", "Edit product in the Jaipur Jazbaa collection")

@section("content")
<div class="flex items-center flex-wrap justify-between gap20 mb-27">
    <h3>Edit Product</h3>
    <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
        <li>
            <a href="{{url("/admin")}}">
                <div class="text-tiny">Dashboard</div>
            </a>
        </li>
        <li>
            <i class="icon-chevron-right"></i>
        </li>
        <li>
            <a href="{{route("admin.products.index")}}">
                <div class="text-tiny">Products</div>
            </a>
        </li>
        <li>
            <i class="icon-chevron-right"></i>
        </li>
        <li>
            <div class="text-tiny">Edit Product</div>
        </li>
    </ul>
</div>

<!-- Success/Error Messages -->
@if(session("success"))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        {{ session("success") }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- form-edit-product -->
<form class="tf-section-2 form-edit-product" method="POST" enctype="multipart/form-data"
    action="{{route("admin.products.update", $product->id)}}">
    @csrf
    @method("PUT")
    <div class="wg-box">
        <fieldset class="name">
            <div class="body-title mb-10">Product name <span class="tf-color-1">*</span></div>
            <input class="mb-10" type="text" placeholder="Enter product name"
                name="name" tabindex="0" value="{{old("name", $product->name)}}" aria-required="true" required="">
            <div class="text-tiny">Do not exceed 100 characters when entering the product name.</div>
        </fieldset>

        <fieldset class="name">
            <div class="body-title mb-10">Slug <span class="tf-color-1">*</span></div>
            <input class="mb-10" type="text" placeholder="Enter product slug"
                name="slug" tabindex="0" value="{{old("slug", $product->slug)}}" aria-required="true" required="">
            <div class="text-tiny">Do not exceed 100 characters when entering the product slug.</div>
        </fieldset>

        <div class="gap22 cols">
            <fieldset class="category">
                <div class="body-title mb-10">Category</div>
                <div class="select">
                    <select class="" name="category_id">
                        <option value="">Choose category</option>
                        <option value="1" {{ old("category_id", $product->category_id) == 1 ? "selected" : "" }}>Kurta Sets</option>
                        <option value="2" {{ old("category_id", $product->category_id) == 2 ? "selected" : "" }}>Kaftans</option>
                        <option value="3" {{ old("category_id", $product->category_id) == 3 ? "selected" : "" }}>Silk Velvets</option>
                        <option value="4" {{ old("category_id", $product->category_id) == 4 ? "selected" : "" }}>Occasion Wear</option>
                        <option value="5" {{ old("category_id", $product->category_id) == 5 ? "selected" : "" }}>Ready to Ship</option>
                    </select>
                </div>
            </fieldset>
            <fieldset class="brand">
                <div class="body-title mb-10">Brand <span class="tf-color-1">*</span></div>
                <div class="select">
                    <select class="" name="brand_id" required>
                        <option value="">Choose Brand</option>
                        <option value="1" {{ old("brand_id", $product->brand_id) == 1 ? "selected" : "" }}>Jaipur Jazbaa</option>
                    </select>
                </div>
            </fieldset>
        </div>

        <fieldset class="shortdescription">
            <div class="body-title mb-10">Short description <span class="tf-color-1">*</span></div>
            <textarea class="mb-10 ht-150" name="short_description" placeholder="Short description"
                tabindex="0" aria-required="true" required="">{{old("short_description", $product->short_description)}}</textarea>
            <div class="text-tiny">Do not exceed 100 characters when entering the product name.</div>
        </fieldset>

        <fieldset class="description">
            <div class="body-title mb-10">Description <span class="tf-color-1">*</span></div>
            <textarea class="mb-10" name="description" placeholder="Description" tabindex="0"
                aria-required="true" required="">{{old("description", $product->description)}}</textarea>
        </fieldset>
    </div>

    <div class="wg-box">
        <!-- Main Product Image -->
        <fieldset>
            <div class="body-title">Main Product Image</div>
            @if($product->image)
                <div class="mb-3">
                    {{-- <img src="{{ asset("public/assets/images/products/" . $product->image) }}" alt="Current Image" style="max-width: 200px; max-height: 200px;"> --}}
                    <div class="text-tiny mt-1">Current image</div>
                </div>
            @endif
            <div class="upload-image flex-grow">
                <div class="item" id="imgpreview" style="display:none">
                    <img src="#" class="effect8" alt="">
                </div>
                <div id="upload-file" class="item up-load">
                    <label class="uploadfile" for="myFile">
                        <span class="icon">
                            <i class="icon-upload-cloud"></i>
                        </span>
                        <span class="body-text">Drop your main product image here or select <span class="tf-color">click to browse</span></span>
                        <input type="file" id="myFile" name="image" accept="image/*">
                    </label>
                </div>
            </div>
            <div class="text-tiny mt-2">Leave empty to keep current image</div>
        </fieldset>

        <!-- Thumbnail Image -->
        <fieldset>
            <div class="body-title">Thumbnail Image</div>
            @if($product->thumbnail_image)
                <div class="mb-3">
                    <img src="{{ asset("public/assets/images/products/thumbnails/" . $product->thumbnail_image) }}" alt="Current Thumbnail" style="max-width: 200px; max-height: 200px;">
                    <div class="text-tiny mt-1">Current thumbnail</div>
                </div>
            @endif
            <div class="text-tiny mb-10">Upload a separate thumbnail image for homepage display. This should be optimized for smaller display sizes.</div>
            <div class="upload-image flex-grow">
                <div class="item" id="thumbnailpreview" style="display:none">
                    <img src="#" class="effect8" alt="">
                </div>
                <div id="upload-thumbnail" class="item up-load">
                    <label class="uploadfile" for="thumbnailFile">
                        <span class="icon">
                            <i class="icon-upload-cloud"></i>
                        </span>
                        <span class="body-text">Drop your thumbnail image here or select <span class="tf-color">click to browse</span></span>
                        <input type="file" id="thumbnailFile" name="thumbnail_image" accept="image/*">
                    </label>
                </div>
            </div>
            <div class="text-tiny mt-2">Leave empty to keep current thumbnail</div>
        </fieldset>

        <div class="cols gap22">
            <fieldset class="name">
                <div class="body-title mb-10">Regular price <span class="tf-color-1">*</span></div>
                <input class="mb-10" type="number" placeholder="Enter regular price"
                    name="regular_price" tabindex="0" value="{{old("regular_price", $product->regular_price)}}" aria-required="true" required="">
            </fieldset>
            <fieldset class="name">
                <div class="body-title mb-10">Sale price</div>
                <input class="mb-10" type="number" placeholder="Enter sale price (optional)"
                    name="sale_price" tabindex="0" value="{{old("sale_price", $product->sale_price)}}">
                <div class="text-tiny">Leave empty if no discount price</div>
            </fieldset>
        </div>

        <div class="cols gap22">
            <fieldset class="name">
                <div class="body-title mb-10">SKU <span class="tf-color-1">*</span></div>
                <input class="mb-10" type="text" placeholder="Enter SKU"
                    name="sku" tabindex="0" value="{{old("SKU", $product->sku)}}" aria-required="true" required="">
            </fieldset>
            <fieldset class="name">
                <div class="body-title mb-10">Quantity <span class="tf-color-1">*</span></div>
                <input class="mb-10" type="number" placeholder="Enter quantity"
                    name="quantity" tabindex="0" value="{{old("quantity", $product->quantity)}}" aria-required="true" required="">
            </fieldset>
        </div>

        <div class="cols gap22">
            <fieldset class="name">
                <div class="body-title mb-10">Stock Status</div>
                <div class="select mb-10">
                    <select class="" name="stock_status">
                        <option value="instock" {{ old("stock_status", $product->stock_status) == "instock" ? "selected" : "" }}>InStock</option>
                        <option value="outofstock" {{ old("stock_status", $product->stock_status) == "outofstock" ? "selected" : "" }}>Out of Stock</option>
                    </select>
                </div>
            </fieldset>
            <fieldset class="name">
                <div class="body-title mb-10">Featured Product</div>
                <div class="select mb-10">
                    <select class="" name="featured">
                        <option value="0" {{ old("featured", $product->featured) == 0 ? "selected" : "" }}>No</option>
                        <option value="1" {{ old("featured", $product->featured) == 1 ? "selected" : "" }}>Yes</option>
                    </select>
                </div>
            </fieldset>
        </div>

        <div class="cols gap22">
            <fieldset class="name">
                <div class="body-title mb-10">Product Status</div>
                <div class="select mb-10">
                    <select class="" name="is_active">
                        <option value="1" {{ old("is_active", $product->is_active) == 1 ? "selected" : "" }}>Active</option>
                        <option value="0" {{ old("is_active", $product->is_active) == 0 ? "selected" : "" }}>Inactive</option>
                    </select>
                </div>
            </fieldset>
            <fieldset class="name">
                <div class="body-title mb-10">Thumbnail Display Status <span class="tf-color-1">*</span></div>
                <div class="select mb-10">
                    <select class="" name="thumbnail_status" required>
                        <option value="show" {{ old("thumbnail_status", $product->thumbnail_status) == "show" ? "selected" : "" }}>Show on Homepage</option>
                        <option value="hide" {{ old("thumbnail_status", $product->thumbnail_status) == "hide" ? "selected" : "" }}>Hide from Homepage</option>
                    </select>
                </div>
                <div class="text-tiny">Controls whether the thumbnail appears on the homepage</div>
            </fieldset>
        </div>

        <div class="cols gap10">
            <button class="tf-button w-full" type="submit">Update Product</button>
        </div>
    </div>
</form>
@endsection

@section("additional_js")
<script>
    $(function() {
        // Main product image preview
        $("#myFile").on("change", function(e) {
            const photoInp = $("#myFile");
            const [file] = this.files;
            if (file) {
                $("#imgpreview img").attr("src", URL.createObjectURL(file));
                $("#imgpreview").show();
            }
        });

        // Thumbnail image preview
        $("#thumbnailFile").on("change", function(e) {
            const thumbnailInp = $("#thumbnailFile");
            const [file] = this.files;
            if (file) {
                $("#thumbnailpreview img").attr("src", URL.createObjectURL(file));
                $("#thumbnailpreview").show();
            }
        });

        // Auto-generate slug from product name
        $("input[name=\"name\"]").on("keyup", function() {
            const name = $(this).val();
            const slug = name.toLowerCase()
                .replace(/[^a-z0-9 -]/g, "") // Remove invalid chars
                .replace(/\s+/g, "-") // Replace spaces with -
                .replace(/-+/g, "-") // Replace multiple - with single -
                .replace(/^-+/, "") // Trim - from start of text
                .replace(/-+$/, ""); // Trim - from end of text
            $("input[name=\"slug\"]").val(slug);
        });
    });
</script>
@endsection
