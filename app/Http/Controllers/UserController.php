<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Sample data for testing - Replace with actual database queries
        // Example: $users = User::all();
        
        $users = [
            (object) [
                'id' => 1,
                'name' => 'Kmberly Abanto',
                'email' => 'kimberlyabanto6@example.com',
                'bio' => 'Full-stack developer passionate about Laravel and Vue.js',
                'active' => true,
            ],
            (object) [
                'id' => 2,
                'name' => 'Daniel Padilla',
                'email' => 'daniel@example.com',
                'bio' => null,
                'active' => true,
            ],
            (object) [
                'id' => 3,
                'name' => 'James reid',
                'email' => 'reid@example.com',
                'bio' => 'UI/UX Designer with 5 years of experience',
                'active' => false,
            ],
            (object) [
                'id' => 4,
                'name' => 'Joshua Garcia',
                'email' => 'josh@example.com',
                'bio' => '',
                'active' => true,
            ],
            (object) [
                'id' => 5,
                'name' => 'Lee Min Ho',
                'email' => 'Lee@example.com',
                'bio' => 'Data scientist specializing in machine learning',
                'active' => true,
            ],
        ];

        return view('users.index', compact('users'));
    }

    /**
     * Display the specified user profile.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Sample user data - Replace with actual database query
        // Example: $user = User::findOrFail($id);
        
        $user = (object) [
            'id' => $id,
            'name' => 'Kimberly Abanto',
            'email' => 'kimberlyabanto6@example.com',
            'bio' => 'Full-stack developer passionate about Laravel and Vue.js. I love building scalable web applications and contributing to open-source projects.',
            'active' => true,
            'birthdate' => '2005-09-24',
            'signature' => '<em>Best regards,</em> <strong>Kimberly</strong>',
            'created_at' => '2023-01-15',
            'last_login' => '2024-11-26 10:30:00',
            'login_count' => 247,
            'activities' => [
                (object) ['description' => 'Updated profile picture'],
                (object) ['description' => 'Completed project milestone'],
                (object) ['description' => 'Commented on issue #123'],
                (object) ['description' => 'Joined team meeting'],
                (object) ['description' => 'Submitted weekly report'],
            ],
        ];

        return view('users.show', compact('user'));
    }

    /**
     * Show an example of inactive user.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function showInactive($id)
    {
        $user = (object) [
            'id' => $id,
            'name' => 'Daniel Padilla',
            'email' => 'daniel@example.com',
            'bio' => null,
            'active' => false,
            'created_at' => '2023-06-20',
            'last_login' => null,
            'login_count' => 0,
            'activities' => null,
        ];

        return view('users.show', compact('user'));
    }

    /**
     * Show the form for creating a new user.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Return create user form view
        return view('users.create');
    }

    /**
     * Store a newly created user in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'bio' => 'nullable|string',
            'active' => 'boolean',
        ]);

        // Create user
        // Example: User::create($validated);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully!');
    }

    /**
     * Show the form for editing the specified user.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        // Get user
        // Example: $user = User::findOrFail($id);
        
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        // Validate input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'bio' => 'nullable|string',
            'active' => 'boolean',
        ]);

        // Update user
        // Example: $user = User::findOrFail($id);
        // Example: $user->update($validated);

        return redirect()->route('users.show', $id)
            ->with('success', 'User updated successfully!');
    }

    /**
     * Remove the specified user from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        // Delete user
        // Example: User::findOrFail($id)->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully!');
    }
}