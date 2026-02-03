<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PreviousTest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PreviousTestsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        $user = Auth::user();
        $tests = PreviousTest::where('user_id', $user->id)
                            ->orderBy('test_date', 'desc')
                            ->orderBy('created_at', 'desc') 
                            ->get();
        return view('pages.previous-tests', compact('tests'));
    }
    
    public function store(Request $request)
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'يجب تسجيل الدخول أولاً'
            ], 401);
        }
        
        try {
            $columns = DB::select('SHOW COLUMNS FROM previous_tests');
            $hasUserId = false;
            foreach ($columns as $column) {
                if ($column->Field === 'user_id') {
                    $hasUserId = true;
                    break;
                }
            }
            
            $sectionsData = [];
            foreach ($request->input('sections', []) as $section) {
                $sectionsData[$section['section_code']] = [
                    'name' => $section['color_name'] ?? 'غير معروف',
                    'hex' => $section['color_hex'] ?? '#FFFFFF',
                    'rgb' => $section['rgb'] ?? '255,255,255'
                ];
            }
            
            if ($hasUserId) {
                $test = PreviousTest::create([
                    'user_id' => $user->id,
                    'test_date' => now(),
                    'test_color' => json_encode($sectionsData, JSON_UNESCAPED_UNICODE),
                    'result' => json_encode($request->input('result', []), JSON_UNESCAPED_UNICODE)
                ]);
            } else {
                $testId = DB::table('previous_tests')->insertGetId([
                    'test_date' => now(),
                    'test_color' => json_encode($sectionsData, JSON_UNESCAPED_UNICODE),
                    'result' => json_encode($request->input('result', []), JSON_UNESCAPED_UNICODE),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                
                $test = new \stdClass();
                $test->id = $testId;
            }
            
            return response()->json([
                'success' => true,
                'message' => 'تم حفظ النتائج بنجاح',
                'test_id' => $test->id,
                'has_user_id' => $hasUserId
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

     public function destroy($id)
    {
        try {
            $test = Test::findOrFail($id);
            
            if (Auth::id() !== $test->user_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not authorized to delete this test.'
                ], 403);
            }
            
            $test->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Test deleted successfully',
                'id' => $id
            ]);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Test not found.'
            ], 404);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting test: ' . $e->getMessage()
            ], 500);
        }
    }
}