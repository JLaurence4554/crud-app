<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>

    <style>
        /* === Page Styles === */
        body {
            background-color: white; /* dark gray background */
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }

        /* Titles */
        h1 {
            color: #ffffff;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }

        h2 {
            color: #ffffff;
            font-size: 1.2rem;
            font-weight: 600;
            margin-top: 4px;
            margin-bottom: 20px;
        }

        /* Success message */
        .success-message {
            color: #00ff7f;
            background-color: #333;
            padding: 8px;
            border-radius: 4px;
            display: inline-block;
            margin-bottom: 15px;
        }

        /* Button/link */
        a.button {
            background-color: #007bff;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
        }

        a.button:hover {
            background-color: #0056b3;
        }

        /* Table section */
        .table-wrapper {
            background-color: #d9d9d9;
            border-radius: 6px;
            padding: 15px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            color: #ffffff;
            font-weight: 600;
            text-align: left;
            background-color: #4a4a4a;
            padding: 10px 15px;
        }

        td {
            color: #333333;
            padding: 10px 15px;
            border-top: 1px solid #bdbdbd;
        }

        tr:hover {
            background-color: #cfcfcf;
            transition: background-color 0.2s;
        }

        button {
            background-color: #ff4d4d;
            border: none;
            color: white;
            padding: 6px 10px;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #cc0000;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-line"></div>

        <h1>Products List</h1>

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <div style="margin-bottom: 15px;">
            <a href="{{ route('product.create') }}" class="button">Create New Product</a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Quantity</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->qty }}</td>
                            <td>{{ $product->description }}</td>
                            <td>{{ $product->price }}</td>
                            <td>
                                <a href="{{ route('product.edit', ['product' => $product]) }}" class="button" style="background-color: #28a745;">Edit</a>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('product.delete', ['product' => $product]) }}">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

