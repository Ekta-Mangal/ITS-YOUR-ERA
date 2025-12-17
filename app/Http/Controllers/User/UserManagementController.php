<?php

namespace App\Http\Controllers\User;

use App\Enums\UserStatus;
use App\Enums\UserType;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Services\UserService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserManagementController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function list(Request $request)
    {
        try {
            $data = $this->userService->list();

            return view('users.list', compact('data'));
        } catch (Exception $e) {
            return back()->with('error', 'Something went wrong');
        }
    }

    public function details(Request $request)
    {
        try {
            $tenant = $this->userService->details($request->id);
            $tenant->status_label = $tenant->status?->toString() ?? 'N/A';
            $html = view('users.details', ['data' => $tenant])->render();

            return response()->json([
                'html' => $html,
                'success' => true,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
            ]);
        }
    }

    public function add()
    {
        try {
            $types = UserType::cases();
            $statuses = UserStatus::cases();
            $html = view('users.add', compact('types', 'statuses'))->render();

            return response()->json(['html' => $html, 'success' => true]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong']);
        }
    }

    /**
     * Store a new tenant
     */
    public function postadd(UserRequest $request)
    {
        try {
            $this->userService->create($request->validated());

            return back()->with('success', 'User Created Successfully');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function edit(Request $request)
    {
        try {
            $types = UserType::cases();
            $statuses = UserStatus::cases();
            $data = $this->userService->details($request->id);
            $html = view('users.edit', compact('data', 'types', 'statuses'))->render();

            return response()->json(['html' => $html, 'success' => true]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong']);
        }
    }

    /**
     * Update an existing tenant
     */
    public function update(UserRequest $request)
    {
        try {
            $validated = $request->validated();
            $id = $validated['id_edit'];
            $this->userService->update($id, $validated);

            return back()->with('success', 'User Updated Successfully');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete tenant
     */
    public function delete(Request $request)
    {
        try {
            // Prevent self-deletion
            if (Auth::id() !== null && Auth::id() == (int) $request->id) {
                return response()->json(['message' => 'You cannot delete your own account.', 'status' => 'error']);
            }
            $deleted = $this->userService->delete($request->id);
            if ($deleted) {
                return response()->json(['message' => 'User Deleted Successfully', 'status' => 'success']);
            }

            return response()->json(['message' => 'User Deletion Failed', 'status' => 'error']);
        } catch (Exception $e) {
            return response()->json(['message' => 'Something Went Wrong', 'status' => 'error']);
        }
    }
}
