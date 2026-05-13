<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Inventory</title>

    <meta name="author" content="tumelosekgobela001@gmail.com">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }

        .wrapper {
            margin-top: 50px;
        }

        .card {
            border-radius: 12px;
            border: none;
        }
    </style>
</head>
<body>

<div class="container wrapper">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card shadow-sm mb-4">
                <div class="card-body">

                    <h3 class="mb-4">Product Inventory</h3>

                    <form id="productForm">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Product Name</label>
                                <input type="text" name="product_name" class="form-control" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Quantity</label>
                                <input type="number" name="quantity" class="form-control" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Price</label>
                                <input type="number" step="0.01" name="price" class="form-control" required>
                            </div>

                            <div class="col-md-2 d-flex align-items-end">
                                <button class="btn btn-primary w-100">
                                    Save
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">

                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Product Name</th>
                                <th>Quantity</th>
                                <th>Price Per Item</th>
                                <th>Date Submitted</th>
                                <th>Total Value</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                        @php
                            $grandTotal = 0;
                        @endphp

                        @foreach($products as $product)

                            @php
                                $total = $product['quantity'] * $product['price'];
                                $grandTotal += $total;
                            @endphp

                            <tr>
                                <td>
                                    <input type="text"
                                           class="form-control product-name"
                                           value="{{ $product['product_name'] }}">
                                </td>

                                <td>
                                    <input type="number"
                                           class="form-control quantity"
                                           value="{{ $product['quantity'] }}">
                                </td>

                                <td>
                                    <input type="number"
                                           step="0.01"
                                           class="form-control price"
                                           value="{{ $product['price'] }}">
                                </td>

                                <td>
                                    {{ $product['datetime_submitted'] }}
                                </td>

                                <td>
                                    R{{ number_format($total, 2) }}
                                </td>

                                <td>
                                    <button
                                        class="btn btn-success btn-sm update-btn"
                                        data-id="{{ $product['id'] }}">
                                        Update
                                    </button>
                                </td>
                            </tr>

                        @endforeach

                        <tr class="table-secondary fw-bold">
                            <td colspan="4" class="text-end">
                                Grand Total
                            </td>

                            <td colspan="2">
                                R{{ number_format($grandTotal, 2) }}
                            </td>
                        </tr>

                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    $('#productForm').submit(function (event) {
        event.preventDefault();

        $.ajax({
            url: '/products',
            type: 'POST',
            data: $(this).serialize(),
            success: function () {
                location.reload();
            }
        });
    });

    $('.update-btn').click(function () {

        let row = $(this).closest('tr');
        let id = $(this).data('id');

        $.ajax({
            url: '/products/' + id,
            type: 'PUT',
            data: {
                _token: '{{ csrf_token() }}',
                product_name: row.find('.product-name').val(),
                quantity: row.find('.quantity').val(),
                price: row.find('.price').val()
            },
            success: function () {
                location.reload();
            }
        });
    });
</script>

</body>
</html>
