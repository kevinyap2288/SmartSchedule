<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FinancialTransaction;
use App\Models\FinancialReport;
use App\Models\Campaign;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class FinancialController extends Controller
{
    public function index()
    {
        $transactions = FinancialTransaction::where('user_id', Auth::id())
            ->orderBy('date', 'desc')
            ->paginate(20);
        
        $totalIncome = FinancialTransaction::where('user_id', Auth::id())
            ->where('type', 'income')
            ->sum('amount');
        
        $totalExpenses = FinancialTransaction::where('user_id', Auth::id())
            ->where('type', 'expense')
            ->sum('amount');
        
        $netProfit = $totalIncome - $totalExpenses;

        // Get forecast
        $forecast = $this->getForecast();

        // Get reports
        $reports = FinancialReport::where('user_id', Auth::id())
            ->latest()
            ->limit(5)
            ->get();

        return view('financial', compact('transactions', 'totalIncome', 'totalExpenses', 'netProfit', 'forecast', 'reports'));
    }

    public function storeTransaction(Request $request)
    {
        $request->validate([
            'type' => 'required|in:income,expense',
            'source' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'description' => 'nullable|string',
            'campaign_id' => 'nullable|exists:campaigns,id',
        ]);

        FinancialTransaction::create([
            'user_id' => Auth::id(),
            'campaign_id' => $request->campaign_id,
            'type' => $request->type,
            'source' => $request->source,
            'amount' => $request->amount,
            'date' => $request->date,
            'description' => $request->description,
        ]);

        return redirect()->route('financial')->with('success', 'Transaksi berhasil ditambahkan!');
    }

    public function generateReport(Request $request)
    {
        $request->validate([
            'period' => 'required|in:weekly,monthly,yearly',
        ]);

        $period = $request->period;
        $now = Carbon::now();

        if ($period == 'weekly') {
            $start = $now->copy()->startOfWeek();
            $end = $now->copy()->endOfWeek();
        } elseif ($period == 'monthly') {
            $start = $now->copy()->startOfMonth();
            $end = $now->copy()->endOfMonth();
        } else {
            $start = $now->copy()->startOfYear();
            $end = $now->copy()->endOfYear();
        }

        $transactions = FinancialTransaction::where('user_id', Auth::id())
            ->whereBetween('date', [$start, $end])
            ->get()
            ->map(function ($t) {
                return [
                    'type' => $t->type,
                    'source' => $t->source,
                    'amount' => $t->amount,
                    'date' => $t->date->format('Y-m-d'),
                ];
            })
            ->toArray();

        try {
            $aiServiceUrl = config('services.ai_service.url');
            $response = Http::post($aiServiceUrl . '/generate_financial_report', [
                'transactions' => $transactions,
                'period' => $period,
            ]);

            if ($response->successful()) {
                $reportData = $response->json();
                
                FinancialReport::create([
                    'user_id' => Auth::id(),
                    'period' => $period,
                    'period_start' => $start,
                    'period_end' => $end,
                    'total_income' => $reportData['total_income'],
                    'total_expenses' => $reportData['total_expenses'],
                    'net_profit' => $reportData['net_profit'],
                    'breakdown' => $reportData['breakdown'],
                    'forecast' => $reportData['forecast'] ?? null,
                ]);

                return redirect()->route('financial')->with('success', 'Laporan keuangan berhasil di-generate!');
            }
        } catch (\Exception $e) {
            // Ignore and proceed to fallback below
        }

        // Fallback: manual calculation (also used when AI returns non-200)
        $totalIncome = collect($transactions)->where('type', 'income')->sum('amount');
        $totalExpenses = collect($transactions)->where('type', 'expense')->sum('amount');
        
        FinancialReport::create([
            'user_id' => Auth::id(),
            'period' => $period,
            'period_start' => $start,
            'period_end' => $end,
            'total_income' => $totalIncome,
            'total_expenses' => $totalExpenses,
            'net_profit' => $totalIncome - $totalExpenses,
            'breakdown' => [
                'income' => collect($transactions)->where('type', 'income')->groupBy('source')->map->sum('amount')->toArray(),
                'expenses' => collect($transactions)->where('type', 'expense')->groupBy('source')->map->sum('amount')->toArray(),
            ],
        ]);

        return redirect()->route('financial')->with('success', 'Laporan keuangan berhasil di-generate!');
    }

    private function getForecast()
    {
        $transactions = FinancialTransaction::where('user_id', Auth::id())
            ->where('type', 'income')
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get()
            ->map(function ($t) {
                return [
                    'amount' => $t->amount,
                    'date' => $t->date->format('Y-m-d'),
                    'source' => $t->source,
                ];
            })
            ->toArray();

        $campaigns = Campaign::where('user_id', Auth::id())
            ->where('status', 'active')
            ->get()
            ->map(function ($c) {
                return [
                    'id' => $c->id,
                    'budget' => $c->budget,
                    'status' => $c->status,
                ];
            })
            ->toArray();

        try {
            $aiServiceUrl = config('services.ai_service.url');
            $response = Http::post($aiServiceUrl . '/forecast_revenue', [
                'transactions' => $transactions,
                'campaigns' => $campaigns,
                'engagement_trend' => 5, // Default growth
            ]);

            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            // Fallback
        }

        return [
            'forecasted_revenue' => collect($transactions)->avg('amount') * 30,
            'confidence' => 0.5,
        ];
    }
}

