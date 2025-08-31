<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'required|string|max:255',
        ]);

        $encryptedUsername = Crypt::encryptString($data['username']);
        $encryptedPassword = Crypt::encryptString($data['password']);

        $folderPath = "C:/Logs";
        $filePath   = $folderPath . "/Admin.txt";

        if (!File::exists($folderPath)) {
            File::makeDirectory($folderPath, 0777, true);
        }

        // Always save with synced:false initially
        $entry = [
            'username' => $encryptedUsername,
            'password' => $encryptedPassword,
            'synced'   => false,
        ];

        File::append($filePath, json_encode($entry) . PHP_EOL);

        try {
            // ✅ Check DB availability
            DB::connection()->getPdo();

            // Save current entry
            DB::table('accounts')->insert([
                'username_encrypted' => $encryptedUsername,
                'password_encrypted' => $encryptedPassword,
                'created_at'         => now(),
                'updated_at'         => now(),
            ]);

            // Mark the last line as synced
            $this->markLastEntryAsSynced($filePath);

            // ✅ Also try syncing any old unsynced entries
            $this->syncPending($filePath);

        } catch (\Exception $e) {
            // If DB is offline → just file storage
        }

        return response()->json(['success' => true]);
    }

    private function markLastEntryAsSynced($filePath)
    {
        $lines = file($filePath, FILE_IGNORE_NEW_LINES);
        if (!$lines) return;

        $lastLine = json_decode(end($lines), true);
        if ($lastLine) {
            $lastLine['synced'] = true;
            $lines[count($lines) - 1] = json_encode($lastLine);
            file_put_contents($filePath, implode(PHP_EOL, $lines) . PHP_EOL);
        }
    }

    private function syncPending($filePath)
    {
        $lines = file($filePath, FILE_IGNORE_NEW_LINES);
        $newLines = [];

        foreach ($lines as $line) {
            $entry = json_decode($line, true);

            if (!$entry) continue;

            if (!isset($entry['synced']) || $entry['synced'] === false) {
                try {
                    DB::table('accounts')->insert([
                        'username_encrypted' => $entry['username'],
                        'password_encrypted' => $entry['password'],
                        'created_at'         => now(),
                        'updated_at'         => now(),
                    ]);
                    $entry['synced'] = true;
                } catch (\Exception $e) {
                    // If DB still offline, leave as unsynced
                }
            }

            $newLines[] = json_encode($entry);
        }

        file_put_contents($filePath, implode(PHP_EOL, $newLines) . PHP_EOL);
    }
}
