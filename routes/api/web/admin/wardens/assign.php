<?php

use App\Enum\UserRole;

${basename(__FILE__, '.php')} = function () {
    if ($this->isAuthenticated() && $this->paramsExists(['warden_id', 'assignment_data'])) {

        if (!UserRole::isSuperAdmin($this->getRole())) {
            return $this->response([
                'message' => 'Forbidden',
                'status'  => false,
            ], 403);
        }

        $wardenId       = (int) $this->data['warden_id'];
        $assignmentData = (array) $this->data['assignment_data'];

        if (!$wardenId || empty($assignmentData)) {
            return $this->response([
                'message' => 'Invalid request data',
                'status'  => false,
            ], 400);
        }

        $warden = $this->userService->getUserById($wardenId);
        if (!$warden || $warden->getRole() !== UserRole::ADMIN) {
            return $this->response([
                'message' => 'Warden not found',
                'status'  => false,
            ], 404);
        }

        if (!$this->isSameGender($warden)) {
            return $this->genderForbidden();
        }

        foreach ($assignmentData as $hostelId) {
            if (!$this->isOwnGenderHostel($this->academicService->getHostelById((int) $hostelId))) {
                return $this->genderForbidden('Wardens can only be assigned to hostels of their own gender.');
            }
        }

        // Assign the warden to hostel
        $result = $this->adminService->assignWarden(
            $warden, $this->getUser(), $assignmentData,
        );

        if (!$result) {
            return $this->response([
                'message' => 'Failed to assign warden',
                'status'  => false,
            ], 500);
        }

        return $this->response([
            'message' => 'Warden assignment updated successfully',
            'status'  => true,
        ], 200);
    }

    return $this->response([
        'message' => 'Bad Request',
        'status'  => false,
    ], 400);
};
