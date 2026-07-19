<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PrintHistory;
use Illuminate\Support\Facades\Auth;

class PrintController extends Controller
{
    /**
     * Generate the next document number for the logged-in user.
     */
    public function generateNumber(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $type = $request->input('document_type', 'report');

        // Generate the next sequence number and format it
        $docNo = PrintHistory::nextDocumentNumber($user->id, $type);

        // Resolve friendly source origin name
        $originMap = [
            'admin' => 'Panel Admin',
            'teacher' => 'Panel Guru',
            'parent' => 'Panel Orang Tua',
        ];
        $source = $originMap[$user->role] ?? 'Panel';

        return response()->json([
            'doc_no' => $docNo,
            'source' => $source,
        ]);
    }
}
