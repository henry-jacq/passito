<?php

namespace App\Controller;

use App\Core\View;
use App\Controller\BaseController;
use App\Entity\User;
use App\Enum\Gender;
use App\Enum\UserRole;
use App\Enum\UserStatus;
use App\Enum\HostelType;
use App\Enum\InstitutionType;
use App\Services\AdminService;
use App\Services\UserService;
use App\Services\AcademicService;
use App\Services\SystemSettingsService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class SetupController extends BaseController
{
    public function __construct(
        protected readonly View $view,
        private readonly EntityManagerInterface $em,
        private readonly UserService $userService,
        private readonly AcademicService $academicService,
        private readonly AdminService $adminService,
        private readonly SystemSettingsService $settingsService
    )
    {
    }
    
    public function install(Request $request, Response $response): Response
    {
        $args = [
            'title' => 'Setup Page'
        ];
        return parent::render($request, $response, 'setup/install', $args);
    }

    public function update(Request $request, Response $response): Response
    {
        if (strtoupper($request->getMethod()) !== 'POST') {
            return $this->json($response, [
                'status' => false,
                'message' => 'Method not allowed'
            ], 405);
        }

        $data = $request->getParsedBody();
        if (!is_array($data)) {
            return $this->json($response, [
                'status' => false,
                'message' => 'Invalid setup payload'
            ], 422);
        }

        $existingSetup = $this->settingsService->get('setup_complete', false);
        if ($existingSetup === true) {
            return $this->json($response, [
                'status' => false,
                'message' => 'Setup already completed'
            ], 409);
        }

        $validation = $this->validateSetupData($data);
        if ($validation['status'] === false) {
            return $this->json($response, $validation, 422);
        }

        $connection = $this->em->getConnection();
        $connection->beginTransaction();

        try {
            $institution = null;
            if (!empty($data['institution'])) {
                $institution = $this->createInstitution($data['institution']);
                if (!$institution) {
                    throw new \RuntimeException('Failed to create institution.');
                }
            }

            $superAdmins = $this->createSuperAdmins($data['super_admins']);
            if (count($superAdmins) === 0) {
                throw new \RuntimeException('Failed to create chief wardens.');
            }

            $wardens = [];
            if (!empty($data['wardens'])) {
                $wardens = $this->createWardens($data['wardens']);
            }
            $wardensByEmail = [];
            foreach ($wardens as $warden) {
                $wardensByEmail[strtolower($warden->getEmail())] = $warden;
            }

            if (!empty($data['hostels'])) {
                $this->createHostelsWithAssignments($data['hostels'], $superAdmins, $wardensByEmail);
            }

            $this->markSetupComplete();

            $connection->commit();

            return $this->json($response, [
                'status' => true,
                'message' => 'Setup completed successfully'
            ]);
        } catch (\Throwable $e) {
            $connection->rollBack();
            return $this->json($response, [
                'status' => false,
                'message' => 'Setup failed: ' . $e->getMessage()
            ], 500);
        }
    }

    private function json(Response $response, array $payload, int $status = 200): Response
    {
        $response->getBody()->write(packJson($payload));
        return $response
            ->withStatus($status)
            ->withHeader('Content-Type', 'application/json');
    }


    private function validateSetupData(array $data): array
    {
        $errors = [];

        $superAdmins = $data['super_admins'] ?? null;
        if (!is_array($superAdmins) || count($superAdmins) === 0) {
            $errors[] = 'At least one chief warden is required.';
        }

        $institution = $data['institution'] ?? null;
        if ($institution !== null) {
            if (!is_array($institution)) {
                $errors[] = 'Institution details are invalid.';
            } else {
                $name = trim((string)($institution['name'] ?? ''));
                $address = trim((string)($institution['address'] ?? ''));
                $type = (string)($institution['type'] ?? '');
                if ($name === '' || $address === '') {
                    $errors[] = 'Institution name and address are required.';
                }
                if (!InstitutionType::isValidInstitution($type)) {
                    $errors[] = 'Institution type is invalid.';
                }
            }
        }

        $wardens = $data['wardens'] ?? [];
        if ($wardens !== null && !is_array($wardens)) {
            $errors[] = 'Warden details are invalid.';
        }

        $hostels = $data['hostels'] ?? [];
        if ($hostels !== null && !is_array($hostels)) {
            $errors[] = 'Hostel details are invalid.';
        }

        // Gender-based inheritance: wardens need a chief warden of their gender, and
        // hostels need a warden of the matching gender.
        $chiefWardenGenders = [];
        $wardenGendersByEmail = [];

        foreach ((is_array($superAdmins) ? $superAdmins : []) as $index => $admin) {
            $label = 'Chief warden ' . ($index + 1);
            if (!is_array($admin)) {
                $errors[] = $label . ' details are invalid.';
                continue;
            }
            $name = trim((string)($admin['name'] ?? ''));
            $email = strtolower(trim((string)($admin['email'] ?? '')));
            $phone = trim((string)($admin['phone'] ?? ''));
            $password = (string)($admin['password'] ?? '');
            $gender = (string)($admin['gender'] ?? '');

            if ($name === '' || $email === '' || $phone === '' || $password === '') {
                $errors[] = $label . ' details are incomplete.';
            }
            if ($email !== '' && !filterEmail($email)) {
                $errors[] = $label . ' email is invalid.';
            }
            if ($password !== '' && strlen($password) < 8) {
                $errors[] = $label . ' password must be at least 8 characters.';
            }
            if ($gender === '') {
                $errors[] = $label . ' gender is required.';
            } elseif (!Gender::isValid($gender)) {
                $errors[] = $label . ' gender is invalid.';
            } else {
                $chiefWardenGenders[$gender] = true;
            }
        }

        foreach ((is_array($wardens) ? $wardens : []) as $index => $warden) {
            $label = 'Warden ' . ($index + 1);
            if (!is_array($warden)) {
                $errors[] = $label . ' details are invalid.';
                continue;
            }
            $name = trim((string)($warden['name'] ?? ''));
            $email = strtolower(trim((string)($warden['email'] ?? '')));
            $phone = trim((string)($warden['phone'] ?? ''));
            $gender = (string)($warden['gender'] ?? '');

            if ($name === '' || $email === '' || $phone === '') {
                $errors[] = $label . ' details are incomplete.';
            }
            if ($email !== '' && !filterEmail($email)) {
                $errors[] = $label . ' email is invalid.';
            }
            if ($gender === '') {
                $errors[] = $label . ' gender is required.';
            } elseif (!Gender::isValid($gender)) {
                $errors[] = $label . ' gender is invalid.';
            } else {
                if (!isset($chiefWardenGenders[$gender])) {
                    $errors[] = $label . ' is ' . $gender . ', but there is no ' . $gender . ' chief warden to manage them.';
                }
                if ($email !== '') {
                    $wardenGendersByEmail[$email] = $gender;
                }
            }
        }

        foreach ((is_array($hostels) ? $hostels : []) as $index => $hostel) {
            $label = 'Hostel ' . ($index + 1);
            if (!is_array($hostel)) {
                $errors[] = $label . ' details are invalid.';
                continue;
            }
            $name = trim((string)($hostel['name'] ?? ''));
            $category = trim((string)($hostel['category'] ?? ''));
            $type = (string)($hostel['type'] ?? '');
            $assignedWarden = trim((string)($hostel['assigned_warden'] ?? ''));

            if ($name === '' || $category === '') {
                $errors[] = $label . ' details are incomplete.';
            }
            if ($type === '') {
                $errors[] = $label . ' type is required.';
            } elseif (!HostelType::isValidHostelType($type)) {
                $errors[] = $label . ' type is invalid.';
            }
            if ($assignedWarden === '') {
                $errors[] = $label . ' must have an assigned warden.';
            } elseif (!isset($wardenGendersByEmail[strtolower($assignedWarden)])) {
                $errors[] = $label . ' is assigned to a warden that is not in this setup.';
            } elseif (HostelType::isValidHostelType($type)
                && HostelType::from($type)->gender()->value !== $wardenGendersByEmail[strtolower($assignedWarden)]) {
                $errors[] = $label . ' is a ' . $type . ' hostel, so it needs a '
                    . HostelType::from($type)->gender()->value . ' warden.';
            }
        }

        return [
            'status' => count($errors) === 0,
            'message' => count($errors) === 0 ? 'valid' : 'Setup validation failed.',
            'errors' => $errors
        ];
    }

    private function createInstitution(array $data): object|bool
    {
        $name = trim((string)($data['name'] ?? ''));
        $existing = $this->em->getRepository(\App\Entity\Institution::class)
            ->findOneBy(['name' => $name]);
        if ($existing) {
            return $existing;
        }

        return $this->academicService->createInstitution([
            'name' => $name,
            'address' => trim((string)($data['address'] ?? '')),
            'type' => (string)($data['type'] ?? '')
        ]);
    }

    private function createSuperAdmins(array $admins): array
    {
        $created = [];
        foreach ($admins as $admin) {
            $email = strtolower(trim((string)($admin['email'] ?? '')));
            $existing = $this->em->getRepository(User::class)->findOneBy(['email' => $email]);
            if ($existing) {
                throw new \RuntimeException('Chief warden email already exists: ' . $email);
            }

            $user = new User();
            $user->setName(trim((string)($admin['name'] ?? '')));
            $user->setEmail($email);
            $user->setPassword(password_hash((string)($admin['password'] ?? ''), PASSWORD_BCRYPT, ['cost' => 12]));
            $user->setGender(Gender::from((string)($admin['gender'] ?? '')));
            $user->setRole(UserRole::SUPER_ADMIN);
            $user->setContactNo(trim((string)($admin['phone'] ?? '')));
            $user->setStatus(UserStatus::ACTIVE);
            $user->setCreatedAt(new \DateTime());

            $this->em->persist($user);
            $created[] = $user;
        }

        $this->em->flush();
        return $created;
    }

    private function createWardens(array $wardens): array
    {
        $created = [];
        foreach ($wardens as $warden) {
            $email = strtolower(trim((string)($warden['email'] ?? '')));
            $existing = $this->em->getRepository(User::class)->findOneBy(['email' => $email]);
            if ($existing) {
                throw new \RuntimeException('Warden email already exists: ' . $email);
            }

            $user = $this->userService->createUser([
                'name' => trim((string)($warden['name'] ?? '')),
                'email' => $email,
                'contact' => trim((string)($warden['phone'] ?? '')),
                'gender' => Gender::from((string)($warden['gender'] ?? '')),
                'role' => UserRole::ADMIN,
            ]);

            if (!$user instanceof User) {
                throw new \RuntimeException('Failed to create warden: ' . $email);
            }

            $user->setStatus(UserStatus::ACTIVE);
            $this->em->flush();

            $created[] = $user;
        }

        return $created;
    }

    /**
     * @param User[] $superAdmins
     * @param array<string, User> $wardensByEmail
     */
    private function createHostelsWithAssignments(array $hostels, array $superAdmins, array $wardensByEmail): void
    {
        // The assignment is made by the chief warden of the warden's own gender.
        $chiefWardenByGender = [];
        foreach ($superAdmins as $superAdmin) {
            $chiefWardenByGender[$superAdmin->getGender()->value] ??= $superAdmin;
        }

        foreach ($hostels as $hostelData) {
            $hostel = $this->academicService->createHostel([
                'hostel_name' => trim((string)($hostelData['name'] ?? '')),
                'category' => trim((string)($hostelData['category'] ?? '')),
                'hostel_type' => HostelType::from((string)($hostelData['type'] ?? ''))
            ]);

            if ($hostel === false) {
                throw new \RuntimeException('Hostel already exists: ' . $hostelData['name']);
            }

            $assignedEmail = strtolower(trim((string)($hostelData['assigned_warden'] ?? '')));
            $warden = $wardensByEmail[$assignedEmail] ?? null;
            $assignedBy = $warden ? ($chiefWardenByGender[$warden->getGender()->value] ?? null) : null;

            // Validation already guarantees a same-gender warden and chief warden; this is a safety net
            // so a mismatch rolls back the whole setup instead of saving a cross-gender assignment.
            if (!$warden || !$assignedBy || !$this->adminService->assignWarden($warden, $assignedBy, [$hostel->getId()])) {
                throw new \RuntimeException('Hostel ' . $hostelData['name'] . ' could not be assigned to a warden of the same gender.');
            }
        }
    }

    private function markSetupComplete(): void
    {
        $this->settingsService->set('setup_complete', true);
        $this->settingsService->set('admin_created', true);
    }
}
