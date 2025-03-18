<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class ArtisanCommandController extends Controller
{
    // Define allowed commands
    private $allowedCommands = [
        'optimize:clear',
        'queue:work',
//        'migrate'
    ];

    public function runCommand(Request $request)
    {
        // Validate the request
        $request->validate([
            'command' => 'required|string'
        ]);

        $command = $request->command;

        // Check if the command is allowed
        if (!in_array($command, $this->allowedCommands)) {
            return response()->json([
                'success' => false,
                'message' => 'Command not allowed'
            ], 403);
        }

        try {
            // Execute the command
            Artisan::call($command);
            $result = Artisan::output();

            return response()->json([
                'success' => true,
                'message' => 'Command executed successfully',
                'output' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error executing command',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
