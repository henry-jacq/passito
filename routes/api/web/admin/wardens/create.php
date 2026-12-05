<?php

use App\Entity\User;
use App\Enum\UserRole;

${basename(__FILE__, '.php')} = function () {
    if ($this->isAuthenticated() && $this->paramsExists(['name', 'email', 'contact'])) {

        // Only a chief warden (super admin) can create wardens.
        if (!UserRole::isSuperAdmin($this->getRole())) {
            return $this->response([
                'message' => 'Only chief wardens can create wardens',
                'status' => false
            ], 403);
        }

        $email = strtolower(trim((string) $this->data['email']));
        if ($email === '' || !filterEmail($email)) {
            return $this->response([
                'message' => 'Invalid email address',
                'status' => false
            ], 400);
        }

        $existingUser = $this->userService->getUserByEmail($email);
        if ($existingUser) {
            return $this->response([
                'message' => 'Warden with email already exists',
                'status' => false
            ], 409);
        }

        // Gender-based inheritance: the warden always takes the chief warden's gender.
        $superAdmin = $this->getUser();

        $warden = [
            'name' => $this->data['name'],
            'email' => $email,
            'contact' => $this->data['contact'],
            'role' => UserRole::ADMIN, // warden
            'gender' => $superAdmin->getGender()
        ];

        $user = $this->userService->createUser($warden);

        if ($user instanceof User) {
            return $this->response([
                'message' => 'Warden created successfully',
                'status' => true
            ], 201);
        } else {
            return $this->response([
                'message' => 'Warden with email already exists',
                'status' => false
            ], 409);
        }
    }
    return $this->response([
        'message' => 'Bad Request'
    ], 400);
};
