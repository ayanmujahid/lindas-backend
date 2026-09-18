<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Review | Love of Fashion</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f6f6f6;
            font-family: Arial, Helvetica, sans-serif;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 250px;
            background: #050505;
            padding: 30px 20px;
            color: white;
        }

        .brand {
            text-align: center;
            padding-bottom: 30px;
            border-bottom: 1px solid rgba(212,175,55,.25);
        }

        .brand h2 {
            margin: 0;
            color: #d4af37;
            font-size: 21px;
            letter-spacing: 2px;
        }

        .brand span {
            display: block;
            margin-top: 6px;
            color: #999;
            font-size: 10px;
            letter-spacing: 2px;
        }

        .menu {
            margin-top: 30px;
        }

        .menu a {
            display: flex;
            gap: 12px;
            align-items: center;
            color: #aaa;
            padding: 13px 15px;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 6px;
        }

        .menu a:hover,
        .menu a.active {
            background: #151515;
            color: #d4af37;
        }

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            height: 75px;
            background: #fff;
            border-bottom: 1px solid #ddd;
            padding: 0 35px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand-gold {
            color: #d4af37;
            font-weight: bold;
        }

        .content {
            padding: 35px;
            max-width: 1100px;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .heading h1 {
            font-size: 28px;
            margin: 0;
        }

        .heading p {
            color: #888;
            margin: 5px 0 0;
        }

        .back-btn {
            background: #222;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 5px;
        }

        .form-card {
            background: white;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,.06);
        }

        .form-label {
            font-weight: 600;
        }

        .form-control {
            min-height: 48px;
        }

        textarea.form-control {
            min-height: 180px;
        }

        .gold-btn {
            background: #d4af37;
            color: #000;
            border: 0;
            padding: 12px 25px;
            font-weight: 600;
            border-radius: 5px;
        }

        .preview {
            width: 160px;
            height: 160px;
            object-fit: cover;
            border-radius: 10px;
            display: none;
            margin-top: 15px;
        }

        @media(max-width:767px) {

            .sidebar {
                position: static;
                width: 100%;
            }

            .main {
                margin-left: 0;
            }

            .content {
                padding: 20px;
            }

            .heading {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

        }

    </style>

</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <h2>LOVE OF FASHION</h2>
        <span>REVIEWS ADMIN</span>
    </div>

    <div class="menu">

        <a href="{{ route('admin.reviews.index') }}">
            <i class="bi bi-chat-quote"></i>
            Reviews
        </a>

        <a href="{{ route('admin.reviews.create') }}" class="active">
            <i class="bi bi-plus-circle"></i>
            Add Review
        </a>

        <a href="{{ url('/') }}" target="_blank">
            <i class="bi bi-globe"></i>
            View Website
        </a>

    </div>

</aside>


<main class="main">

    <header class="topbar">

        <strong>Reviews Management</strong>

        <span class="brand-gold">
            LOVE OF FASHION
        </span>

    </header>


    <div class="content">

        <div class="heading">

            <div>
                <h1>Edit Review</h1>
                <p>Edit customer testimonial.</p>
            </div>

            <a
                href="{{ route('admin.reviews.index') }}"
                class="back-btn"
            >
                <i class="bi bi-arrow-left"></i>
                Back
            </a>

        </div>


        @if($errors->any())

            <div class="alert alert-danger">

                <strong>Please fix the following:</strong>

                <ul class="mb-0 mt-2">

                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif


        <div class="form-card">

            <form
    action="{{ route('admin.reviews.update', $review) }}"
    method="POST"
    enctype="multipart/form-data"
>
    @csrf
    @method('PUT')

                <div class="row">

                    <div class="col-md-8 mb-4">

                        <label class="form-label">
                            Customer Name *
                        </label>

                        <input
    type="text"
    name="name"
    class="form-control"
    value="{{ old('name', $review->name) }}"
    required
>

                    </div>


                    <div class="col-md-4 mb-4">

                        <label class="form-label">
                            Sort Order
                        </label>

                        <input
                            type="number"
                            name="sort_order"
                            class="form-control"
                            value="{{ old('sort_order', 0) }}"
                            min="0"
                        >

                    </div>


                    <div class="col-12 mb-4">

                        <label class="form-label">
                            Customer Review *
                        </label>

                        <textarea
    name="review"
    class="form-control"
    required
>{{ old('review', $review->review) }}</textarea>

                    </div>


                   @if($review->image)

    <div class="mb-3">

        <label class="form-label">
            Current Image
        </label>

        <br>

        <img
            src="{{ asset('storage/' . $review->image) }}"
            style="
                width:160px;
                height:160px;
                object-fit:cover;
                border-radius:10px;
            "
        >

    </div>

@endif
<input
    type="file"
    name="image"
    id="image"
    class="form-control"
    accept="image/jpeg,image/png,image/webp"
>

<small class="text-muted">
    Leave empty to keep the existing image.
</small>


                    <div class="col-md-4 mb-4">

                        <label class="form-label">
                            Status
                        </label>

                        <div class="form-check form-switch mt-2">

                            <input
    type="checkbox"
    class="form-check-input"
    name="status"
    value="1"
    {{ $review->status ? 'checked' : '' }}
>

<label class="form-check-label">
    Active
</label>

                        </div>

                        <small class="text-muted">
                            Active reviews will appear on the website.
                        </small>

                    </div>

                </div>


                <hr class="my-4">


                <div class="text-end">

                    <a
                        href="{{ route('admin.reviews.index') }}"
                        class="btn btn-light me-2"
                    >
                        Cancel
                    </a>

                    <button
    type="submit"
    class="gold-btn"
>
    <i class="bi bi-check-lg"></i>
    Update Review
</button>

                </div>

            </form>

        </div>

    </div>

</main>


<script>

document.getElementById('image').addEventListener('change', function(e) {

    const file = e.target.files[0];
    const preview = document.getElementById('preview');

    if (!file) {
        preview.style.display = 'none';
        return;
    }

    const reader = new FileReader();

    reader.onload = function(event) {

        preview.src = event.target.result;
        preview.style.display = 'block';

    };

    reader.readAsDataURL(file);

});

</script>

</body>
</html>