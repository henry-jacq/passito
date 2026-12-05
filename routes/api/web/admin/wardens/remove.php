<?php

use App\Enum\UserRole;

${basename(__FILE__, '.php')} = function () {
    if ($this->isAuthenticated() && $this->paramsExists(['warden_id'])) {

        // Only a chief warden can remove wardens, and only wardens of their own gender.
        if (!UserRole::isSuperAdmin($this->getRole())) {
            return $this->response([
                'message' => 'Only chief wardens can remove wardens',
                'status' => false
            ], 403);
        }

        $target = $this->userService->getUserById((int) $this->data['warden_id']);
        if (!$target || $target->getRole() !== UserRole::ADMIN) {
            return $this->response([
                'message' => 'Warden not found',
                'status' => false
            ], 404);
        }

        if (!$this->isSameGender($target)) {
            return $this->genderForbidden();
        }

        $user = $this->userService->removeWarden((int) $this->data['warden_id']);

        if ($user) {
            return $this->response([
                'message' => 'Warden removed successfully',
                'status' => true
            ], 200);
        } else {
            return $this->response([
                'message' => 'Warden not found',
                'status' => false
            ], 404);
        }
    }
    return $this->response([
        'message' => 'Bad Request'
    ], 400);
};
