<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Love of Fashion Reviews | Admin</title>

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
            font-family: Arial, Helvetica, sans-serif;
            background: #f6f6f6;
            color: #222;
        }

        .admin-sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 250px;
            background: #050505;
            color: #fff;
            padding: 30px 20px;
            z-index: 1000;
        }

        .brand {
            text-align: center;
            padding-bottom: 30px;
            border-bottom: 1px solid rgba(212,175,55,.25);
        }

        .brand h2 {
            margin: 0;
            color: #d4af37;
            font-size: 22px;
            letter-spacing: 3px;
            font-weight: 700;
        }

        .brand span {
            display: block;
            margin-top: 6px;
            color: #999;
            font-size: 11px;
            letter-spacing: 2px;
        }

        .sidebar-menu {
            margin-top: 35px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 15px;
            color: #aaa;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 7px;
            transition: .2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #151515;
            color: #d4af37;
        }

        .sidebar-menu i {
            font-size: 18px;
        }

        .admin-main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            height: 75px;
            background: #fff;
            border-bottom: 1px solid #e5e5e5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .topbar-title {
            font-size: 20px;
            font-weight: 600;
        }

        .topbar-brand {
            color: #d4af37;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .content {
            padding: 35px;
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .page-heading h1 {
            font-size: 28px;
            margin: 0;
            font-weight: 700;
        }

        .page-heading p {
            margin: 5px 0 0;
            color: #888;
        }

        .btn-gold {
            background: #d4af37;
            color: #000;
            border: 0;
            padding: 11px 20px;
            font-weight: 600;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn-gold:hover {
            background: #c29d25;
            color: #000;
        }

        .reviews-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,.06);
            overflow: hidden;
        }

        .card-header-custom {
            padding: 20px 25px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header-custom h5 {
            margin: 0;
            font-weight: 600;
        }

        .table {
            margin: 0;
        }

        .table th {
            background: #fafafa;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #777;
            padding: 16px;
        }

        .table td {
            padding: 15px 16px;
            vertical-align: middle;
        }

        .review-image {
            width: 55px;
            height: 55px;
            border-radius: 7px;
            object-fit: cover;
            border: 1px solid #eee;
        }

        .no-image {
            width: 55px;
            height: 55px;
            border-radius: 7px;
            background: #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
        }

        .customer-name {
            font-weight: 600;
        }

        .review-text {
            max-width: 400px;
            color: #777;
        }

        .status {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-active {
            background: #e8f7ed;
            color: #16803c;
        }

        .status-inactive {
            background: #fdecec;
            color: #c53030;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .action-btn {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            text-decoration: none;
            border: 0;
        }

        .view-btn {
            background: #e8f4ff;
            color: #0879c9;
        }

        .edit-btn {
            background: #fff5dc;
            color: #a97900;
        }

        .delete-btn {
            background: #ffeaea;
            color: #d33;
        }

        .empty-state {
            padding: 80px 20px;
            text-align: center;
        }

        .empty-state i {
            font-size: 50px;
            color: #ccc;
        }

        .empty-state h3 {
            margin-top: 15px;
        }

        @media(max-width: 991px) {
            .admin-sidebar {
                width: 210px;
            }

            .admin-main {
                margin-left: 210px;
            }

            .content {
                padding: 20px;
            }
        }

        @media(max-width: 767px) {
            .admin-sidebar {
                position: static;
                width: 100%;
            }

            .admin-main {
                margin-left: 0;
            }

            .topbar {
                padding: 0 20px;
            }

            .page-heading {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>
</head>

<body>

<aside class="admin-sidebar">

    <div class="brand">
        <h2>LOVE OF FASHION</h2>
        <span>REVIEWS ADMIN</span>
    </div>

    <div class="sidebar-menu">

        <a href="{{ route('admin.reviews.index') }}" class="active">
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


<main class="admin-main">

    <header class="topbar">

        <div class="topbar-title">
            Reviews Management
        </div>

        <div class="topbar-brand">
            LOVE OF FASHION
        </div>

    </header>


    <div class="content">

        <div class="page-heading">

            <div>
                <h1>Customer Reviews</h1>
                <p>Manage testimonials displayed on Love of Fashion.</p>
            </div>

            <a
                href="{{ route('admin.reviews.create') }}"
                class="btn-gold"
            >
                <i class="bi bi-plus-lg"></i>
                Add Review
            </a>

        </div>


        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif


        <div class="reviews-card">

            <div class="card-header-custom">

                <h5>All Reviews</h5>

                <span class="text-muted">
                    {{ $reviews->total() }} Reviews
                </span>

            </div>


            @if($reviews->count())

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Customer</th>
                                <th>Review</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                        @foreach($reviews as $review)

                            <tr>

                                <td>
                                    {{ $reviews->firstItem() + $loop->index }}
                                </td>

                                <td>

                                    @if($review->image)

                                        <img
                                            src="{{ asset('storage/' . $review->image) }}"
                                            class="review-image"
                                            alt="{{ $review->name }}"
                                        >

                                    @else

                                        <div class="no-image">
                                            <i class="bi bi-person"></i>
                                        </div>

                                    @endif

                                </td>

                                <td>
                                    <span class="customer-name">
                                        {{ $review->name }}
                                    </span>
                                </td>

                                <td>
                                    <div class="review-text">
                                        {{ \Illuminate\Support\Str::limit($review->review, 100) }}
                                    </div>
                                </td>

                                <td>
                                    {{ $review->sort_order }}
                                </td>

                                <td>

                                    @if($review->status)

                                        <span class="status status-active">
                                            Active
                                        </span>

                                    @else

                                        <span class="status status-inactive">
                                            Inactive
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <div class="action-buttons">

                                        <a
                                            href="{{ route('admin.reviews.show', $review) }}"
                                            class="action-btn view-btn"
                                            title="View"
                                        >
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a
                                            href="{{ route('admin.reviews.edit', $review) }}"
                                            class="action-btn edit-btn"
                                            title="Edit"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form
                                            action="{{ route('admin.reviews.destroy', $review) }}"
                                            method="POST"
                                            onsubmit="return confirm('Delete this review permanently?')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="action-btn delete-btn"
                                                title="Delete"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>


                <div class="p-3">
                    {{ $reviews->links() }}
                </div>

            @else

                <div class="empty-state">

                    <i class="bi bi-chat-square-quote"></i>

                    <h3>No Reviews Yet</h3>

                    <p class="text-muted">
                        Start adding customer testimonials.
                    </p>

                    <a
                        href="{{ route('admin.reviews.create') }}"
                        class="btn-gold"
                    >
                        Add First Review
                    </a>

                </div>

            @endif

        </div>

    </div>

</main>

</body>
</html>