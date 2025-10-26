<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ImageController extends Controller
{
    public function index()
    {
        return view('background-remover');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg|max:10240',
        ]);

        try {
            $image = $request->file('image');
            $filename = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            
            $originalPath = $image->storeAs('uploads/original', $filename, 'public');
            
            $result = $this->removeBackground($image);
            
            if ($result['success']) {
                $processedFilename = 'processed_' . $filename;
                Storage::disk('public')->put('uploads/processed/' . $processedFilename, $result['image_data']);
                
                return response()->json([
                    'success' => true,
                    'message' => $result['message'],
                    'api_used' => $result['api_used'],
                    'original_image' => Storage::url($originalPath),
                    'processed_image' => Storage::url('uploads/processed/' . $processedFilename),
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'],
                ], 400);
            }
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error processing image: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function removeBackground($imageFile)
    {
        $pixianKey1Available = Cache::get('pixian_key_1_available', true);
        $pixianKey2Available = Cache::get('pixian_key_2_available', true);
        $removebgAvailable = Cache::get('removebg_available', true);
        
        // Try Pixian API Key 1
        if ($pixianKey1Available) {
            $result = $this->tryPixian($imageFile, 0);
            if ($result['success']) {
                Cache::put('pixian_key_1_available', true, now()->addMinutes(60));
                return $result;
            } else {
                if ($this->isQuotaError($result['status_code'])) {
                    Cache::put('pixian_key_1_available', false, now()->addHours(24));
                }
            }
        }
        
        // Try Pixian API Key 2
        if ($pixianKey2Available) {
            $result = $this->tryPixian($imageFile, 1);
            if ($result['success']) {
                Cache::put('pixian_key_2_available', true, now()->addMinutes(60));
                $result['message'] = 'Pixian.ai Key 1 limit reached — switched to Pixian.ai Key 2 automatically.';
                return $result;
            } else {
                if ($this->isQuotaError($result['status_code'])) {
                    Cache::put('pixian_key_2_available', false, now()->addHours(24));
                }
            }
        }
        
        // Try fallback service as final option
        if ($removebgAvailable) {
            $result = $this->tryRemoveBg($imageFile);
            if ($result['success']) {
                Cache::put('removebg_available', true, now()->addMinutes(60));
                $result['message'] = 'Processed successfully using fallback service.';
                return $result;
            } else {
                if ($this->isQuotaError($result['status_code'])) {
                    Cache::put('removebg_available', false, now()->addHours(24));
                }
            }
        }
        
        return [
            'success' => false,
            'message' => 'All API services are currently unavailable or credits exhausted. Please try again later.',
            'api_used' => 'none',
        ];
    }

    private function tryPixian($imageFile, $keyIndex = 0)
    {
        try {
            $apiUrl = config('services.pixian.url', 'https://api.pixian.ai/api/v2/remove-background');
            $keys = config('services.pixian.keys');
            
            if (!isset($keys[$keyIndex]) || !$keys[$keyIndex]['id'] || !$keys[$keyIndex]['secret']) {
                \Log::error("Pixian Key " . ($keyIndex + 1) . " not configured");
                return [
                    'success' => false,
                    'message' => 'Pixian.ai API key ' . ($keyIndex + 1) . ' not configured',
                    'status_code' => 401,
                ];
            }
            
            $apiId = $keys[$keyIndex]['id'];
            $apiSecret = $keys[$keyIndex]['secret'];
            $credentials = base64_encode($apiId . ':' . $apiSecret);
            
            $response = Http::timeout(60)
                ->withHeaders([
                    'Authorization' => 'Basic ' . $credentials,
                ])
                ->attach('image', file_get_contents($imageFile->getRealPath()), $imageFile->getClientOriginalName())
                ->post($apiUrl);
            
            \Log::info("Pixian Key " . ($keyIndex + 1) . " response: " . $response->status() . " - " . $response->body());
            
            if ($response->successful()) {
                return [
                    'success' => true,
                    'image_data' => $response->body(),
                    'api_used' => 'Pixian.ai (Key ' . ($keyIndex + 1) . ')',
                    'message' => 'Background removed successfully using Pixian.ai Key ' . ($keyIndex + 1),
                    'status_code' => $response->status(),
                ];
            }
            
            \Log::error("Pixian Key " . ($keyIndex + 1) . " failed with status: " . $response->status() . " - Body: " . $response->body());
            
            return [
                'success' => false,
                'message' => 'Pixian.ai API error (Key ' . ($keyIndex + 1) . '): ' . $response->status(),
                'status_code' => $response->status(),
            ];
            
        } catch (\Exception $e) {
            \Log::error("Pixian Key " . ($keyIndex + 1) . " exception: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Pixian.ai connection error (Key ' . ($keyIndex + 1) . '): ' . $e->getMessage(),
                'status_code' => 500,
            ];
        }
    }

    private function tryRemoveBg($imageFile)
    {
        try {
            $apiUrl = config('services.removebg.url', 'https://api.remove.bg/v1.0/removebg');
            $apiKey = config('services.removebg.key');
            
            if (!$apiKey || $apiKey === 'your_removebg_key_here') {
                \Log::error("Remove.bg API key not configured");
                return [
                    'success' => false,
                    'message' => 'Fallback service API key not configured',
                    'status_code' => 401,
                ];
            }
            
            $response = Http::timeout(60)
                ->withHeaders([
                    'X-Api-Key' => $apiKey,
                ])
                ->attach('image_file', file_get_contents($imageFile->getRealPath()), $imageFile->getClientOriginalName())
                ->post($apiUrl, [
                    'size' => 'auto',
                ]);
            
            \Log::info("Remove.bg response: " . $response->status() . " - " . substr($response->body(), 0, 200));
            
            if ($response->successful()) {
                return [
                    'success' => true,
                    'image_data' => $response->body(),
                    'api_used' => 'Fallback Service',
                    'message' => 'Background removed successfully',
                    'status_code' => $response->status(),
                ];
            }
            
            \Log::error("Remove.bg failed with status: " . $response->status() . " - Body: " . $response->body());
            
            return [
                'success' => false,
                'message' => 'Fallback service error: ' . $response->status(),
                'status_code' => $response->status(),
            ];
            
        } catch (\Exception $e) {
            \Log::error("Remove.bg exception: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Fallback service connection error: ' . $e->getMessage(),
                'status_code' => 500,
            ];
        }
    }

    private function isQuotaError($statusCode)
    {
        return in_array($statusCode, [402, 429, 403]);
    }

    public function download($filename)
    {
        $path = storage_path('app/public/uploads/processed/' . $filename);
        
        if (!file_exists($path)) {
            abort(404);
        }
        
        return response()->download($path);
    }
}
