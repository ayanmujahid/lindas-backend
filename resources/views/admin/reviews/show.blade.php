<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $review->name }} | Love of Fashion Reviews</title>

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
            color: #222;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 250px;
            background: #050505;
            padding: 30px 20px;
            color: #fff;
        }

        .brand {
            text-align: center;
            padding-bottom: 30px;
            border-bottom: 1px solid rgba(212,175,55,.25);
        }

        .brand h2 {
            color: #d4af37;
            font-size: 21px;
            letter-spacing: 2px;
            margin: 0;
        }

        .brand span {
            display: block;
            color: #999;
            font-size: 10px;
            margin-top: 6px;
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

        .menu a:hover {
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 35px;
        }

        .gold {
            color: #d4af37;
            font-weight: 700;
        }

        .content {
            padding: 35px;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .heading h1 {
            margin: 0;
            font-size: 28px;
        }

        .back-btn {
            background: #222;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 5px;
        }

        .review-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0,0,0,.06);
        }

        .review-image {
            width: 100%;
            height: 450px;
            object-fit: cover;
        }

        .review-body {
            padding: 35px;
        }

        .customer-name {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .review-content {
            font-size: 19px;
            line-height: 1.8;
            color: #666;
            background: #fafafa;
            border-left: 4px solid #d4af37;
            padding: 25px;
            border-radius: 5px;
        }

        .info-box {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #eee;
        }

        .label {
            color: #999;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .delete-area {
            margin-top: 25px;
            background: #fff;
            border: 1px solid #f0d4d4;
            padding: 20px;
            border-radius: 8px;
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

        <a href="{{ route('admin.reviews.create') }}">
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

        <strong>Review Details</strong>

        <span class="gold">
            LOVE OF FASHION
        </span>

    </header>


    <div class="content">

        <div class="heading">

            <div>
                <h1>Review Details</h1>
            </div>

            <a
                href="{{ route('admin.reviews.index') }}"
                class="back-btn"
            >
                <i class="bi bi-arrow-left"></i>
                Back
            </a>

        </div>


        <div class="review-card">

            @if($review->image)

                <img
                    src="{{ asset('storage/' . $review->image) }}"
                    class="review-image"
                    alt="{{ $review->name }}"
                >

            @endif


            <div class="review-body">

                <div class="customer-name">
                    {{ $review->name }}
                </div>


                <div class="review-content">
                    "{{ $review->review }}"
                </div>


                <div class="info-box">

                    <div class="row">

                        <div class="col-md-4 mb-3">

                            <div class="label">
                                Status
                            </div>

                            <div class="mt-2">

                                @if($review->status)

                                    <span class="badge bg-success">
                                        Active
                                    </span>

                                @else

                                    <span class="badge bg-danger">
                                        Inactive
                                    </span>

                                @endif

                            </div>

                        </div>


                        <div class="col-md-4 mb-3">

                            <div class="label">
                                Sort Order
                            </div>

                            <strong>
                                {{ $review->sort_order }}
                            </strong>

                        </div>


                        <div class="col-md-4 mb-3">

                            <div class="label">
                                Created
                            </div>

                            <strong>
                                {{ $review->created_at->format('M d, Y') }}
                            </strong>

                        </div>

                    </div>

                </div>


                <div class="mt-4">

                    <a
                        href="{{ route('admin.reviews.edit', $review) }}"
                        class="btn btn-warning"
                    >
                        <i class="bi bi-pencil"></i>
                        Edit Review
                    </a>

                </div>

            </div>

        </div>


        <div class="delete-area">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <strong class="text-danger">
                        Delete Review
                    </strong>

                    <div class="text-muted small">
                        This action cannot be undone.
                    </div>

                </div>


                <form
                    action="{{ route('admin.reviews.destroy', $review) }}"
                    method="POST"
                    onsubmit="return confirm('Are you sure you want to permanently delete this review?')"
                >

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn btn-danger"
                    >
                        <i class="bi bi-trash"></i>
                        Delete
                    </button>

                </form>

            </div>

        </div>

    </div>

</main>

</body>
</html>