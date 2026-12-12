<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f5f7fb;
            font-family: Arial, sans-serif;
        }

        .content{
            margin-left:270px;
            padding:30px;
        }

        .topbar{
            background:#fff;
            border-radius:15px;
            padding:15px 25px;
            margin-bottom:30px;
        }

        .search-box{
            width:320px;
        }

        .stats-card{
            border:none;
            border-radius:15px;
            padding:20px;
            color:#fff;
        }

        .chart-box{
            background:#fff;
            border-radius:15px;
            padding:20px;
            min-height:300px;
            box-shadow:0 2px 10px rgba(0,0,0,.08);
        }
    </style>
</head>

<body>

    {{-- Include Left Navigation --}}
    @include('common.leftnav')

    <div class="content">

        <div class="topbar d-flex justify-content-between align-items-center">
            <h2>{{ $title }}</h2>

            <input
                type="text"
                class="form-control search-box"
                placeholder="Search here..."
            >
        </div>

        <div class="row g-4">

            <div class="col-md-3">
                <div class="stats-card bg-primary">
                    <h6>Total Sales</h6>
                    <h2>₹50,000</h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stats-card bg-success">
                    <h6>Total Orders</h6>
                    <h2>300</h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stats-card bg-warning">
                    <h6>Products</h6>
                    <h2>150</h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stats-card bg-danger">
                    <h6>Customers</h6>
                    <h2>85</h2>
                </div>
            </div>

        </div>

        <div class="row mt-4">

            <div class="col-md-8">
                <div class="chart-box">
                    <h4 class="mb-4">Sales Overview</h4>

                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            <div class="col-md-4">

                <div class="chart-box mb-3">
                    <h4>Revenue</h4>

                    <h1 class="text-success">
                        ₹1,25,000
                    </h1>
                </div>

                <div class="chart-box">
                    <h4>Top Products</h4>

                    <ul>
                        <li>iPhone 15</li>
                        <li>Samsung S24</li>
                        <li>OnePlus 13</li>
                        <li>Realme GT</li>
                    </ul>
                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        new Chart(document.getElementById('salesChart'), {
            type: 'bar',
            data: {
                labels: ['Jan','Feb','Mar','Apr','May','Jun'],
                datasets: [{
                    label: 'Sales',
                    data: [12,19,8,15,25,20],
                    backgroundColor: '#6c63ff'
                }]
            }
        });
    </script>

</body>
</html>