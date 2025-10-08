<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ChatBotService
{
    /**
     * Process a user message and generate AI response
     */
    public function processMessage($message, $context, $conversationHistory, $settings)
    {
        try {
            // Analyze the message to extract relevant data
            $queryData = $this->analyzeQuery($message, $context);
            
            // Build system prompt with context
            $systemPrompt = $this->buildSystemPrompt($context, $queryData);
            
            // Prepare conversation for AI
            $conversation = $this->prepareConversation($conversationHistory, $message, $systemPrompt);
            
            // Get AI response
            $aiResponse = $this->callAI($conversation, $settings);
            
            return [
                'message' => $aiResponse,
                'metadata' => $queryData
            ];
            
        } catch (\Exception $e) {
            Log::error('ChatBotService Error: ' . $e->getMessage());
            return [
                'message' => 'I apologize, but I encountered an error processing your request. Please try again or contact support.',
                'metadata' => null
            ];
        }
    }

    /**
     * Analyze user query to extract relevant information
     */
    private function analyzeQuery($message, $context)
    {
        $queryData = [];
        
        // Extract roll number patterns
        if (preg_match('/\b(\d{8,12})\b/', $message, $matches)) {
            $rollNumber = $matches[1];
            $queryData['roll_number'] = $rollNumber;
            $queryData['student_data'] = $this->getStudentData($rollNumber);
        }
        
        // Extract date patterns
        if (preg_match('/(\d{1,2}[-\/]\d{1,2}[-\/]\d{4})/', $message, $matches)) {
            $queryData['date'] = $matches[1];
        }
        
        // Extract semester patterns
        if (preg_match('/semester\s*(\d+)/i', $message, $matches)) {
            $queryData['semester'] = $matches[1];
        }
        
        // Detect query types
        $queryData['query_type'] = $this->detectQueryType($message);
        
        // Add context information
        $queryData['context'] = $context;
        $queryData['current_page'] = $this->extractPageInfo($context);
        
        return $queryData;
    }

    /**
     * Get student data including attendance information
     */
    private function getStudentData($rollNumber)
    {
        $student = Student::where('roll_number', $rollNumber)->first();
        
        if (!$student) {
            return ['error' => 'Student not found'];
        }
        
        $attendanceData = Attendance::where('student_id', $student->id)
            ->selectRaw('
                COUNT(*) as total_days,
                SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present_days,
                SUM(CASE WHEN status = "absent" THEN 1 ELSE 0 END) as absent_days,
                ROUND((SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as attendance_percentage
            ')
            ->first();
        
        // Get recent attendance (last 30 days)
        $recentAttendance = Attendance::where('student_id', $student->id)
            ->where('date', '>=', Carbon::now()->subDays(30))
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get(['date', 'status']);
        
        return [
            'student' => [
                'id' => $student->id,
                'name' => $student->name,
                'roll_number' => $student->roll_number,
                'email' => $student->email,
                'department' => $student->department ? $student->department->name : 'N/A',
                'joined_year' => $student->joined_year,
                'current_semester' => $student->current_semester
            ],
            'attendance' => [
                'total_days' => $attendanceData->total_days ?? 0,
                'present_days' => $attendanceData->present_days ?? 0,
                'absent_days' => $attendanceData->absent_days ?? 0,
                'attendance_percentage' => $attendanceData->attendance_percentage ?? 0,
                'recent_attendance' => $recentAttendance->toArray()
            ]
        ];
    }

    /**
     * Detect the type of query being asked
     */
    private function detectQueryType($message)
    {
        $message = strtolower($message);
        
        if (strpos($message, 'attendance') !== false || strpos($message, 'present') !== false) {
            return 'attendance';
        }
        
        if (strpos($message, 'performance') !== false || strpos($message, 'grade') !== false) {
            return 'performance';
        }
        
        if (strpos($message, 'leave') !== false || strpos($message, 'absent') !== false) {
            return 'leave';
        }
        
        if (strpos($message, 'student') !== false) {
            return 'student_info';
        }
        
        return 'general';
    }

    /**
     * Extract page information from context
     */
    private function extractPageInfo($context)
    {
        if (!$context) return 'unknown';
        
        if (strpos($context, 'students') !== false) return 'students';
        if (strpos($context, 'attendance') !== false) return 'attendance';
        if (strpos($context, 'dashboard') !== false) return 'dashboard';
        if (strpos($context, 'reports') !== false) return 'reports';
        
        return 'general';
    }

    /**
     * Build system prompt with context
     */
    private function buildSystemPrompt($context, $queryData)
    {
        $prompt = "You are an AI assistant for an attendance management system. ";
        $prompt .= "You have access to student attendance data and can provide insights about student performance. ";
        
        if (isset($queryData['current_page'])) {
            $prompt .= "The user is currently on the {$queryData['current_page']} page. ";
        }
        
        if (isset($queryData['student_data']) && !isset($queryData['student_data']['error'])) {
            $studentData = $queryData['student_data'];
            $prompt .= "Here is the relevant student data: ";
            $prompt .= "Student: {$studentData['student']['name']} (Roll: {$studentData['student']['roll_number']}) ";
            $prompt .= "Department: {$studentData['student']['department']}, ";
            $prompt .= "Attendance: {$studentData['attendance']['present_days']}/{$studentData['attendance']['total_days']} ";
            $prompt .= "({$studentData['attendance']['attendance_percentage']}% attendance rate). ";
        }
        
        $prompt .= "Provide helpful, accurate responses based on the available data. ";
        $prompt .= "If you don't have specific data, explain what information is available and suggest how to find more details.";
        
        return $prompt;
    }

    /**
     * Prepare conversation for AI API
     */
    private function prepareConversation($conversationHistory, $currentMessage, $systemPrompt)
    {
        $messages = [];
        
        // Add system message
        $messages[] = [
            'role' => 'system',
            'content' => $systemPrompt
        ];
        
        // Add conversation history (limit to last 5 exchanges)
        $recentHistory = $conversationHistory->take(-10);
        foreach ($recentHistory as $msg) {
            $messages[] = [
                'role' => $msg->role === 'assistant' ? 'assistant' : 'user',
                'content' => $msg->message
            ];
        }
        
        // Add current message
        $messages[] = [
            'role' => 'user',
            'content' => $currentMessage
        ];
        
        return $messages;
    }

    /**
     * Call AI API (Gemini or other providers)
     */
    public function callAI($messages, $settings = null, $provider = null, $apiKey = null, $model = null)
    {
        // Use provided parameters for testing, or fall back to settings
        $actualProvider = $provider ?? ($settings ? $settings->chatbot_api_provider : 'gemini');
        $actualApiKey = $apiKey ?? ($settings ? $settings->chatbot_api_key : null);
        $actualModel = $model ?? ($settings ? $settings->chatbot_model : 'gemini-2.5-flash');
        
        switch ($actualProvider) {
            case 'gemini':
                return $this->callGeminiAPI($messages, $actualApiKey, $actualModel);
            case 'openai':
                return $this->callOpenAI($messages, $actualApiKey, $actualModel);
            default:
                throw new \Exception('Unsupported AI provider: ' . $actualProvider);
        }
    }

    /**
     * Call Gemini API
     */
    private function callGeminiAPI($messages, $apiKey, $model = 'gemini-2.5-flash')
    {
        if (!$apiKey) {
            throw new \Exception('Gemini API key not configured');
        }
        
        // Convert messages to proper Gemini format
        $contents = [];
        $systemPrompt = '';
        
        foreach ($messages as $message) {
            if ($message['role'] === 'system') {
                // Store system prompt to prepend to first user message
                $systemPrompt = $message['content'];
            } else {
                // Map roles correctly for Gemini API
                $role = $message['role'] === 'assistant' ? 'model' : 'user';
                
                $content = $message['content'];
                // If this is the first user message and we have a system prompt, prepend it
                if ($role === 'user' && $systemPrompt && empty($contents)) {
                    $content = $systemPrompt . "\n\n" . $content;
                    $systemPrompt = ''; // Clear it so we don't add it again
                }
                
                $contents[] = [
                    'role' => $role,
                    'parts' => [
                        ['text' => $content]
                    ]
                ];
            }
        }
        
        // If no user messages but we have a system prompt, create a user message
        if (empty($contents) && $systemPrompt) {
            $contents[] = [
                'role' => 'user',
                'parts' => [
                    ['text' => $systemPrompt]
                ]
            ];
        }
        
        $requestData = [
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => 0.7,
                'maxOutputTokens' => 1000,
                'topP' => 0.8,
                'topK' => 40
            ],
            'safetySettings' => [
                [
                    'category' => 'HARM_CATEGORY_HARASSMENT',
                    'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                ],
                [
                    'category' => 'HARM_CATEGORY_HATE_SPEECH',
                    'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                ],
                [
                    'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
                    'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                ],
                [
                    'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
                    'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                ]
            ]
        ];
        
        $response = Http::timeout(30)
            ->withHeaders([
                'x-goog-api-key' => $apiKey,
                'Content-Type' => 'application/json'
            ])
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", $requestData);
        
        // Log the raw response for debugging
        Log::info('Gemini API Raw Response', [
            'status' => $response->status(),
            'headers' => $response->headers(),
            'body' => $response->body()
        ]);
        
        if (!$response->successful()) {
            $errorBody = $response->body();
            $statusCode = $response->status();
            throw new \Exception("Gemini API request failed (HTTP {$statusCode}): {$errorBody}");
        }
        
        $responseBody = $response->body();
        
        // Check if response body is valid JSON
        if (empty($responseBody)) {
            throw new \Exception('Empty response from Gemini API');
        }
        
        // Check if response starts with HTML (common error indicator)
        if (strpos(trim($responseBody), '<') === 0) {
            throw new \Exception('Received HTML response instead of JSON. Response: ' . substr($responseBody, 0, 500));
        }
        
        $data = json_decode($responseBody, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('Invalid JSON response from Gemini API. JSON Error: ' . json_last_error_msg() . '. Response: ' . substr($responseBody, 0, 500));
        }
        
        // Check for API errors in response
        if (isset($data['error'])) {
            throw new \Exception('Gemini API error: ' . $data['error']['message']);
        }
        
        // Check if response was blocked by safety filters
        if (isset($data['candidates'][0]['finishReason']) && $data['candidates'][0]['finishReason'] === 'SAFETY') {
            throw new \Exception('Response was blocked by safety filters. Please try rephrasing your question.');
        }
        
        // Extract the response text
        if (!isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            throw new \Exception('Invalid response structure from Gemini API: ' . json_encode($data));
        }
        
        return $data['candidates'][0]['content']['parts'][0]['text'];
    }

    /**
     * Call OpenAI API (for future use)
     */
    private function callOpenAI($messages, $apiKey, $model = 'gpt-3.5-turbo')
    {
        if (!$apiKey) {
            throw new \Exception('OpenAI API key not configured');
        }
        
        $response = Http::timeout(30)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => $messages,
                'temperature' => 0.7,
                'max_tokens' => 1000,
            ]);
        
        if (!$response->successful()) {
            throw new \Exception('OpenAI API request failed: ' . $response->body());
        }
        
        $data = $response->json();
        
        if (!isset($data['choices'][0]['message']['content'])) {
            throw new \Exception('Invalid response from OpenAI API');
        }
        
        return $data['choices'][0]['message']['content'];
    }
}