@extends('layout.admin.Master')

@section('title', 'Add Category - Jaipur Jazbaa Admin')

@section('description', 'Add new category to organize products')

@section('content')
<div class="flex items-center flex-wrap justify-between gap20 mb-27">
    <h3>Category Information</h3>
    <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
        <li>
            <a href="{{url('/admin')}}">
                <div class="text-tiny">Dashboard</div>
            </a>
        </li>
        <li>
            <i class="icon-chevron-right"></i>
        </li>
        <li>
            <a href="{{url('/admin/categories')}}">
                <div class="text-tiny">Categories</div>
            </a>
        </li>
        <li>
            <i class="icon-chevron-right"></i>
        </li>
        <li>
            <div class="text-tiny">New Category</div>
        </li>
    </ul>
</div>

<!-- new-category -->
<div class="wg-box">
    <form class="form-new-product form-style-1" id="categoryForm" enctype="multipart/form-data">
        @csrf
        <fieldset class="name">
            <div class="body-title">Category Name <span class="tf-color-1">*</span></div>
            <input class="flex-grow" type="text" placeholder="Category name" name="name" required>
        </fieldset>

        <fieldset class="name">
            <div class="body-title">Category Slug <span class="tf-color-1">*</span></div>
            <input class="flex-grow" type="text" placeholder="Category Slug" name="slug" required>
        </fieldset>

        <fieldset>
            <div class="body-title">Upload images <span class="tf-color-1">*</span></div>
            <div class="upload-image flex-grow">
                <div class="item" id="imgpreview" style="display:none">
                    <img src="#" class="effect8" alt="">
                </div>
                <div id="upload-file" class="item up-load">
                    <label class="uploadfile" for="myFile">
                        <span class="icon"><i class="icon-upload-cloud"></i></span>
                        <span class="body-text">Drop your images here or <span class="tf-color">click to browse</span></span>
                        <input type="file" id="myFile" name="image" accept="image/*" required>
                    </label>
                </div>
            </div>
        </fieldset>

        <div class="bot">
            <div></div>
            <button class="tf-button w208" type="submit">Save</button>
        </div>
    </form>
</div>
@endsection

@section('additional_js')
<script>
    $(function() {
        $("#myFile").on("change", function(e) {
            const photoInp = $("#myFile");
            const [file] = this.files;
            if (file) {
                $("#imgpreview img").attr('src', URL.createObjectURL(file));
                $("#imgpreview").show();
            }
        });
    });

    $(function() {
    // Preview Image
    $("#myFile").on("change", function() {
        const [file] = this.files;
        if (file) {
            $("#imgpreview img").attr('src', URL.createObjectURL(file));
            $("#imgpreview").show();
        }
    });

    // AJAX Submit
    $("#categoryForm").on("submit", function(e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: "{{ route('admin.categories.store') }}",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if(response.status){
                    alert(response.message); // ✅ success alert
                    $("#categoryForm")[0].reset();
                    $("#imgpreview").hide();
                }
            },
            error: function(xhr) {
                let errors = xhr.responseJSON.errors;
                let errorMsg = "";
                for (let key in errors) {
                    errorMsg += errors[key][0] + "\n";
                }
                alert(errorMsg);
            }
        });
    });
});

</script>
@endsection
