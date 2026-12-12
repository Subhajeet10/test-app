<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
        }

        .card-stat{
            border:none;
            border-radius:15px;
            transition:.3s;
        }

        .card-stat:hover{
            transform:translateY(-5px);
        }

        .sidebar{
            min-height:100vh;
            background:#212529;
        }

        .sidebar a{
            color:#fff;
            text-decoration:none;
            display:block;
            padding:12px;
        }

        .sidebar a:hover{
            background:#343a40;
        }

        .table-card{
            border-radius:15px;
            overflow:hidden;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-3">
            <h3 class="text-white text-center mb-4">
                Zen Store
            </h3>

            <a href="#">Dashboard</a>
            <a href="#">Products</a>
            <a href="#">Orders</a>
            <a href="#">Customers</a>
            <a href="#">Settings</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>{{ $title }}</h2>

                <button class="btn btn-primary">
                    + Add Product
                </button>
            </div>

            <!-- Stats -->
            <div class="row mb-4">

                <div class="col-md-3">
                    <div class="card card-stat shadow-sm bg-primary text-white">
                        <div class="card-body">
                            <h6>Total Products</h6>
                            <h2>150</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card card-stat shadow-sm bg-success text-white">
                        <div class="card-body">
                            <h6>Total Orders</h6>
                            <h2>450</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card card-stat shadow-sm bg-warning text-dark">
                        <div class="card-body">
                            <h6>Revenue</h6>
                            <h2>₹75,000</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card card-stat shadow-sm bg-danger text-white">
                        <div class="card-body">
                            <h6>Low Stock</h6>
                            <h2>12</h2>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Table -->
            <div class="card shadow table-card">
                <div class="card-header bg-dark text-white">
                    Product List
                </div>

                <div class="card-body">

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Product Name</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>iPhone 15</td>
                                <td>₹80,000</td>
                                <td>50</td>
                                <td>
                                    <span class="badge bg-success">
                                        Active
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-warning">
                                        Edit
                                    </button>

                                    <button class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </td>
                            </tr>

                            <tr>
                                <td>2</td>
                                <td>Samsung S24</td>
                                <td>₹72,000</td>
                                <td>20</td>
                                <td>
                                    <span class="badge bg-success">
                                        Active
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-warning">
                                        Edit
                                    </button>

                                    <button class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </td>
                            </tr>

                        </tbody>
                    </table>

                </div>
            </div>

        </div>

    </div>
</div>

</body>
</html>