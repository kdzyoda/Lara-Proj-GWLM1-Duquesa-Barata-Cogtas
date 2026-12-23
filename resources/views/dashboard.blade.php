@extends('layouts.app')

@section('title', "Dashboard — Paddler's Coffee Hauz")

@push('styles')
<style>
    .dash-container {
        max-width: 1120px;
        margin: 2rem auto;
        padding: 0 1.25rem;
    }
    .dash-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.75rem;
        padding: 1.5rem;
        background: var(--coffee-surface);
        border: 1px solid var(--coffee-border);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-soft);
    }
    .dash-header h1 {
        font-family: var(--font-heading);
        color: var(--espresso);
        margin-bottom: 0.25rem;
    }
    .dash-meta {
        color: var(--coffee-muted);
        font-size: var(--text-sm);
    }
    .role-badge {
        display: inline-block;
        padding: 0.2rem 0.65rem;
        border-radius: var(--radius-pill);
        background: var(--caramel);
        color: var(--espresso);
        font-weight: 700;
        font-size: var(--text-xs);
        text-transform: uppercase;
    }
    .btn-logout {
        padding: 0.6rem 1.2rem;
        border: 1px solid var(--espresso);
        border-radius: var(--radius-pill);
        background: transparent;
        color: var(--espresso);
        font-family: var(--font-heading);
        cursor: pointer;
        transition: var(--transition);
    }
    .btn-logout:hover {
        background: var(--espresso);
        color: var(--white);
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }
    .stat-card {
        background: var(--coffee-surface);
        border: 1px solid var(--coffee-border);
        border-radius: var(--radius-md);
        padding: 1.1rem;
        box-shadow: var(--shadow-soft);
    }
    .stat-label {
        font-size: var(--text-xs);
        color: var(--coffee-muted);
        text-transform: uppercase;
        font-weight: 700;
    }
    .stat-value {
        font-family: var(--font-heading);
        font-size: 1.75rem;
        color: var(--espresso);
        margin-top: 0.25rem;
    }
    .panel {
        background: var(--coffee-surface);
        border: 1px solid var(--coffee-border);
        border-radius: var(--radius-lg);
        padding: 1.25rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-soft);
        overflow-x: auto;
    }
    .panel h2 {
        font-family: var(--font-heading);
        color: var(--espresso);
        font-size: 1.2rem;
        margin-bottom: 0.9rem;
    }
    table.erd-table {
        width: 100%;
        border-collapse: collapse;
        font-size: var(--text-sm);
    }
    table.erd-table th,
    table.erd-table td {
        padding: 0.65rem 0.75rem;
        border-bottom: 1px solid var(--coffee-border);
        text-align: left;
    }
    table.erd-table th {
        color: var(--coffee-muted);
        font-weight: 700;
        font-size: var(--text-xs);
        text-transform: uppercase;
    }
    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .chart-box {
        position: relative;
        height: 280px;
    }
</style>
@endpush

@section('content')
<div class="dash-container">
    <div class="dash-header">
        <div>
            <h1>Welcome, {{ $user->name }}</h1>
            <p class="dash-meta">
                <span class="role-badge">{{ $user->role }}</span>
                &middot;
                Branch: <strong>{{ $user->branch?->name ?? 'Unassigned' }}</strong>
                &middot;
                {{ $user->email }}
            </p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Sign Out</button>
        </form>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Organizations</div>
            <div class="stat-value">{{ $stats['organizations'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Products</div>
            <div class="stat-value">{{ $stats['products'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Branch Stocks</div>
            <div class="stat-value">{{ $stats['branch_stocks'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Shifts</div>
            <div class="stat-value">{{ $stats['shifts'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Transactions</div>
            <div class="stat-value">{{ $stats['transactions'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Audit Logs</div>
            <div class="stat-value">{{ $stats['audit_logs'] }}</div>
        </div>
    </div>

    <div class="charts-grid">
        <div class="panel" style="margin-bottom: 0;">
            <h2>Branch Stock Levels vs Reorder Point</h2>
            <div class="chart-box">
                <canvas id="stockLevelsChart"></canvas>
            </div>
        </div>
        <div class="panel" style="margin-bottom: 0;">
            <h2>Transactions by Type</h2>
            <div class="chart-box">
                <canvas id="transactionTypesChart"></canvas>
            </div>
        </div>
    </div>

    <div class="panel">
        <h2>Recent Shifts</h2>
        <table class="erd-table">
            <thead>
                <tr>
                    <th>Shift #</th>
                    <th>Branch</th>
                    <th>Operator</th>
                    <th>Reviewed By</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentShifts as $shift)
                    <tr>
                        <td>{{ $shift->shift_number }}</td>
                        <td>{{ $shift->branch?->name }}</td>
                        <td>{{ $shift->user?->name }}</td>
                        <td>{{ $shift->reviewer?->name ?? 'Pending Review' }}</td>
                        <td>{{ ucfirst($shift->status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">No shifts recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="panel">
        <h2>Branch Stocks</h2>
        <table class="erd-table">
            <thead>
                <tr>
                    <th>Branch</th>
                    <th>SKU</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Reorder Level</th>
                </tr>
            </thead>
            <tbody>
                @forelse($branchStocks as $stock)
                    <tr>
                        <td>{{ $stock->branch?->code }}</td>
                        <td>{{ $stock->product?->sku }}</td>
                        <td>{{ $stock->product?->name }}</td>
                        <td>{{ $stock->quantity }}</td>
                        <td>{{ $stock->reorder_level }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">No branch stocks recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="panel">
        <h2>Recent Transactions</h2>
        <table class="erd-table">
            <thead>
                <tr>
                    <th>Transaction #</th>
                    <th>Type</th>
                    <th>Shift</th>
                    <th>Supplier</th>
                    <th>Posted By</th>
                    <th>Items</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTransactions as $txn)
                    <tr>
                        <td>{{ $txn->transaction_number }}</td>
                        <td>{{ ucfirst($txn->transaction_type) }}</td>
                        <td>{{ $txn->shift?->shift_number }}</td>
                        <td>{{ $txn->supplier?->name ?? '—' }}</td>
                        <td>{{ $txn->postedBy?->name ?? '—' }}</td>
                        <td>{{ $txn->items->count() }}</td>
                        <td>{{ ucfirst($txn->status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7">No transactions recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const stockData = @json($stockChart);
        const txnData = @json($transactionChart);

        const stockCtx = document.getElementById('stockLevelsChart');
        if (stockCtx && typeof Chart !== 'undefined') {
            new Chart(stockCtx, {
                type: 'bar',
                data: {
                    labels: stockData.labels,
                    datasets: [
                        {
                            label: 'Quantity on Hand',
                            data: stockData.quantities,
                            backgroundColor: '#4b2e2b',
                            borderRadius: 6
                        },
                        {
                            label: 'Reorder Level',
                            data: stockData.reorderLevels,
                            backgroundColor: '#d4a373',
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }

        const txnCtx = document.getElementById('transactionTypesChart');
        if (txnCtx && typeof Chart !== 'undefined') {
            new Chart(txnCtx, {
                type: 'doughnut',
                data: {
                    labels: txnData.labels,
                    datasets: [{
                        data: txnData.counts,
                        backgroundColor: ['#4b2e2b', '#c68b59', '#8b5e3c', '#d4a373'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        }
    });
</script>
@endpush
