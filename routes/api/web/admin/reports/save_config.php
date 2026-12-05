<?php

use App\Enum\UserRole;

${basename(__FILE__, '.php')} = function () {
    if ($this->isAuthenticated()) {
        if (!UserRole::isSuperAdmin($this->getUser()->getRole()->value)) {
            return $this->response([
                'message' => 'Forbidden',
                'status' => false,
            ], 403);
        }
        
        $reportId = isset($this->data['report_id']) ? (int) $this->data['report_id'] : 0;
        $recipientIds = isset($this->data['recipients']) && is_array($this->data['recipients'])
            ? array_map('intval', $this->data['recipients'])
            : [];

        $report = $this->reportService->getReportSettingById($reportId);
        if (!$report) {
            return $this->response([
                'message' => 'Report not found',
                'status' => false,
            ], 404);
        }

        if (!$this->isOwnGender($report->getGender())) {
            return $this->genderForbidden('You can only manage reports of your own gender.');
        }

        // Recipients must be wardens of the report's gender; anyone else would receive the other gender's data.
        foreach ($recipientIds as $recipientId) {
            $recipient = $this->userService->getUserById($recipientId);
            if (!$recipient || $recipient->getRole() !== UserRole::ADMIN || !$this->isSameGender($recipient)) {
                return $this->response([
                    'message' => 'Report recipients must be wardens of your own gender.',
                    'status' => false,
                ], 400);
            }
        }

        $reportData = [
            'frequency' => empty($this->data['frequency']) ? null : $this->data['frequency'],
            'dayOfWeek' => empty((int) $this->data['dayOfWeek']) ? null : (int) $this->data['dayOfWeek'],
            'dayOfMonth' => empty((int) $this->data['dayOfMonth']) ? null : (int) $this->data['dayOfMonth'],
            'month' => empty((int) $this->data['month']) ? null : (int) $this->data['month'],
            'time' => isset($this->data['time']) ? date('H:i', strtotime($this->data['time'])) : null,
            'recipients' => $recipientIds
        ];

        $result = $this->reportService->updateReportSettingsById($reportId, $reportData);

        if (!$result) {
            return $this->response([
                'message' => 'Forbidden',
                'status' => false
            ], 403);
        }
        
        return $this->response([
            'message' => 'Report Updated',
            'status'  => true
        ], 200);
    }

    return $this->response([
        'message' => 'Bad Request'
    ], 400);
};
