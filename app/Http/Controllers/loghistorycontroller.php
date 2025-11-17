<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\LogHistory;
use App\Models\User;
use Illuminate\Support\Facades\Log;  // Laravel Log untuk error

class LogHistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = LogHistory::with('user');  // Load relasi user

        // Filter opsional (misal by table_name atau date)
        if ($request->table_name) {
            $query->where('table_name', $request->table_name);
        }
        if ($request->action) {
            $query->where('action', $request->action);
        }

        $logs = $query->orderBy('timestamp', 'desc')->paginate(20);  // Pagination lebih banyak untuk log
        return view('log-histories.index', compact('logs'));
    }

    public function create()
    {
        $users = User::all();  // Untuk dropdown jika manual create (jarang digunakan)
        return view('log-histories.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_name' => 'required|string|max:255',
            'entity_id' => 'nullable|integer',
            'action' => 'required|string|in:create,update,delete,view',  // Enum actions
            'user' => 'required|exists:users,id',
            'old_data' => 'nullable|json',
            'new_data' => 'nullable|json',
            'timestamp' => 'required|date',
        ]);

        $log = LogHistory::create($validated);

        // Log ke Laravel log untuk tracking
        Log::info('Log history created manually', ['id' => $log->id, 'user' => auth()->id()]);

        return redirect()->route('log-histories.index')->with('success', 'Log entry created.');
    }

    public function show(LogHistory $logHistory)
    {
        $logHistory->load('user');  // Load user yang melakukan aksi
        return view('log-histories.show', compact('logHistory'));
    }

    public function edit(LogHistory $logHistory)
    {
        $users = User::all();
        return view('log-histories.edit', compact('logHistory', 'users'));
    }

    public function update(Request $request, LogHistory $logHistory)
    {
        $validated = $request->validate([
            'table_name' => 'required|string|max:255',
            'entity_id' => 'nullable|integer',
            'action' => 'required|string|in:create,update,delete,view',
            'user' => 'required|exists:users,id',
            'old_data' => 'nullable|json',
            'new_data' => 'nullable|json',
            'timestamp' => 'required|date',
        ]);

        $oldData = $logHistory->toArray();
        $logHistory->update($validated);

        Log::info('Log history updated', ['id' => $logHistory->id, 'old' => $oldData, 'user' => auth()->id()]);

        return redirect()->route('log-histories.index')->with('success', 'Log entry updated.');
    }

    public function destroy(LogHistory $logHistory)
    {
        $logHistory->delete();
        Log::info('Log history deleted', ['id' => $logHistory->id, 'user' => auth()->id()]);

        return redirect()->route('log-histories.index')->with('success', 'Log entry deleted.');
    }

    // Helper method (bisa dipanggil dari controller lain untuk auto-log)
    public static function logAction($tableName, $entityId, $action, $oldData = null, $newData = null)
    {
        LogHistory::create([
            'table_name' => $tableName,
            'entity_id' => $entityId,
            'action' => $action,
            'user' => auth()->id(),
            'old_data' => json_encode($oldData),
            'new_data' => json_encode($newData),
            'timestamp' => now(),
        ]);
    }
}
