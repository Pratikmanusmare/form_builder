<?php

namespace App\Admin;

use App\Auth\AuthMiddleware;
use App\Helpers;
use App\Models\FieldModel;
use App\Models\FormModel;
use App\Models\SubmissionModel;
use App\Models\SubmissionValueModel;

class FormController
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

    private function authorize(): ?array
    {
        session_start();
        $user = AuthMiddleware::requireAny();
        if (!$user) {
            Helpers::redirect('/admin/login');
        }
        return $user;
    }

    public function index(): void
    {
        $this->authorize();

        $forms = $this->formModel->getAll();
        Helpers::render('forms_list.php', ['forms' => $forms]);
    }

    public function createForm(): void
    {
        $this->authorize();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!Helpers::validateCsrfToken($token)) {
                Helpers::render('form_create.php', ['error' => 'Invalid CSRF token.']);
                return;
            }

            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $slug = trim($_POST['slug'] ?? '');

            if ($name === '' || $slug === '') {
                Helpers::render('form_create.php', ['error' => 'Name and slug are required.']);
                return;
            }

            $this->formModel->create($name, $description, $slug);
            Helpers::redirect('/admin/forms');
        }

        Helpers::render('form_create.php', ['error' => '']);
    }

    public function editForm(int $id): void
    {
        $this->authorize();

        $form = $this->formModel->getById($id);
        if (!$form) {
            http_response_code(404);
            echo 'Form not found';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!Helpers::validateCsrfToken($token)) {
                Helpers::render('form_edit.php', ['form' => $form, 'error' => 'Invalid CSRF token.']);
                return;
            }

            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $slug = trim($_POST['slug'] ?? '');

            if ($name === '' || $slug === '') {
                Helpers::render('form_edit.php', ['form' => $form, 'error' => 'Name and slug are required.']);
                return;
            }

            $this->formModel->update($id, $name, $description, $slug);
            Helpers::redirect('/admin/forms');
        }

        Helpers::render('form_edit.php', ['form' => $form, 'error' => '']);
    }

    public function deleteForm(int $id): void
    {
        $this->authorize();
        $this->formModel->delete($id);
        Helpers::redirect('/admin/forms');
    }

    public function manageFields(int $formId): void
    {
        $this->authorize();

        $form = $this->formModel->getById($formId);
        if (!$form) {
            http_response_code(404);
            echo 'Form not found';
            return;
        }

        $fields = $this->fieldModel->getByFormId($formId);
        Helpers::render('fields_list.php', [
            'form' => $form,
            'fields' => $fields,
        ]);
    }

    public function addField(int $formId): void
    {
        $this->authorize();

        $form = $this->formModel->getById($formId);
        if (!$form) {
            http_response_code(404);
            echo 'Form not found';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!Helpers::validateCsrfToken($token)) {
                Helpers::render('field_create.php', ['form' => $form, 'error' => 'Invalid CSRF token.']);
                return;
            }

            $type = trim($_POST['type'] ?? '');
            $label = trim($_POST['label'] ?? '');
            $placeholder = trim($_POST['placeholder'] ?? '');
            $required = isset($_POST['required']);
            $options = trim($_POST['options'] ?? '');
            $sortOrder = (int)($_POST['sort_order'] ?? 0);

            if ($type === '' || $label === '') {
                Helpers::render('field_create.php', ['form' => $form, 'error' => 'Type and label are required.']);
                return;
            }

            $optionsJson = null;
            if ($options !== '') {
                $optionsJson = json_encode(array_map('trim', explode("\n", $options)));
            }

            $this->fieldModel->create($formId, $type, $label, $placeholder, $required, $optionsJson, $sortOrder);
            Helpers::redirect("/admin/forms/{$formId}/fields");
        }

        Helpers::render('field_create.php', ['form' => $form, 'error' => '']);
    }

    public function editField(int $formId, int $fieldId): void
    {
        $this->authorize();

        $form = $this->formModel->getById($formId);
        if (!$form) {
            http_response_code(404);
            echo 'Form not found';
            return;
        }

        $field = $this->fieldModel->getById($fieldId);
        if (!$field || (int)$field['form_id'] !== $formId) {
            http_response_code(404);
            echo 'Field not found';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!Helpers::validateCsrfToken($token)) {
                Helpers::render('field_edit.php', ['form' => $form, 'field' => $field, 'error' => 'Invalid CSRF token.']);
                return;
            }

            $label = trim($_POST['label'] ?? '');
            $placeholder = trim($_POST['placeholder'] ?? '');
            $required = isset($_POST['required']);
            $options = trim($_POST['options'] ?? '');
            $sortOrder = (int)($_POST['sort_order'] ?? 0);

            if ($label === '') {
                Helpers::render('field_edit.php', ['form' => $form, 'field' => $field, 'error' => 'Label is required.']);
                return;
            }

            $optionsJson = null;
            if ($options !== '') {
                $optionsJson = json_encode(array_map('trim', explode("\n", $options)));
            }

            $this->fieldModel->update((int)$field['id'], $label, $placeholder, $required, $optionsJson, $sortOrder);
            Helpers::redirect("/admin/forms/{$formId}/fields");
        }

        Helpers::render('field_edit.php', ['form' => $form, 'field' => $field, 'error' => '']);
    }

    public function moveField(int $formId, int $fieldId, string $direction): void
    {
        $this->authorize();

        $field = $this->fieldModel->getById($fieldId);
        if (!$field || (int)$field['form_id'] !== $formId) {
            http_response_code(404);
            echo 'Field not found';
            return;
        }

        $neighbor = $this->fieldModel->getNeighbor($formId, (int)$field['sort_order'], $direction);
        if ($neighbor) {
            $this->fieldModel->swapSortOrder((int)$field['id'], (int)$neighbor['id']);
        }

        Helpers::redirect("/admin/forms/{$formId}/fields");
    }

    public function deleteField(int $fieldId): void
    {
        $this->authorize();

        $field = $this->fieldModel->getById($fieldId);
        if (!$field) {
            http_response_code(404);
            echo 'Field not found';
            return;
        }

        $this->fieldModel->delete($fieldId);
        Helpers::redirect("/admin/forms/{$field['form_id']}/fields");
    }

    public function listSubmissions(int $formId): void
    {
        $this->authorize();

        $form = $this->formModel->getById($formId);
        if (!$form) {
            http_response_code(404);
            echo 'Form not found';
            return;
        }

        $submissions = $this->submissionModel->getByFormId($formId);
        Helpers::render('submissions_list.php', [
            'form' => $form,
            'submissions' => $submissions,
        ]);
    }

    public function viewSubmission(int $formId, int $submissionId): void
    {
        $this->authorize();

        $form = $this->formModel->getById($formId);
        if (!$form) {
            http_response_code(404);
            echo 'Form not found';
            return;
        }

        $submission = $this->submissionModel->getById($submissionId);
        if (!$submission || (int)$submission['form_id'] !== $formId) {
            http_response_code(404);
            echo 'Submission not found';
            return;
        }

        $values = $this->submissionValueModel->getBySubmissionId($submissionId);
        Helpers::render('submission_view.php', [
            'form' => $form,
            'submission' => $submission,
            'values' => $values,
        ]);
    }

    public function exportSubmissions(int $formId): void
    {
        $this->authorize();

        $form = $this->formModel->getById($formId);
        if (!$form) {
            http_response_code(404);
            echo 'Form not found';
            return;
        }

        $fields = $this->fieldModel->getByFormId($formId);
        $values = $this->submissionValueModel->getByFormId($formId);

        $submissions = [];
        $submittedAt = [];
        foreach ($values as $row) {
            $submissionId = (int)$row['submission_id'];
            if (!isset($submissions[$submissionId])) {
                $submissions[$submissionId] = [];
                $submittedAt[$submissionId] = $row['submitted_at'];
            }
            $submissions[$submissionId][$row['label']] = $row['value'];
        }

        $headers = array_map(fn($f) => $f['label'], $fields);
        $headers[] = 'submitted_at';

        $filename = 'submissions_' . preg_replace('/[^a-z0-9_-]/i', '_', $form['public_slug']) . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        fputcsv($out, $headers);

        foreach ($submissions as $submissionId => $fieldValues) {
            $row = [];
            foreach ($fields as $field) {
                $row[] = $fieldValues[$field['label']] ?? '';
            }
            $row[] = $submittedAt[$submissionId] ?? '';
            fputcsv($out, $row);
        }

        fclose($out);
        exit;
    }
}
