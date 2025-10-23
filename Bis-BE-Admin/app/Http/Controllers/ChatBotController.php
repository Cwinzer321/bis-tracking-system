<?php

namespace App\Http\Controllers;

use App\Models\ChatBot;
use App\Services\ChatBotService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class ChatBotController extends Controller
{
    protected $chatBotService;

    public function __construct(ChatBotService $chatBotService)
    {
        $this->chatBotService = $chatBotService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $chatbots = $this->chatBotService->getAllChatBots($request->all());

            return response()->json([
                'success' => true,
                'data' => $chatbots,
                'message' => 'ChatBots retrieved successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve chatbots',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'type' => 'required|string|max:50',
                'template' => 'required|string',
                'variables' => 'nullable|array',
                'is_active' => 'nullable|boolean',
                'priority' => 'nullable|in:low,medium,high,urgent',
                'trigger_event' => 'nullable|string|max:100',
                'conditions' => 'nullable|array',
                'description' => 'nullable|string|max:255',
            ]);

            $chatbot = $this->chatBotService->createChatBot($validated);

            return response()->json([
                'success' => true,
                'data' => $chatbot,
                'message' => 'ChatBot created successfully',
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create chatbot',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $chatbot = $this->chatBotService->getChatBotById($id);

            if (!$chatbot) {
                return response()->json([
                    'success' => false,
                    'message' => 'ChatBot not found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $chatbot,
                'message' => 'ChatBot retrieved successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve chatbot',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|string|max:100',
                'type' => 'sometimes|string|max:50',
                'template' => 'sometimes|string',
                'variables' => 'nullable|array',
                'is_active' => 'nullable|boolean',
                'priority' => 'nullable|in:low,medium,high,urgent',
                'trigger_event' => 'nullable|string|max:100',
                'conditions' => 'nullable|array',
                'description' => 'nullable|string|max:255',
            ]);

            $chatbot = $this->chatBotService->updateChatBot($id, $validated);

            return response()->json([
                'success' => true,
                'data' => $chatbot,
                'message' => 'ChatBot updated successfully',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update chatbot',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $result = $this->chatBotService->deleteChatBot($id);

            return response()->json([
                'success' => $result,
                'message' => $result ? 'ChatBot deleted successfully' : 'ChatBot not found',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete chatbot',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get chatbots by type.
     */
    public function getByType(string $type): JsonResponse
    {
        try {
            $chatbots = $this->chatBotService->getActiveChatBotsByType($type);

            return response()->json([
                'success' => true,
                'data' => $chatbots,
                'message' => 'ChatBots retrieved successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve chatbots by type',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Send message using chatbot.
     */
    public function sendMessage(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'phone_number' => 'required|string',
                'chatbot_id' => 'required|string',
                'data' => 'required|array',
            ]);

            $result = $this->chatBotService->sendMessage(
                $validated['phone_number'],
                $validated['chatbot_id'],
                $validated['data']
            );

            return response()->json([
                'success' => $result,
                'message' => $result ? 'Message sent successfully' : 'Failed to send message',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send message',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Send message by type.
     */
    public function sendMessageByType(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'phone_number' => 'required|string',
                'type' => 'required|string',
                'data' => 'required|array',
            ]);

            $result = $this->chatBotService->sendMessageByType(
                $validated['phone_number'],
                $validated['type'],
                $validated['data']
            );

            return response()->json([
                'success' => $result,
                'message' => $result ? 'Message sent successfully' : 'Failed to send message',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send message',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Test template.
     */
    public function testTemplate(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'chatbot_id' => 'required|string',
                'test_data' => 'required|array',
            ]);

            $processedTemplate = $this->chatBotService->testTemplate(
                $validated['chatbot_id'],
                $validated['test_data']
            );

            return response()->json([
                'success' => true,
                'data' => ['processed_template' => $processedTemplate],
                'message' => 'Template processed successfully',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process template',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Send violation alert.
     */
    public function sendViolationAlert(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'phone_number' => 'required|string',
                'violation' => 'required|array',
            ]);

            $result = $this->chatBotService->sendViolationAlert(
                $validated['phone_number'],
                $validated['violation']
            );

            return response()->json([
                'success' => $result,
                'message' => $result ? 'Violation alert sent successfully' : 'Failed to send violation alert',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send violation alert',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Send location update.
     */
    public function sendLocationUpdate(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'phone_number' => 'required|string',
                'location' => 'required|array',
            ]);

            $result = $this->chatBotService->sendLocationUpdate(
                $validated['phone_number'],
                $validated['location']
            );

            return response()->json([
                'success' => $result,
                'message' => $result ? 'Location update sent successfully' : 'Failed to send location update',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send location update',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Send status notification.
     */
    public function sendStatusNotification(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'phone_number' => 'required|string',
                'status' => 'required|array',
            ]);

            $result = $this->chatBotService->sendStatusNotification(
                $validated['phone_number'],
                $validated['status']
            );

            return response()->json([
                'success' => $result,
                'message' => $result ? 'Status notification sent successfully' : 'Failed to send status notification',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send status notification',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Process incoming message.
     */
    public function processMessage(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'phone_number' => 'required|string',
                'message' => 'required|string',
                'driver_id' => 'nullable|string',
            ]);

            $response = $this->chatBotService->processMessage(
                $validated['phone_number'],
                $validated['message'],
                $validated['driver_id'] ?? null
            );

            return response()->json([
                'success' => true,
                'data' => $response,
                'message' => 'Message processed successfully',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process message',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
