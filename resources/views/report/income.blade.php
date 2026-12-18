<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Income Report</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
    @include('layouts.partials.operations-head')
</head>

<body class="pg-shell pg-ops">
    @include('layouts.partials.operations-shell', ['title' => 'Income Report'])
    <section class="pg-ops-panel" aria-labelledby="page-title">
        <header class="pg-ops-header">
            <div>
                <h1 id="page-title">Income Report</h1>
                <p>Generate income reports for vehicles based on a specific time frame.</p>
            </div>
            <div class="pg-ops-actions">
                <a href="{{ route('home') }}" class="btn pg-ops-btn pg-ops-btn--secondary">Back to Dashboard</a>
                <a href="{{ route('income-report', ['start_date' => $startDate, 'end_date' => $endDate, 'download' => 'csv']) }}"
                    class="btn pg-ops-btn" target="_blank" rel="noopener">Download as CSV</a>
            </div>
        </header>
        <form action="{{ route('income-report') }}" method="GET" class="pg-ops-toolbar">
            <div class="pg-ops-field-group">
                <label for="start_date">Start Date</label>
                <input type="date" name="start_date" id="start_date" class="pg-ops-field"
                    value="{{ $startDate }}">
            </div>
            <div class="pg-ops-field-group">
                <label for="end_date">End Date</label>
                <input type="date" name="end_date" id="end_date" class="pg-ops-field" value="{{ $endDate }}">
            </div>
            <button type="submit" class="btn pg-ops-btn">Generate Report</button>
        </form>
        <div class="pg-ops-summary" aria-live="polite">
            <span>Total Income</span>
            <strong>₱{{ number_format($totalIncome, 2) }}</strong>
        </div>
        <div class="pg-table-scroll" role="region" aria-label="Income report table" tabindex="0">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th scope="col">Ticket Number</th>
                        <th scope="col">Plate Number</th>
                        <th scope="col">Vehicle Make</th>
                        <th scope="col">Driver Name</th>
                        <th scope="col">Exit Time</th>
                        <th scope="col">Parking Fee</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $vehicle)
                        <tr>
                            <td>{{ $vehicle->TicketNumber }}</td>
                            <td>{{ $vehicle->PlateNumber }}</td>
                            <td>{{ $vehicle->VehicleMake }}</td>
                            <td>{{ $vehicle->DriverName }}</td>
                            <td>{{ $vehicle->ExitTime }}</td>
                            <td>₱{{ number_format($vehicle->ParkingFee, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6">No income records for the selected dates.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    </main>
    <script src="{{ asset('assets/js/parkandgo.js') }}" defer></script>
</body>

</html>
