<?php

namespace App\Api;

use App\Auth\AuthMiddleware;
use App\Helpers;
use App\Models\FieldModel;
use App\Models\FormModel;
use App\Models\SubmissionModel;
use App\Models\SubmissionValueModel;

class FormApiController
{
    private FormModel $formModel;
    private FieldModel $fieldModel;
    private SubmissionModel $submissionModel;
    private SubmissionValueModel $submissionValueModel;

    public function __construct()
    {
        $this->formModel = new FormModel();
        $this->fieldModel = new FieldModel();
        $this->submissionModel = new SubmissionModel();
        $this->submissionValueModel = new SubmissionValueModel();
    }

    private function requireAuth(): ?array
    {
        $user = AuthMiddleware::requireJwt();
        if (!$user) {
            Helpers::jsonResponse(['error' => 'Unauthorized'], 401);
        }
        return $user;
    }

    public function listForms(): void
    {
        $this->requireAuth();

        $forms = $this->formModel->getAll();
        Helpers::jsonResponse(['data' => $forms]);
    }

    public function getForm(int $id): void
    {
        $this->requireAuth();

        $form = $this->formModel->getById($id);
        if (!$form) {
            Helpers::jsonResponse(['error' => 'Not found'], 404);
        }

        Helpers::jsonResponse(['data' => $form]);
    }

    public function createForm(): void
    {
        $this->requireAuth();

        $payload = json_decode(file_get_contents('php://input'), true) ?: [];
        $name = trim($payload['name'] ?? '');
        $description = trim($payload['description'] ?? '');
        $slug = trim($payload['public_slug'] ?? '');

        if ($name === '' || $slug === '') {
            Helpers::jsonResponse(['error' => 'name and public_slug are required'], 400);
        }

        $id = $this->formModel->create($name, $description, $slug);
        Helpers::jsonResponse(['data' => ['id' => $id]], 201);
    }

    public function updateForm(int $id): void
    {
        $this->requireAuth();

        $payload = json_decode(file_get_contents('php://input'), true) ?: [];
        $name = trim($payload['name'] ?? '');
        $description = trim($payload['description'] ?? '');
        $slug = trim($payload['public_slug'] ?? '');

        if ($name === '' || $slug === '') {
            Helpers::jsonResponse(['error' => 'name and public_slug are required'], 400);
        }

        $updated = $this->formModel->update($id, $name, $description, $slug);
        if (!$updated) {
            Helpers::jsonResponse(['error' => 'Update failed'], 500);
        }

        Helpers::jsonResponse(['data' => ['id' => $id]]);
    }

    public function deleteForm(int $id): void
    {
        $this->requireAuth();

        $deleted = $this->formModel->delete($id);
        if (!$deleted) {
            Helpers::jsonResponse(['error' => 'Delete failed'], 500);
        }

        Helpers::jsonResponse(['data' => true]);
    }

    public function listFields(int $formId): void
    {
        $this->requireAuth();

        $fields = $this->fieldModel->getByFormId($formId);
        Helpers::jsonResponse(['data' => $fields]);
    }

    public function createField(int $formId): void
    {
        $this->requireAuth();

        $payload = json_decode(file_get_contents('php://input'), true) ?: [];
        $type = trim($payload['type'] ?? '');
        $label = trim($payload['label'] ?? '');
        $placeholder = trim($payload['placeholder'] ?? '');
        $required = !empty($payload['required']);
        $optionsJson = $payload['options'] ?? null;
        $sortOrder = (int)($payload['sort_order'] ?? 0);

        if ($type === '' || $label === '') {
            Helpers::jsonResponse(['error' => 'type and label are required'], 400);
        }

        if ($optionsJson && !is_string($optionsJson)) {
            $optionsJson = json_encode($optionsJson);
        }

        $id = $this->fieldModel->create($formId, $type, $label, $placeholder, $required, $optionsJson, $sortOrder);
        Helpers::jsonResponse(['data' => ['id' => $id]], 201);
    }

    public function updateField(int $formId, int $fieldId): void
    {
        $this->requireAuth();

        $field = $this->fieldModel->getById($fieldId);
        if (!$field || (int)$field['form_id'] !== $formId) {
            Helpers::jsonResponse(['error' => 'Not found'], 404);
        }

        $payload = json_decode(file_get_contents('php://input'), true) ?: [];
        $label = trim($payload['label'] ?? '');
        $placeholder = trim($payload['placeholder'] ?? '');
        $required = !empty($payload['required']);
        $optionsJson = $payload['options'] ?? null;
        $sortOrder = (int)($payload['sort_order'] ?? 0);

        if ($label === '') {
            Helpers::jsonResponse(['error' => 'label is required'], 400);
        }

        if ($optionsJson && !is_string($optionsJson)) {
            $optionsJson = json_encode($optionsJson);
        }

        $updated = $this->fieldModel->update($fieldId, $label, $placeholder, $required, $optionsJson, $sortOrder);
        if (!$updated) {
            Helpers::jsonResponse(['error' => 'Update failed'], 500);
        }

        Helpers::jsonResponse(['data' => ['id' => $fieldId]]);
    }

    public function deleteField(int $formId, int $fieldId): void
    {
        $this->requireAuth();

        $field = $this->fieldModel->getById($fieldId);
        if (!$field || (int)$field['form_id'] !== $formId) {
            Helpers::jsonResponse(['error' => 'Not found'], 404);
        }

        $deleted = $this->fieldModel->delete($fieldId);
        if (!$deleted) {
            Helpers::jsonResponse(['error' => 'Delete failed'], 500);
        }

        Helpers::jsonResponse(['data' => true]);
    }

    public function listSubmissions(int $formId): void
    {
        $this->requireAuth();

        $submissions = $this->submissionModel->getByFormId($formId);
        Helpers::jsonResponse(['data' => $submissions]);
    }

    public function getSubmission(int $formId, int $submissionId): void
    {
        $this->requireAuth();

        $submission = $this->submissionModel->getById($submissionId);
        if (!$submission || (int)$submission['form_id'] !== $formId) {
            Helpers::jsonResponse(['error' => 'Not found'], 404);
        }

        $values = $this->submissionValueModel->getBySubmissionId($submissionId);
        Helpers::jsonResponse(['data' => ['submission' => $submission, 'values' => $values]]);
    }
}
