<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ControllerHome extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Aktivitas::orderBy('created_at', 'desc');

            if ($request->has('periode') && $request->periode != '') {
                $periode = $request->periode;
                if ($periode == 'harian') {
                    $query->whereDate('created_at', now()->toDateString());
                } elseif ($periode == 'bulanan') {
                    $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
                } elseif ($periode == 'tahunan') {
                    $query->whereYear('created_at', now()->year);
                }
            }

            $logs = $query->get();

            // Hitung statistik
            $totalAkses = $logs->count();
            $aksesGranted = $logs->where('status', 'GRANTED')->count();
            $aksesDenied = $logs->where('status', 'DENIED')->count();

        } catch (\Exception $e) {
            $logs = collect([]);
            $totalAkses = 0;
            $aksesGranted = 0;
            $aksesDenied = 0;
        }

        return view('index', compact('logs', 'totalAkses', 'aksesGranted', 'aksesDenied'));
    }

    // ===============================
    // API UNTUK ESP32
    // ===============================
    public function logFingerprint(Request $request)
    {
        $request->validate([
            'finger_id' => 'required|integer',
            'status'    => 'required|string'
        ]);

        Aktivitas::create([
            'finger_id' => $request->finger_id,
            'status'    => $request->status
        ]);

        return response()->json([
            'success' => true
        ]);
    }

    // API: analytics data (labels + counts)
    public function analyticsData(Request $request)
    {
        $range = $request->get('range', 'month');
        try {
            switch($range){
                case 'all':
                    $firstCreated = Aktivitas::orderBy('created_at')->value('created_at');
                    if ($firstCreated) {
                        $start = Carbon::parse($firstCreated)->startOfDay();
                    } else {
                        $start = Carbon::today();
                    }
                    $end = Carbon::now()->endOfDay();
                    break;
                case 'today':
                    $start = Carbon::today();
                    $end = Carbon::today();
                    break;
                case 'week':
                    $start = Carbon::now()->startOfWeek();
                    $end = Carbon::now()->endOfWeek();
                    break;
                case 'year':
                    $start = Carbon::now()->startOfYear();
                    $end = Carbon::now()->endOfYear();
                    break;
                case 'custom':
                    $start = $request->get('start') ? Carbon::parse($request->get('start')) : Carbon::now()->startOfMonth();
                    $end = $request->get('end') ? Carbon::parse($request->get('end')) : Carbon::now()->endOfMonth();
                    break;
                case 'month':
                default:
                    $start = Carbon::now()->startOfMonth();
                    $end = Carbon::now()->endOfMonth();
                    break;
            }

            $rows = Aktivitas::whereBetween('created_at', [$start->startOfDay()->toDateTimeString(), $end->endOfDay()->toDateTimeString()])
                ->select(DB::raw('DATE(created_at) as date'), 'status', DB::raw('count(*) as cnt'))
                ->groupBy('date', 'status')
                ->orderBy('date')
                ->get()
                ->groupBy('date');

            $labels = [];
            $granted = [];
            $denied = [];
            $cursor = $start->copy();
            while($cursor->lte($end)){
                $d = $cursor->toDateString();
                $labels[] = $cursor->format('Y-m-d');
                $dayRows = $rows->get($d, collect());
                $grantedCount = $dayRows->firstWhere('status', 'GRANTED');
                $deniedCount = $dayRows->firstWhere('status', 'DENIED');
                $granted[] = $grantedCount ? (int)$grantedCount->cnt : 0;
                $denied[] = $deniedCount ? (int)$deniedCount->cnt : 0;
                $cursor->addDay();
            }

            return response()->json([ 'labels' => $labels, 'granted' => $granted, 'denied' => $denied ]);
        } catch(\Exception $e){
            return response()->json(['labels'=>[], 'counts'=>[]], 500);
        }
    }

    // API: logs JSON for DataTable or AJAX
    public function logsJson(Request $request)
    {
        $query = Aktivitas::orderBy('created_at', 'desc');

        $range = $request->get('range');
        if($range){
            if($range == 'today'){
                $query->whereDate('created_at', Carbon::today());
            } elseif($range == 'week'){
                $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
            } elseif($range == 'month'){
                $query->whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year);
            } elseif($range == 'year'){
                $query->whereYear('created_at', Carbon::now()->year);
            } elseif($range == 'custom'){
                $start = $request->get('start');
                $end = $request->get('end');
                if($start && $end){
                    $query->whereBetween('created_at', [Carbon::parse($start)->startOfDay(), Carbon::parse($end)->endOfDay()]);
                }
            }
        }

        $logs = $query->take(2000)->get();

        $data = $logs->map(function($log){
            return [
                'id' => $log->id,
                'finger' => $log->finger_id > 0 ? 'User '.$log->finger_id : 'UNKNOWN',
                'status' => $log->status,
                'created_at' => Carbon::parse($log->created_at)->timezone('Asia/Jakarta')->isoFormat('LLL')
            ];
        });

        return response()->json(['data' => $data]);
    }

    // API: summary counts
    public function logsSummary(Request $request)
    {
        $query = Aktivitas::query();
        $range = $request->get('range');
        if($range){
            if($range == 'today'){
                $query->whereDate('created_at', Carbon::today());
            } elseif($range == 'week'){
                $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
            } elseif($range == 'month'){
                $query->whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year);
            } elseif($range == 'year'){
                $query->whereYear('created_at', Carbon::now()->year);
            } elseif($range == 'custom'){
                $start = $request->get('start');
                $end = $request->get('end');
                if($start && $end){
                    $query->whereBetween('created_at', [Carbon::parse($start)->startOfDay(), Carbon::parse($end)->endOfDay()]);
                }
            }
        }

        $total = $query->count();
        $granted = (clone $query)->where('status', 'GRANTED')->count();
        $denied = (clone $query)->where('status', 'DENIED')->count();

        return response()->json(['total' => $total, 'granted' => $granted, 'denied' => $denied]);
    }

    // Printable logs
    public function logsPrint(Request $request)
    {
        $query = Aktivitas::orderBy('created_at', 'desc');
        $range = $request->get('range');
        if($range){
            if($range == 'today'){
                $query->whereDate('created_at', Carbon::today());
            } elseif($range == 'week'){
                $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
            } elseif($range == 'month'){
                $query->whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year);
            } elseif($range == 'year'){
                $query->whereYear('created_at', Carbon::now()->year);
            } elseif($range == 'custom'){
                $start = $request->get('start');
                $end = $request->get('end');
                if($start && $end){
                    $query->whereBetween('created_at', [Carbon::parse($start)->startOfDay(), Carbon::parse($end)->endOfDay()]);
                }
            }
        }

        $logs = $query->get();

        return view('log.print', compact('logs'));
    }
}