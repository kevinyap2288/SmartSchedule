@extends('layouts.app')

@section('title', 'Financial Reports - Smart Scheduler')

@section('content')
<div class="content-section">
    <h1><i class="fas fa-chart-line"></i> Financial Reports</h1>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Financial Summary -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-arrow-up fa-2x text-success mb-2"></i>
                    <h5>Total Income</h5>
                    <h3 class="text-success">Rp {{ number_format($totalIncome ?? 0, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-arrow-down fa-2x text-danger mb-2"></i>
                    <h5>Total Expenses</h5>
                    <h3 class="text-danger">Rp {{ number_format($totalExpenses ?? 0, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-chart-line fa-2x text-primary mb-2"></i>
                    <h5>Net Profit</h5>
                    <h3 class="text-primary">Rp {{ number_format($netProfit ?? 0, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Forecast -->
    @if(isset($forecast))
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5><i class="fas fa-crystal-ball"></i> Revenue Forecast (AI Prediction)</h5>
        </div>
        <div class="card-body">
            <h4>Rp {{ number_format($forecast['forecasted_revenue'] ?? 0, 0, ',', '.') }}</h4>
            <p class="text-muted">Prediksi pendapatan bulan depan berdasarkan tren dan engagement</p>
            <p><small>Confidence: {{ (($forecast['confidence'] ?? 0.5) * 100) }}%</small></p>
        </div>
    </div>
    @endif
    </div>

    <!-- Generate Report -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5><i class="fas fa-file-alt"></i> Generate Financial Report (AI-Powered)</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('financial.reports.generate') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Period</label>
                        <select name="period" class="form-select" required>
                            <option value="weekly">Weekly</option>
                            <option value="monthly" selected>Monthly</option>
                            <option value="yearly">Yearly</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-magic"></i> Generate Report
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Latest Reports -->
    <div class="card mb-4">
        <div class="card-header">
            <h5><i class="fas fa-file-invoice"></i> Latest Reports</h5>
        </div>
        <div class="card-body">
            @if(isset($reports) && $reports->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Period</th>
                                <th>Start</th>
                                <th>End</th>
                                <th>Total Income</th>
                                <th>Total Expenses</th>
                                <th>Net Profit</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reports as $report)
                                <tr>
                                    <td><span class="badge bg-primary">{{ ucfirst($report->period) }}</span></td>
                                    <td>{{ $report->period_start->format('d M Y') }}</td>
                                    <td>{{ $report->period_end->format('d M Y') }}</td>
                                    <td class="text-success">Rp {{ number_format($report->total_income, 0, ',', '.') }}</td>
                                    <td class="text-danger">Rp {{ number_format($report->total_expenses, 0, ',', '.') }}</td>
                                    <td class="text-primary">Rp {{ number_format($report->net_profit, 0, ',', '.') }}</td>
                                    <td><small class="text-muted">{{ $report->created_at->format('d M Y H:i') }}</small></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">Belum ada laporan keuangan yang di-generate.</p>
            @endif
        </div>
    </div>

    <!-- Add Transaction -->
    <div class="card mb-4">
        <div class="card-header">
            <h5><i class="fas fa-plus"></i> Add Transaction</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('financial.transactions.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select" required>
                            <option value="income">Income</option>
                            <option value="expense">Expense</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Source</label>
                        <select name="source" class="form-select" required>
                            <optgroup label="Income">
                                <option value="brand_deal">Brand Deal</option>
                                <option value="adsense">AdSense</option>
                                <option value="affiliate">Affiliate</option>
                                <option value="sponsorship">Sponsorship</option>
                            </optgroup>
                            <optgroup label="Expense">
                                <option value="equipment">Equipment</option>
                                <option value="software">Software</option>
                                <option value="marketing">Marketing</option>
                            </optgroup>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Amount (Rp)</label>
                        <input type="number" name="amount" class="form-control" step="0.01" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Add Transaction
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Transactions List -->
    <div class="card">
        <div class="card-header">
            <h5><i class="fas fa-list"></i> Recent Transactions</h5>
        </div>
        <div class="card-body">
            @if(isset($transactions) && $transactions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Source</th>
                                <th>Amount</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->date->format('d M Y') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $transaction->type == 'income' ? 'success' : 'danger' }}">
                                            {{ ucfirst($transaction->type) }}
                                        </span>
                                    </td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $transaction->source)) }}</td>
                                    <td class="{{ $transaction->type == 'income' ? 'text-success' : 'text-danger' }}">
                                        {{ $transaction->type == 'income' ? '+' : '-' }}Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                    </td>
                                    <td>{{ $transaction->description ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $transactions->links() }}
            @else
                <p class="text-muted">Belum ada transaksi. Tambahkan transaksi di atas.</p>
            @endif
        </div>
    </div>
</div>
@endsection
