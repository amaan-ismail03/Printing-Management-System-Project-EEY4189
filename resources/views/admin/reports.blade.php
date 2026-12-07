<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/report.css') }}">
    <title>Report Summary</title>
</head>
<body>
    <main class="reports-wrapper">

        <section class="reports-card">
            <h1 class="reports-title">Report Summary</h1>
            <div class="report-summary-box">
                <div class="report-row">
                    <span class="report-label">Sales Today</span>
                    <span class="report-value">{{ $salesToday }}</span>
                </div>

                <div class="report-row">
                    <span class="report-label">New Users Today</span>
                    <span class="report-value">{{ $newUsersToday }}</span>
                </div>

                <div class="report-row">
                    <span class="report-label">Daily Revenue</span>
                    <span class="report-value">Rs. {{ number_format((float) $dailyRevenue, 2) }}</span>
                </div>

                <div class="report-row">
                    <span class="report-label">Monthly Revenue</span>
                    <span class="report-value">Rs. {{ number_format((float) $monthlyRevenue, 2) }}</span>
                </div>
            </div>

            <div class="reports-footer">
                <a href="/admin" class="btn-admin-dashboard">Admin Dashboard</a>
            </div>
        </section>
    </main>
</body>
</html>